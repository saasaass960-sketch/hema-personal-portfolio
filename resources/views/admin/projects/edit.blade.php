
@extends('layouts.admin')

@section('title', 'Edit Project')

@push('styles')
<style>
    .project-form-page {
        max-width: 1100px;
        margin: auto;
    }

    .form-header {
        margin-bottom: 25px;
    }

    .form-header h1 {
        font-size: 26px;
        color: #111827;
        margin-bottom: 6px;
    }

    .form-header p {
        color: #64748b;
        margin: 0;
    }

    .form-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
        margin-bottom: 20px;
    }

    .form-card h3 {
        font-size: 18px;
        margin: 0 0 20px;
        color: #1e293b;
        padding-bottom: 12px;
        border-bottom: 1px solid #e5e7eb;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        outline: none;
        font-size: 14px;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }

    textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .error-text {
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }

    .technology-options {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 10px;
    }

    .technology-option {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f8fafc;
        padding: 10px;
        border-radius: 7px;
        border: 1px solid #e2e8f0;
    }

    .technology-option label {
        margin: 0;
        font-weight: 500;
        cursor: pointer;
    }

    .checkbox-group {
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
    }

    .checkbox-group label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        cursor: pointer;
    }

    .current-image {
        margin-bottom: 15px;
    }

    .current-image img {
        width: 200px;
        height: 130px;
        object-fit: cover;
        border-radius: 8px;
        display: block;
        margin-top: 8px;
    }

    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 15px;
    }

    .gallery-item {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px;
    }

    .gallery-item img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 6px;
        margin-bottom: 10px;
    }

    .gallery-item label {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #b91c1c;
        font-size: 13px;
        cursor: pointer;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    .save-btn,
    .cancel-btn {
        padding: 11px 20px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }

    .save-btn {
        background: #2563eb;
        color: white;
    }

    .cancel-btn {
        background: #e2e8f0;
        color: #334155;
    }

    @media(max-width: 700px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-card {
            padding: 17px;
        }
    }
</style>
@endpush

@section('content')
<div class="project-form-page">

    <div class="form-header">
        <h1>Edit Project</h1>
        <p>Update your project information.</p>
    </div>

    <form
        action="{{ route('admin.projects.update', $project) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        {{-- Basic Information --}}
        <div class="form-card">
            <h3>Basic Information</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Project Title (English)</label>
                    <input
                        type="text"
                        name="title_en"
                        class="form-control"
                        value="{{ old('title_en', $project->title_en) }}"
                        required
                    >
                    @error('title_en')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Project Title (Arabic)</label>
                    <input
                        type="text"
                        name="title_ar"
                        class="form-control"
                        dir="rtl"
                        value="{{ old('title_ar', $project->title_ar) }}"
                        required
                    >
                    @error('title_ar')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Short Description (English)</label>
                    <textarea
                        name="short_description_en"
                        class="form-control"
                        required
                    >{{ old('short_description_en', $project->short_description_en) }}</textarea>
                    @error('short_description_en')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Short Description (Arabic)</label>
                    <textarea
                        name="short_description_ar"
                        class="form-control"
                        dir="rtl"
                        required
                    >{{ old('short_description_ar', $project->short_description_ar) }}</textarea>
                    @error('short_description_ar')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Full Description (English)</label>
                    <textarea
                        name="description_en"
                        class="form-control"
                    >{{ old('description_en', $project->description_en) }}</textarea>
                    @error('description_en')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Full Description (Arabic)</label>
                    <textarea
                        name="description_ar"
                        class="form-control"
                        dir="rtl"
                    >{{ old('description_ar', $project->description_ar) }}</textarea>
                    @error('description_ar')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Project Details --}}
        <div class="form-card">
            <h3>Project Details</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Project Type</label>
                    <select name="project_type" class="form-control" required>
                        <option value="">Select Type</option>

                        @foreach([
                            'Web Application',
                            'Website',
                            'Desktop Application',
                            'Mobile Application',
                            'Other'
                        ] as $type)
                            <option
                                value="{{ $type }}"
                                @selected(old('project_type', $project->project_type) === $type)
                            >
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>

                    @error('project_type')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Display Order</label>
                    <input
                        type="number"
                        name="sort_order"
                        class="form-control"
                        min="0"
                        value="{{ old('sort_order', $project->sort_order) }}"
                    >
                    @error('sort_order')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>GitHub URL</label>
                    <input
                        type="url"
                        name="github_url"
                        class="form-control"
                        value="{{ old('github_url', $project->github_url) }}"
                    >
                    @error('github_url')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Live Demo URL</label>
                    <input
                        type="url"
                        name="live_demo_url"
                        class="form-control"
                        value="{{ old('live_demo_url', $project->live_demo_url) }}"
                    >
                    @error('live_demo_url')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Featured Image --}}
        <div class="form-card">
            <h3>Featured Image</h3>

            <div class="current-image">
                <label>Current Image</label>

                @if($project->featured_image)
                    <img
                        src="{{ asset('storage/' . $project->featured_image) }}"
                        alt="{{ $project->title_en }}"
                    >
                @else
                    <p>No image uploaded.</p>
                @endif
            </div>

            <div class="form-group">
                <label>Upload New Image (Optional)</label>

                <input
                    type="file"
                    name="featured_image"
                    class="form-control"
                    accept="image/*"
                >

                @error('featured_image')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Gallery --}}
        <div class="form-card">
            <h3>Project Gallery</h3>

            @if($project->images->count() > 0)

                <div class="gallery-grid">
                    @foreach($project->images as $image)
                        <div class="gallery-item">

                            <img
                                src="{{ asset('storage/' . $image->image_path) }}"
                                alt="Project Image"
                            >

                            <label>
                                <input
                                    type="checkbox"
                                    name="delete_images[]"
                                    value="{{ $image->id }}"
                                >
                                Delete this image
                            </label>

                        </div>
                    @endforeach
                </div>

            @else
                <p>No gallery images yet.</p>
            @endif

            <div class="form-group" style="margin-top:20px;">
                <label>Add More Gallery Images</label>

                <input
                    type="file"
                    name="images[]"
                    class="form-control"
                    accept="image/*"
                    multiple
                >

                @error('images')
                    <span class="error-text">{{ $message }}</span>
                @enderror

                @error('images.*')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>
        </div>

        {{-- Technologies --}}
        <div class="form-card">
            <h3>Technologies Used</h3>

            @if($technologies->count() > 0)

                <div class="technology-options">
                    @foreach($technologies as $technology)
                        <div class="technology-option">

                            <input
                                type="checkbox"
                                name="technologies[]"
                                value="{{ $technology->id }}"
                                id="technology_{{ $technology->id }}"
                                @checked(
                                    in_array(
                                        $technology->id,
                                        old(
                                            'technologies',
                                            $project->technologies->pluck('id')->toArray()
                                        )
                                    )
                                )
                            >

                            <label for="technology_{{ $technology->id }}">
                                {{ $technology->name_en }}
                            </label>

                        </div>
                    @endforeach
                </div>

            @else
                <p>No technologies found.</p>
            @endif

            @error('technologies')
                <span class="error-text">{{ $message }}</span>
            @enderror

            @error('technologies.*')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        {{-- Visibility --}}
        <div class="form-card">
            <h3>Visibility Settings</h3>

            <div class="checkbox-group">

                <label>
                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        @checked(old('is_featured', $project->is_featured))
                    >
                    Featured Project
                </label>

                <label>
                    <input
                        type="checkbox"
                        name="is_visible"
                        value="1"
                        @checked(old('is_visible', $project->is_visible))
                    >
                    Visible on Website
                </label>

            </div>
        </div>

        <div class="form-actions">

            <a
                href="{{ route('admin.projects.index') }}"
                class="cancel-btn"
            >
                Cancel
            </a>

            <button type="submit" class="save-btn">
                Update Project
            </button>

        </div>

    </form>

</div>
@endsection
