<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Greeting -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            <!-- Error Message -->
            @if(session('error'))
                <div class="bg-red-100 text-red-800 p-4 mb-4 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <!-- YouTube URL Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                <form action="{{ url('/youtube-info') }}" method="POST" class="space-y-4">
                    @csrf
                    <label for="youtube_url" class="block font-medium text-gray-700">Paste YouTube Channel Link</label>
                    <input type="url" name="youtube_url" id="youtube_url" placeholder="https://www.youtube.com/channel/..." class="border p-2 w-full rounded" required>
                    <button type="submit" class="bg-blue-500 text-black px-4 py-2 rounded hover:bg-blue-600">Get Channel Info</button>
                </form>
            </div>

            <!-- Display Channel Info -->
            @if(session('channel'))
                @php $channel = session('channel'); @endphp
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-xl font-bold mb-2">{{ $channel['snippet']['title'] }}</h3>
                    <div class="flex items-center mb-2">
                        <img src="{{ $channel['snippet']['thumbnails']['medium']['url'] }}" alt="Channel Thumbnail" class="w-20 h-20 rounded mr-4">
                        <div>
                            <p><strong>Subscribers:</strong> {{ number_format($channel['statistics']['subscriberCount']) }}</p>
                            <p><strong>Videos:</strong> {{ number_format($channel['statistics']['videoCount']) }}</p>
                            <p><strong>Total Views:</strong> {{ number_format($channel['statistics']['viewCount']) }}</p>
                        </div>
                    </div>
                    <p class="mt-2"><strong>Description:</strong> {{ $channel['snippet']['description'] }}</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
