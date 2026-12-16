
@extends('layouts.admin')

@section('content')

@push('styles')
<style>
    .messages-page {
        width: 100%;
    }

    .messages-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .messages-header h1 {
        font-size: 27px;
        font-weight: 700;
        color: #111827;
        margin: 0 0 6px;
    }

    .messages-header p {
        color: #64748b;
        margin: 0;
        font-size: 14px;
    }

    .messages-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .message-stat {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 20px;
    }

    .message-stat span {
        display: block;
        color: #64748b;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .message-stat strong {
        display: block;
        font-size: 26px;
        color: #111827;
    }

    .messages-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        overflow: hidden;
    }

    .messages-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #e5e7eb;
    }

    .messages-card-header h2 {
        font-size: 17px;
        margin: 0;
        color: #111827;
    }

    .messages-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .messages-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .messages-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        padding: 15px 18px;
        white-space: nowrap;
    }

    .messages-table td {
        padding: 16px 18px;
        border-top: 1px solid #f1f5f9;
        color: #334155;
        font-size: 13px;
    }

    .messages-table tr:hover td {
        background: #f8fafc;
    }

    .message-sender {
        font-weight: 600;
        color: #111827;
    }

    .message-email {
        color: #64748b;
        font-size: 12px;
        margin-top: 4px;
    }

    .message-subject {
        max-width: 180px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .message-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .message-read {
        color: #15803d;
        background: #dcfce7;
    }

    .message-unread {
        color: #b45309;
        background: #fef3c7;
    }

    .message-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .message-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .message-btn-view {
        color: #fff;
        background: #2563eb;
    }

    .message-btn-view:hover {
        background: #1d4ed8;
    }

    .message-btn-delete {
        color: #dc2626;
        background: #fee2e2;
    }

    .message-btn-delete:hover {
        background: #fecaca;
    }

    .messages-empty {
        text-align: center;
        padding: 55px 20px !important;
        color: #94a3b8 !important;
    }

    .messages-pagination {
        padding: 20px;
        border-top: 1px solid #e5e7eb;
    }

    @media(max-width: 600px) {
        .messages-header h1 {
            font-size: 23px;
        }

        .message-stat {
            padding: 15px;
        }
    }
</style>
@endpush

<div class="messages-page">

    <div class="messages-header">
        <div>
            <h1>Messages</h1>
            <p>Manage messages received from your portfolio.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="messages-summary">
        <div class="message-stat">
            <span>Total Messages</span>
            <strong>{{ $messages->total() }}</strong>
        </div>

        <div class="message-stat">
            <span>Unread Messages</span>
            <strong>
                {{ \App\Models\Message::where('is_read', false)->count() }}
            </strong>
        </div>
    </div>

    <div class="messages-card">

        <div class="messages-card-header">
            <h2>Inbox</h2>
        </div>

        <div class="messages-table-wrapper">
            <table class="messages-table">
                <thead>
                    <tr>
                        <th>Sender</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($messages as $message)
                        <tr>
                            <td>
                                <div class="message-sender">
                                    {{ $message->name }}
                                </div>
                                <div class="message-email">
                                    {{ $message->email }}
                                </div>
                            </td>

                            <td>
                                <div class="message-subject">
                                    {{ $message->subject }}
                                </div>
                            </td>

                            <td>
                                @if($message->is_read)
                                    <span class="message-status message-read">
                                        Read
                                    </span>
                                @else
                                    <span class="message-status message-unread">
                                        Unread
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $message->created_at->format('M d, Y') }}
                            </td>

                            <td>
                                <div class="message-actions">

                                    <a href="{{ route('admin.messages.show', $message) }}"
                                       class="message-btn message-btn-view">
                                        View
                                    </a>

                                    <form action="{{ route('admin.messages.destroy', $message) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this message?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="message-btn message-btn-delete">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="messages-empty">
                                No messages received yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="messages-pagination">
            {{ $messages->links() }}
        </div>

    </div>

</div>

@endsection
