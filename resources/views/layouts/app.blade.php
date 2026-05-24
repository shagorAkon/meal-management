<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Meal Management System')</title>
    
    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="{{ asset('css/app-custom.css') }}" rel="stylesheet">
    
    <!-- Vue 3 and Pinia CDN -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://unpkg.com/vue-demi"></script>
    <script src="https://unpkg.com/pinia"></script>
    
    @yield('styles')
</head>
<body>
    <div id="app" class="d-flex flex-column min-vh-100">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark navbar-glass sticky-top">
            <div class="container">
                <a class="navbar-brand fw-bold fs-4 d-flex align-items-center" href="{{ url('/') }}">
                    <i class="fa-solid fa-utensils text-primary me-2"></i>
                    <span class="text-gradient">MessMeal</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('dashboard') ? 'active' : '' }} me-3" href="{{ route('dashboard') }}">
                                    <i class="fa-solid fa-chart-line me-1"></i> Dashboard
                                </a>
                            </li>
                            @if(Auth::user()->hasRole('manager'))
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::is('rooms.*') ? 'active' : '' }} me-3" href="{{ route('rooms.index') }}">
                                        <i class="fa-solid fa-door-open me-1"></i> Rooms & Seats
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::is('members.*') ? 'active' : '' }} me-3" href="{{ route('members.index') }}">
                                        <i class="fa-solid fa-users me-1"></i> Members
                                    </a>
                                </li>
                            @endif
                            @if(Auth::user()->hasPermission('manage_meals'))
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::is('meals.*') ? 'active' : '' }} me-3" href="{{ route('meals.index') }}">
                                        <i class="fa-solid fa-cutlery me-1"></i> Daily Meals
                                    </a>
                                </li>
                            @endif
                            @if(Auth::user()->hasPermission('manage_expenses'))
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::is('expenses.*') ? 'active' : '' }} me-3" href="{{ route('expenses.index') }}">
                                        <i class="fa-solid fa-wallet me-1"></i> Bazaar & Expenses
                                    </a>
                                </li>
                            @endif
                            @if(Auth::user()->hasRole('manager'))
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::is('payments.*') ? 'active' : '' }} me-3" href="{{ route('payments.index') }}">
                                        <i class="fa-solid fa-money-bill-transfer me-1"></i> Deposits
                                    </a>
                                </li>
                            @endif
                            @if(Auth::user()->mess)
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::is('notices.*') ? 'active' : '' }} me-3" href="{{ route('notices.index') }}">
                                        <i class="fa-regular fa-clipboard me-1"></i> Notices
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::is('complaints.*') ? 'active' : '' }} me-3" href="{{ route('complaints.index') }}">
                                        <i class="fa-solid fa-bullhorn me-1"></i> Complaints
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::is('inventory.*') ? 'active' : '' }} me-3" href="{{ route('inventory.index') }}">
                                        <i class="fa-solid fa-boxes-stacked me-1"></i> Inventory
                                    </a>
                                </li>
                            @endif
                            @if(Auth::user()->hasRole('manager'))
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::is('accounting.*') ? 'active' : '' }} me-3" href="{{ route('accounting.index') }}">
                                        <i class="fa-solid fa-calculator me-1"></i> Accounting
                                    </a>
                                </li>
                            @endif
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle text-light fw-medium d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fa-regular fa-user-circle fs-5 me-2"></i>
                                    {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end glass-card border-secondary text-light p-2 mt-2">
                                    @if(Auth::user()->hasRole('manager'))
                                        <li>
                                            <a class="dropdown-item text-light border-0 bg-transparent rounded" href="{{ route('mess.settings') }}">
                                                <i class="fa-solid fa-hotel me-2"></i> Mess Settings
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider border-secondary"></li>
                                    @endif
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger border-0 bg-transparent rounded">
                                                <i class="fa-solid fa-sign-out-alt me-2"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link text-light me-3" href="{{ route('login') }}">Login</a>
                            </li>
                            <li class="nav-item">
                                <a class="btn glow-btn-primary px-4 py-2" href="{{ route('register') }}">Get Started</a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-grow-1 py-4">
            <div class="container fade-in-up">
                <!-- Session Alerts -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show glass-card border-success text-light mb-4" role="alert">
                        <i class="fa-solid fa-circle-check text-success me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show glass-card border-danger text-light mb-4" role="alert">
                        <i class="fa-solid fa-circle-exclamation text-danger me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="py-4 mt-auto border-top border-secondary text-center text-secondary">
            <div class="container">
                <p class="mb-0">&copy; {{ date('Y') }} MessMeal Management. Crafted for Bangladeshi Messes.</p>
            </div>
        </footer>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Global Vue & Pinia Context Initialization -->
    <script>
        const { createPinia, defineStore } = Pinia;
        const { createApp, ref, computed, onMounted } = Vue;

        // Custom Encrypted LocalStorage persistence layer
        const EncryptedStorage = {
            key: 'mess_meal_security_salt_2026',
            encrypt(data) {
                const str = JSON.stringify(data);
                let result = '';
                for (let i = 0; i < str.length; i++) {
                    result += String.fromCharCode(str.charCodeAt(i) ^ this.key.charCodeAt(i % this.key.length));
                }
                return btoa(unescape(encodeURIComponent(result)));
            },
            decrypt(ciphertext) {
                try {
                    const decoded = decodeURIComponent(escape(atob(ciphertext)));
                    let result = '';
                    for (let i = 0; i < decoded.length; i++) {
                        result += String.fromCharCode(decoded.charCodeAt(i) ^ this.key.charCodeAt(i % this.key.length));
                    }
                    return JSON.parse(result);
                } catch (e) {
                    return null;
                }
            },
            setItem(name, val) {
                localStorage.setItem(name, this.encrypt(val));
            },
            getItem(name) {
                const item = localStorage.getItem(name);
                return item ? this.decrypt(item) : null;
            }
        };

        const pinia = createPinia();
    </script>

    @yield('scripts')
</body>
</html>
