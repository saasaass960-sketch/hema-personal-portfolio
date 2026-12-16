
@extends('layouts.admin')

@section('content')

<style>
    .settings-page {
        max-width: 1100px;
        margin: 0 auto;
        color: #1e293b;
    }

    .settings-heading {
        margin-bottom: 28px;
    }

    .settings-heading h2 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .settings-heading p {
        color: #64748b;
        margin: 0;
    }

    .settings-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
    }

    .settings-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .settings-card-header h5 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #0f172a;
    }

    .settings-card-body {
        padding: 24px;
    }

    .settings-field {
        margin-bottom: 22px;
    }

    .settings-field:last-child {
        margin-bottom: 0;
    }

    .settings-field label {
        display: block;
        font-weight: 600;
        font-size: 14px;
        color: #334155;
        margin-bottom: 9px;
    }

    .settings-field input {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 12px 14px;
        font-size: 14px;
        transition: .2s;
    }

    .settings-field input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        outline: none;
    }

    .settings-help {
        display: block;
        margin: 7px 0;
        color: #64748b;
        font-size: 12px;
    }

    .settings-save-area {
        display: flex;
        justify-content: flex-end;
        margin: 28px 0;
    }

    .settings-save-btn {
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 12px 25px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .settings-save-btn:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .settings-alert {
        padding: 14px 18px;
        border-radius: 9px;
        margin-bottom: 22px;
    }

    .settings-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .settings-danger {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    @media (max-width: 768px) {
        .settings-card-body {
            padding: 17px;
        }

        .settings-card-header {
            padding: 17px;
        }

        .settings-heading h2 {
            font-size: 22px;
        }

        .settings-save-btn {
            width: 100%;
        }
    }
</style>

<div class="settings-page">

    <div class="settings-heading">
        <h2>Website Settings</h2>
        <p>Manage your social media links and website accounts.</p>
    </div>

    @if (session('success'))
        <div class="settings-alert settings-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="settings-alert settings-danger">
            <strong>Please fix the following errors:</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="settings-card">

            <div class="settings-card-header">
                <h5>Social Media Accounts</h5>
            </div>

            <div class="settings-card-body">

                <div class="row">

                    <div class="col-md-6">
                        <div class="settings-field">
                            <label>GitHub URL</label>

                            <input type="url"
                                   name="github_url"
                                   placeholder="https://github.com/username"
                                   value="{{ old('github_url', $settings?->github_url) }}">

                            <small class="settings-help">
                                Your GitHub profile link.
                            </small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="settings-field">
                            <label>LinkedIn URL</label>

                            <input type="url"
                                   name="linkedin_url"
                                   placeholder="https://linkedin.com/in/username"
                                   value="{{ old('linkedin_url', $settings?->linkedin_url) }}">

                            <small class="settings-help">
                                Your LinkedIn profile link.
                            </small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="settings-field">
                            <label>Facebook URL</label>

                            <input type="url"
                                   name="facebook_url"
                                   placeholder="https://facebook.com/username"
                                   value="{{ old('facebook_url', $settings?->facebook_url) }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="settings-field">
                            <label>Instagram URL</label>

                            <input type="url"
                                   name="instagram_url"
                                   placeholder="https://instagram.com/username"
                                   value="{{ old('instagram_url', $settings?->instagram_url) }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="settings-field">
                            <label>YouTube URL</label>

                            <input type="url"
                                   name="youtube_url"
                                   placeholder="https://youtube.com/@username"
                                   value="{{ old('youtube_url', $settings?->youtube_url) }}">
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <div class="settings-save-area">
            <button type="submit" class="settings-save-btn">
                Save Settings
            </button>
        </div>

    </form>

</div>

@endsection
