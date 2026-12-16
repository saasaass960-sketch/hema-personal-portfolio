
@extends('layouts.admin')

@section('content')

<style>
    .education-form-page {
        max-width: 1000px;
        margin: 0 auto;
        color: #1e293b;
    }

    .education-form-heading {
        margin-bottom: 25px;
    }

    .education-form-heading h2 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .education-form-heading p {
        color: #64748b;
        margin: 0;
    }

    .education-form-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
        margin-bottom: 25px;
    }

    .education-form-card-header {
        padding: 20px 24px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .education-form-card-header h5 {
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .education-form-card-body {
        padding: 24px;
    }

    .education-form-field {
        margin-bottom: 22px;
    }

    .education-form-field label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        color: #334155;
        margin-bottom: 9px;
    }

    .education-form-field input,
    .education-form-field textarea {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        font-size: 14px;
        transition: .2s;
    }

    .education-form-field input:focus,
    .education-form-field textarea:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        outline: none;
    }

    .education-form-field textarea {
        min-height: 110px;
        resize: vertical;
    }

    .education-form-field .invalid-feedback {
        display: block;
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .education-form-check {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 15px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #f8fafc;
    }

    .education-form-check input {
        width: 17px;
        height: 17px;
        accent-color: #2563eb;
    }

    .education-form-check label {
        margin: 0;
        font-weight: 600;
        font-size: 14px;
    }

    .education-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin: 25px 0;
    }

    .education-form-btn {
        padding: 11px 22px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .education-form-save {
        background: #2563eb;
        color: #fff;
    }

    .education-form-save:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .education-form-cancel {
        background: #e2e8f0;
        color: #334155;
    }

    @media (max-width: 768px) {
        .education-form-card-body {
            padding: 17px;
        }

        .education-form-card-header {
            padding: 17px;
        }

        .education-form-actions {
            flex-direction: column;
        }

        .education-form-btn {
            text-align: center;
        }
    }
</style>

<div class="education-form-page">

    <div class="education-form-heading">
        <h2>Add Education</h2>
        <p>Add a new educational qualification to your portfolio.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.educations.store') }}" method="POST">

        @csrf

        {{-- Institution --}}
        <div class="education-form-card">

            <div class="education-form-card-header">
                <h5>Institution Information</h5>
            </div>

            <div class="education-form-card-body">

                <div class="row">

                    <div class="col-md-6">
                        <div class="education-form-field">
                            <label>Institution Name (English)</label>

                            <input type="text"
                                   name="institution_en"
                                   value="{{ old('institution_en') }}"
                                   placeholder="Mansoura University"
                                   required>

                            @error('institution_en')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="education-form-field">
                            <label>Institution Name (Arabic)</label>

                            <input type="text"
                                   name="institution_ar"
                                   dir="rtl"
                                   value="{{ old('institution_ar') }}"
                                   placeholder="جامعة المنصورة"
                                   required>

                            @error('institution_ar')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- Degree --}}
        <div class="education-form-card">

            <div class="education-form-card-header">
                <h5>Degree Information</h5>
            </div>

            <div class="education-form-card-body">

                <div class="row">

                    <div class="col-md-6">
                        <div class="education-form-field">
                            <label>Degree (English)</label>

                            <input type="text"
                                   name="degree_en"
                                   value="{{ old('degree_en') }}"
                                   placeholder="Bachelor's Degree"
                                   required>

                            @error('degree_en')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="education-form-field">
                            <label>Degree (Arabic)</label>

                            <input type="text"
                                   name="degree_ar"
                                   dir="rtl"
                                   value="{{ old('degree_ar') }}"
                                   placeholder="درجة البكالوريوس"
                                   required>

                            @error('degree_ar')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="education-form-field">
                            <label>Field of Study (English)</label>

                            <input type="text"
                                   name="field_en"
                                   value="{{ old('field_en') }}"
                                   placeholder="Information Systems"
                                   required>

                            @error('field_en')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="education-form-field">
                            <label>Field of Study (Arabic)</label>

                            <input type="text"
                                   name="field_ar"
                                   dir="rtl"
                                   value="{{ old('field_ar') }}"
                                   placeholder="نظم المعلومات"
                                   required>

                            @error('field_ar')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="education-form-field">
                            <label>Description (English)</label>

                            <textarea name="description_en"
                                      placeholder="Write a short description...">{{ old('description_en') }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="education-form-field">
                            <label>Description (Arabic)</label>

                            <textarea name="description_ar"
                                      dir="rtl"
                                      placeholder="اكتب وصفًا مختصرًا...">{{ old('description_ar') }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="education-form-field">
                            <label>Grade / GPA</label>

                            <input type="text"
                                   name="grade"
                                   value="{{ old('grade') }}"
                                   placeholder="Excellent / 3.5 GPA">
                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- Study Period --}}
        <div class="education-form-card">

            <div class="education-form-card-header">
                <h5>Study Period</h5>
            </div>

            <div class="education-form-card-body">

                <div class="row">

                    <div class="col-md-6">
                        <div class="education-form-field">
                            <label>Start Date</label>

                            <input type="date"
                                   name="start_date"
                                   value="{{ old('start_date') }}"
                                   required>

                            @error('start_date')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6" id="end-date-field">
                        <div class="education-form-field">
                            <label>End Date</label>

                            <input type="date"
                                   name="end_date"
                                   id="end_date"
                                   value="{{ old('end_date') }}">

                            @error('end_date')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="education-form-check">
                    <input type="checkbox"
                           name="is_current"
                           value="1"
                           id="is_current"
                           {{ old('is_current') ? 'checked' : '' }}>

                    <label for="is_current">
                        I am currently studying here
                    </label>
                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="education-form-actions">

            <a href="{{ route('admin.educations.index') }}"
               class="education-form-btn education-form-cancel">
                Cancel
            </a>

            <button type="submit"
                    class="education-form-btn education-form-save">
                Save Education
            </button>

        </div>

    </form>

</div>

<script>
    const currentCheckbox = document.getElementById('is_current');
    const endDateField = document.getElementById('end-date-field');
    const endDateInput = document.getElementById('end_date');

    function toggleEndDate() {
        if (currentCheckbox.checked) {
            endDateField.style.display = 'none';
            endDateInput.value = '';
        } else {
            endDateField.style.display = 'block';
        }
    }

    currentCheckbox.addEventListener('change', toggleEndDate);

    toggleEndDate();
</script>

@endsection
