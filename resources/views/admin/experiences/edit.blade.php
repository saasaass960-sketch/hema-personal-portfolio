
@extends('layouts.admin')

@section('title', 'Edit Experience')
@section('page-title', 'Edit Experience')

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
        max-width: 950px;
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

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .error-text {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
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

    .cancel-button:hover {
        background: #e2e8f0;
    }

    .required {
        color: #dc2626;
    }

    .current-logo {
        display: block;
        width: 90px;
        height: 90px;
        object-fit: contain;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 5px;
        margin-bottom: 12px;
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
    <h1>Edit Experience</h1>
    <p>Update your professional experience information.</p>
</div>

<div class="form-card">

    <form
        action="{{ route('admin.experiences.update', $experience) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        {{-- Company Information --}}
        <div class="form-section">

            <h3>Company Information</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Company Name (English) <span class="required">*</span></label>

                    <input
                        type="text"
                        name="company_en"
                        class="form-control"
                        value="{{ old('company_en', $experience->company_en) }}"
                        required
                    >

                    @error('company_en')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Company Name (Arabic) <span class="required">*</span></label>

                    <input
                        type="text"
                        name="company_ar"
                        class="form-control"
                        value="{{ old('company_ar', $experience->company_ar) }}"
                        dir="rtl"
                        required
                    >

                    @error('company_ar')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-group">
                <label>Company Logo</label>

                @if($experience->company_logo)
                    <img
                        src="{{ asset('storage/' . $experience->company_logo) }}"
                        alt="Company Logo"
                        class="current-logo"
                    >
                @endif

                <input
                    type="file"
                    name="company_logo"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small style="color:#64748b; display:block; margin-top:7px;">
                    Leave empty to keep the current logo. Maximum size: 2MB.
                </small>

                @error('company_logo')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

        </div>

        {{-- Position Information --}}
        <div class="form-section">

            <h3>Position Information</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Job Position (English) <span class="required">*</span></label>

                    <input
                        type="text"
                        name="position_en"
                        class="form-control"
                        value="{{ old('position_en', $experience->position_en) }}"
                        required
                    >

                    @error('position_en')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Job Position (Arabic) <span class="required">*</span></label>

                    <input
                        type="text"
                        name="position_ar"
                        class="form-control"
                        value="{{ old('position_ar', $experience->position_ar) }}"
                        dir="rtl"
                        required
                    >

                    @error('position_ar')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="form-group">
                <label>Employment Type</label>

                <select name="employment_type" class="form-control">

                    <option value="">Select Employment Type</option>

                    <option value="full_time" {{ old('employment_type', $experience->employment_type) == 'full_time' ? 'selected' : '' }}>
                        Full Time
                    </option>

                    <option value="part_time" {{ old('employment_type', $experience->employment_type) == 'part_time' ? 'selected' : '' }}>
                        Part Time
                    </option>

                    <option value="internship" {{ old('employment_type', $experience->employment_type) == 'internship' ? 'selected' : '' }}>
                        Internship
                    </option>

                    <option value="freelance" {{ old('employment_type', $experience->employment_type) == 'freelance' ? 'selected' : '' }}>
                        Freelance
                    </option>

                    <option value="contract" {{ old('employment_type', $experience->employment_type) == 'contract' ? 'selected' : '' }}>
                        Contract
                    </option>

                </select>

                @error('employment_type')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

        </div>

        {{-- Description --}}
        <div class="form-section">

            <h3>Experience Description</h3>

            <div class="form-group">
                <label>Description (English)</label>

                <textarea
                    name="description_en"
                    class="form-control"
                >{{ old('description_en', $experience->description_en) }}</textarea>

                @error('description_en')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Description (Arabic)</label>

                <textarea
                    name="description_ar"
                    class="form-control"
                    dir="rtl"
                >{{ old('description_ar', $experience->description_ar) }}</textarea>

                @error('description_ar')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

        </div>

        {{-- Employment Period --}}
        <div class="form-section">

            <h3>Employment Period</h3>

            <div class="form-grid">

                <div class="form-group">
                    <label>Start Date <span class="required">*</span></label>

                    <input
                        type="date"
                        name="start_date"
                        class="form-control"
                        value="{{ old('start_date', $experience->start_date?->format('Y-m-d')) }}"
                        required
                    >

                    @error('start_date')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" id="end-date-group">
                    <label>End Date</label>

                    <input
                        type="date"
                        name="end_date"
                        id="end_date"
                        class="form-control"
                        value="{{ old('end_date', $experience->end_date?->format('Y-m-d')) }}"
                    >

                    @error('end_date')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="checkbox-group">
                <input
                    type="checkbox"
                    name="is_current"
                    id="is_current"
                    value="1"
                    {{ old('is_current', $experience->is_current) ? 'checked' : '' }}
                >

                <label for="is_current">
                    I currently work here
                </label>
            </div>

        </div>

        {{-- Actions --}}
        <div class="form-actions">

            <button type="submit" class="submit-button">
                Update Experience
            </button>

            <a
                href="{{ route('admin.experiences.index') }}"
                class="cancel-button"
            >
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
    const currentCheckbox = document.getElementById('is_current');
    const endDateGroup = document.getElementById('end-date-group');
    const endDateInput = document.getElementById('end_date');

    function toggleEndDate() {
        if (currentCheckbox.checked) {
            endDateGroup.style.display = 'none';
            endDateInput.value = '';
        } else {
            endDateGroup.style.display = 'block';
        }
    }

    currentCheckbox.addEventListener('change', toggleEndDate);

    toggleEndDate();
</script>
@endpush
