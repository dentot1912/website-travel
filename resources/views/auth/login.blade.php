<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GarudaMiles</title>
    <link rel="shortcut icon" image="type/x" href="frontend/assets/logo.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar{
            position: absolute;
            top: -7%;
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

        .login-container {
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
            padding: 12px; /* Padding untuk tombol login */
        }
        .btn-primary:hover {
            background-color: #004a8f;
        }
        .form-control {
            height: 45px; /* Sedikit lebih tinggi */
            font-size: 0.9rem;
            padding: 10px; /* Tambahkan padding dalam input */
        }
        .form-label {
            font-size: 0.85rem;
            font-weight: bold;
        }
        .small-text {
            font-size: 0.8rem;
        }
        .input-group-text {
            background: white;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="login-container row">
        <div class="sidebar">
            <div class="ufo-container">
                <div class="ufo"></div>
            </div>
        </div>
        <!-- Form Login -->
        <div class="col-md-7">
            <h4 class="fw-bold">Sign In notGarudaMiles</h4>
            <p class="text-muted small-text">Please fill the fields below to get started</p>
        
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="form-label">Email Address / Card Number</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Example: xxx@gmail.com" required autofocus>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label for="password" class="form-label">Password</label>
                        <a href="{{ route('password.request') }}" class="text-decoration-none small-text">Forgot Password?</a>
                    </div>
                    
                    <div class="input-group">
                        <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                        <span class="input-group-text"><i class="fa-solid fa-eye"></i></span>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary w-100">Sign In notGarudaMiles</button>
            </form>
        </div>

        <!-- Sign Up Section -->
        <div class="col-md-5 text-start border-start mt-4 md:mt-0">
            <h6 class="fw-bold">Not a GarudaMiles member? Join now</h6>
            <p class="text-muted small-text">Enjoy exclusive privileges by joining GarudaMiles member:</p>
            <ul class="text-start small-text">
                <li>Earn miles</li>
                <li>Free upgrade on Your flight</li>
                <li>GarudaMiles promotions</li>
            </ul>
            <a href="{{ route('register') }}" class="btn btn-outline-primary w-100 py-2 small-text">Free Sign Up</a>
        </div>
    </div>
</div>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
