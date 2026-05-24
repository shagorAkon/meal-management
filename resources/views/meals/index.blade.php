@extends('layouts.app')

@section('title', 'Daily Meals - MessMeal')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold"><span class="text-gradient">Daily Meal Sheet</span></h2>
        <p class="text-secondary">Track member meals and guest entries for each calendar day</p>
    </div>
    
    <!-- Lock / Unlock Button -->
    <div class="col-md-6 text-md-end">
        <form action="{{ route('meals.toggle-status', $meal->id) }}" method="POST" class="d-inline">
            @csrf
            @method('PUT')
            <button type="submit" class="btn {{ $meal->status === 'open' ? 'btn-outline-danger' : 'btn-outline-success' }} px-4 py-2">
                @if($meal->status === 'open')
                    <i class="fa-solid fa-lock me-2"></i> Lock Meal Sheet
                @else
                    <i class="fa-solid fa-lock-open me-2"></i> Unlock Meal Sheet
                @endif
            </button>
        </form>
    </div>
</div>

<div class="row mb-4">
    <!-- Date picker card -->
    <div class="col-md-4">
        <div class="glass-card p-4 h-100">
            <h5 class="fw-bold mb-3 text-secondary"><i class="fa-solid fa-calendar-day me-2"></i> Select Date</h5>
            <form action="{{ route('meals.index') }}" method="GET" id="dateForm">
                <input 
                    type="date" 
                    name="date" 
                    class="form-control form-control-lg mb-3" 
                    value="{{ $date }}" 
                    onchange="document.getElementById('dateForm').submit();"
                >
            </form>
            <div class="d-flex align-items-center">
                <span class="badge {{ $meal->status === 'open' ? 'bg-success-subtle text-success border border-success' : 'bg-danger-subtle text-danger border border-danger' }} px-3 py-2 rounded-pill">
                    <i class="fa-solid {{ $meal->status === 'open' ? 'fa-lock-open' : 'fa-lock' }} me-1"></i>
                    {{ ucfirst($meal->status) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Daily Stats Card -->
    <div class="col-md-8">
        <div class="glass-card p-4 h-100">
            <h5 class="fw-bold mb-3 text-secondary"><i class="fa-solid fa-chart-pie me-2"></i> Daily Summary</h5>
            <div class="row text-center g-3">
                <div class="col-4 border-end border-color">
                    <span class="text-secondary small d-block">Breakfast Total</span>
                    <span class="fs-3 fw-bold text-primary">@{{ totals.breakfast }}</span>
                </div>
                <div class="col-4 border-end border-color">
                    <span class="text-secondary small d-block">Lunch Total</span>
                    <span class="fs-3 fw-bold text-success">@{{ totals.lunch }}</span>
                </div>
                <div class="col-4">
                    <span class="text-secondary small d-block">Dinner Total</span>
                    <span class="fs-3 fw-bold text-warning">@{{ totals.dinner }}</span>
                </div>
            </div>
            <div class="text-center mt-3 border-top border-color pt-2">
                <span class="text-secondary small">Combined Total (Meals + Guests): </span>
                <span class="fw-bold text-light fs-5">@{{ totals.grandTotal }}</span>
            </div>
        </div>
    </div>
</div>

<div class="glass-card p-4 mb-5">
    @if($meal->mealEntries->isEmpty())
        <div class="text-center py-5 text-secondary">
            <i class="fa-solid fa-users-slash fs-2 mb-3"></i>
            <p>No active members found to generate meal entries. Please add active members first.</p>
        </div>
    @else
        <!-- Locked overlay message -->
        @if($meal->status === 'closed')
            <div class="alert alert-danger glass-card border-danger text-light mb-4" role="alert">
                <i class="fa-solid fa-circle-exclamation text-danger me-2"></i>
                This meal sheet is **locked**. Re-open it using the button above to make changes.
            </div>
        @endif

        <form action="{{ route('meals.update', $meal->id) }}" method="POST" id="mealForm">
            @csrf
            @method('PUT')
            
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle border-color mb-4">
                    <thead>
                        <tr class="text-secondary border-bottom border-color text-center">
                            <th scope="col" class="text-start">Member Name</th>
                            <th scope="col" style="width: 15%">Breakfast</th>
                            <th scope="col" style="width: 15%">Lunch</th>
                            <th scope="col" style="width: 15%">Dinner</th>
                            <th scope="col" style="width: 15%">Guest Breakfast</th>
                            <th scope="col" style="width: 15%">Guest Lunch</th>
                            <th scope="col" style="width: 15%">Guest Dinner</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="entry in entries" :key="entry.id" class="border-bottom border-color text-center">
                            <td class="text-start">
                                <span class="fw-semibold text-light">@{{ entry.member.name }}</span>
                                <span class="text-secondary d-block small" v-if="entry.member.room">
                                    Room @{{ entry.member.room.room_no }}
                                </span>
                            </td>
                            
                            <!-- Breakfast -->
                            <td>
                                <div class="d-flex align-items-center justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 border-color" @click="decrement(entry, 'breakfast')" :disabled="isClosed">-</button>
                                    <input 
                                        type="number" 
                                        step="0.5" 
                                        :name="'entries[' + entry.id + '][breakfast]'" 
                                        class="form-control form-control-sm text-center mx-2 border-0 bg-transparent text-light fw-bold" 
                                        style="width: 50px;" 
                                        v-model.number="entry.breakfast"
                                        :readonly="isClosed"
                                    >
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 border-color" @click="increment(entry, 'breakfast')" :disabled="isClosed">+</button>
                                </div>
                            </td>

                            <!-- Lunch -->
                            <td>
                                <div class="d-flex align-items-center justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 border-color" @click="decrement(entry, 'lunch')" :disabled="isClosed">-</button>
                                    <input 
                                        type="number" 
                                        step="0.5" 
                                        :name="'entries[' + entry.id + '][lunch]'" 
                                        class="form-control form-control-sm text-center mx-2 border-0 bg-transparent text-light fw-bold" 
                                        style="width: 50px;" 
                                        v-model.number="entry.lunch"
                                        :readonly="isClosed"
                                    >
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 border-color" @click="increment(entry, 'lunch')" :disabled="isClosed">+</button>
                                </div>
                            </td>

                            <!-- Dinner -->
                            <td>
                                <div class="d-flex align-items-center justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 border-color" @click="decrement(entry, 'dinner')" :disabled="isClosed">-</button>
                                    <input 
                                        type="number" 
                                        step="0.5" 
                                        :name="'entries[' + entry.id + '][dinner]'" 
                                        class="form-control form-control-sm text-center mx-2 border-0 bg-transparent text-light fw-bold" 
                                        style="width: 50px;" 
                                        v-model.number="entry.dinner"
                                        :readonly="isClosed"
                                    >
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 border-color" @click="increment(entry, 'dinner')" :disabled="isClosed">+</button>
                                </div>
                            </td>

                            <!-- Guest Breakfast -->
                            <td>
                                <div class="d-flex align-items-center justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 border-color" @click="decrement(entry, 'guest_breakfast')" :disabled="isClosed">-</button>
                                    <input 
                                        type="number" 
                                        step="0.5" 
                                        :name="'entries[' + entry.id + '][guest_breakfast]'" 
                                        class="form-control form-control-sm text-center mx-2 border-0 bg-transparent text-secondary" 
                                        style="width: 50px;" 
                                        v-model.number="entry.guest_breakfast"
                                        :readonly="isClosed"
                                    >
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 border-color" @click="increment(entry, 'guest_breakfast')" :disabled="isClosed">+</button>
                                </div>
                            </td>

                            <!-- Guest Lunch -->
                            <td>
                                <div class="d-flex align-items-center justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 border-color" @click="decrement(entry, 'guest_lunch')" :disabled="isClosed">-</button>
                                    <input 
                                        type="number" 
                                        step="0.5" 
                                        :name="'entries[' + entry.id + '][guest_lunch]'" 
                                        class="form-control form-control-sm text-center mx-2 border-0 bg-transparent text-secondary" 
                                        style="width: 50px;" 
                                        v-model.number="entry.guest_lunch"
                                        :readonly="isClosed"
                                    >
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 border-color" @click="increment(entry, 'guest_lunch')" :disabled="isClosed">+</button>
                                </div>
                            </td>

                            <!-- Guest Dinner -->
                            <td>
                                <div class="d-flex align-items-center justify-content-center">
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 border-color" @click="decrement(entry, 'guest_dinner')" :disabled="isClosed">-</button>
                                    <input 
                                        type="number" 
                                        step="0.5" 
                                        :name="'entries[' + entry.id + '][guest_dinner]'" 
                                        class="form-control form-control-sm text-center mx-2 border-0 bg-transparent text-secondary" 
                                        style="width: 50px;" 
                                        v-model.number="entry.guest_dinner"
                                        :readonly="isClosed"
                                    >
                                    <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-1 border-color" @click="increment(entry, 'guest_dinner')" :disabled="isClosed">+</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Submit changes -->
            <div class="text-end" v-if="!isClosed">
                <button type="submit" class="btn glow-btn-primary px-5 py-3">
                    <i class="fa-solid fa-save me-2"></i> Save Changes
                </button>
            </div>
        </form>
    @endif
</div>
@endsection

@section('scripts')
<script>
    const mealSheetData = @json($meal->mealEntries);
    const isSheetClosed = "{{ $meal->status === 'closed' }}";

    const mealsApp = createApp({
        setup() {
            const entries = ref(mealSheetData);
            const isClosed = ref(isSheetClosed === '1' || isSheetClosed === 'true');

            // Quick increment/decrement helper (0.5 steps)
            const increment = (entry, field) => {
                const current = entry[field] || 0;
                entry[field] = parseFloat((current + 0.5).toFixed(2));
            };

            const decrement = (entry, field) => {
                const current = entry[field] || 0;
                if (current > 0) {
                    entry[field] = parseFloat((current - 0.5).toFixed(2));
                }
            };

            // Totals computation
            const totals = computed(() => {
                let breakfast = 0;
                let lunch = 0;
                let dinner = 0;
                let guestBreakfast = 0;
                let guestLunch = 0;
                let guestDinner = 0;

                entries.value.forEach(e => {
                    breakfast += parseFloat(e.breakfast || 0);
                    lunch += parseFloat(e.lunch || 0);
                    dinner += parseFloat(e.dinner || 0);
                    guestBreakfast += parseFloat(e.guest_breakfast || 0);
                    guestLunch += parseFloat(e.guest_lunch || 0);
                    guestDinner += parseFloat(e.guest_dinner || 0);
                });

                const totalBreakfast = breakfast + guestBreakfast;
                const totalLunch = lunch + guestLunch;
                const totalDinner = dinner + guestDinner;

                return {
                    breakfast: totalBreakfast.toFixed(1),
                    lunch: totalLunch.toFixed(1),
                    dinner: totalDinner.toFixed(1),
                    grandTotal: (totalBreakfast + totalLunch + totalDinner).toFixed(1)
                };
            });

            return {
                entries,
                isClosed,
                increment,
                decrement,
                totals
            };
        }
    });
    mealsApp.use(pinia);
    mealsApp.mount('#app');
</script>
@endsection
