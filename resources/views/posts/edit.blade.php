@extends('layouts.app')

@section('title', 'Edit Post: ' . Str::limit($post->title, 50))

@section('content')


    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <div class="card shadow border-0">
                <div class="card-header bg-warning text-dark">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="h4 mb-0"><i class="fas fa-edit me-2"></i>Edit Post</h2>
                        <span class="badge bg-dark">
                            <i class="fas fa-id-card"></i> ID: {{ $post->id }}
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <h5 class="alert-heading"><i class="fas fa-exclamation-triangle"></i> Please fix the following errors:</h5>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('posts.update', $post) }}" method="POST" id="editPostForm">
                        @csrf
                        @method('PUT')

                        {{-- Post Info Summary --}}
                        <div class="alert alert-info mb-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong><i class="fas fa-calendar"></i> Created:</strong>
                                        {{ $post->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-1"><strong><i class="fas fa-history"></i> Last Updated:</strong>
                                        {{ $post->updated_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Title Field --}}
                        <div class="mb-4">
                            <label for="title" class="form-label fw-bold">
                                <i class="fas fa-heading"></i> Post Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror"
                                   id="title" name="title"
                                   value="{{ old('title', $post->title) }}"
                                   placeholder="Enter a descriptive title"
                                   required>
                            <div class="form-text">
                                Be specific and descriptive. Minimum 3 characters.
                            </div>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Author Field --}}
                        <div class="mb-4">
                            <label for="author" class="form-label fw-bold">
                                <i class="fas fa-user"></i> Author Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('author') is-invalid @enderror"
                                   id="author" name="author"
                                   value="{{ old('author', $post->author) }}"
                                   placeholder="Enter author's name"
                                   required>
                            <div class="form-text">
                                Who wrote this post?
                            </div>
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Content Field --}}
                        <div class="mb-4">
                            <label for="content" class="form-label fw-bold">
                                <i class="fas fa-file-alt"></i> Content <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('content') is-invalid @enderror"
                                      id="content" name="content"
                                      rows="10"
                                      placeholder="Write your post content here..."
                                      required>{{ old('content', $post->content) }}</textarea>
                            <div class="form-text">
                                Write detailed content. Minimum 10 characters.
                                <span id="charCount" class="badge bg-secondary">0 characters</span>
                            </div>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Preview Button --}}
                        <div class="mb-3">
                            <button type="button" class="btn btn-outline-info" id="previewBtn">
                                <i class="fas fa-eye"></i> Preview Content
                            </button>
                        </div>

                        {{-- Preview Area (Hidden) --}}
                        <div class="card mb-4 d-none" id="previewArea">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-eye"></i> Content Preview</h5>
                            </div>
                            <div class="card-body" id="previewContent">
                                <!-- Preview will be inserted here -->
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-flex justify-content-between align-items-center border-top pt-4 mt-4">
                            <div>
                                <a href="{{ route('posts.show', $post) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            </div>
                            <div>
                                <button type="reset" class="btn btn-outline-danger me-2">
                                    <i class="fas fa-redo"></i> Reset Form
                                </button>
                                <button type="submit" class="btn btn-warning px-4">
                                    <i class="fas fa-save"></i> Update Post
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light">
                    <div class="row text-center">
                        <div class="col-md-4 mb-2 mb-md-0">
                            <small class="text-muted">
                                <i class="fas fa-clock"></i> Editing started: {{ now()->format('h:i A') }}
                            </small>
                        </div>
                        <div class="col-md-4 mb-2 mb-md-0">
                            <small class="text-muted">
                                <i class="fas fa-exclamation-triangle"></i> All fields are required
                            </small>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt"></i> Auto-save is disabled
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Delete Card --}}
            <div class="card border-danger mt-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-trash"></i> Danger Zone</h5>
                </div>
                <div class="card-body">
                    <p class="text-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        Deleting this post is permanent and cannot be undone.
                    </p>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST"
                          onsubmit="return confirmDelete()">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete This Post
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const contentTextarea = document.getElementById('content');
    const charCount = document.getElementById('charCount');
    const previewBtn = document.getElementById('previewBtn');
    const previewArea = document.getElementById('previewArea');
    const previewContent = document.getElementById('previewContent');

    // Character counter
    function updateCharCount() {
        const length = contentTextarea.value.length;
        charCount.textContent = length + ' characters';

        if (length < 10) {
            charCount.className = 'badge bg-danger';
        } else if (length < 100) {
            charCount.className = 'badge bg-warning';
        } else {
            charCount.className = 'badge bg-success';
        }
    }

    // Initial count
    updateCharCount();

    // Update count on typing
    contentTextarea.addEventListener('input', updateCharCount);

    // Preview functionality
    previewBtn.addEventListener('click', function() {
        const content = contentTextarea.value;

        if (content.trim() === '') {
            alert('Please enter some content to preview.');
            return;
        }

        // Convert line breaks to <br> tags
        const formattedContent = content
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\n/g, '<br>');

        previewContent.innerHTML = formattedContent;
        previewArea.classList.remove('d-none');

        // Scroll to preview
        previewArea.scrollIntoView({ behavior: 'smooth' });
    });

    // Form submission confirmation
    const form = document.getElementById('editPostForm');
    form.addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const author = document.getElementById('author').value.trim();
        const content = document.getElementById('content').value.trim();

        if (title.length < 3) {
            e.preventDefault();
            alert('Title must be at least 3 characters long.');
            return;
        }

        if (author.length < 2) {
            e.preventDefault();
            alert('Author name must be at least 2 characters long.');
            return;
        }

        if (content.length < 10) {
            e.preventDefault();
            alert('Content must be at least 10 characters long.');
            return;
        }
    });
});

function confirmDelete() {
    return confirm('⚠️ WARNING: This will permanently delete the post.\n\n' +
                  'Title: "{{ $post->title }}"\n' +
                  'Author: {{ $post->author }}\n' +
                  'Created: {{ $post->created_at->format("M d, Y") }}\n\n' +
                  'This action cannot be undone. Are you absolutely sure?');
}
</script>

<style>
.form-control-lg {
    font-size: 1.25rem;
    font-weight: 500;
}

.form-control:focus {
    border-color: #ffc107;
    box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25);
}

#previewContent {
    font-size: 1.1rem;
    line-height: 1.8;
}

#previewContent br {
    content: "";
    display: block;
    margin-bottom: 1rem;
}

.card {
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-2px);
}

.breadcrumb {
    background-color: transparent;
    padding-left: 0;
}

.breadcrumb-item a {
    text-decoration: none;
}

.breadcrumb-item a:hover {
    text-decoration: underline;
}
</style>
@endsection
