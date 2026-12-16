
@extends('layouts.admin')

@section('title', 'Edit Skill')
@section('page-title', 'Edit Skill')

@push('styles')
<style>
    .form-header {
        margin-bottom: 25px;
    }

    .form-header h1 {
        font-size: 25px;
        margin-bottom: 8px;
    }

    .form-header p {
        color: #64748b;
        font-size: 14px;
    }

    .form-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 28px;
        max-width: 850px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .form-section {
        margin-bottom: 28px;
    }

    .form-section h3 {
        font-size: 16px;
        margin-bottom: 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 14px;
        outline: none;
        font-family: inherit;
        background: white;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .error-text {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .form-hint {
        color: #64748b;
        font-size: 12px;
        margin-top: 7px;
    }

    .checkbox-group {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 12px;
    }

    .checkbox-group label {
        margin: 0;
        font-size: 14px;
        color: #334155;
    }

    .checkbox-group input {
        width: 16px;
        height: 16px;
        accent-color: #2563eb;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        padding-top: 22px;
        border-top: 1px solid #e2e8f0;
    }

    .submit-button,
    .cancel-button {
        padding: 11px 20px;
        border-radius: 7px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .submit-button {
        background: #2563eb;
        color: white;
    }

    .submit-button:hover {
        background: #1d4ed8;
    }

    .cancel-button {
        background: #f1f5f9;
        color: #475569;
    }

    .required {
        color: #dc2626;
    }

    @media (max-width: 650px) {
        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-card {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')

<div class="form-header">
    <h1>Edit Skill</h1>
    <p>Update your skill information and settings.</p>
</div>

<div class="form-card">

    <form
        action="{{ route('admin.skills.update', $skill) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        {{-- Skill Information --}}
        <div class="form-section">

            <h3>Skill Information</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Skill Name (English) <span class="required">*</span></label>

                    <input
                        type="text"
                        name="name_en"
                        class="form-control"
                        value="{{ old('name_en', $skill->name_en) }}"
                        required
                    >

                    @error('name_en')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Skill Name (Arabic) <span class="required">*</span></label>

                    <input
                        type="text"
                        name="name_ar"
                        class="form-control"
                        value="{{ old('name_ar', $skill->name_ar) }}"
                        dir="rtl"
                        required
                    >

                    @error('name_ar')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Category <span class="required">*</span></label>

                    <select name="category" class="form-control" required>

                        <option value="">Select Category</option>

                        <option value="Frontend" {{ old('category', $skill->category) == 'Frontend' ? 'selected' : '' }}>
                            Frontend
                        </option>

                        <option value="Backend" {{ old('category', $skill->category) == 'Backend' ? 'selected' : '' }}>
                            Backend
                        </option>

                        <option value="Database" {{ old('category', $skill->category) == 'Database' ? 'selected' : '' }}>
                            Database
                        </option>

                        <option value="Tools" {{ old('category', $skill->category) == 'Tools' ? 'selected' : '' }}>
                            Tools
                        </option>

                        <option value="Other" {{ old('category', $skill->category) == 'Other' ? 'selected' : '' }}>
                            Other
                        </option>

                    </select>

                    @error('category')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Icon (Optional)</label>

                    <input
                        type="text"
                        name="icon"
                        class="form-control"
                        value="{{ old('icon', $skill->icon) }}"
                        placeholder="Example: laravel"
                    >

                    <div class="form-hint">
                        Enter an icon name or symbol.
                    </div>

                    @error('icon')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>

        </div>

        {{-- Skill Level --}}
        <div class="form-section">

            <h3>Skill Level</h3>

            <div class="form-group">
                <label>
                    Proficiency Level (0 - 100%)
                    <span class="required">*</span>
                </label>

                <input
                    type="number"
                    name="proficiency_level"
                    class="form-control"
                    value="{{ old('proficiency_level', $skill->proficiency_level) }}"
                    min="0"
                    max="100"
                    required
                >

                <div class="form-hint">
                    Enter a percentage representing your proficiency.
                </div>

                @error('proficiency_level')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Display Order</label>

                <input
                    type="number"
                    name="sort_order"
                    class="form-control"
                    value="{{ old('sort_order', $skill->sort_order) }}"
                    min="0"
                >

                @error('sort_order')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

        </div>

        {{-- Visibility --}}
        <div class="form-section">

            <h3>Visibility</h3>

            <div class="checkbox-group">

                <input
                    type="checkbox"
                    name="is_visible"
                    id="is_visible"
                    value="1"
                    {{ old('is_visible', $skill->is_visible) ? 'checked' : '' }}
                >

                <label for="is_visible">
                    Display this skill on the public portfolio
                </label>

            </div>

        </div>

        {{-- Actions --}}
        <div class="form-actions">

            <button type="submit" class="submit-button">
                Update Skill
            </button>

            <a
                href="{{ route('admin.skills.index') }}"
                class="cancel-button"
            >
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
