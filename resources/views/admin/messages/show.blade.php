
@extends('layouts.admin')

@section('content')

@push('styles')
<style>
    .message-details-page {
        max-width: 950px;
        margin: auto;
    }

    .message-details-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
        flex-wrap: wrap;
    }

    .message-details-header h1 {
        font-size: 26px;
        color: #111827;
        margin: 0 0 6px;
    }

    .message-details-header p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .message-details-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 15px;
        overflow: hidden;
    }

    .message-details-top {
        padding: 22px 25px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .message-details-top h2 {
        font-size: 18px;
        color: #111827;
        margin: 0;
    }

    .message-details-body {
        padding: 28px 25px;
    }

    .message-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px;
        margin-bottom: 28px;
    }

    .message-info label {
        display: block;
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .message-info p {
        color: #334155;
        font-size: 14px;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .message-info a {
        color: #2563eb;
        text-decoration: none;
    }

    .message-content-box {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 22px;
        color: #334155;
        font-size: 14px;
        line-height: 1.9;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        min-height: 150px;
    }

    .message-details-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 20px 25px;
        border-top: 1px solid #e5e7eb;
        flex-wrap: wrap;
    }

    .message-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .message-detail-primary {
        background: #2563eb;
        color: #fff;
    }

    .message-detail-secondary {
        background: #f1f5f9;
        color: #334155;
    }

    @media(max-width: 600px) {
        .message-info-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .message-details-body {
            padding: 20px;
        }
    }
</style>
@endpush

<div class="message-details-page">

    <div class="message-details-header">
        <div>
            <h1>Message Details</h1>
            <p>View the complete message and sender information.</p>
        </div>

        <a href="{{ route('admin.messages.index') }}"
           class="message-detail-btn message-detail-secondary">
            Back to Inbox
        </a>
    </div>

    <div class="message-details-card">

        <div class="message-details-top">
            <h2>{{ $message->subject }}</h2>

            <span class="message-status message-read">
                Read
            </span>
        </div>

        <div class="message-details-body">

            <div class="message-info-grid">

                <div class="message-info">
                    <label>Sender Name</label>
                    <p>{{ $message->name }}</p>
                </div>

                <div class="message-info">
                    <label>Email Address</label>
                    <p>
                        <a href="mailto:{{ $message->email }}">
                            {{ $message->email }}
                        </a>
                    </p>
                </div>

                <div class="message-info">
                    <label>Received Date</label>
                    <p>{{ $message->created_at->format('M d, Y - h:i A') }}</p>
                </div>

                <div class="message-info">
                    <label>Read Status</label>
                    <p>Read</p>
                </div>

            </div>

            <div class="message-info">
                <label>Message Content</label>

                <div class="message-content-box">{{ $message->message }}</div>
            </div>

        </div>

        <div class="message-details-footer">

            <a href="mailto:{{ $message->email }}?subject={{ urlencode('Re: ' . $message->subject) }}"
               class="message-detail-btn message-detail-primary">
                Reply by Email
            </a>

            <a href="{{ route('admin.messages.index') }}"
               class="message-detail-btn message-detail-secondary">
                Back to Inbox
            </a>

        </div>

    </div>

</div>

@endsection
