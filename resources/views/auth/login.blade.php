@extends('layouts.auth')

@section('content')


<style>
    :root {
        --primary-color: #040677;
        --secondary-color:rgb(2, 130, 168);
        --accent-color: #ffd700;
        --text-color: #333;
        --light-gray: #f5f5f5;
        --white: #ffffff;
        --dark: #1a1a1a;
        --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
    }
    
    body {
        background: var(--light-gray);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
        
    /* Form Styling */
    .form-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex: 1;
        padding: 2rem;
    }
        
    .form-box {
        background: var(--white);
        border-radius: 10px;
        box-shadow: var(--shadow);
        overflow: hidden;
        width: 100%;
        max-width: 900px;
        display: flex;
    }
        
    .form-details {
        flex: 1;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
        
    .form-content {
        flex: 1;
        padding: 3rem;
    }
            align-items: center;
            flex: 1;
            padding: 2rem;
        }
        
        .form-box {
            background: var(--white);
            border-radius: 10px;
            box-shadow: var(--shadow);
            overflow: hidden;
            width: 100%;
            max-width: 900px;
            display: flex;
        }
        
        .form-details {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .form-content {
            flex: 1;
            padding: 3rem;
        }
        
        .form-content h2 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .input-field {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .input-field input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .input-field input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
            outline: none;
        }
        
        .form-check-label {
            font-size: 0.9rem;
            color: #666;
        }
        
        .forgot-pass-link {
            display: block;
            text-align: right;
            color: var(--primary-color);
            text-decoration: none;
            font-size: 0.9rem;
            margin: -0.5rem 0 1rem;
        }
        
        .btn-primary {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .bottom-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }
        
        .bottom-link a {
            color: var(--primary-color);
            font-weight: 500;
            text-decoration: none;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .form-box {
                flex-direction: column;
                max-width: 500px;
            }
            
            .form-details {
                padding: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            header {
                padding: 1rem 0;
            }
            
            .form-content, .form-details {
                padding: 2rem 1.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .form-content, .form-details {
                padding: 1.5rem 1rem;
            }
        }
    </style>
</head>
<body>


<main class="form-container">
        <div class="form-box">
            <!-- Login Form -->
            <div class="form-details">
                <h2>Welcome Back!</h2>
                <p>Please log in to access your account and continue your journey with us.</p>
            </div>
            
            <div class="form-content">
                <h2>Sign In</h2>
                <form method="POST" action="{{ route('auth.login') }}">
                    @csrf
                    
                    <!-- Email -->
                    <div class="input-field">
                        <input 
                            type="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            autocomplete="email" 
                            autofocus
                            placeholder=" ">
                        <label>Email Address</label>
                        @error('email')
                            <span class="text-danger" style="color: #dc3545; font-size: 0.875rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Password -->
                    <div class="input-field">
                        <input 
                            type="password" 
                            name="password" 
                            required 
                            autocomplete="current-password"
                            placeholder=" ">
                        <label>Password</label>
                        @error('password')
                            <span class="text-danger" style="color: #dc3545; font-size: 0.875rem;">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <!-- Remember Me & Forgot Password -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                {{ __('Remember Me') }}
                            </label>
                        </div>
                        
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-pass-link">
                                {{ __('Forgot Password?') }}
                            </a>
                        @endif
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary">
                        {{ __('Login') }}
                    </button>
                </form>
                
                <!-- Registration Link -->
                <div class="bottom-link mt-3 text-center">
                    <p class="mb-0">Don't have an account? <a href="{{ route('auth.register') }}" class="fw-bold">Sign Up</a></p>
                </div>
            </div>
        </div>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Form Submission State
        const loginForm = document.querySelector('form[action="{{ route('login') }}"]');
        if (loginForm) {
            loginForm.addEventListener('submit', function() {
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Logging in...';
                }
            });
        }
    });
</script>

@endsection



