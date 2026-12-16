
@extends('layouts.admin')

@section('title', 'Services')

@push('styles')
<style>
    .services-page {
        max-width: 1200px;
        margin: auto;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .page-header h1 {
        color: #111827;
        font-size: 26px;
        margin: 0 0 6px;
    }

    .page-header p {
        color: #64748b;
        margin: 0;
    }

    .add-btn {
        background: #2563eb;
        color: white;
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-weight: 600;
    }

    .table-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,.04);
        overflow-x: auto;
    }

    .services-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .services-table th,
    .services-table td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
    }

    .services-table th {
        color: #64748b;
        font-size: 13px;
        background: #f8fafc;
    }

    .services-table td {
        color: #334155;
        font-size: 14px;
    }

    .status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .visible {
        color: #15803d;
        background: #dcfce7;
    }

    .hidden {
        color: #b91c1c;
        background: #fee2e2;
    }

    .action-btn {
        padding: 7px 11px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        border: none;
        cursor: pointer;
    }

    .edit-btn {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .delete-btn {
        background: #fee2e2;
        color: #b91c1c;
    }

    .delete-form {
        display: inline;
    }

    .empty-state {
        text-align: center;
        color: #64748b;
        padding: 30px;
    }

    .success-message {
        padding: 12px 15px;
        background: #dcfce7;
        color: #166534;
        border-radius: 7px;
        margin-bottom: 20px;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }
</style>
@endpush

@section('content')
<div class="services-page">

    <div class="page-header">
        <div>
            <h1>Services</h1>
            <p>Manage the services displayed on your portfolio.</p>
        </div>

        <a href="{{ route('admin.services.create') }}" class="add-btn">
            + Add Service
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-card">
        <table class="services-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Service</th>
                    <th>Icon</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($services as $service)
                    <tr>
                        <td>{{ $service->id }}</td>

                        <td>
                            <strong>{{ $service->title_en }}</strong>
                        </td>

                        <td>{{ $service->icon ?: '—' }}</td>

                        <td>{{ $service->sort_order }}</td>

                        <td>
                            @if($service->is_visible)
                                <span class="status visible">Visible</span>
                            @else
                                <span class="status hidden">Hidden</span>
                            @endif
                        </td>

                        <td>
                            <a
                                href="{{ route('admin.services.edit', $service) }}"
                                class="action-btn edit-btn"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.services.destroy', $service) }}"
                                method="POST"
                                class="delete-form"
                                onsubmit="return confirm('Are you sure you want to delete this service?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="action-btn delete-btn">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            No services found. Add your first service.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-wrapper">
            {{ $services->links() }}
        </div>
    </div>

</div>
@endsection
