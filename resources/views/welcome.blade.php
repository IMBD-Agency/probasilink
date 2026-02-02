<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Probasi Link - Global NRB Network</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

        <!-- CDNs: Bootstrap 5 & FontAwesome -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- jsVectorMap CDN -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap/dist/css/jsvectormap.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/jsvectormap/dist/js/jsvectormap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/jsvectormap/dist/maps/world.js"></script>

        <!-- Axios CDN -->
        <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

        <!-- SweetAlert2 CDN -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #0f172a;
                /* Slate 900 matches Bootstrap dark theme somewhat, but we'll override */
                color: white;
            }

            /* Navbar Overlay */
            .navbar-custom {
                background: rgba(15, 23, 42, 0.85);
                backdrop-filter: blur(10px);
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            }

            .navbar-brand {
                font-weight: 700;
                font-size: 1.5rem;
                color: white !important;
                letter-spacing: -0.5px;
            }

            /* Intro Section */
            .intro-section {
                min-height: 80vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                text-align: center;
                background: radial-gradient(circle at 50% 0%, #1e293b 0%, #0f172a 80%);
                position: relative;
                overflow: hidden;
                padding: 4rem 1rem;
            }

            .intro-content {
                position: relative;
                z-index: 10;
                max-width: 800px;
            }

            .badge-soft-success {
                background-color: rgba(25, 135, 84, 0.2);
                color: #20c997;
                border: 1px solid rgba(32, 201, 151, 0.2);
                padding: 0.5em 1em;
                border-radius: 50rem;
                font-weight: 600;
                font-size: 0.85rem;
                margin-bottom: 1.5rem;
                display: inline-block;
            }

            .display-4-bold {
                font-weight: 800;
                letter-spacing: -1px;
                margin-bottom: 1.5rem;
                text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            }

            .text-gradient {
                background: linear-gradient(90deg, #2ecc71, #20c997);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .btn-custom-primary {
                background-color: #198754;
                color: #fff;
                border: none;
                padding: 0.8rem 2rem;
                font-weight: 600;
                border-radius: 50rem;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(25, 135, 84, 0.4);
            }

            .btn-custom-primary:hover {
                background-color: #157347;
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(25, 135, 84, 0.5);
                color: white;
            }

            .btn-custom-outline {
                background: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.2);
                color: white;
                padding: 0.8rem 2rem;
                font-weight: 600;
                border-radius: 50rem;
                transition: all 0.3s ease;
            }

            .btn-custom-outline:hover {
                background: rgba(255, 255, 255, 0.15);
                transform: translateY(-2px);
                color: white;
            }

            /* Registration Modal Styling */
            .modal-content {
                background-color: #1e293b;
                border: 1px solid rgba(255, 255, 255, 0.1);
                color: #f8fafc;
            }

            .modal-header {
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .modal-footer {
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }

            .form-control,
            .form-select {
                background-color: rgba(15, 23, 42, 0.5);
                border: 1px solid rgba(255, 255, 255, 0.1);
                color: #f8fafc;
            }

            .form-control:focus,
            .form-select:focus {
                background-color: rgba(15, 23, 42, 0.8);
                border-color: #10b981;
                color: #f8fafc;
                box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.25);
            }

            .form-label {
                color: #94a3b8;
                font-weight: 500;
            }

            option {
                background-color: #1e293b;
                color: #f8fafc;
            }

            /* Map Section */
            .map-section {
                position: relative;
                width: 100%;
                height: 85vh;
                padding: 4rem 0;
                background: radial-gradient(circle at 50% 40%, #1e293b 0%, #0f172a 100%);
                border-top: 1px solid rgba(255, 255, 255, 0.05);
            }

            #nrb-map {
                width: 100%;
                height: 100%;
            }

            /* Ambient Glow */
            .glow-bg {
                position: absolute;
                width: 600px;
                height: 600px;
                background: radial-gradient(circle, rgba(32, 201, 151, 0.15) 0%, rgba(0, 0, 0, 0) 70%);
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                z-index: 1;
                pointer-events: none;
                filter: blur(50px);
            }

            /* Tooltips */
            .jvm-tooltip {
                background: white;
                color: #212529;
                font-family: 'Inter', sans-serif;
                border-radius: 0.375rem;
                padding: 0.5rem 1rem;
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
                border: none;
            }

            /* Marker Images - Make Bangladesh map icons larger */
            #jvm-markers-group image {
                width: 40px !important;
                height: 40px !important;
                transform: translate(-5px, -10px);
                /* Center the larger image */
            }

            /* Zoom Buttons Styling */
            .jvm-zoom-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                background: rgba(30, 41, 59, 0.9) !important;
                color: #f8fafc !important;
                border: 1px solid rgba(255, 255, 255, 0.1) !important;
                width: 32px !important;
                height: 32px !important;
                line-height: 32px !important;
                border-radius: 6px !important;
                font-size: 18px !important;
                font-weight: 600 !important;
                cursor: pointer !important;
                transition: all 0.2s ease !important;
            }

            .jvm-zoom-btn:hover {
                background: rgba(51, 65, 85, 0.95) !important;
                border-color: rgba(16, 185, 129, 0.5) !important;
                transform: scale(1.05);
            }

            .jvm-zoomin,
            .jvm-zoomout {
                left: 20px !important;
            }

            .jvm-zoomin {
                top: 20px !important;
            }

            .jvm-zoomout {
                top: 60px !important;
            }

            /* Mobile Optimizations */
            @media (max-width: 768px) {
                .display-4-bold {
                    font-size: 2.25rem;
                    line-height: 1.2;
                }

                .intro-content .d-flex {
                    flex-direction: column;
                    width: 100%;
                }

                .intro-content .btn,
                .intro-content .btn-custom-outline {
                    width: 100%;
                }

                .intro-section {
                    padding: 6rem 1.5rem;
                }
            }
        </style>
    </head>

    <body>

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark navbar-custom fixed-top">
            <div class="container">
                <a class="navbar-brand" href="#">
                    Probasi<span class="text-success">Link</span>
                </a>
                <div class="d-flex align-items-center">
                    @auth
                        <a href="{{ url("/home") }}" class="btn btn-link text-white text-decoration-none fw-bold">Dashboard</a>
                    @endauth
                    <button type="button" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#joinNetworkModal">Sign Up</button>
                </div>
            </div>
        </nav>

        <!-- Intro Section -->
        <section class="intro-section">
            <div class="glow-bg"></div>
            <div class="container">
                <div class="intro-content mx-auto">
                    <div class="badge-soft-success">
                        <i class="fa-solid fa-earth-asia me-2"></i> Global Community Network
                    </div>
                    <h1 class="display-4 display-4-bold text-white">
                        Connecting <span class="text-gradient">Global</span> Bangladeshis.
                    </h1>
                    <p class="lead text-secondary mb-5 mx-auto" style="max-width: 700px; color: #adb5bd !important;">
                        Join the largest verified network of Non-Resident Bangladeshis. Connect, collaborate, and contribute from anywhere in the world.
                    </p>
                    <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                        <button type="button" class="btn btn-custom-primary" data-bs-toggle="modal" data-bs-target="#joinNetworkModal">
                            Join the Network <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                        <a href="#map-visual" class="btn btn-custom-outline">
                            <i class="fa-solid fa-map-location-dot me-2"></i> View Global Map
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Map Section -->
        <section id="map-visual" class="map-section">
            <div class="position-absolute top-0 start-0 p-4 z-1">
                <h2 class="h4 fw-bold text-white mb-0">Live Diaspora Map</h2>
                <small class="text-secondary">Real-time NRB community estimates</small>
            </div>

            <div id="nrb-map"></div>
        </section>

        <!-- Bootstrap JS Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

        <!-- Join Network Modal -->
        <div class="modal fade" id="joinNetworkModal" tabindex="-1" aria-labelledby="joinNetworkModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="joinNetworkModalLabel">Join Global NRB Network</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="networkRegistrationForm">
                        @csrf
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full name</label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required>
                                    <div class="invalid-feedback" id="error-name"></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email address</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                                    <div class="invalid-feedback" id="error-email"></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone#</label>
                                    <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter your phone number">
                                    <div class="invalid-feedback" id="error-phone"></div>
                                </div>
                                <div class="col-md-6">
                                    <label for="profession" class="form-label">Profession</label>
                                    <input type="text" class="form-control" id="profession" name="profession" placeholder="e.g. Software Engineer">
                                    <div class="invalid-feedback" id="error-profession"></div>
                                </div>
                                <div class="col-md-4">
                                    <label for="city" class="form-label">City</label>
                                    <input type="text" class="form-control" id="city" name="city" placeholder="e.g. London" required>
                                    <div class="invalid-feedback" id="error-city"></div>
                                </div>
                                <div class="col-md-8">
                                    <label for="country_code" class="form-label">Country</label>
                                    <select class="form-select" id="country_code" name="country_code" required>
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->iso }}">{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback" id="error-country_code"></div>
                                </div>
                                <div class="col-md-12">
                                    <label for="purpose" class="form-label">Primary Purpose of Joining</label>
                                    <select class="form-select" id="purpose" name="purpose" required>
                                        <option value="networking">Networking & Community</option>
                                        <option value="business">Business & Investment</option>
                                        <option value="social">Social Welfare</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <div class="invalid-feedback" id="error-purpose"></div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success rounded-pill px-4" id="submitBtn">
                                <span class="spinner-border spinner-border-sm d-none me-2" role="status" aria-hidden="true"></span>
                                Submit Registration
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Inline Map Logic (No Build Step Required) -->
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const mapElement = document.getElementById('nrb-map');
                if (!mapElement) return;

                // Handle Network Registration Form Submission
                const registrationForm = document.getElementById('networkRegistrationForm');
                const submitBtn = document.getElementById('submitBtn');
                const spinner = submitBtn.querySelector('.spinner-border');

                registrationForm.addEventListener('submit', async (e) => {
                    e.preventDefault();

                    // Reset errors
                    document.querySelectorAll('.invalid-feedback').forEach(el => el.innerText = '');
                    document.querySelectorAll('.form-control, .form-select').forEach(el => el.classList.remove('is-invalid'));

                    // Show loading state
                    submitBtn.disabled = true;
                    spinner.classList.remove('d-none');

                    const formData = new FormData(registrationForm);
                    const data = Object.fromEntries(formData.entries());

                    try {
                        const response = await axios.post('/join-network', data);

                        // Professional success message with SweetAlert2
                        Swal.fire({
                            title: 'Welcome to the Network!',
                            text: response.data.message,
                            icon: 'success',
                            background: '#1e293b',
                            color: '#f8fafc',
                            confirmButtonColor: '#10b981',
                            confirmButtonText: 'Great!'
                        });

                        // Close modal and reset form
                        const modal = bootstrap.Modal.getInstance(document.getElementById('joinNetworkModal'));
                        modal.hide();
                        registrationForm.reset();

                    } catch (error) {
                        if (error.response && error.response.status === 422) {
                            const errors = error.response.data.errors;
                            Object.keys(errors).forEach(key => {
                                const input = document.getElementById(key);
                                const errorDiv = document.getElementById(`error-${key}`);
                                if (input) input.classList.add('is-invalid');
                                if (errorDiv) errorDiv.innerText = errors[key][0];
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Something went wrong. Please try again later.',
                                icon: 'error',
                                background: '#1e293b',
                                color: '#f8fafc',
                                confirmButtonColor: '#ef4444'
                            });
                        }
                    } finally {
                        // Hide loading state
                        submitBtn.disabled = false;
                        spinner.classList.add('d-none');
                    }
                });

                // Fetch data for map
                axios.get('/api/nrb-estimates')
                    .then(response => {
                        const data = response.data;

                        // Markers
                        const markers = data.filter(d => d.coordinates).map(estimate => {
                            return {
                                name: estimate.country_name,
                                coords: estimate.coordinates,
                                estimate: estimate.estimate_display,
                                country_code: estimate.country_code
                            };
                        });

                        // Build highlighted regions object - map country codes to colors
                        const selectedRegions = {};
                        data.filter(d => d.is_highlighted).forEach(estimate => {
                            selectedRegions[estimate.country_code] = '#10b981'; // Emerald-500 for highlighted countries
                        });

                        console.log('NRB Data:', data);
                        console.log('Selected Regions for highlighting:', selectedRegions);

                        const map = new jsVectorMap({
                            selector: '#nrb-map',
                            map: 'world',
                            backgroundColor: 'transparent',
                            zoomButtons: true,
                            zoomOnScroll: false,
                            zoomMax: 8,
                            zoomMin: 1,
                            zoomStep: 1.5,
                            regionsSelectable: false,
                            markersSelectable: true,

                            // Dark Theme Map Styling
                            regionStyle: {
                                initial: {
                                    fill: '#334155', // Slate-700
                                    stroke: '#1e293b', // Slate-800
                                    strokeWidth: 0.5,
                                    fillOpacity: 1
                                },
                                hover: {
                                    fill: '#475569', // Slate-600
                                    cursor: 'pointer'
                                }
                            },

                            markers: markers,

                            // Custom Marker Rendering using Image
                            markerStyle: {
                                initial: {
                                    image: '/assets/bd-map.svg', // Path to our custom SVG
                                    r: 6
                                },
                                hover: {
                                    cursor: 'pointer',
                                    fillOpacity: 0.8
                                }
                            },

                            labels: {
                                markers: {
                                    render: function(marker) {
                                        return `${marker.name} ${marker.estimate}`;
                                    },
                                    offsets: function(index) {
                                        return [10, 0];
                                    }
                                }
                            },

                            markerLabelStyle: {
                                initial: {
                                    fontFamily: 'Inter, sans-serif',
                                    fontSize: '12px',
                                    fontWeight: '600',
                                    fill: '#f8fafc', // White text
                                    cursor: 'pointer'
                                }
                            },

                            onMarkerClick(event, index) {
                                const marker = markers[index];
                                const modalView = new bootstrap.Modal(document.getElementById('joinNetworkModal'));
                                document.getElementById('country_code').value = marker.country_code;
                                modalView.show();
                            },

                            onRegionClick(event, code) {
                                // Open modal for ANY country clicked
                                const modalView = new bootstrap.Modal(document.getElementById('joinNetworkModal'));
                                document.getElementById('country_code').value = code;
                                modalView.show();
                            },

                            onLoaded(mapInstance) {
                                // Highlight regions after map is loaded
                                console.log('Map loaded, applying region colors...');

                                // Apply colors to highlighted regions
                                data.filter(d => d.is_highlighted).forEach(estimate => {
                                    const region = mapInstance.regions[estimate.country_code];
                                    if (region && region.element && region.element.shape && region.element.shape.node) {
                                        // Access the actual SVG DOM node
                                        const svgNode = region.element.shape.node;
                                        svgNode.setAttribute('fill', '#335355');

                                        // Add custom hover listeners to maintain color
                                        svgNode.addEventListener('mouseenter', function() {
                                            this.setAttribute('fill', '#3b826b'); // Darker green on hover
                                        });

                                        svgNode.addEventListener('mouseleave', function() {
                                            this.setAttribute('fill', '#335355'); // Back to green
                                        });

                                        console.log(`✓ Highlighted ${estimate.country_code} (${estimate.country_name})`);
                                    } else {
                                        console.warn(`Could not access SVG node for: ${estimate.country_code}`);
                                    }
                                });
                            }
                        });
                    })
                    .catch(error => console.error('Error fetching map data:', error));
            });
        </script>
    </body>

</html>
