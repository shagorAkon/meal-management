@extends('layouts.app')

@section('title', 'Member Deposits - MessMeal')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold"><span class="text-gradient">Member Deposits Ledger</span></h2>
        <p class="text-secondary">Record payments and cash deposits collected from mess members</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button class="btn glow-btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#recordPaymentModal">
            <i class="fa-solid fa-plus me-1"></i> Record Deposit
        </button>
    </div>
</div>

<!-- Metrics Cards -->
<div class="row g-4 mb-4 justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="glass-card p-4 text-center border-primary">
            <span class="text-secondary small d-block mb-1">Total Deposits This Month</span>
            <h3 class="fw-bold text-gradient mb-0">BDT {{ number_format($totalCollected, 2) }}</h3>
        </div>
    </div>
</div>

<!-- Payments Log Table -->
<div class="glass-card p-4 mb-5">
    <h4 class="fw-bold mb-4"><i class="fa-solid fa-list-check me-2 text-primary"></i> Deposit Ledger Log</h4>
    
    @if($payments->isEmpty())
        <div class="text-center py-5 text-secondary">
            <i class="fa-solid fa-money-bill-wave fs-2 mb-3"></i>
            <p>No deposit payments recorded for this month yet.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle border-color mb-0">
                <thead>
                    <tr class="text-secondary border-bottom border-color">
                        <th scope="col">Date</th>
                        <th scope="col">Member</th>
                        <th scope="col">Amount</th>
                        <th scope="col">Method</th>
                        <th scope="col">Notes</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $p)
                        <tr class="border-bottom border-color">
                            <td>{{ $p->payment_date->format('M d, Y') }}</td>
                            <td class="fw-semibold text-light">{{ $p->member->name }}</td>
                            <td class="fw-bold text-primary">BDT {{ number_format($p->amount, 2) }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill">
                                    {{ $p->payment_method }}
                                </span>
                            </td>
                            <td class="text-secondary small">{{ $p->notes ?? '-' }}</td>
                            <td class="text-end">
                                <form action="{{ route('payments.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this payment record?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Record Payment Modal -->
<div class="modal fade" id="recordPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-secondary text-light">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Record Member Deposit</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('payments.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <!-- Member -->
                    <div class="mb-3">
                        <label for="member_id" class="form-label">Member</label>
                        <select name="member_id" id="member_id" class="form-select form-control" required>
                            <option value="">-- Choose Member --</option>
                            @foreach($members as $m)
                                <option value="{{ $m->id }}">{{ $m->name }} (Room {{ $m->room->room_no ?? 'N/A' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Amount -->
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount (BDT)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-secondary border-color">৳</span>
                            <input type="number" step="0.01" name="amount" id="amount" class="form-control border-start-0" placeholder="0.00" required>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="mb-3">
                        <label for="payment_date" class="form-label">Payment Date</label>
                        <input type="date" name="payment_date" id="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select name="payment_method" id="payment_method" class="form-select form-control" required>
                            <option value="Cash">Cash</option>
                            <option value="bKash">bKash</option>
                            <option value="Nagad">Nagad</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                        </select>
                    </div>

                    <!-- Notes -->
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes / Reference (Optional)</label>
                        <input type="text" name="notes" id="notes" class="form-control" placeholder="e.g. Deposit for May bazaar">
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn glow-btn-primary">Record Deposit</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const paymentsApp = createApp({
        setup() {
            // Local Vue setup for future validation layers
            return {};
        }
    });
    paymentsApp.use(pinia);
    paymentsApp.mount('#app');
</script>
@endsection
