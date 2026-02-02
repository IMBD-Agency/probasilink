@extends("layouts.app")

@section("content")
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __("Dashboard") }}</div>

                    <div class="card-body">
                        <div class="alert alert-info border-0 shadow-sm" role="alert">
                            <i class="fa-solid fa-circle-info me-2"></i> {{ __("Welcome back! You are logged into the ProbasiLink administration panel.") }}
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 border-0 shadow-sm transition-hover">
                                    <div class="card-body">
                                        <h5 class="card-title fw-bold text-success">
                                            <i class="fa-solid fa-earth-americas me-2"></i> NRB Map Data
                                        </h5>
                                        <p class="card-text text-muted">Manage global NRB estimates, coordinates, and map highlighting.</p>
                                        <a href="{{ route("admin.nrb.index") }}" class="btn btn-outline-success btn-sm w-100 mt-2">Manage Map Data</a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="card h-100 border-0 shadow-sm transition-hover">
                                    <div class="card-body">
                                        <h5 class="card-title fw-bold text-primary">
                                            <i class="fa-solid fa-users me-2"></i> Network Members
                                        </h5>
                                        <p class="card-text text-muted">View and manage public network registrations.</p>
                                        <a href="{{ route("admin.members.index") }}" class="btn btn-outline-primary btn-sm w-100 mt-2">View Members</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
