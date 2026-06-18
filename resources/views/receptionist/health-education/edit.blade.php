@extends('layouts.app')

@section('title', 'Edit Health Education')

@section('content')
@push('styles')
<style>
    .health-education-preview {
        border: 1px dashed #b9d8cc;
        background: #f8fbf9;
        min-height: 180px;
    }

    .health-education-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    @media (max-width: 575.98px) {
        .health-education-preview {
            min-height: 160px;
        }
    }
</style>
@endpush

<div class="container-fluid px-4 py-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 h-md-3 mb-1"><i class="fas fa-pen-to-square text-primary me-2"></i>Edit Health Education</h1>
            <p class="mb-0 text-muted small">Update the content that patients will see on their health education page.</p>
        </div>
        <a href="{{ route('receptionist.health-education.index') }}" class="btn btn-outline-primary rounded-pill">
            <i class="fas fa-arrow-left me-2"></i>Back to list
        </a>
    </div>

    <div class="card card-custom bg-white shadow-sm">
        <div class="card-body p-4">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('receptionist.health-education.update', $content) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $content->title) }}" required maxlength="150">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select" required>
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}" {{ old('category', $content->category) === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Summary</label>
                        <textarea name="summary" class="form-control" rows="3" maxlength="500">{{ old('summary', $content->summary) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Body</label>
                        <textarea name="body" id="editBodyEditor" class="form-control rich-text-editor" rows="10" required>{{ old('body', $content->body) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Cover image</label>
                        <input type="file" name="image" class="form-control" accept="image/*" data-preview-target="#editImagePreview">
                        <div class="form-text">Leave blank to keep the current image.</div>
                    </div>
                    <div class="col-12">
                        <div id="editImagePreview" class="health-education-preview rounded-4 overflow-hidden d-flex align-items-center justify-content-center text-muted">
                            @if($content->image_url)
                                <img src="{{ $content->image_url }}" alt="{{ $content->title }}">
                            @else
                                <span class="small">Image preview appears here before upload</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_published" id="editPublished" value="1" {{ old('is_published', $content->is_published) ? 'checked' : '' }}>
                            <label class="form-check-label" for="editPublished">Publish this content</label>
                        </div>
                    </div>
                    <div class="col-12 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update content
                        </button>
                        <a href="{{ route('receptionist.health-education.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.tinymce) {
            tinymce.init({
                selector: 'textarea.rich-text-editor',
                menubar: false,
                branding: false,
                height: 360,
                plugins: 'lists link table code autoresize',
                toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link table | removeformat | code',
                content_style: 'body { font-family: Inter, Arial, sans-serif; font-size: 14px; }',
            });
        }

        document.querySelectorAll('input[type="file"][data-preview-target]').forEach(function (input) {
            input.addEventListener('change', function () {
                const preview = document.querySelector(input.dataset.previewTarget);
                if (!preview) return;

                preview.innerHTML = '';

                const file = input.files && input.files[0];
                if (!file) {
                    @if($content->image_url)
                    preview.innerHTML = '<img src="{{ $content->image_url }}" alt="{{ $content->title }}">';
                    @else
                    preview.innerHTML = '<span class="small text-muted">Image preview appears here before upload</span>';
                    @endif
                    return;
                }

                const img = document.createElement('img');
                img.alt = 'Selected image preview';
                img.className = 'w-100 h-100';
                img.style.objectFit = 'cover';
                img.src = URL.createObjectURL(file);
                preview.appendChild(img);
            });
        });
    });
</script>
@endpush
@endsection
