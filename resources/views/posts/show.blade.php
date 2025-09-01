@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $post->title }}</h1>
    <p>{{ $post->content }}</p>

    <p><strong>Author:</strong> {{ $post->user->name ?? 'Unknown' }}</p>
    <p><strong>Category:</strong> {{ $post->category->name ?? 'Uncategorized' }}</p>

    <p><strong>Tags:</strong>
        @forelse($post->tags as $tag)
            <span class="badge bg-primary">{{ $tag->name }}</span>
        @empty
            <span>No tags</span>
        @endforelse
    </p>

    <hr>

    {{-- Comments List --}}
    <h4>Comments ({{ $post->comments->count() }})</h4>
    @forelse($post->comments as $comment)
        <div class="mb-2 p-2 border rounded">
            <strong>{{ $comment->user->name ?? 'Anonymous' }}:</strong>
            <p>{{ $comment->content }}</p>
        </div>
    @empty
        <p>No comments yet.</p>
    @endforelse

    <hr>

   {{-- Add Comment Form --}}
@auth
    <h4>Add a Comment</h4>
    <form method="POST" action="{{ route('comments.store', $post->id) }}">
        @csrf
        <div class="mb-3">
            <textarea name="content" class="form-control" rows="3" placeholder="Write your comment..." required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Submit</button>
    </form>
@else
    <p class="text-muted">You must <a href="{{ route('login') }}">login</a> to add a comment.</p>
@endauth

    <br>
    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back to all posts</a>
</div>
@endsection
