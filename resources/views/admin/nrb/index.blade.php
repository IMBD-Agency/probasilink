@extends("layouts.app")

@section("content")
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card bg-dark text-white border-secondary shadow">
                    <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">NRB Map Data Management</h5>
                        <a href="{{ route("admin.nrb.create") }}" class="btn btn-sm btn-success">
                            <i class="fa-solid fa-plus me-1"></i> Add New Estimate
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Country</th>
                                        <th>Estimate</th>
                                        <th>Highlighted</th>
                                        <th>Coordinates (Lat, Lng)</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($estimates as $estimate)
                                        <tr>
                                            <td>{{ $estimate->country->name }} ({{ $estimate->country->iso }})</td>
                                            <td>{{ $estimate->estimate_display }}</td>
                                            <td>
                                                @if ($estimate->is_highlighted)
                                                    <span class="badge bg-primary">Yes</span>
                                                @else
                                                    <span class="badge bg-secondary">No</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($estimate->coordinates)
                                                    {{ $estimate->coordinates[0] }}, {{ $estimate->coordinates[1] }}
                                                @else
                                                    <span class="text-muted">Not Set</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group">
                                                    <a href="{{ route("admin.nrb.edit", $estimate) }}" class="btn btn-sm btn-outline-info">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                    <form action="{{ route("admin.nrb.destroy", $estimate) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this estimate?');">
                                                        @csrf
                                                        @method("DELETE")
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">No data found. Click "Add New Estimate" to get started.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .card {
            border-radius: 12px;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: #adb5bd;
        }

        .table td {
            vertical-align: middle;
            border-bottom: 1px solid #2d3748;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 6px;
        }
    </style>
@endsection
