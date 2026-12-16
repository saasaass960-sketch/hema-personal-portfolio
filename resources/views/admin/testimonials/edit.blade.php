
@extends('layouts.admin')

@section('title', 'Edit Testimonial')

@push('styles')
<style>
    .form-page { max-width: 900px; margin: auto; }
    .page-header { margin-bottom: 25px; }
    .page-header h1 { font-size: 26px; color: #111827; margin-bottom: 6px; }
    .page-header p { color: #64748b; margin: 0; }
    .form-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
    }
    .form-card h3 {
        font-size: 18px;
        color: #1e293b;
        padding-bottom: 12px;
        border-bottom: 1px solid #e5e7eb;
        margin: 0 0 20px;
    }
    .form-group { margin-bottom: 20px; }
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
        font-size: 14px;
        box-sizing: border-box;
    }
    textarea.form-control { min-height: 120px; resize: vertical; }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .error-text {
        display: block;
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
    }
    .person-preview {
        width: 85px;
        height: 85px;
        object-fit: cover;
        border-radius: 50%;
        display: block;
        margin-top: 12px;
    }
    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #334155;
    }
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
    }
    .save-btn, .cancel-btn {
        padding: 11px 20px;
        border-radius: 7px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }
    .save-btn { background: #2563eb; color: white; }
    .cancel-btn { background: #e2e8f0; color: #334155; }

    @media(max-width: 650px) {
        .form-row { grid-template-columns: 1fr; gap: 0; }
        .form-card { padding: 18px; }
    }
</style>
@endpush

@section('content')
<div class="form-page">

    <div class="page-header">
        <h1>Edit Testimonial</h1>
        <p>Update the testimonial information.</p>
    </div>

    <div class="form-card">
        <h3>Testimonial Information</h3>

        <form
            action="{{ route('admin.testimonials.update', $testimonial) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label>Person Name</label>
                    <input type="text" name="person_name" class="form-control"
                           value="{{ old('person_name', $testimonial->person_name) }}" required>
                    @error('person_name') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Position</label>
                    <input type="text" name="person_position" class="form-control"
                           value="{{ old('person_position', $testimonial->person_position) }}">
                    @error('person_position') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Company Name</label>
                <input type="text" name="company_name" class="form-control"
                       value="{{ old('company_name', $testimonial->company_name) }}">
                @error('company_name') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Content (English)</label>
                    <textarea name="content_en" class="form-control"
                              required>{{ old('content_en', $testimonial->content_en) }}</textarea>
                    @error('content_en') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Content (Arabic)</label>
                    <textarea name="content_ar" class="form-control"
                              dir="rtl">{{ old('content_ar', $testimonial->content_ar) }}</textarea>
                    @error('content_ar') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Person Image</label>
                    <input type="file" name="person_image" class="form-control"
                           accept="image/jpeg,image/png,image/webp">

                    @if($testimonial->person_image)
                        <img
                            src="{{ asset('storage/' . $testimonial->person_image) }}"
                            class="person-preview"
                            alt="{{ $testimonial->person_name }}"
                        >
                    @endif

                    @error('person_image') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Rating</label>
                    <select name="rating" class="form-control">
                        <option value="">No rating</option>
                        @for($i = 1; $i <= 5; $i++)
                            <option
                                value="{{ $i }}"
                                {{ old('rating', $testimonial->rating) == $i ? 'selected' : '' }}
                            >
                                {{ $i }} / 5
                            </option>
                        @endfor
                    </select>
                    @error('rating') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" name="is_visible" value="1"
                       {{ old('is_visible', $testimonial->is_visible) ? 'checked' : '' }}>
                <label>Show this testimonial on the website</label>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.testimonials.index') }}" class="cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="save-btn">
                    Update Testimonial
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
