@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6 text-center">Posts</h1>

    @auth
        <div class="text-center mb-6">
            <a href="{{ route('posts.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded">
                Create New Post
            </a>
        </div>
    @endauth

    @forelse($posts as $post)
        <div class="border border-gray-300 rounded p-6 mb-6 bg-white shadow hover:shadow-md transition">
            <h2 class="text-xl font-semibold mb-2">{{ $post->title }}</h2>
            <p class="text-gray-700 mb-3">{{ Str::limit($post->body, 100) }}</p>
            <p class="text-sm text-gray-500 mb-3">By: {{ $post->user->name }}</p>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('posts.show', $post) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-1 px-3 rounded">
                    View
                </a>

                @can('update', $post)
                    <a href="{{ route('posts.edit', $post) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-1 px-3 rounded">
                        Edit
                    </a>
                @endcan

                @can('delete', $post)
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-3 rounded">
                            Delete
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    @empty
        <p class="text-center text-gray-500 mt-6">No posts found.</p>
    @endforelse
</div>
@endsection
