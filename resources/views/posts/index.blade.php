@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>All Blog Posts</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create New Post
        </a>
    </div>

    {{-- Search Form --}}
    <form action="{{ route('posts.index') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                   placeholder="Search by title or content..."
                   value="{{ request('search') }}">
            <button class="btn btn-outline-primary" type="submit">
                <i class="fas fa-search"></i> Search
            </button>
            @if(request()->has('search'))
                <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> Clear
                </a>
            @endif
        </div>
    </form>

    {{-- Posts Count --}}
    <div class="alert alert-light mb-3">
        <i class="fas fa-newspaper"></i>
        @if(request()->has('search'))
            Found {{ $posts->total() }} results for "{{ request('search') }}"
        @else
            Total Posts: {{ $posts->total() }}
        @endif
    </div>

    @if($posts->count() > 0)
        <div class="row">
            @foreach($posts as $post)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title text-truncate" title="{{ $post->title }}">
                                {{ $post->title }}
                            </h5>
                            <p class="card-text text-muted small">
                                <i class="fas fa-user"></i> {{ $post->author }}
                                <span class="mx-2">•</span>
                                <i class="fas fa-calendar"></i> {{ $post->created_at->format('M d, Y') }}
                            </p>
                            <p class="card-text">
                                {{ Str::limit(strip_tags($post->content), 150) }}
                            </p>
                        </div>
                        <div class="card-footer bg-white border-top-0">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Delete this post?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($posts->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                <nav aria-label="Page navigation">
                    {{ $posts->withQueryString()->links() }}
                </nav>
            </div>

            {{-- Pagination Info --}}
            <div class="text-center text-muted small mt-2">
                Showing {{ $posts->firstItem() }} to {{ $posts->lastItem() }} of {{ $posts->total() }} posts
            </div>
        @endif

    @else
        <div class="text-center py-5">
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-circle fa-2x mb-3"></i>
                <h4>No Posts Found</h4>
                @if(request()->has('search'))
                    <p>No posts found for "{{ request('search') }}"</p>
                    <a href="{{ route('posts.index') }}" class="btn btn-outline-primary">
                        View All Posts
                    </a>
                @else
                    <p>Start by creating your first blog post!</p>
                    <a href="{{ route('posts.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create First Post
                    </a>
                @endif
            </div>
        </div>
    @endif
@endsection

{{-- Add FontAwesome Icons --}}
@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection
