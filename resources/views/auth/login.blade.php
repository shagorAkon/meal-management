@extends('layouts.app')

@section('title', 'Login - MessMeal')

@section('content')
<div class="row justify-content-center align-items-center min-vh-75">
    <div class="col-md-5">
        <div class="glass-card p-5">
            <div class="text-center mb-4">
                <i class="fa-solid fa-utensils text-gradient fs-1 mb-2"></i>
                <h3 class="fw-bold">Welcome Back</h3>
                <p class="text-secondary">Sign in to manage your mess meals and expenses</p>
            </div>

            <form action="{{ route('login') }}" method="POST" @submit="handleSubmit">
                @csrf

                <!-- Email Address -->
                <div class="mb-4">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 text-secondary border-color">
                            <i class="fa-regular fa-envelope"></i>
                        </span>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-control border-start-0 @error('email') is-invalid @enderror" 
                            placeholder="name@example.com" 
                            value="{{ old('email') }}" 
                            v-model="email" 
                            required 
                            autofocus
                        >
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label for="password" class="form-label mb-0">Password</label>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 text-secondary border-color">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control border-start-0 @error('password') is-invalid @enderror" 
                            placeholder="Enter password" 
                            v-model="password" 
                            required
                        >
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="mb-4 form-check">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input bg-transparent border-color" v-model="remember">
                    <label class="form-check-label text-secondary small" for="remember">Remember me on this device</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn glow-btn-primary w-100 py-3 mb-3">
                    <i class="fa-solid fa-sign-in-alt me-2"></i> Log In
                </button>

                <!-- Redirect to register -->
                <div class="text-center">
                    <span class="text-secondary small">Don't have an account? </span>
                    <a href="{{ route('register') }}" class="text-primary fw-medium small text-decoration-none">Create an Account</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const loginApp = createApp({
        setup() {
            const email = ref("{{ old('email') }}");
            const password = ref('');
            const remember = ref(false);

            const handleSubmit = (e) => {
                // Let the browser submit but perform optional preprocessing here
            };

            return {
                email,
                password,
                remember,
                handleSubmit
            };
        }
    });
    loginApp.use(pinia);
    loginApp.mount('#app');
</script>
@endsection
