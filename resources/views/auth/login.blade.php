@extends('auth.layouts.app')

@section('content')
<!-- <div class="main restaurant-login-bg"> -->
    <section class="sign-in">
        <div class="container">
            <div class="signin-content">
                <!-- Left Side - Restaurant Image & Branding -->
                <div class="signin-image">
                    <div class="restaurant-branding">
                        <div class="logo-container">
                            <i class="zmdi zmdi-cutlery restaurant-icon"></i>
                            <h1 class="restaurant-name">Delicious</h1>
                            <p class="restaurant-tagline">Fine Dining Experience</p>
                        </div>
                        <div class="restaurant-features">
                            <div class="feature-item">
                                <i class="zmdi zmdi-check-circle"></i>
                                <span>Easy Table Booking</span>
                            </div>
                            <div class="feature-item">
                                <i class="zmdi zmdi-check-circle"></i>
                                <span>Premium Service</span>
                            </div>
                            <div class="feature-item">
                                <i class="zmdi zmdi-check-circle"></i>
                                <span>Authentic Cuisine</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Login Form -->
                <div class="signin-form">
                    <div class="form-header">
                        <h2 class="form-title">Staff Login</h2>
                        <p class="form-subtitle">Welcome back! Please sign in to your account</p>
                    </div>

                    @if(session('message'))
                        <div class="alert alert-warning">
                            <i class="zmdi zmdi-info"></i>
                            {{ session('message') }}
                        </div>
                    @endif

                    <form action="" method="POST" class="login-form" id="login-form">
                        @csrf
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-container">
                                <i class="zmdi zmdi-email input-icon"></i>
                                <input type="email" name="email" id="email" placeholder="Enter your email" autofocus required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-container">
                                <i class="zmdi zmdi-lock input-icon"></i>
                                <input type="password" name="password" id="password" placeholder="Enter your password" required>
                                <i class="zmdi zmdi-eye password-toggle" onclick="togglePassword()"></i>
                            </div>
                        </div>

                        <div class="form-options">
                            <label class="remember-me">
                                <input type="checkbox" name="remember">
                                <span class="checkmark"></span>
                                Remember me
                            </label>
                            <a href="#" class="forgot-password">Forgot Password?</a>
                        </div>

                        <div class="form-group form-button">
                            <button type="submit" name="signin" id="signin" class="form-submit">
                                <span>Sign In</span>
                                <i class="zmdi zmdi-arrow-right"></i>
                            </button>
                        </div>
                    </form>

                    <div class="form-footer">
                        <p>Need help? <a href="#" class="support-link">Contact Support</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!-- </div> -->

<style>
/* Restaurant Login Styles */
.restaurant-login-bg {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    position: relative;
}

.restaurant-login-bg::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="%23ffffff08" points="0,1000 1000,0 1000,1000"/></svg>');
    background-size: cover;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    position: relative;
    z-index: 1;
}

.signin-content {
    display: flex;
    align-items: center;
    min-height: 80vh;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    overflow: hidden;
    backdrop-filter: blur(10px);
}

/* Left Side - Restaurant Branding */
.signin-image {
    flex: 1;
    background: linear-gradient(45deg, #ff6b6b, #ee5a24);
    padding: 60px 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    position: relative;
}

.signin-image::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="%23ffffff20"/><circle cx="80" cy="40" r="3" fill="%23ffffff15"/><circle cx="40" cy="80" r="1" fill="%23ffffff25"/></svg>');
    background-size: 100px 100px;
}

.restaurant-branding {
    text-align: center;
    position: relative;
    z-index: 1;
}

.logo-container {
    margin-bottom: 40px;
}

.restaurant-icon {
    font-size: 60px;
    margin-bottom: 20px;
    display: block;
    color: #fff;
}

.restaurant-name {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0 0 10px 0;
    letter-spacing: -1px;
}

.restaurant-tagline {
    font-size: 1.1rem;
    opacity: 0.9;
    margin: 0;
    font-weight: 300;
}

.restaurant-features {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-top: 40px;
}

.feature-item {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    font-size: 1rem;
    opacity: 0.95;
}

.feature-item i {
    font-size: 18px;
    color: #4ade80;
}

/* Right Side - Login Form */
.signin-form {
    flex: 1;
    padding: 60px 50px;
    background: white;
}

.form-header {
    text-align: center;
    margin-bottom: 40px;
}

.form-title {
    font-size: 2.2rem;
    font-weight: 700;
    color: #2d3748;
    margin: 0 0 10px 0;
    letter-spacing: -0.5px;
}

.form-subtitle {
    color: #718096;
    font-size: 1rem;
    margin: 0;
}

.alert {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fef3cd;
    color: #997404;
    border: 1px solid #fde047;
}

.form-group {
    margin-bottom: 25px;
}

.form-label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #374151;
    font-size: 0.95rem;
}

.input-container {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 15px;
    color: #9ca3af;
    font-size: 18px;
    z-index: 2;
}

.input-container input {
    width: 100%;
    padding: 15px 15px 15px 45px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f9fafb;
}

.input-container input:focus {
    outline: none;
    border-color: #667eea;
    background: white;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.password-toggle {
    position: absolute;
    right: 15px;
    cursor: pointer;
    color: #9ca3af;
    font-size: 18px;
    z-index: 2;
    transition: color 0.3s ease;
}

.password-toggle:hover {
    color: #667eea;
}

.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.remember-me {
    display: flex;
    align-items: center;
    cursor: pointer;
    font-size: 0.95rem;
    color: #374151;
}

.remember-me input {
    margin-right: 8px;
}

.forgot-password {
    color: #667eea;
    text-decoration: none;
    font-size: 0.95rem;
    font-weight: 500;
    transition: color 0.3s ease;
}

.forgot-password:hover {
    color: #5a67d8;
}

.form-submit {
    width: 100%;
    padding: 15px 30px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    text-transform: none;
}

.form-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

.form-submit:active {
    transform: translateY(0);
}

.form-footer {
    text-align: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}

.support-link {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
}

.support-link:hover {
    color: #5a67d8;
}

/* Responsive Design */
@media (max-width: 768px) {
    .signin-content {
        flex-direction: column;
        margin: 10px;
    }
    
    .signin-image {
        padding: 40px 30px;
    }
    
    .signin-form {
        padding: 40px 30px;
    }
    
    .restaurant-name {
        font-size: 2rem;
    }
    
    .form-title {
        font-size: 1.8rem;
    }
    
    .restaurant-features {
        margin-top: 30px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 10px;
    }
    
    .signin-form {
        padding: 30px 20px;
    }
    
    .signin-image {
        padding: 30px 20px;
    }
}
</style>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.querySelector('.password-toggle');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('zmdi-eye');
        toggleIcon.classList.add('zmdi-eye-off');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('zmdi-eye-off');
        toggleIcon.classList.add('zmdi-eye');
    }
}

// Form validation and smooth interactions
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('login-form');
    const inputs = form.querySelectorAll('input[required]');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '') {
                this.style.borderColor = '#ef4444';
            } else {
                this.style.borderColor = '#10b981';
            }
        });
        
        input.addEventListener('focus', function() {
            this.style.borderColor = '#667eea';
        });
    });
});
</script>
@endsection