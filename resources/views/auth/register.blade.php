@extends("layouts.app")

@section("content")
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __("Register for ProbasiLink") }}</div>

                    <div class="card-body">
                        <form method="POST" action="{{ route("register") }}">
                            @csrf

                            <!-- Full Name -->
                            <div class="row mb-3">
                                <label for="name" class="col-md-4 col-form-label text-md-end">{{ __("Full Name") }}</label>

                                <div class="col-md-6">
                                    <input id="name" type="text" class="form-control @error("name") is-invalid @enderror" name="name" value="{{ old("name") }}" required autocomplete="name" autofocus>

                                    @error("name")
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="row mb-3">
                                <label for="email" class="col-md-4 col-form-label text-md-end">{{ __("Email Address") }}</label>

                                <div class="col-md-6">
                                    <input id="email" type="email" class="form-control @error("email") is-invalid @enderror" name="email" value="{{ old("email") }}" required autocomplete="email">

                                    @error("email")
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="row mb-3">
                                <label for="phone" class="col-md-4 col-form-label text-md-end">{{ __("Phone Number") }}</label>

                                <div class="col-md-6">
                                    <input id="phone" type="text" class="form-control @error("phone") is-invalid @enderror" name="phone" value="{{ old("phone") }}" required autocomplete="tel" placeholder="+1234567890">

                                    @error("phone")
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Profession -->
                            <div class="row mb-3">
                                <label for="profession" class="col-md-4 col-form-label text-md-end">{{ __("Profession") }}</label>

                                <div class="col-md-6">
                                    <select id="profession" class="form-control @error("profession") is-invalid @enderror" name="profession" required>
                                        <option value="">{{ __("Select Profession") }}</option>
                                        <option value="Engineer" {{ old("profession") == "Engineer" ? "selected" : "" }}>Engineer</option>
                                        <option value="Doctor" {{ old("profession") == "Doctor" ? "selected" : "" }}>Doctor</option>
                                        <option value="Business" {{ old("profession") == "Business" ? "selected" : "" }}>Business</option>
                                        <option value="Student" {{ old("profession") == "Student" ? "selected" : "" }}>Student</option>
                                        <option value="Other" {{ old("profession") == "Other" ? "selected" : "" }}>Other</option>
                                    </select>

                                    @error("profession")
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Location Info -->
                            <div class="row mb-3">
                                <label for="city" class="col-md-4 col-form-label text-md-end">{{ __("City") }}</label>

                                <div class="col-md-6">
                                    <input id="city" type="text" class="form-control @error("city") is-invalid @enderror" name="city" value="{{ old("city") }}" required autocomplete="address-level2">

                                    @error("city")
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="state" class="col-md-4 col-form-label text-md-end">{{ __("State / Province") }}</label>

                                <div class="col-md-6">
                                    <input id="state" type="text" class="form-control @error("state") is-invalid @enderror" name="state" value="{{ old("state") }}" required autocomplete="address-level1">

                                    @error("state")
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="country_id" class="col-md-4 col-form-label text-md-end">{{ __("Country") }}</label>

                                <div class="col-md-6">
                                    <select id="country" class="form-control @error("country_id") is-invalid @enderror" name="country_id" required>
                                        <option value="">{{ __("Select Country") }}</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" data-iso="{{ $country->iso }}" {{ old("country_id") == $country->id ? "selected" : "" }}>{{ $country->name }}</option>
                                        @endforeach
                                    </select>

                                    @error("country_id")
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="bd_origin" class="col-md-4 col-form-label text-md-end">{{ __("Originally from (BD)") }}</label>
                                <div class="col-md-6">
                                    <input id="bd_origin" type="text" class="form-control @error("bd_origin") is-invalid @enderror" name="bd_origin" value="{{ old("bd_origin") }}" placeholder="e.g. Dhaka">
                                    <small class="text-muted">Optional</small>
                                    @error("bd_origin")
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password" class="col-md-4 col-form-label text-md-end">{{ __("Password") }}</label>

                                <div class="col-md-6">
                                    <input id="password" type="password" class="form-control @error("password") is-invalid @enderror" name="password" required autocomplete="new-password">

                                    @error("password")
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __("Confirm Password") }}</label>

                                <div class="col-md-6">
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                </div>
                            </div>

                            <div class="row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __("Register") }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const countryCode = urlParams.get('country_code');
            const countryName = urlParams.get('country'); // if passed by name directly

            const countrySelect = document.getElementById('country');

            if (countryCode) {
                // Find option by data-iso attribute
                for (let i = 0; i < countrySelect.options.length; i++) {
                    if (countrySelect.options[i].getAttribute('data-iso') === countryCode) {
                        countrySelect.selectedIndex = i;
                        break;
                    }
                }
            } else if (countryName) {
                // Try to find option with this value (now the value is ID, so we might need name check)
                for (let i = 0; i < countrySelect.options.length; i++) {
                    if (countrySelect.options[i].text === countryName) {
                        countrySelect.selectedIndex = i;
                        break;
                    }
                }
            }
        });
    </script>
@endsection
