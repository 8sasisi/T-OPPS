@extends('layouts.app')

@section('title', 'Manage Health Education')

@section('content')
@push('styles')
<style>
    .health-education-shell {
        max-width: 100%;
        min-width: 0;
    }

    .health-education-preview {
        border: 1px dashed #b9d8cc;
        background: #f8fbf9;
        min-height: 220px;
    }

    .health-education-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .health-education-table td,
    .health-education-table th {
        vertical-align: middle;
    }

    @media (max-width: 991.98px) {
        .health-education-preview {
            min-height: 180px;
        }
    }

    @media (max-width: 575.98px) {
        .health-education-shell {
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }

        .health-education-table td,
        .health-education-table th {
            white-space: nowrap;
        }

        .health-education-table .btn,
        .health-education-table form {
            width: auto;
        }
    }
</style>
@endpush

<div class="container-fluid px-4 py-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="h4 h-md-3 mb-1"><i class="fas fa-book-medical text-primary me-2"></i>Health Education</h1>
            <p class="mb-0 text-muted small">Create, edit, publish, and delete content shown on the patient health education page.</p>
        </div>
        <span class="badge rounded-pill px-3 py-2" style="background:#f0f9f5; color:#016a4e; border:1px solid #dde9e3;">
            <i class="fas fa-layer-group me-1"></i>{{ $contents->total() }} records
        </span>
    </div>

    <div class="row g-4 health-education-shell">
        <div class="col-12 col-xl-5">
            <div class="card card-custom bg-white h-100 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">Add content</h2>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('receptionist.health-education.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required maxlength="150">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select" required>
                                <option value="" disabled {{ old('category') ? '' : 'selected' }}>Choose a category</option>
                                @foreach($categories as $key => $label)
                                    <option value="{{ $key }}" {{ old('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Summary</label>
                            <textarea name="summary" class="form-control" rows="3" maxlength="500">{{ old('summary') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Body</label>
                            <textarea name="body" id="createBodyEditor" class="form-control rich-text-editor" rows="8" required>{{ old('body') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cover image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" data-preview-target="#createImagePreview">
                            <div class="form-text">JPEG, PNG, JPG, GIF, or WebP up to 4 MB.</div>
                        </div>
                        <div class="mb-3">
                            <div id="createImagePreview" class="health-education-preview rounded-4 overflow-hidden d-flex align-items-center justify-content-center text-muted">
                                <span class="small">Image preview appears here before upload</span>
                            </div>
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="is_published" id="isPublished" value="1" {{ old('is_published', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isPublished">Publish immediately</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-2"></i>Save content
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <div class="card card-custom bg-white shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">Content list</h2>

                    <div class="table-responsive">
                        <table class="table align-middle health-education-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Content</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Published</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($contents as $content)
                                    <tr>
                                        <td>
                                            <div class="d-flex gap-3 align-items-center">
                                                <div style="width:72px; height:56px; overflow:hidden; border-radius:0.75rem; background:#f0f9f5; border:1px solid #dde9e3; flex:0 0 auto;">
                                                    @if($content->image_url)
                                                        <img src="{{ $content->image_url }}" alt="{{ $content->title }}" style="width:100%; height:100%; object-fit:cover;">
                                                    @else
                                                        <div class="d-flex align-items-center justify-content-center h-100 text-primary">
                                                            <i class="fas fa-book-medical"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $content->title }}</div>
                                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($content->summary ?: strip_tags($content->body), 90) }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $content->category && isset($categories[$content->category]) ? $categories[$content->category] : 'General' }}</td>
                                        <td>
                                            <span class="badge {{ $content->is_published ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $content->is_published ? 'Published' : 'Draft' }}
                                            </span>
                                        </td>
                                        <td class="small text-muted">
                                            {{ optional($content->published_at)->format('M d, Y') ?: 'Not published' }}
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <a href="{{ route('receptionist.health-education.edit', $content) }}" class="btn btn-sm btn-outline-primary">
                                                    Edit
                                                </a>
                                                <form method="POST" action="{{ route('receptionist.health-education.destroy', $content) }}" onsubmit="return confirm('Delete this content?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            No health education content yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $contents->links() }}
                    </div>
                </div>
            </div>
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
                height: 320,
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
                    preview.innerHTML = '<span class="small text-muted">Image preview appears here before upload</span>';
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
