@extends("layouts.app")

@section("content")
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card bg-dark text-white border-secondary shadow">
                    <div class="card-header border-secondary">
                        <h5 class="mb-0">{{ isset($nrbEstimate) ? "Edit NRB Estimate" : "Add New NRB Estimate" }}</h5>
                    </div>

                    <div class="card-body">
                        <form action="{{ isset($nrbEstimate) ? route("admin.nrb.update", $nrbEstimate) : route("admin.nrb.store") }}" method="POST">
                            @csrf
                            @if (isset($nrbEstimate))
                                @method("PUT")
                            @endif

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="country_id" class="form-label">Country</label>
                                    <select class="form-select bg-dark text-white border-secondary @error("country_id") is-invalid @enderror" id="country_id" name="country_id" required>
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" {{ old("country_id", isset($nrbEstimate) ? $nrbEstimate->country_id : "") == $country->id ? "selected" : "" }}>
                                                {{ $country->name }} ({{ $country->iso }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error("country_id")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="estimate_display" class="form-label">Estimate Display (e.g. ~1.3M, 50k+)</label>
                                    <input type="text" class="form-control bg-dark text-white border-secondary @error("estimate_display") is-invalid @enderror" id="estimate_display" name="estimate_display" value="{{ old("estimate_display", isset($nrbEstimate) ? $nrbEstimate->estimate_display : "") }}" required>
                                    @error("estimate_display")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="lat" class="form-label">Latitude</label>
                                    <input type="number" step="any" class="form-control bg-dark text-white border-secondary @error("lat") is-invalid @enderror" id="lat" name="lat" value="{{ old("lat", isset($nrbEstimate) ? $nrbEstimate->coordinates[0] : "") }}" required>
                                    @error("lat")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="lng" class="form-label">Longitude</label>
                                    <input type="number" step="any" class="form-control bg-dark text-white border-secondary @error("lng") is-invalid @enderror" id="lng" name="lng" value="{{ old("lng", isset($nrbEstimate) ? $nrbEstimate->coordinates[1] : "") }}" required>
                                    @error("lng")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_highlighted" id="is_highlighted" value="1" {{ old("is_highlighted", isset($nrbEstimate) ? $nrbEstimate->is_highlighted : false) ? "checked" : "" }}>
                                        <label class="form-check-label" for="is_highlighted">
                                            Highlight on map (shows as colored region)
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route("admin.nrb.index") }}" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4">
                                    {{ isset($nrbEstimate) ? "Update Estimate" : "Save Estimate" }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .card {
            border-radius: 12px;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #1a202c !important;
            border-color: #4a5568 !important;
            box-shadow: 0 0 0 0.25rem rgba(66, 153, 225, 0.25);
            color: white;
        }
    </style>
@endsection
