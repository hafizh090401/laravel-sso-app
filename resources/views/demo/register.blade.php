@extends('layouts.app')

@section('title', 'Register - SSO Demo')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12">
    <div class="w-full max-w-md">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl gradient-bg mb-4">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-800">Create an account</h1>
            <p class="text-slate-500 mt-2">Start your journey with us today</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 p-8">
            <!-- Error Messages -->
            <div id="error-message" class="hidden bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm"></div>
            <div id="validation-errors" class="hidden bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm"></div>

            <!-- Register Form -->
            <form id="register-form" class="space-y-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Full Name</label>
                    <input type="text" id="name" name="name" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800 placeholder-slate-400"
                        placeholder="John Doe">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                    <input type="email" id="email" name="email" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800 placeholder-slate-400"
                        placeholder="john@example.com">
                </div>

                <div>
                    <label for="username" class="block text-sm font-medium text-slate-700 mb-2">Username</label>
                    <input type="text" id="username" name="username" required pattern="[a-zA-Z0-9_-]+"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800 placeholder-slate-400"
                        placeholder="johndoe">
                    <p class="text-xs text-slate-400 mt-1.5">Letters, numbers, dashes and underscores only</p>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                    <input type="password" id="password" name="password" required minlength="8"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800 placeholder-slate-400"
                        placeholder="Minimum 8 characters">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-2">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800 placeholder-slate-400"
                        placeholder="Confirm your password">
                </div>

                <button type="submit" id="submit-btn"
                    class="w-full btn-primary text-white py-3 px-4 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                    Create Account
                </button>
            </form>

            <!-- Divider -->
            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-slate-200"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-slate-400">or continue with</span>
                </div>
            </div>

            <!-- Social Login -->
            <div class="grid grid-cols-2 gap-4">
                <a href="/api/v1/auth/google/redirect"
                    class="flex items-center justify-center px-4 py-3 border border-slate-200 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all group">
                    <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <span class="text-sm font-medium text-slate-600 group-hover:text-slate-800">Google</span>
                </a>
                <a href="/api/v1/auth/facebook/redirect"
                    class="flex items-center justify-center px-4 py-3 border border-slate-200 rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all group">
                    <svg class="w-5 h-5 mr-2" fill="#1877F2" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    <span class="text-sm font-medium text-slate-600 group-hover:text-slate-800">Facebook</span>
                </a>
            </div>
        </div>

        <!-- Footer -->
        <p class="mt-8 text-center text-sm text-slate-500">
            Already have an account?
            <a href="/demo/login" class="text-primary-600 hover:text-primary-700 font-medium">Sign in</a>
        </p>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('register-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('submit-btn');
        const errorDiv = document.getElementById('error-message');
        const validationDiv = document.getElementById('validation-errors');

        btn.disabled = true;
        btn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Creating account...';
        errorDiv.classList.add('hidden');
        validationDiv.classList.add('hidden');

        const password = document.getElementById('password').value;
        const passwordConfirmation = document.getElementById('password_confirmation').value;

        if (password !== passwordConfirmation) {
            validationDiv.textContent = 'Passwords do not match';
            validationDiv.classList.remove('hidden');
            btn.disabled = false;
            btn.textContent = 'Create Account';
            return;
        }

        try {
            const data = await apiRequest('/auth/register', {
                method: 'POST',
                body: JSON.stringify({
                    name: document.getElementById('name').value,
                    email: document.getElementById('email').value,
                    username: document.getElementById('username').value,
                    password: password,
                    password_confirmation: passwordConfirmation
                })
            });

            TokenManager.set(data.access_token);
            TokenManager.setUser(data.user);
            showToast('Account created successfully!');
            setTimeout(() => window.location.href = '/demo/dashboard', 500);
        } catch (error) {
            if (error.errors) {
                const errors = Object.values(error.errors).flat().join('<br>');
                validationDiv.innerHTML = errors;
                validationDiv.classList.remove('hidden');
            } else {
                errorDiv.textContent = error.error || error.message || 'Registration failed';
                errorDiv.classList.remove('hidden');
            }
            btn.disabled = false;
            btn.textContent = 'Create Account';
        }
    });

    // Redirect if already logged in
    if (TokenManager.get()) {
        window.location.href = '/demo/dashboard';
    }
</script>
@endsection
