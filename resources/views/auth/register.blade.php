<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - GarudaMiles</title>
    <link rel="shortcut icon" image="type/x" href="frontend/assets/logo.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .register-container {
            position: relative;
            max-width: 900px;
            background: white;
            padding: 30px;
            border-radius: 28px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            font-size: 0.9rem;
        }
        .btn-primary {
            background-color: #005bac;
            border: none;
            font-size: 0.9rem;
            padding: 12px;
        }
        .btn-primary:hover {
            background-color: #004a8f;
        }
        .form-control {
            height: 45px;
            font-size: 0.9rem;
            padding: 10px;
        }
        .form-label {
            font-size: 0.85rem;
            font-weight: bold;
        }
        .small-text {
            font-size: 0.8rem;
        }

        /* Animation */
        .sidebar{
            position: absolute;
            top: -5%;
        }

        /* UFO Body */
        .ufo-container {
            position: relative;
            width: 100%;
            height: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* UFO Body */
        .ufo {
            position: relative;
            width: 60px;
            height: 30px;
            background-image: url('https://cdn2.iconfinder.com/data/icons/picons-essentials/57/flight-1024.png');
            background-position: center;
            background-size: contain;
            background-repeat: no-repeat;
            animation: ufoFloat 3s ease-in-out forwards;
        }

        /* Animasi Melayang */
        @keyframes ufoFloat {
            0% {
                transform: translateX(-350px);
            }
            25% {
                transform: translateX(250px) rotate(90deg); /* UFO bergerak sedikit ke kanan */
            }
            50%{
                transform: rotate(90deg) translateY(-300px) translateX(250deg);
            }
            75%{
                transform: rotate(180deg) translateX(-300px);
            }
            100%{
                transform: rotate(240deg) translateY(0);
            }
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="register-container row">
        <div class="sidebar">
            <div class="ufo-container">
                <div class="ufo"></div>
            </div>
        </div>
        <!-- Form Register -->
        <div class="col-md-7">
            <h4 class="fw-bold">Sign Up GarudaMiles</h4>
            <p class="text-muted small-text">Please fill the fields below to create your account</p>

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Your Full Name" required autofocus>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Example: xxx@gmail.com" required>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter a strong password" required>
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Repeat your password" required>
                </div>

                <!-- Register Button -->
                <button type="submit" class="btn btn-primary w-100">Daftar GarudaMiles</button>
            </form>
        </div>

        <!-- Benefits Section -->
        <div class="col-md-5 text-center border-start mt-4 md:mt-0">
            <h6 class="fw-bold">Why Join GarudaMiles?</h6>
            <p class="text-muted small-text">Get exclusive benefits as a GarudaMiles member:</p>
            <ul class="text-start small-text">
                <li>Earn miles on every flight</li>
                <li>Exclusive flight upgrades</li>
                <li>Special GarudaMiles promotions</li>
            </ul>
            <a href="{{ route('login') }}" class="btn btn-outline-primary w-100 py-2 small-text">Sign In</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
