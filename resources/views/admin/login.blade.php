@extends('admin.layout')

@section('content')
<div class="login-page-wrapper">
    <!-- Animated Background Shapes -->
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>
    <div class="bg-shape shape-3"></div>

    <div class="login-container">
        <div class="login-glass-card">
            <div class="login-header">
                <div class="logo-animate">
                    <div class="logo-circle">
                        <i class="fas fa-fingerprint"></i>
                    </div>
                </div>
                <h1 class="animate-text">Portfolio Admin</h1>
                <p class="animate-subtext">Welcome back, {{ $setting->name ?? 'Admin' }}</p>
            </div>

            @if($errors->any())
                <div class="error-toast animate-fade">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" class="animate-form">
                @csrf
                <div class="input-group">
                    <label for="email">Email Address</label>
                    <div class="input-wrapper">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" id="email" required placeholder="admin@example.com">
                        <div class="input-highlight"></div>
                    </div>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" id="password" required placeholder="••••••••">
                        <div class="input-highlight"></div>
                    </div>
                </div>

                <button type="submit" class="login-submit-btn">
                    <span>Login</span>
                    <i class="fas fa-sign-in-alt"></i>
                </button>
            </form>

            <div class="login-footer animate-fade-slow">
                <p>&copy; {{ date('Y') }} {{ $setting->name ?? 'Portfolio' }} &bull; Admin Console</p>
            </div>
        </div>
    </div>
</div>

<style>
/* Global Wrapper */
.login-page-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: #fdfdfd;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    z-index: 1000;
}

/* Background Animations */
.bg-shape {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    z-index: 0;
    animation: float 20s infinite alternate;
}

.shape-1 {
    width: 500px;
    height: 500px;
    background: rgba(79, 70, 229, 0.08);
    top: -10%;
    left: -10%;
}

.shape-2 {
    width: 600px;
    height: 600px;
    background: rgba(139, 92, 246, 0.08);
    bottom: -15%;
    right: -10%;
    animation-delay: -5s;
}

.shape-3 {
    width: 300px;
    height: 300px;
    background: rgba(6, 182, 212, 0.08);
    top: 40%;
    right: 20%;
    animation-delay: -10s;
}

@keyframes float {
    0% { transform: translate(0, 0) scale(1); }
    100% { transform: translate(100px, 50px) scale(1.1); }
}

/* Card Styling */
.login-container {
    width: 100%;
    max-width: 460px;
    padding: 20px;
    position: relative;
    z-index: 1;
}

.login-glass-card {
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.8);
    border-radius: 32px;
    padding: 3.5rem 3rem;
    box-shadow: 
        0 20px 40px rgba(0, 0, 0, 0.05),
        inset 0 0 0 1px rgba(255, 255, 255, 0.5);
    animation: cardEntry 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
}

@keyframes cardEntry {
    0% { transform: translateY(30px); opacity: 0; }
    100% { transform: translateY(0); opacity: 1; }
}

.login-header {
    text-align: center;
    margin-bottom: 2.5rem;
}

.logo-circle {
    width: 64px;
    height: 64px;
    background: var(--primary);
    color: #fff;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
    animation: logoPulse 2s infinite;
}

@keyframes logoPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.login-header h1 {
    font-size: 1.85rem;
    font-weight: 800;
    color: #1a1a1a;
    letter-spacing: -0.5px;
    margin-bottom: 0.5rem;
}

.login-header p {
    color: #666;
    font-size: 0.95rem;
}

/* Inputs */
.input-group {
    margin-bottom: 1.75rem;
}

.input-group label {
    display: block;
    font-size: 0.85rem;
    font-weight: 700;
    color: #444;
    margin-bottom: 0.6rem;
    margin-left: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.input-wrapper {
    position: relative;
    border-radius: 14px;
    background: #fff;
    border: 1px solid #eef0f2;
    transition: all 0.3s;
    overflow: hidden;
}

.input-wrapper i {
    position: absolute;
    left: 1.15rem;
    top: 50%;
    transform: translateY(-50%);
    color: #a0aec0;
    transition: all 0.3s;
}

.input-wrapper input {
    width: 100%;
    padding: 1.15rem 1.15rem 1.15rem 3.25rem;
    border: none;
    background: transparent;
    font-size: 1rem;
    color: #1a1a1a;
    outline: none;
}

.input-highlight {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--primary);
    transition: width 0.3s ease;
}

.input-wrapper:focus-within {
    border-color: var(--primary);
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.08);
}

.input-wrapper:focus-within i {
    color: var(--primary);
}

.input-wrapper:focus-within .input-highlight {
    width: 100%;
}

/* Login Button */
.login-submit-btn {
    width: 100%;
    padding: 1.15rem;
    background: var(--primary);
    color: #fff;
    border: none;
    border-radius: 14px;
    font-size: 1.05rem;
    font-weight: 700;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
}

.login-submit-btn:hover {
    background: #4338ca;
    transform: translateY(-2px);
    box-shadow: 0 15px 30px rgba(79, 70, 229, 0.3);
}

.login-submit-btn:active {
    transform: translateY(0);
}

.login-submit-btn i {
    font-size: 0.85rem;
    transition: transform 0.3s;
}

.login-submit-btn:hover i {
    transform: translateX(4px);
}

/* Footer */
.login-footer {
    margin-top: 2.5rem;
    text-align: center;
    font-size: 0.75rem;
    color: #999;
}

/* Animation Utilities */
.animate-fade { animation: fadeIn 0.5s ease-out; }
.animate-fade-slow { animation: fadeIn 1s ease-out both; animation-delay: 0.5s; }

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.error-toast {
    background: #fef2f2;
    border: 1px solid #fee2e2;
    color: #ef4444;
    padding: 1rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.9rem;
    font-weight: 600;
}

@media (max-width: 480px) {
    .login-glass-card {
        padding: 2.5rem 1.5rem;
        border-radius: 24px;
    }
    
    .login-header h1 {
        font-size: 1.5rem;
    }
    
    .input-wrapper input {
        padding: 1rem 1rem 1rem 3rem;
    }
}
</style>
@endsection
