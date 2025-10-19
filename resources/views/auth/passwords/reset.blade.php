<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Royal Glam | Reset Password</title>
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
        
        .password-container {
            max-width: 500px;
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
        
        .password-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            background: white;
        }
        
        .password-header {
            background: linear-gradient(135deg, var(--ocean-blue), var(--deep-blue));
            color: white;
            padding: 25px;
            text-align: center;
        }
        
        .password-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.8rem;
        }
        
        .password-body {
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
        
        .password-instructions {
            background-color: rgba(248, 215, 218, 0.3);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            border-left: 4px solid var(--pink-accent);
        }
        
        .password-instructions h6 {
            color: var(--deep-blue);
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .password-instructions ul {
            margin-bottom: 0;
            padding-left: 20px;
        }
        
        .password-instructions li {
            margin-bottom: 5px;
            color: #555;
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
            .password-body {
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
    <i class="fas fa-key beauty-accent accent-1"></i>
    <i class="fas fa-lock beauty-accent accent-2"></i>
    
    <div class="password-container">
        <div class="brand-header">
            <div class="crown-icon">
                <i class="fas fa-crown"></i>
            </div>
            <h1>The Royal Glam</h1>
            <p>Reset Your Password</p>
        </div>
        
        <div class="password-card">
            <div class="password-header">
                <h2><i class="fas fa-key me-2"></i>{{ __('Reset Password') }}</h2>
            </div>

            <div class="password-body">
                <div class="password-instructions">
                    <h6><i class="fas fa-info-circle me-2"></i>Password Requirements</h6>
                    <ul>
                        <li>Minimum 8 characters</li>
                        <li>Include uppercase and lowercase letters</li>
                        <li>Include at least one number</li>
                    </ul>
                </div>
                
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('Email Address') }}</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus placeholder="Enter your email">

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('New Password') }}</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Enter your new password">

                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password-confirm" class="form-label">{{ __('Confirm New Password') }}</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm your new password">
                    </div>

                    <div class="mb-0">
                        <button type="submit" class="btn btn-primary">
                            {{ __('Reset Password') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>