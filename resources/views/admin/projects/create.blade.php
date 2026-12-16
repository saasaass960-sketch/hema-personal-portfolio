
@extends('layouts.admin')

@section('title', 'Add Project')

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

    .form-group.full {
        grid-column: 1 / -1;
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

    .save-btn:hover {
        background: #1d4ed8;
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
        <h1>Add New Project</h1>
        <p>Enter the project information below.</p>
    </div>

    <form
        action="{{ route('admin.projects.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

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
                        value="{{ old('title_en') }}"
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
                        value="{{ old('title_ar') }}"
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
                    >{{ old('short_description_en') }}</textarea>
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
                    >{{ old('short_description_ar') }}</textarea>
                    @error('short_description_ar')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Full Description (English)</label>
                    <textarea
                        name="description_en"
                        class="form-control"
                    >{{ old('description_en') }}</textarea>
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
                    >{{ old('description_ar') }}</textarea>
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
                        <option value="Web Application" @selected(old('project_type') === 'Web Application')>Web Application</option>
                        <option value="Website" @selected(old('project_type') === 'Website')>Website</option>
                        <option value="Desktop Application" @selected(old('project_type') === 'Desktop Application')>Desktop Application</option>
                        <option value="Mobile Application" @selected(old('project_type') === 'Mobile Application')>Mobile Application</option>
                        <option value="Other" @selected(old('project_type') === 'Other')>Other</option>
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
                        value="{{ old('sort_order', 0) }}"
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
                        value="{{ old('github_url') }}"
                        placeholder="https://github.com/..."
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
                        value="{{ old('live_demo_url') }}"
                        placeholder="https://..."
                    >
                    @error('live_demo_url')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Images --}}
        <div class="form-card">
            <h3>Project Images</h3>

            <div class="form-group">
                <label>Featured Image (Main Image)</label>
                <input
                    type="file"
                    name="featured_image"
                    class="form-control"
                    accept="image/*"
                    required
                >
                @error('featured_image')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Gallery Images (Optional)</label>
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
                                @checked(in_array($technology->id, old('technologies', [])))
                            >

                            <label for="technology_{{ $technology->id }}">
                                {{ $technology->name_en }}
                            </label>
                        </div>
                    @endforeach
                </div>

            @else
                <p>No technologies found. Add technologies before creating a project.</p>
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
                        @checked(old('is_featured'))
                    >
                    Featured Project
                </label>

                <label>
                    <input
                        type="checkbox"
                        name="is_visible"
                        value="1"
                        @checked(old('is_visible', true))
                    >
                    Visible on Website
                </label>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.projects.index') }}" class="cancel-btn">
                Cancel
            </a>

            <button type="submit" class="save-btn">
                Save Project
            </button>
        </div>

    </form>
</div>
@endsection
