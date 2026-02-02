@extends("layouts.app")

@section("content")
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card bg-dark text-white border-secondary shadow">
                    <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Network Members List</h5>
                        <span class="badge bg-primary">{{ $members->count() }} Total Members</span>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-dark table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Joining Date</th>
                                        <th>Name</th>
                                        <th>Email / Phone</th>
                                        <th>Location</th>
                                        <th>Profession</th>
                                        <th>Purpose</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($members as $member)
                                        <tr>
                                            <td class="small">{{ $member->created_at->format("M d, Y") }}</td>
                                            <td class="fw-bold">{{ $member->name }}</td>
                                            <td>
                                                <div class="small">{{ $member->email }}</div>
                                                <div class="small text-muted">{{ $member->phone ?? "No Phone" }}</div>
                                            </td>
                                            <td>
                                                <div>{{ $member->city }}</div>
                                                <div class="small text-muted">{{ $member->country->name }}</div>
                                            </td>
                                            <td>{{ $member->profession ?? "N/A" }}</td>
                                            <td>
                                                <span class="badge bg-secondary text-capitalize">{{ $member->purpose }}</span>
                                            </td>
                                            <td class="text-end">
                                                <form action="{{ route("admin.members.destroy", $member) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this member?');">
                                                    @csrf
                                                    @method("DELETE")
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">No network members registered yet.</td>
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
