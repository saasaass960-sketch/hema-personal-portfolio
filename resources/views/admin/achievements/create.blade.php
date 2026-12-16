
@extends('layouts.admin')

@section('title', 'Add Achievement')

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
    textarea.form-control { min-height: 110px; resize: vertical; }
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
        <h1>Add Achievement</h1>
        <p>Add a certificate or achievement to your portfolio.</p>
    </div>

    <div class="form-card">
        <h3>Achievement Information</h3>

        <form
            action="{{ route('admin.achievements.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label>Title (English)</label>
                    <input type="text" name="title_en" class="form-control"
                           value="{{ old('title_en') }}" required>
                    @error('title_en') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Title (Arabic)</label>
                    <input type="text" name="title_ar" class="form-control"
                           dir="rtl" value="{{ old('title_ar') }}" required>
                    @error('title_ar') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Organization (English)</label>
                    <input type="text" name="organization_en" class="form-control"
                           value="{{ old('organization_en') }}">
                    @error('organization_en') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Organization (Arabic)</label>
                    <input type="text" name="organization_ar" class="form-control"
                           dir="rtl" value="{{ old('organization_ar') }}">
                    @error('organization_ar') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Description (English)</label>
                    <textarea name="description_en" class="form-control">{{ old('description_en') }}</textarea>
                    @error('description_en') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Description (Arabic)</label>
                    <textarea name="description_ar" class="form-control"
                              dir="rtl">{{ old('description_ar') }}</textarea>
                    @error('description_ar') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Certificate Image</label>
                <input type="file" name="certificate_image" class="form-control"
                       accept="image/jpeg,image/png,image/webp">
                @error('certificate_image') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Certificate URL</label>
                <input type="url" name="certificate_url" class="form-control"
                       value="{{ old('certificate_url') }}"
                       placeholder="https://example.com/certificate">
                @error('certificate_url') <span class="error-text">{{ $message }}</span> @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Issue Date</label>
                    <input type="date" name="issue_date" class="form-control"
                           value="{{ old('issue_date') }}">
                    @error('issue_date') <span class="error-text">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Display Order</label>
                    <input type="number" name="sort_order" class="form-control"
                           min="0" value="{{ old('sort_order', 0) }}">
                    @error('sort_order') <span class="error-text">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" name="is_visible" value="1"
                       {{ old('is_visible', true) ? 'checked' : '' }}>
                <label>Show this achievement on the website</label>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.achievements.index') }}" class="cancel-btn">
                    Cancel
                </a>
                <button type="submit" class="save-btn">Save Achievement</button>
            </div>
        </form>
    </div>

</div>
@endsection
