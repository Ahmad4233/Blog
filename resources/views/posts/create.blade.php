@extends('layouts.app')

@section('title', 'Create New Post')

@section('content')
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('posts.index') }}"><i class="fas fa-home"></i> Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('posts.index') }}"><i class="fas fa-newspaper"></i> All Posts</a></li>
            <li class="breadcrumb-item active" aria-current="page"><i class="fas fa-plus-circle"></i> Create New</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
            <div class="card shadow border-0">
                <div class="card-header bg-success text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="h4 mb-0"><i class="fas fa-plus-circle me-2"></i>Create New Post</h2>
                        <span class="badge bg-light text-success">
                            <i class="fas fa-rocket"></i> New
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

                    <form action="{{ route('posts.store') }}" method="POST" id="createPostForm" enctype="multipart/form-data">
                        @csrf

                        {{-- Quick Tips --}}
                        <div class="alert alert-info mb-4">
                            <div class="row">
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <i class="fas fa-lightbulb"></i> <strong>Tip:</strong> Be descriptive
                                </div>
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <i class="fas fa-lightbulb"></i> <strong>Tip:</strong> Add images if needed
                                </div>
                                <div class="col-md-4">
                                    <i class="fas fa-lightbulb"></i> <strong>Tip:</strong> Use proper formatting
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
                                   value="{{ old('title') }}"
                                   placeholder="Enter an engaging title for your post"
                                   required
                                   autofocus>
                            <div class="form-text">
                                Catchy titles get more readers! Minimum 3 characters.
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
                                   value="{{ old('author', Auth::check() ? Auth::user()->name : '') }}"
                                   placeholder="Who is writing this post?"
                                   required>
                            <div class="form-text">
                                This will be displayed as the post author.
                            </div>
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Category (Future Feature) --}}
                        <div class="mb-4">
                            <label for="category" class="form-label fw-bold">
                                <i class="fas fa-tags"></i> Category
                            </label>
                            <select class="form-select @error('category') is-invalid @enderror"
                                    id="category" name="category">
                                <option value="">Select a category</option>
                                <option value="technology" {{ old('category') == 'technology' ? 'selected' : '' }}>Technology</option>
                                <option value="lifestyle" {{ old('category') == 'lifestyle' ? 'selected' : '' }}>Lifestyle</option>
                                <option value="education" {{ old('category') == 'education' ? 'selected' : '' }}>Education</option>
                                <option value="business" {{ old('category') == 'business' ? 'selected' : '' }}>Business</option>
                                <option value="entertainment" {{ old('category') == 'entertainment' ? 'selected' : '' }}>Entertainment</option>
                            </select>
                            <div class="form-text">
                                Categorizing helps readers find your content.
                            </div>
                            @error('category')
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
                                      rows="12"
                                      placeholder="Write your amazing content here..."
                                      required>{{ old('content') }}</textarea>
                            <div class="form-text">
                                Write detailed, engaging content. Minimum 10 characters.
                                <span id="charCount" class="badge bg-secondary">0 characters</span>
                                <span id="wordCount" class="badge bg-info ms-2">0 words</span>
                            </div>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Featured Image (Optional) --}}
                        <div class="mb-4">
                            <label for="featured_image" class="form-label fw-bold">
                                <i class="fas fa-image"></i> Featured Image
                            </label>
                            <input type="file" class="form-control @error('featured_image') is-invalid @enderror"
                                   id="featured_image" name="featured_image"
                                   accept="image/*">
                            <div class="form-text">
                                Optional. Upload a featured image for your post. Max 2MB. Supported: JPG, PNG, GIF.
                            </div>
                            <div class="mt-2" id="imagePreview"></div>
                            @error('featured_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tags (Future Feature) --}}
                        <div class="mb-4">
                            <label for="tags" class="form-label fw-bold">
                                <i class="fas fa-hashtag"></i> Tags
                            </label>
                            <input type="text" class="form-control @error('tags') is-invalid @enderror"
                                   id="tags" name="tags"
                                   value="{{ old('tags') }}"
                                   placeholder="laravel, tutorial, web-development">
                            <div class="form-text">
                                Add relevant tags separated by commas. Helps with SEO.
                            </div>
                            @error('tags')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Preview Button --}}
                        <div class="mb-3">
                            <button type="button" class="btn btn-outline-info" id="previewBtn">
                                <i class="fas fa-eye"></i> Preview Content
                            </button>
                            <button type="button" class="btn btn-outline-secondary ms-2" id="clearFormBtn">
                                <i class="fas fa-broom"></i> Clear Form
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
                                <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            </div>
                            <div>
                                <button type="reset" class="btn btn-outline-danger me-2">
                                    <i class="fas fa-redo"></i> Reset Form
                                </button>
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fas fa-paper-plane"></i> Publish Post
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-footer bg-light">
                    <div class="row text-center">
                        <div class="col-md-4 mb-2 mb-md-0">
                            <small class="text-muted">
                                <i class="fas fa-clock"></i> Started: {{ now()->format('h:i A') }}
                            </small>
                        </div>
                        <div class="col-md-4 mb-2 mb-md-0">
                            <small class="text-muted">
                                <i class="fas fa-star"></i> Drafts are saved automatically
                            </small>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt"></i> Secure submission
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Writing Tips Card --}}
            <div class="card border-info mt-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-lightbulb"></i> Writing Tips</h5>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li><strong>Start with a hook</strong> to grab attention</li>
                        <li><strong>Use headings</strong> to break up content</li>
                        <li><strong>Include images</strong> to make it visual</li>
                        <li><strong>Proofread</strong> before publishing</li>
                        <li><strong>Add call-to-action</strong> at the end</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
<style>
.form-control-lg {
    font-size: 1.25rem;
    font-weight: 500;
}

.form-control:focus, .form-select:focus {
    border-color: #198754;
    box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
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

#imagePreview img {
    max-width: 200px;
    max-height: 150px;
    border-radius: 8px;
    border: 2px dashed #dee2e6;
    padding: 5px;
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

.badge {
    font-size: 0.85em;
}

/* Character count colors */
.bg-danger { background-color: #dc3545 !important; }
.bg-warning { background-color: #ffc107 !important; color: #000 !important; }
.bg-success { background-color: #198754 !important; }
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('title');
    const authorInput = document.getElementById('author');
    const contentTextarea = document.getElementById('content');
    const charCount = document.getElementById('charCount');
    const wordCount = document.getElementById('wordCount');
    const previewBtn = document.getElementById('previewBtn');
    const clearFormBtn = document.getElementById('clearFormBtn');
    const previewArea = document.getElementById('previewArea');
    const previewContent = document.getElementById('previewContent');
    const imageInput = document.getElementById('featured_image');
    const imagePreview = document.getElementById('imagePreview');
    const form = document.getElementById('createPostForm');

    // Character and word counter
    function updateCounters() {
        const content = contentTextarea.value;
        const charLength = content.length;

        // Character count
        charCount.textContent = charLength + ' characters';

        if (charLength < 10) {
            charCount.className = 'badge bg-danger';
        } else if (charLength < 100) {
            charCount.className = 'badge bg-warning';
        } else {
            charCount.className = 'badge bg-success';
        }

        // Word count
        const words = content.trim().split(/\s+/).filter(word => word.length > 0);
        const wordLength = words.length;
        wordCount.textContent = wordLength + ' words';

        if (wordLength < 10) {
            wordCount.className = 'badge bg-warning ms-2';
        } else if (wordLength < 100) {
            wordCount.className = 'badge bg-info ms-2';
        } else {
            wordCount.className = 'badge bg-success ms-2';
        }
    }

    // Initial count
    updateCounters();

    // Update counters on typing
    contentTextarea.addEventListener('input', updateCounters);

    // Image preview
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            if (file.size > 2 * 1024 * 1024) { // 2MB
                alert('File size should be less than 2MB');
                imageInput.value = '';
                imagePreview.innerHTML = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.innerHTML = `
                    <div class="mt-2">
                        <img src="${e.target.result}" alt="Preview" class="img-thumbnail">
                        <p class="text-muted small mt-1">${file.name} (${(file.size/1024).toFixed(2)} KB)</p>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        }
    });

    // Preview functionality
    previewBtn.addEventListener('click', function() {
        const title = titleInput.value.trim();
        const author = authorInput.value.trim();
        const content = contentTextarea.value.trim();

        if (!title || !author || !content) {
            alert('Please fill in all required fields before previewing.');
            return;
        }

        if (content.trim() === '') {
            alert('Please enter some content to preview.');
            return;
        }

        // Format content (basic HTML escaping and line breaks)
        const formattedContent = content
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\n/g, '<br>');

        // Create preview HTML
        previewContent.innerHTML = `
            <h2 class="text-success">${title}</h2>
            <p class="text-muted"><i class="fas fa-user"></i> By: ${author}</p>
            <hr>
            <div>${formattedContent}</div>
            <hr>
            <p class="text-muted small"><i class="fas fa-info-circle"></i> This is a preview of how your post will look.</p>
        `;

        previewArea.classList.remove('d-none');

        // Scroll to preview
        previewArea.scrollIntoView({ behavior: 'smooth' });
    });

    // Clear form button
    clearFormBtn.addEventListener('click', function() {
        if (confirm('Are you sure you want to clear the entire form? All unsaved data will be lost.')) {
            form.reset();
            imagePreview.innerHTML = '';
            previewArea.classList.add('d-none');
            updateCounters();
            titleInput.focus();
        }
    });

    // Form submission validation
    form.addEventListener('submit', function(e) {
        const title = titleInput.value.trim();
        const author = authorInput.value.trim();
        const content = contentTextarea.value.trim();

        let isValid = true;
        let errorMessage = '';

        if (title.length < 3) {
            isValid = false;
            errorMessage += '• Title must be at least 3 characters long.\n';
        }

        if (author.length < 2) {
            isValid = false;
            errorMessage += '• Author name must be at least 2 characters long.\n';
        }

        if (content.length < 10) {
            isValid = false;
            errorMessage += '• Content must be at least 10 characters long.\n';
        }

        if (!isValid) {
            e.preventDefault();
            alert('Please fix the following errors:\n\n' + errorMessage);
            return false;
        }

        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Publishing...';
        submitBtn.disabled = true;

        // Re-enable after 5 seconds (in case submission fails)
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 5000);
    });

    // Auto-save draft to localStorage (every 30 seconds)
    let autoSaveTimer;
    function autoSaveDraft() {
        const draft = {
            title: titleInput.value,
            author: authorInput.value,
            content: contentTextarea.value,
            timestamp: new Date().toISOString()
        };
        localStorage.setItem('post_draft', JSON.stringify(draft));
        console.log('Draft saved at', new Date().toLocaleTimeString());
    }

    titleInput.addEventListener('input', function() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(autoSaveDraft, 30000);
    });

    authorInput.addEventListener('input', function() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(autoSaveDraft, 30000);
    });

    contentTextarea.addEventListener('input', function() {
        clearTimeout(autoSaveTimer);
        autoSaveTimer = setTimeout(autoSaveDraft, 30000);
    });

    // Load draft on page load
    window.addEventListener('load', function() {
        const savedDraft = localStorage.getItem('post_draft');
        if (savedDraft) {
            try {
                const draft = JSON.parse(savedDraft);
                if (confirm('Found a saved draft from a previous session. Would you like to load it?')) {
                    titleInput.value = draft.title || '';
                    authorInput.value = draft.author || '';
                    contentTextarea.value = draft.content || '';
                    updateCounters();

                    // Show draft info
                    const draftTime = new Date(draft.timestamp).toLocaleString();
                    alert(`Draft loaded from ${draftTime}. Clear form if you want to start fresh.`);
                }
            } catch (e) {
                console.error('Error loading draft:', e);
            }
        }
    });

    // Clear draft on successful submission
    form.addEventListener('submit', function() {
        localStorage.removeItem('post_draft');
    });
});
</script>
@endsection
