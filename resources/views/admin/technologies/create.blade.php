
@extends('layouts.admin')

@section('title', 'Add Technology')

@push('styles')
<style>
    .technology-form-page {
        max-width: 800px;
        margin: auto;
    }

    .page-header {
        margin-bottom: 25px;
    }

    .page-header h1 {
        font-size: 26px;
        color: #111827;
        margin-bottom: 6px;
    }

    .page-header p {
        color: #64748b;
        margin: 0;
    }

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

    .form-group {
        margin-bottom: 20px;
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
        font-size: 14px;
        box-sizing: border-box;
        outline: none;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }

    .help-text {
        color: #64748b;
        font-size: 13px;
        margin-top: 6px;
    }

    .error-text {
        display: block;
        color: #dc2626;
        font-size: 13px;
        margin-top: 5px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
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

    .save-btn:hover {
        background: #1d4ed8;
    }

    .cancel-btn {
        background: #e2e8f0;
        color: #334155;
    }

    @media(max-width: 600px) {
        .form-card {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')
<div class="technology-form-page">

    <div class="page-header">
        <h1>Add Technology</h1>
        <p>Add a new technology to use in your projects.</p>
    </div>

    <div class="form-card">

        <h3>Technology Information</h3>

        <form
            action="{{ route('admin.technologies.store') }}"
            method="POST"
        >
            @csrf

            <div class="form-group">
                <label>Technology Name (English)</label>

                <input
                    type="text"
                    name="name_en"
                    class="form-control"
                    value="{{ old('name_en') }}"
                    placeholder="Example: Laravel"
                    required
                >

                @error('name_en')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Technology Name (Arabic)</label>

                <input
                    type="text"
                    name="name_ar"
                    class="form-control"
                    dir="rtl"
                    value="{{ old('name_ar') }}"
                    placeholder="مثال: لارافيل"
                >

                @error('name_ar')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Icon</label>

                <input
                    type="text"
                    name="icon"
                    class="form-control"
                    value="{{ old('icon') }}"
                    placeholder="Example: laravel"
                >

                <p class="help-text">
                    Enter an icon name or CSS class. You can leave it empty.
                </p>

                @error('icon')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">

                <a
                    href="{{ route('admin.technologies.index') }}"
                    class="cancel-btn"
                >
                    Cancel
                </a>

                <button type="submit" class="save-btn">
                    Save Technology
                </button>

            </div>

        </form>

    </div>
</div>
@endsection
