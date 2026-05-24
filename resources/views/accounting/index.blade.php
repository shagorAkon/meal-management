@extends('layouts.app')

@section('title', 'Accounting & Closings - MessMeal')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <h2 class="fw-bold"><span class="text-gradient">Accounting & Closings</span></h2>
        <p class="text-secondary">Perform monthly closures, review costs, and generate invoices</p>
    </div>
    
    <!-- Month Selection -->
    <div class="col-md-6 text-md-end">
        <form action="{{ route('accounting.index') }}" method="GET" id="monthForm" class="d-inline-block">
            <div class="input-group">
                <span class="input-group-text bg-transparent text-secondary border-color"><i class="fa-solid fa-calendar"></i></span>
                <input 
                    type="month" 
                    name="month" 
                    class="form-control" 
                    value="{{ $month }}" 
                    onchange="document.getElementById('monthForm').submit();"
                >
            </div>
        </form>
    </div>
</div>

<!-- Main Display -->
<div class="row g-4">
    <!-- Summary Metrics -->
    <div class="col-lg-4">
        <!-- Status Card -->
        <div class="glass-card p-4 mb-4">
            <h5 class="fw-bold mb-3 text-secondary">Month Status</h5>
            @if($isClosed)
                <div class="alert alert-danger glass-card border-danger text-light mb-0" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-lock text-danger fs-3 me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Closed & Frozen</h6>
                            <span class="small text-secondary">All entries for this month are locked.</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 text-center">
                    <a 
                        href="{{ route('accounting.invoice', $closing->id) }}" 
                        class="btn glow-btn-primary w-100 py-3" 
                        target="_blank"
                    >
                        <i class="fa-solid fa-print me-2"></i> View Printable Ledger
                    </a>
                </div>
            @else
                <div class="alert alert-success glass-card border-success text-light mb-0" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-lock-open text-success fs-3 me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-1">Live Estimation</h6>
                            <span class="small text-secondary">Values are computed in real-time.</span>
                        </div>
                    </div>
                </div>
                
                <!-- Close Month Form -->
                <div class="mt-4">
                    <form action="{{ route('accounting.close') }}" method="POST" onsubmit="return confirm('WARNING: Closing the month will lock all meals and bazaar expenses logged under this month. This operation is permanent. Proceed?')">
                        @csrf
                        <input type="hidden" name="month" value="{{ $month }}">
                        <button type="submit" class="btn glow-btn-primary w-100 py-3">
                            <i class="fa-solid fa-lock me-2"></i> Close Month & Lock
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Historical closings list -->
        <div class="glass-card p-4">
            <h5 class="fw-bold mb-3 text-secondary"><i class="fa-solid fa-history me-2"></i> Closed Months</h5>
            @if($closedMonths->isEmpty())
                <span class="text-secondary small">No closed months yet.</span>
            @else
                <ul class="list-group list-group-flush">
                    @foreach($closedMonths as $cm)
                        <li class="list-group-item list-group-item-custom px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-semibold">{{ date('F Y', strtotime($cm->month . '-01')) }}</span>
                                <span class="text-secondary d-block small">Rate: BDT {{ number_format($cm->meal_rate, 2) }}</span>
                            </div>
                            <a href="{{ route('accounting.index', ['month' => $cm->month]) }}" class="btn btn-sm btn-outline-primary">
                                View
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <!-- Ledger Table -->
    <div class="col-lg-8">
        <!-- Stats Summary -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="glass-card p-3 text-center">
                    <span class="text-secondary small d-block mb-1">Total Meals</span>
                    <h4 class="fw-bold text-primary mb-0">
                        {{ $isClosed ? number_format($closing->total_meals, 1) : number_format($totalMeals, 1) }}
                    </h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-3 text-center">
                    <span class="text-secondary small d-block mb-1">Total Expenses</span>
                    <h4 class="fw-bold text-success mb-0">
                        BDT {{ $isClosed ? number_format($closing->total_expenses, 2) : number_format($totalExpenses, 2) }}
                    </h4>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-3 text-center">
                    <span class="text-secondary small d-block mb-1">Calculated Meal Rate</span>
                    <h4 class="fw-bold text-warning mb-0">
                        BDT {{ $isClosed ? number_format($closing->meal_rate, 4) : number_format($mealRate, 4) }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="glass-card p-4">
            <h4 class="fw-bold mb-4">
                <i class="fa-solid fa-calculator text-primary me-2"></i> 
                {{ $isClosed ? 'Immutable Dues Ledger' : 'Estimated Member Ledgers' }}
            </h4>
            
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle border-color mb-0">
                    <thead>
                        <tr class="text-secondary border-bottom border-color">
                            <th scope="col">Member</th>
                            <th scope="col" class="text-center">Meals</th>
                            <th scope="col" class="text-center">Total Cost</th>
                            <th scope="col" class="text-center">Deposited</th>
                            <th scope="col" class="text-center">Bazaar Spend</th>
                            <th scope="col" class="text-center">Net Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($isClosed)
                            @foreach($closing->dues as $due)
                                <tr class="border-bottom border-color">
                                    <td class="fw-semibold text-light">{{ $due->member->name }}</td>
                                    <td class="text-center">{{ number_format($due->total_meals, 1) }}</td>
                                    <td class="text-center">BDT {{ number_format($due->total_cost, 2) }}</td>
                                    <td class="text-center text-primary">BDT {{ number_format($due->total_deposit, 2) }}</td>
                                    <td class="text-center text-success">BDT {{ number_format($due->total_bazaar_paid, 2) }}</td>
                                    <td class="text-center fw-bold {{ $due->balance >= 0 ? 'text-success' : 'text-danger' }}">
                                        BDT {{ number_format($due->balance, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            @foreach($previewRows as $row)
                                <tr class="border-bottom border-color">
                                    <td class="fw-semibold text-light">{{ $row['member']->name }}</td>
                                    <td class="text-center">{{ number_format($row['meals'], 1) }}</td>
                                    <td class="text-center">BDT {{ number_format($row['cost'], 2) }}</td>
                                    <td class="text-center text-primary">BDT {{ number_format($row['deposits'], 2) }}</td>
                                    <td class="text-center text-success">BDT {{ number_format($row['bazaar_paid'], 2) }}</td>
                                    <td class="text-center fw-bold {{ $row['balance'] >= 0 ? 'text-success' : 'text-danger' }}">
                                        BDT {{ number_format($row['balance'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                            @if(empty($previewRows))
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-secondary">
                                        <i class="fa-solid fa-receipt fs-3 mb-2"></i>
                                        <p class="small mb-0">No active member data found to calculate balances.</p>
                                    </td>
                                </tr>
                            @endif
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const accountingApp = createApp({
        setup() {
            return {};
        }
    });
    accountingApp.use(pinia);
    accountingApp.mount('#app');
</script>
@endsection
