@extends('layouts.app')

@section('title', 'Mess Settings - MessMeal')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold"><span class="text-gradient">Mess Settings</span></h2>
        <p class="text-secondary">Update your mess profile and code</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="glass-card p-5">
            <h4 class="fw-bold mb-4">
                <i class="fa-solid fa-hotel text-primary me-2"></i> Update Mess Details
            </h4>

            <form action="{{ route('mess.settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Mess ID Code (Readonly) -->
                <div class="mb-4">
                    <label class="form-label">Mess ID Code (For members to join)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 text-secondary border-color">
                            <i class="fa-solid fa-hashtag"></i>
                        </span>
                        <input 
                            type="text" 
                            class="form-control border-start-0 text-primary fw-mono" 
                            value="MESS-{{ str_pad($mess->id, 5, '0', STR_PAD_LEFT) }}" 
                            readonly
                        >
                    </div>
                    <span class="text-secondary small mt-1 d-block">Share this code with your members so they can link their accounts to this mess.</span>
                </div>

                <!-- Mess Name -->
                <div class="mb-4">
                    <label for="name" class="form-label">Mess Name</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name', $mess->name) }}" 
                        v-model="name"
                        required
                    >
                    @error('name')
                        <div class="text-danger small mt-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Address -->
                <div class="mb-4">
                    <label for="address" class="form-label">Address</label>
                    <textarea 
                        id="address" 
                        name="address" 
                        class="form-control @error('address') is-invalid @enderror" 
                        rows="4" 
                        v-model="address"
                    >{{ old('address', $mess->address) }}</textarea>
                    @error('address')
                        <div class="text-danger small mt-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn glow-btn-primary w-100 py-3">
                    <i class="fa-solid fa-save me-2"></i> Save Settings
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const settingsApp = createApp({
        setup() {
            const name = ref("{{ old('name', $mess->name) }}");
            const address = ref("{{ old('address', $mess->address) }}");

            return {
                name,
                address
            };
        }
    });
    settingsApp.use(pinia);
    settingsApp.mount('#app');
</script>
@endsection
