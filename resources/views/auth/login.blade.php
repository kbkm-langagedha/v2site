@extends('frontend.layouts.app')

@section('title', 'Login - Budaya Langagedha')
@section('description', 'Masuk ke platform digital warisan budaya Langagedha, Nusa Tenggara Timur.')

@push('styles')
<style>
    .login-section {
        min-height: 100vh;
        background: linear-gradient(135deg, #2D2D2D 0%, #1a1a1a 100%);
        position: relative;
        overflow: hidden;
    }
    
    .login-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(242, 227, 187, 0.3);
    }
    
    .login-form .form-control {
        background: rgba(255, 255, 255, 0.9);
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 15px 20px;
        font-size: 16px;
        transition: all 0.3s ease;
    }
    
    .login-form .form-control:focus {
        border-color: #F2E3BB;
        box-shadow: 0 0 0 0.2rem rgba(242, 227, 187, 0.25);
        background: #fff;
    }
    
    .btn-login {
        background: linear-gradient(135deg, #D4AF37 0%, #F2E3BB 100%);
        border: none;
        border-radius: 12px;
        padding: 15px 30px;
        font-weight: 600;
        font-size: 16px;
        color: #2D2D2D;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(212, 175, 55, 0.3);
        color: #2D2D2D;
    }
    
    .decorative-pattern {
        position: absolute;
        width: 200px;
        height: 200px;
        background: url('{{ asset('assets/images/background/shape3.webp') }}') no-repeat center;
        background-size: contain;
        opacity: 0.1;
    }
    
    .pattern-top-left {
        top: 10%;
        left: 5%;
        transform: rotate(-15deg);
    }
    
    .pattern-bottom-right {
        bottom: 10%;
        right: 5%;
        transform: rotate(15deg);
    }
    
    .form-label {
        font-weight: 600;
        color: #2D2D2D;
        margin-bottom: 8px;
    }
    
    .welcome-text {
        color: #2D2D2D;
        margin-bottom: 30px;
    }
    
    .brand-section {
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.1) 0%, rgba(242, 227, 187, 0.1) 100%);
        border-radius: 20px;
        padding: 40px;
        text-align: center;
        color: #2D2D2D;
    }
    
    .logo-brand {
        width: 80px;
        height: 80px;
        margin-bottom: 20px;
    }
    
    .invalid-feedback {
        display: block;
        font-size: 14px;
        color: #dc3545;
        margin-top: 5px;
    }
    
    .form-check-input:checked {
        background-color: #D4AF37;
        border-color: #D4AF37;
    }
    
    .form-check-input:focus {
        box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25);
    }
    
    .btn-link {
        color: #D4AF37;
        text-decoration: none;
        font-weight: 500;
    }
    
    .btn-link:hover {
        color: #B8941F;
        text-decoration: underline;
    }
    
    @media (max-width: 768px) {
        .login-container {
            margin: 20px;
            padding: 30px 20px;
        }
        
        .brand-section {
            padding: 30px 20px;
            margin-bottom: 30px;
        }
        
        .decorative-pattern {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<section class="login-section d-flex align-items-center">
    <!-- Decorative Patterns -->
    <div class="decorative-pattern pattern-top-left"></div>
    <div class="decorative-pattern pattern-bottom-right"></div>
    
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-xl-10 col-lg-12">
                <div class="login-container overflow-hidden">
                    <div class="row g-0">
                        <!-- Brand Section -->
                        <div class="col-lg-6 d-flex align-items-center">
                            <div class="brand-section w-100">
                                <div class="wow fadeInUp">
                                    <img src="{{ asset('assets/images/icon.png') }}" 
                                         alt="Langagedha Logo" class="logo-brand">
                                    <h2 class="fw-bold mb-3">Selamat Datang</h2>
                                    <h4 class="mb-4" style="color: #D4AF37;">Portal Budaya Langagedha</h4>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Login Form Section -->
                        <div class="col-lg-6">
                            <div class="p-5">
                                <div class="welcome-text">
                                    <h3 class="fw-bold mb-2">Masuk ke Akun Anda</h3>
                                    <p class="text-muted">Silakan masukkan kredensial Anda untuk melanjutkan</p>
                                </div>
                                
                                <form method="POST" action="{{ route('login') }}" class="login-form">
                                    @csrf
                                    
                                    <!-- Email Field -->
                                    <div class="mb-4">
                                        <label for="email" class="form-label">
                                            <i class="fa fa-envelope me-2" style="color: #D4AF37;"></i>
                                            Alamat Email
                                        </label>
                                        <input id="email" 
                                               type="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               name="email" 
                                               value="{{ old('email') }}" 
                                               required 
                                               autocomplete="email" 
                                               autofocus
                                               placeholder="Masukkan alamat email Anda">
                                        
                                        @error('email')
                                            <div class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Password Field -->
                                    <div class="mb-4">
                                        <label for="password" class="form-label">
                                            <i class="fa fa-lock me-2" style="color: #D4AF37;"></i>
                                            Kata Sandi
                                        </label>
                                        <input id="password" 
                                               type="password" 
                                               class="form-control @error('password') is-invalid @enderror" 
                                               name="password" 
                                               required 
                                               autocomplete="current-password"
                                               placeholder="Masukkan kata sandi Anda">
                                        
                                        @error('password')
                                            <div class="invalid-feedback">
                                                <strong>{{ $message }}</strong>
                                            </div>
                                        @enderror
                                    </div>
                                    
                                    <!-- Remember Me -->
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="form-check">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       name="remember" 
                                                       id="remember" 
                                                       {{ old('remember') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="remember">
                                                    Ingat Saya
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <div class="mb-4">
                                        <button type="submit" class="btn btn-login w-100">
                                            <i class="fa fa-sign-in-alt me-2"></i>
                                            Masuk
                                        </button>
                                    </div>
                                
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Add smooth animations
    document.addEventListener('DOMContentLoaded', function() {
        // Add focus effects to form inputs
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                if (this.value === '') {
                    this.parentElement.classList.remove('focused');
                }
            });
        });
        
        // Add loading effect to submit button
        const loginForm = document.querySelector('.login-form');
        const submitButton = document.querySelector('.btn-login');
        
        loginForm.addEventListener('submit', function() {
            submitButton.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>Sedang Memproses...';
            submitButton.disabled = true;
        });
    });
</script>
@endpush