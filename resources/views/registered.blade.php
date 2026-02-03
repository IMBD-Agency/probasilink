<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Congratulations - Probasi Link</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

        <!-- CDNs: Bootstrap 5 & FontAwesome -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #0f172a;
                color: white;
                height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0;
                overflow: hidden;
            }

            .bg-glow {
                position: fixed;
                width: 100vw;
                height: 100vh;
                background: radial-gradient(circle at 50% 50%, #1e293b 0%, #0f172a 80%);
                z-index: -1;
            }

            .glow-effect {
                position: absolute;
                width: 600px;
                height: 600px;
                background: radial-gradient(circle, rgba(32, 201, 151, 0.15) 0%, rgba(0, 0, 0, 0) 70%);
                filter: blur(50px);
                z-index: -1;
                pointer-events: none;
            }

            .success-card {
                background: rgba(30, 41, 59, 0.7);
                backdrop-filter: blur(20px);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 2rem;
                padding: 4rem;
                text-align: center;
                max-width: 700px;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
                animation: fadeInUp 0.8s ease-out;
            }

            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .check-icon {
                font-size: 5rem;
                color: #2ecc71;
                animation: scaleIn 0.5s ease-out 0.4s both;
            }

            @keyframes scaleIn {
                from {
                    transform: scale(0);
                }

                to {
                    transform: scale(1);
                }
            }

            .success-header {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 1rem;
                margin-bottom: 2rem;
            }

            .title {
                font-weight: 800;
                font-size: 2.5rem;
                margin-bottom: 1.5rem;
                letter-spacing: -1px;
            }

            .text-gradient {
                background: linear-gradient(90deg, #2ecc71, #20c997);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .message {
                font-size: 1.25rem;
                color: #94a3b8;
                line-height: 1.6;
                margin-bottom: 2.5rem;
            }

            .btn-home {
                background-color: #198754;
                color: white !important;
                border: none;
                padding: 1rem 2.5rem;
                font-weight: 700;
                border-radius: 50rem;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(25, 135, 84, 0.4);
                text-decoration: none;
                display: inline-block;
            }

            .btn-home:hover {
                background-color: #157347;
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(25, 135, 84, 0.5);
            }

            .build-badge {
                background-color: rgba(255, 255, 255, 0.05);
                border: 1px solid rgba(255, 255, 255, 0.1);
                color: #64748b;
                padding: 0.5rem 1.25rem;
                border-radius: 50rem;
                font-size: 0.85rem;
                font-weight: 600;
            }

            @media (max-width: 576px) {
                body {
                    overflow-y: auto;
                    padding: 2rem 0;
                    height: auto;
                    min-height: 100vh;
                }

                .glow-effect {
                    height: 100%;
                    width: 100%;
                }

                .success-card {
                    padding: 2.5rem 1.5rem;
                    margin: 0 1rem;
                    border-radius: 1.5rem;
                }

                .title {
                    font-size: 1.75rem;
                }

                .message {
                    font-size: 1rem;
                    margin-bottom: 2rem;
                }

                .check-icon {
                    font-size: 4rem;
                }
            }
        </style>
    </head>

    <body>
        <div class="bg-glow"></div>
        <div class="glow-effect"></div>

        <div class="success-card">
            <div class="success-header">
                <div class="check-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div class="build-badge">
                    <i class="fa-solid fa-code me-2"></i> App build in progress...
                </div>
            </div>

            <h1 class="title">
                Congratulations!
            </h1>

            <p class="message">
                Stay tuned for <span class="text-white fw-bold">exciting news</span> and
                <span class="text-gradient fw-bold">opportunities</span> for the NRBs.
            </p>

            <div class="mt-4">
                <a href="{{ url("/") }}" class="btn-home">
                    <i class="fa-solid fa-house me-2"></i> Return to Homepage
                </a>
            </div>
        </div>
    </body>

</html>
