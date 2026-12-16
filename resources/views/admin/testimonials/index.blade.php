
@extends('layouts.admin')

@section('title', 'Testimonials')

@push('styles')
<style>
    .testimonials-page { max-width: 1200px; margin: auto; }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .page-header h1 { color: #111827; font-size: 26px; margin: 0 0 6px; }
    .page-header p { color: #64748b; margin: 0; }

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

    .testimonials-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    .testimonials-table th,
    .testimonials-table td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
    }

    .testimonials-table th {
        color: #64748b;
        font-size: 13px;
        background: #f8fafc;
    }

    .testimonials-table td { color: #334155; font-size: 14px; }

    .person-image {
        width: 45px;
        height: 45px;
        object-fit: cover;
        border-radius: 50%;
    }

    .status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .visible { color: #15803d; background: #dcfce7; }
    .hidden { color: #b91c1c; background: #fee2e2; }

    .action-btn {
        padding: 7px 11px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        border: none;
        cursor: pointer;
    }

    .edit-btn { background: #dbeafe; color: #1d4ed8; }
    .delete-btn { background: #fee2e2; color: #b91c1c; }
    .delete-form { display: inline; }

    .success-message {
        padding: 12px 15px;
        background: #dcfce7;
        color: #166534;
        border-radius: 7px;
        margin-bottom: 20px;
    }

    .empty-state { text-align: center; color: #64748b; padding: 30px; }
    .pagination-wrapper { margin-top: 20px; }
</style>
@endpush

@section('content')
<div class="testimonials-page">

    <div class="page-header">
        <div>
            <h1>Testimonials</h1>
            <p>Manage client feedback and reviews.</p>
        </div>

        <a href="{{ route('admin.testimonials.create') }}" class="add-btn">
            + Add Testimonial
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <div class="table-card">
        <table class="testimonials-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Person</th>
                    <th>Company</th>
                    <th>Rating</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($testimonials as $testimonial)
                    <tr>
                        <td>{{ $testimonial->id }}</td>

                        <td>
                            @if($testimonial->person_image)
                                <img
                                    src="{{ asset('storage/' . $testimonial->person_image) }}"
                                    class="person-image"
                                    alt="{{ $testimonial->person_name }}"
                                >
                            @endif

                            {{ $testimonial->person_name }}
                        </td>

                        <td>{{ $testimonial->company_name ?: '—' }}</td>

                        <td>
                            {{ $testimonial->rating ? $testimonial->rating . '/5' : '—' }}
                        </td>

                        <td>
                            @if($testimonial->is_visible)
                                <span class="status visible">Visible</span>
                            @else
                                <span class="status hidden">Hidden</span>
                            @endif
                        </td>

                        <td>
                            <a
                                href="{{ route('admin.testimonials.edit', $testimonial) }}"
                                class="action-btn edit-btn"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.testimonials.destroy', $testimonial) }}"
                                method="POST"
                                class="delete-form"
                                onsubmit="return confirm('Are you sure you want to delete this testimonial?')"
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
                            No testimonials found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-wrapper">
            {{ $testimonials->links() }}
        </div>
    </div>

</div>
@endsection
