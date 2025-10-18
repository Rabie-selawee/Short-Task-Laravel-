@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-8">
    <h1 class="text-3xl font-bold mb-4">{{ $post->title }}</h1>
    <p class="text-gray-700 mb-3">{{ $post->body }}</p>
    <p class="text-sm text-gray-500 mb-3">By: {{ $post->user->name }}</p>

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

    <hr class="my-6">

    <h2 class="text-2xl font-bold mb-4">Comments</h2>
    @auth
        <form action="{{ route('comments.store') }}" method="POST" class="mb-6">
            @csrf
            <input type="hidden" name="post_id" value="{{ $post->id }}">
            <textarea name="body" rows="3" class="w-full border px-3 py-2 rounded mb-2" placeholder="Add a comment..."></textarea>
            @error('body')
                <p class="text-red-500 mt-1">{{ $message }}</p>
            @enderror
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-1 px-3 rounded">Comment</button>
        </form>
    @endauth

    @forelse($post->comments as $comment)
        <div class="border border-gray-300 rounded p-4 mb-3 bg-gray-50">
            <p class="text-gray-700">{{ $comment->body }}</p>
            <p class="text-sm text-gray-500 mt-1">By: {{ $comment->user->name }}</p>

            @can('update', $comment)
                <a href="{{ route('comments.edit', $comment) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-1 px-3 rounded mt-2">Edit</a>
            @endcan

            @can('delete', $comment)
                <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-3 rounded mt-2">Delete</button>
                </form>
            @endcan
        </div>
    @empty
        <p class="text-gray-500">No comments yet.</p>
    @endforelse
</div>
@endsection
