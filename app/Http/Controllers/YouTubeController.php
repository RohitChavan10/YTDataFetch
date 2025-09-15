<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class YouTubeController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function fetch(Request $request)
    {
        $apiKey = config('services.youtube.key');
        $request->validate([
            'youtube_url' => 'required|url',
        ]);

        $url = $request->youtube_url;
        $channelId = null;

        try {
            // 1. Direct /channel/ID
            if (preg_match("/youtube\.com\/channel\/([a-zA-Z0-9_-]+)/", $url, $matches)) {
                $channelId = $matches[1];
            }

            // 2. /@handle (scrape channelId from HTML)
            elseif (preg_match("/youtube\.com\/@([a-zA-Z0-9_-]+)/", $url, $matches)) {
                $handle = $matches[1];
                $html = Http::get("https://www.youtube.com/@{$handle}")->body();

                if (preg_match('/"channelId":"(UC[a-zA-Z0-9_-]+)"/', $html, $idMatches)) {
                    $channelId = $idMatches[1];
                } else {
                    Log::warning('Failed to resolve handle to channel ID.', [
                        'handle' => $handle,
                        'url'    => $url
                    ]);
                }
            }

            // 3. /c/ or /user/ → use search API
            elseif (preg_match("/youtube\.com\/(c|user)\/([a-zA-Z0-9_-]+)/", $url, $matches)) {
                $custom = $matches[2];

                $response = Http::get("https://www.googleapis.com/youtube/v3/search", [
                    'key'        => $apiKey,
                    'q'          => $custom,
                    'type'       => 'channel',
                    'part'       => 'snippet',
                    'maxResults' => 1,
                ]);
                // Log::debug('Using YouTube API key:', ['key' => $apiKey]);
                Log::debug('YouTube API raw response:', $response->json());
                $channelId = $response['items'][0]['id']['channelId'] ?? null;
            }

            // 4. Video URLs (watch, shorts, youtu.be)
            elseif (preg_match("/(?:watch\?v=|shorts\/|youtu\.be\/)([a-zA-Z0-9_-]{11})/", $url, $matches)) {
                $videoId = $matches[1];
                $response = Http::get("https://www.googleapis.com/youtube/v3/videos", [
                    'key'  => env('YOUTUBE_API_KEY'),
                    'id'   => $videoId,
                    'part' => 'snippet',
                ]);
                 Log::debug('YouTube API raw response:', $response->json());
                $video     = $response['items'][0] ?? null;
                $channelId = $video['snippet']['channelId'] ?? null;
            }

            // No channelId found
            if (!$channelId) {
                Log::warning('YouTube fetch failed: Invalid URL or channel not found.', ['url' => $url]);
                return back()->with('error', 'Invalid YouTube URL or channel not found.');
            }

            // Fetch channel info
            $response = Http::get("https://www.googleapis.com/youtube/v3/channels", [
                'key'  => env('YOUTUBE_API_KEY'),
                'id'   => $channelId,
                'part' => 'snippet,statistics',
            ]);
             Log::debug('YouTube API raw response:', $response->json());

            $channel = $response['items'][0] ?? null;

            if (!$channel) {
                Log::warning('YouTube fetch failed: Channel info not found.', ['channel_id' => $channelId]);
                return back()->with('error', 'Channel not found.');
            }

            // ✅ Log channel details (success)
            Log::info('Fetched YouTube channel details:', [
                'id'          => $channel['id'],
                'title'       => $channel['snippet']['title'] ?? null,
                'subscribers' => $channel['statistics']['subscriberCount'] ?? null,
                'videos'      => $channel['statistics']['videoCount'] ?? null,
                'views'       => $channel['statistics']['viewCount'] ?? null,
                'url'         => 'https://www.youtube.com/channel/' . $channel['id']
            ]);

            return back()->with('channel', $channel);

        } catch (\Exception $e) {
            // Log exception
            Log::error('YouTube fetch exception:', [
                'url'     => $url,
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'An error occurred while fetching the channel info.');
        }
    }
}
