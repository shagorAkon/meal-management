@extends('layouts.app')

@section('title', 'Register - MessMeal')

@section('content')
<div class="row justify-content-center align-items-center min-vh-75 my-4">
    <div class="col-md-6 col-lg-5">
        <div class="glass-card p-5">
            <div class="text-center mb-4">
                <i class="fa-solid fa-user-plus text-gradient fs-1 mb-2"></i>
                <h3 class="fw-bold">Create Account</h3>
                <p class="text-secondary">Join MessMeal to automate your mess operations</p>
            </div>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        placeholder="Enter full name" 
                        value="{{ old('name') }}" 
                        v-model="name"
                        required
                    >
                    @error('name')
                        <div class="text-danger small mt-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        placeholder="name@example.com" 
                        value="{{ old('email') }}" 
                        v-model="email"
                        required
                    >
                    @error('email')
                        <div class="text-danger small mt-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input 
                        type="text" 
                        id="phone" 
                        name="phone" 
                        class="form-control @error('phone') is-invalid @enderror" 
                        placeholder="e.g. 01700000000" 
                        value="{{ old('phone') }}" 
                        v-model="phone"
                        required
                    >
                    @error('phone')
                        <div class="text-danger small mt-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Role Selection -->
                <div class="mb-3">
                    <label class="form-label d-block">Who are you?</label>
                    <div class="d-flex gap-3">
                        <div class="flex-fill">
                            <input 
                                type="radio" 
                                class="btn-check" 
                                name="role_slug" 
                                id="role_manager" 
                                value="manager" 
                                v-model="roleSlug" 
                                checked
                            >
                            <label class="btn btn-outline-primary w-100 py-3 d-flex flex-column align-items-center" for="role_manager">
                                <i class="fa-solid fa-user-tie mb-2 fs-4"></i>
                                <span>Mess Manager</span>
                            </label>
                        </div>
                        <div class="flex-fill">
                            <input 
                                type="radio" 
                                class="btn-check" 
                                name="role_slug" 
                                id="role_member" 
                                value="member" 
                                v-model="roleSlug"
                            >
                            <label class="btn btn-outline-primary w-100 py-3 d-flex flex-column align-items-center" for="role_member">
                                <i class="fa-solid fa-users mb-2 fs-4"></i>
                                <span>Mess Member</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Dynamic inputs based on role selection -->
                <div class="mb-3 fade-in-up" v-if="roleSlug === 'manager'">
                    <label for="mess_name" class="form-label">Create a New Mess</label>
                    <input 
                        type="text" 
                        id="mess_name" 
                        name="mess_name" 
                        class="form-control @error('mess_name') is-invalid @enderror" 
                        placeholder="Enter mess/hostel name" 
                        value="{{ old('mess_name') }}"
                        v-model="messName"
                        :required="roleSlug === 'manager'"
                    >
                    @error('mess_name')
                        <div class="text-danger small mt-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3 fade-in-up" v-if="roleSlug === 'member'">
                    <label for="mess_id" class="form-label">Select Mess to Join</label>
                    <select 
                        id="mess_id" 
                        name="mess_id" 
                        class="form-select form-control @error('mess_id') is-invalid @enderror" 
                        v-model="messId"
                        :required="roleSlug === 'member'"
                    >
                        <option value="">-- Choose Mess --</option>
                        @foreach($messes as $m)
                            <option value="{{ $m->id }}">{{ $m->name }}</option>
                        @endforeach
                    </select>
                    @error('mess_id')
                        <div class="text-danger small mt-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        placeholder="Min 6 characters" 
                        v-model="password"
                        required
                    >
                    @error('password')
                        <div class="text-danger small mt-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Password Confirmation -->
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        class="form-control" 
                        placeholder="Re-enter password" 
                        v-model="passwordConfirmation"
                        required
                    >
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn glow-btn-primary w-100 py-3 mb-3">
                    <i class="fa-solid fa-user-plus me-2"></i> Register
                </button>

                <!-- Redirect to login -->
                <div class="text-center">
                    <span class="text-secondary small">Already have an account? </span>
                    <a href="{{ route('login') }}" class="text-primary fw-medium small text-decoration-none">Log In</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const registerApp = createApp({
        setup() {
            const name = ref("{{ old('name') }}");
            const email = ref("{{ old('email') }}");
            const phone = ref("{{ old('phone') }}");
            const roleSlug = ref("{{ old('role_slug', 'manager') }}");
            const messName = ref("{{ old('mess_name') }}");
            const messId = ref("{{ old('mess_id') }}");
            const password = ref('');
            const passwordConfirmation = ref('');

            return {
                name,
                email,
                phone,
                roleSlug,
                messName,
                messId,
                password,
                passwordConfirmation
            };
        }
    });
    registerApp.use(pinia);
    registerApp.mount('#app');
</script>
@endsection
