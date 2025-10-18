@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Edit Post</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="title" class="block mb-2 font-semibold">Title</label>
            <input type="text" name="title" id="title" class="w-full border px-3 py-2 rounded" value="{{ old('title', $post->title) }}">
            @error('title')
                <p class="text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="body" class="block mb-2 font-semibold">Body</label>
            <textarea name="body" id="body" rows="5" class="w-full border px-3 py-2 rounded">{{ old('body', $post->body) }}</textarea>
            @error('body')
                <p class="text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-4 rounded">Update Post</button>
    </form>
</div>
@endsection
