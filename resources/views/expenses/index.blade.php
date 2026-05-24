@extends('layouts.app')

@section('title', 'Expenses & Bazaar - MessMeal')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold"><span class="text-gradient">Bazaar & Expenses Tracker</span></h2>
        <p class="text-secondary">Log daily bazaar costs and utilities for calculation of meal rate</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button class="btn btn-outline-primary px-3 py-2 me-2" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="fa-solid fa-folder-plus me-1"></i> Add Category
        </button>
        <button class="btn glow-btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
            <i class="fa-solid fa-plus me-1"></i> Record Expense
        </button>
    </div>
</div>

<!-- Metrics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="glass-card p-4 text-center border-primary">
            <span class="text-secondary small d-block mb-1">Total Month Spend</span>
            <h3 class="fw-bold text-gradient mb-0">BDT {{ number_format($totalExpenses, 2) }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 text-center border-success">
            <span class="text-secondary small d-block mb-1">Bazaar Costs (Daily Food)</span>
            <h3 class="fw-bold text-success mb-0">BDT {{ number_format($bazaarExpenses, 2) }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card p-4 text-center border-warning">
            <span class="text-secondary small d-block mb-1">Fixed & Utility Expenses</span>
            <h3 class="fw-bold text-warning mb-0">BDT {{ number_format($otherExpenses, 2) }}</h3>
        </div>
    </div>
</div>

<!-- Expenses Log Table -->
<div class="glass-card p-4 mb-5">
    <h4 class="fw-bold mb-4"><i class="fa-solid fa-list-ul me-2 text-primary"></i> Monthly Expenditure Log</h4>
    
    @if($expenses->isEmpty())
        <div class="text-center py-5 text-secondary">
            <i class="fa-solid fa-receipt fs-2 mb-3"></i>
            <p>No expenses logged for this month yet.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle border-color mb-0">
                <thead>
                    <tr class="text-secondary border-bottom border-color">
                        <th scope="col">Date</th>
                        <th scope="col">Category</th>
                        <th scope="col">Amount</th>
                        <th scope="col">Buyer (Paid By)</th>
                        <th scope="col">Description</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $e)
                        <tr class="border-bottom border-color">
                            <td>{{ $e->expense_date->format('M d, Y') }}</td>
                            <td>
                                <span class="badge bg-secondary-subtle text-light px-3 py-1.5 rounded border border-secondary">
                                    {{ $e->category->name ?? 'Uncategorized' }}
                                </span>
                            </td>
                            <td class="fw-bold text-light">BDT {{ number_format($e->amount, 2) }}</td>
                            <td>{{ $e->buyer->name ?? 'System' }}</td>
                            <td class="text-secondary small">{{ $e->description ?? '-' }}</td>
                            <td class="text-end">
                                <form action="{{ route('expenses.destroy', $e->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this expense?')">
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

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-secondary text-light">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Add Expense Category</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('expense-categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="cat_name" class="form-label">Category Name</label>
                        <input type="text" name="name" id="cat_name" class="form-control" placeholder="e.g. Rice/Oil, Gas bill, Servant salary" required>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn glow-btn-primary">Create Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Expense Modal -->
<div class="modal fade" id="addExpenseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-secondary text-light">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Record New Expense</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('expenses.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <!-- Amount -->
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount (BDT)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-secondary border-color">৳</span>
                            <input type="number" step="0.01" name="amount" id="amount" class="form-control border-start-0" placeholder="0.00" required>
                        </div>
                    </div>
                    
                    <!-- Category -->
                    <div class="mb-3">
                        <label for="expense_category_id" class="form-label">Expense Category</label>
                        <select name="expense_category_id" id="expense_category_id" class="form-select form-control" required>
                            <option value="">-- Choose Category --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Date -->
                    <div class="mb-3">
                        <label for="expense_date" class="form-label">Expense Date</label>
                        <input type="date" name="expense_date" id="expense_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <!-- Paid By Member -->
                    <div class="mb-3">
                        <label for="paid_by" class="form-label">Paid By (Buyer)</label>
                        <select name="paid_by" id="paid_by" class="form-select form-control" required>
                            <option value="">-- Choose Member --</option>
                            @foreach($members as $m)
                                <option value="{{ $m->id }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Description / Notes</label>
                        <textarea name="description" id="description" class="form-control" rows="3" placeholder="e.g. 5kg onion, 2 liter soybean oil..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn glow-btn-primary">Record Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const expensesApp = createApp({
        setup() {
            // Local Vue setup for future validation layers
            return {};
        }
    });
    expensesApp.use(pinia);
    expensesApp.mount('#app');
</script>
@endsection
