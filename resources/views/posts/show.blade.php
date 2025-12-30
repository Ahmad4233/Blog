@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('posts.index') }}"><i class="fas fa-home"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('posts.index') }}"><i class="fas fa-newspaper"></i> All Posts</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($post->title, 30) }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="h3 mb-0">{{ $post->title }}</h1>
                        <span class="badge bg-light text-primary">
                            <i class="fas fa-clock"></i> {{ $post->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    {{-- Author Info --}}
                    <div class="d-flex align-items-center mb-4">
                        <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-user fa-lg"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="mb-0">{{ $post->author }}</h6>
                            <small class="text-muted">
                                <i class="fas fa-calendar"></i> {{ $post->created_at->format('F d, Y') }}
                                <span class="mx-2">•</span>
                                <i class="fas fa-clock"></i> {{ $post->created_at->format('h:i A') }}
                            </small>
                        </div>
                    </div>

                    {{-- Post Content --}}
                    <div class="post-content mb-4">
                        {!! nl2br(e($post->content)) !!}
                    </div>

                    {{-- Post Stats (Optional) --}}
                    <div class="border-top pt-3 mt-3">
                        <div class="row text-center">
                            <div class="col">
                                <small class="text-muted">
                                    <i class="fas fa-eye"></i> Views: 0
                                </small>
                            </div>
                            <div class="col">
                                <small class="text-muted">
                                    <i class="fas fa-comment"></i> Comments: 0
                                </small>
                            </div>
                            <div class="col">
                                <small class="text-muted">
                                    <i class="fas fa-tags"></i> Category: General
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light">
                    {{-- Tags (Future Feature) --}}
                    <div class="mb-3">
                        <span class="badge bg-secondary me-1"><i class="fas fa-tag"></i> Blog</span>
                        <span class="badge bg-secondary me-1"><i class="fas fa-tag"></i> Laravel</span>
                        <span class="badge bg-secondary"><i class="fas fa-tag"></i> Tutorial</span>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Posts
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Post
                            </a>

                            <button type="button" class="btn btn-outline-info ms-2"
                                    onclick="copyToClipboard('{{ url()->current() }}')"
                                    title="Copy URL">
                                <i class="fas fa-share"></i> Share
                            </button>

                            <form action="{{ route('posts.destroy', $post) }}" method="POST" class="d-inline ms-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this post? This action cannot be undone.')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Related Posts (Future Feature) --}}
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-th-list"></i> You Might Also Like</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Related posts feature will be available soon!
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Link copied to clipboard!');
    }, function(err) {
        console.error('Could not copy text: ', err);
    });
}

// Optional: Add syntax highlighting for code blocks
document.addEventListener('DOMContentLoaded', function() {
    // Find code blocks and add styling
    document.querySelectorAll('.post-content pre').forEach(function(block) {
        block.classList.add('bg-light', 'p-3', 'rounded');
    });
});
</script>

<style>
.post-content {
    font-size: 1.1rem;
    line-height: 1.8;
}

.post-content pre {
    background-color: #f8f9fa;
    padding: 1rem;
    border-radius: 0.375rem;
    overflow-x: auto;
}

.post-content img {
    max-width: 100%;
    height: auto;
    border-radius: 0.375rem;
}

.card {
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-5px);
}

.breadcrumb {
    background-color: transparent;
    padding-left: 0;
}
</style>
@endsection
