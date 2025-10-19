<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Royal Glam | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --baby-pink: #f8d7da;
            --soft-pink: #f9e7e8;
            --pink-accent: #e8b4b8;
            --ocean-blue: #4a8db7;
            --deep-blue: #2c6a8f;
            --light-blue: #e3f2fd;
            --gold: #d4af37;
            --light-gold: #f5e8c8;
        }
        
        body {
            background: linear-gradient(135deg, var(--soft-pink) 0%, white 50%, var(--light-blue) 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            max-width: 450px;
            width: 100%;
        }
        
        .brand-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .brand-header .crown-icon {
            font-size: 3.5rem;
            color: var(--gold);
            margin-bottom: 15px;
        }
        
        .brand-header h1 {
            color: var(--deep-blue);
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .brand-header p {
            color: #6c757d;
            font-size: 1.1rem;
        }
        
        .login-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            background: white;
        }
        
        .login-header {
            background: linear-gradient(135deg, var(--ocean-blue), var(--deep-blue));
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .login-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.8rem;
        }
        
        .login-body {
            padding: 35px;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #e1e5eb;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--ocean-blue);
            box-shadow: 0 0 0 0.2rem rgba(74, 141, 183, 0.25);
        }
        
        .form-label {
            font-weight: 600;
            color: var(--deep-blue);
            margin-bottom: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--ocean-blue), var(--deep-blue));
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 12px 20px;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 1.1rem;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 141, 183, 0.4);
        }
        
        .form-check-input:checked {
            background-color: var(--ocean-blue);
            border-color: var(--ocean-blue);
        }
        
        .form-check-label {
            color: #555;
        }
        
        .login-links {
            text-align: center;
            margin-top: 20px;
        }
        
        .login-links a {
            color: var(--ocean-blue);
            text-decoration: none;
            transition: color 0.3s;
            font-weight: 500;
        }
        
        .login-links a:hover {
            color: var(--deep-blue);
            text-decoration: underline;
        }
        
        .invalid-feedback {
            font-weight: 500;
        }
        
        /* Beauty accents */
        .beauty-accent {
            position: absolute;
            opacity: 0.1;
            font-size: 8rem;
            z-index: 0;
        }
        
        .accent-1 {
            top: 10%;
            left: 10%;
            color: var(--pink-accent);
        }
        
        .accent-2 {
            bottom: 10%;
            right: 10%;
            color: var(--ocean-blue);
        }
        
        /* Responsive */
        @media (max-width: 576px) {
            .login-body {
                padding: 25px;
            }
            
            .brand-header h1 {
                font-size: 1.8rem;
            }
            
            .brand-header .crown-icon {
                font-size: 2.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Beauty accents -->
    <i class="fas fa-spa beauty-accent accent-1"></i>
    <i class="fas fa-crown beauty-accent accent-2"></i>
    
    <div class="login-container">
        <div class="brand-header">
            <div class="crown-icon">
                <i class="fas fa-crown"></i>
            </div>
            <h1>The Royal Glam</h1>
            <p>Luxury Beauty Experience</p>
        </div>
        
        <div class="login-card">
            <div class="login-header">
                <h2><i class="fas fa-lock me-2"></i>{{ __('Login') }}</h2>
            </div>

            <div class="login-body">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('Email Address') }}</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Enter your email">

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('Password') }}</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Enter your password">

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                {{ __('Remember Me') }}
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary mb-3">
                            {{ __('Login') }}
                        </button>

                        @if (Route::has('password.request'))
                            <div class="login-links">
                                <a href="{{ route('password.request') }}">
                                    {{ __('Forgot Your Password?') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>