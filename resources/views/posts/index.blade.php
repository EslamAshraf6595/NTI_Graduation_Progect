@extends('layouts.app')

@section('content')

<div class="container my-5">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">All Posts</h1>
        @auth
            <a href="{{ route('posts.create') }}" class="btn btn-success">+ New Post</a>
        @endauth
    </div>

    <div class="row">
        @forelse ($posts as $post)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        <p class="card-text text-truncate" style="max-height: 80px;">
                            {{ $post->content }}
                        </p>
                        <small class="text-muted">
                            By {{ $post->user->name ?? 'Unknown' }} |
                            {{ $post->comments->count() }} comments
                        </small>

                        <div class="mt-auto">
                            <a href="{{ route('posts.show', $post->id) }}" class="btn btn-primary btn-sm mt-2">
                                Read More
                            </a>

                            @auth
                                @if($post->user_id === Auth::id())
                                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm mt-2">
                                        Edit
                                    </a>

                                    <form action="{{ route('posts.destroy', $post->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-danger btn-sm mt-2"
                                                onclick="return confirm('Are you sure you want to delete this post?')">
                                            Delete
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">No posts found.</div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $posts->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
