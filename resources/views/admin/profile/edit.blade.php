
@extends('layouts.admin')

@section('content')

<style>
    .profile-page {
        max-width: 1100px;
        margin: 0 auto;
        color: #1e293b;
    }

    .profile-heading {
        margin-bottom: 28px;
    }

    .profile-heading h2 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .profile-heading p {
        color: #64748b;
        margin: 0;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
    }

    .profile-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .profile-card-header h5 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #0f172a;
    }

    .profile-card-body {
        padding: 24px;
    }

    .profile-form .form-label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        color: #334155;
        margin-bottom: 9px;
    }

    .profile-form .form-control {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 11px 13px;
        font-size: 14px;
        background: #fff;
        transition: .2s;
    }

    .profile-form .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        outline: none;
    }

    .profile-form textarea.form-control {
        resize: vertical;
        min-height: 110px;
    }

    .profile-field {
        margin-bottom: 22px;
    }

    .profile-help {
        display: block;
        margin-top: 7px;
        font-size: 12px;
        color: #64748b;
    }

    .profile-current-image {
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 14px;
        border: 3px solid #e2e8f0;
        margin-bottom: 15px;
    }

    .profile-file-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .profile-file-link:hover {
        text-decoration: underline;
    }

    .profile-save-area {
        display: flex;
        justify-content: flex-end;
        margin: 28px 0;
    }

    .profile-save-btn {
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 12px 25px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .profile-save-btn:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .profile-alert {
        padding: 14px 18px;
        border-radius: 9px;
        margin-bottom: 22px;
    }

    .profile-alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .profile-alert-danger {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    @media (max-width: 768px) {
        .profile-card-body {
            padding: 17px;
        }

        .profile-card-header {
            padding: 17px;
        }

        .profile-heading h2 {
            font-size: 22px;
        }

        .profile-save-btn {
            width: 100%;
        }
    }
</style>

<div class="profile-page">

    <div class="profile-heading">
        <h2>Profile Management</h2>
        <p>Manage your personal information and portfolio details.</p>
    </div>

    @if (session('success'))
        <div class="profile-alert profile-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="profile-alert profile-alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="profile-form"
          action="{{ route('admin.profile.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- Personal Information --}}
        <div class="profile-card">

            <div class="profile-card-header">
                <h5>Personal Information</h5>
            </div>

            <div class="profile-card-body">
                <div class="row">

                    <div class="col-md-6">
                        <div class="profile-field">
                            <label class="form-label">Full Name (English)</label>
                            <input type="text"
                                   name="name_en"
                                   class="form-control"
                                   value="{{ old('name_en', $profile?->name_en) }}"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="profile-field">
                            <label class="form-label">Full Name (Arabic)</label>
                            <input type="text"
                                   name="name_ar"
                                   class="form-control"
                                   dir="rtl"
                                   value="{{ old('name_ar', $profile?->name_ar) }}"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="profile-field">
                            <label class="form-label">Job Title (English)</label>
                            <input type="text"
                                   name="job_title_en"
                                   class="form-control"
                                   value="{{ old('job_title_en', $profile?->job_title_en) }}"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="profile-field">
                            <label class="form-label">Job Title (Arabic)</label>
                            <input type="text"
                                   name="job_title_ar"
                                   class="form-control"
                                   dir="rtl"
                                   value="{{ old('job_title_ar', $profile?->job_title_ar) }}"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="profile-field">
                            <label class="form-label">Tagline (English)</label>
                            <textarea name="tagline_en"
                                      class="form-control">{{ old('tagline_en', $profile?->tagline_en) }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="profile-field">
                            <label class="form-label">Tagline (Arabic)</label>
                            <textarea name="tagline_ar"
                                      class="form-control"
                                      dir="rtl">{{ old('tagline_ar', $profile?->tagline_ar) }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="profile-field">
                            <label class="form-label">About Me (English)</label>
                            <textarea name="about_en"
                                      class="form-control">{{ old('about_en', $profile?->about_en) }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="profile-field">
                            <label class="form-label">About Me (Arabic)</label>
                            <textarea name="about_ar"
                                      class="form-control"
                                      dir="rtl">{{ old('about_ar', $profile?->about_ar) }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="profile-field">
                            <label class="form-label">Location (English)</label>
                            <input type="text"
                                   name="location_en"
                                   class="form-control"
                                   value="{{ old('location_en', $profile?->location_en) }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="profile-field">
                            <label class="form-label">Location (Arabic)</label>
                            <input type="text"
                                   name="location_ar"
                                   class="form-control"
                                   dir="rtl"
                                   value="{{ old('location_ar', $profile?->location_ar) }}">
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Profile Image --}}
        <div class="profile-card">

            <div class="profile-card-header">
                <h5>Profile Image</h5>
            </div>

            <div class="profile-card-body">

                @if ($profile?->profile_image)
                    <div>
                        <label class="form-label">Current Image</label>
                        <br>
                        <img
                            src="{{ asset('storage/' . $profile->profile_image) }}"
                            alt="Profile Image"
                            class="profile-current-image">
                    </div>
                @endif

                <div class="profile-field">
                    <label class="form-label">Upload New Image</label>

                    <input type="file"
                           name="profile_image"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="profile-help">
                        JPG, JPEG, PNG or WEBP. Maximum size: 2MB.
                    </small>
                </div>

            </div>
        </div>

        {{-- CV Files --}}
        <div class="profile-card">

            <div class="profile-card-header">
                <h5>CV / Resume Files</h5>
            </div>

            <div class="profile-card-body">

                <div class="row">

                    <div class="col-md-6">
                        <div class="profile-field">

                            <label class="form-label">English CV (PDF)</label>

                            @if ($profile?->cv_en)
                                <a href="{{ asset('storage/' . $profile->cv_en) }}"
                                   target="_blank"
                                   class="profile-file-link">
                                    View Current English CV
                                </a>
                            @endif

                            <input type="file"
                                   name="cv_en"
                                   class="form-control"
                                   accept=".pdf">

                            <small class="profile-help">
                                PDF only. Maximum size: 5MB.
                            </small>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="profile-field">

                            <label class="form-label">Arabic CV (PDF)</label>

                            @if ($profile?->cv_ar)
                                <a href="{{ asset('storage/' . $profile->cv_ar) }}"
                                   target="_blank"
                                   class="profile-file-link">
                                    View Current Arabic CV
                                </a>
                            @endif

                            <input type="file"
                                   name="cv_ar"
                                   class="form-control"
                                   accept=".pdf">

                            <small class="profile-help">
                                PDF only. Maximum size: 5MB.
                            </small>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Save Button --}}
        <div class="profile-save-area">
            <button type="submit" class="profile-save-btn">
                Save Profile
            </button>
        </div>

    </form>

</div>

@endsection
