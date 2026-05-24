@extends('layouts.app')

@section('title', 'Pantry Inventory - MessMeal')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold"><span class="text-gradient">Pantry Stock & Inventory</span></h2>
        <p class="text-secondary">Track bulk grocery items, restock logs, and daily ingredient consumption.</p>
    </div>
    @if(Auth::user()->hasPermission('manage_inventory'))
        <div class="col-md-4 text-md-end">
            <button class="btn glow-btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#addItemModal">
                <i class="fa-solid fa-plus me-1"></i> Add Stock Item
            </button>
        </div>
    @endif
</div>

<div class="row g-4">
    <!-- Items Inventory List -->
    <div class="col-lg-8">
        <div class="glass-card p-4">
            <h4 class="fw-bold mb-4"><i class="fa-solid fa-boxes-stacked me-2 text-primary"></i> Current Stock Levels</h4>
            
            @if($items->isEmpty())
                <div class="text-center py-5 text-secondary">
                    <i class="fa-solid fa-cubes-stacked fs-2 mb-3"></i>
                    <p>No inventory items registered yet.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle border-color mb-0">
                        <thead>
                            <tr class="text-secondary border-bottom border-color">
                                <th scope="col">Item Name</th>
                                <th scope="col">Available Quantity</th>
                                <th scope="col">Status</th>
                                @if(Auth::user()->hasPermission('manage_inventory'))
                                    <th scope="col" class="text-end">Adjust Stock</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                                <tr class="border-bottom border-color">
                                    <td class="fw-semibold text-light fs-5">{{ $item->name }}</td>
                                    <td>
                                        <span class="fw-bold text-light fs-5">{{ number_format($item->stock_quantity, 2) }}</span>
                                        <span class="text-secondary small ms-1">{{ $item->unit }}</span>
                                    </td>
                                    <td>
                                        @if($item->stock_quantity == 0)
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill">Out of Stock</span>
                                        @elseif($item->stock_quantity <= 5)
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded-pill">Low Stock</span>
                                        @else
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">In Stock</span>
                                        @endif
                                    </td>
                                    @if(Auth::user()->hasPermission('manage_inventory'))
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <button class="btn btn-sm btn-outline-success px-2.5" @click="openTransactionModal({{ json_encode($item) }}, 'in')">
                                                    <i class="fa-solid fa-arrow-down-long me-1"></i> Restock
                                                </button>
                                                <button class="btn btn-sm btn-outline-warning px-2.5" @click="openTransactionModal({{ json_encode($item) }}, 'out')" :disabled="{{ $item->stock_quantity <= 0 ? 'true' : 'false' }}">
                                                    <i class="fa-solid fa-arrow-up-long me-1"></i> Consume
                                                </button>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Transaction Logs Sidebar -->
    <div class="col-lg-4">
        <div class="glass-card p-4">
            <h4 class="fw-bold mb-4"><i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i> Stock Audit Log</h4>
            
            <div class="transaction-history-container" style="max-height: 480px; overflow-y: auto;">
                @if($transactions->isEmpty())
                    <div class="text-center py-4 text-secondary">
                        <i class="fa-solid fa-history fs-3 mb-2"></i>
                        <p class="small">No stock activities logged yet.</p>
                    </div>
                @else
                    @foreach($transactions as $t)
                        <div class="border-bottom border-color py-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-bold text-light">{{ $t->item->name }}</span>
                                @if($t->transaction_type === 'in')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5 rounded-pill">+{{ number_format($t->quantity, 2) }} {{ $t->item->unit }}</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0.5 rounded-pill">-{{ number_format($t->quantity, 2) }} {{ $t->item->unit }}</span>
                                @endif
                            </div>
                            <div class="text-secondary small d-flex justify-content-between">
                                <span>Logged by {{ $t->user->name }}</span>
                                <span>{{ $t->created_at->diffForHumans() }}</span>
                            </div>
                            @if($t->notes)
                                <div class="text-secondary-light small mt-1 italic-text">
                                    <i class="fa-solid fa-quote-left fs-6 text-primary me-1 opacity-50"></i> {{ $t->notes }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>

@if(Auth::user()->hasPermission('manage_inventory'))
    <!-- Add Item Modal -->
    <div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card border-secondary text-light">
                <div class="modal-header border-bottom border-secondary">
                    <h5 class="modal-title fw-bold">Register Pantry Item</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('inventory.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <!-- Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Item Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Miniket Rice, Soybean Oil" required>
                        </div>

                        <!-- Unit -->
                        <div class="mb-3">
                            <label for="unit" class="form-label">Measurement Unit</label>
                            <select name="unit" id="unit" class="form-select form-control" required>
                                <option value="kg">kg (Kilogram)</option>
                                <option value="litre">litre (Litre)</option>
                                <option value="piece">piece (Piece)</option>
                                <option value="packet">packet (Packet)</option>
                                <option value="bag">bag (Bag)</option>
                                <option value="box">box (Box)</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-top border-secondary">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn glow-btn-primary">Register Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Log Stock Transaction Modal -->
    <div class="modal fade" id="transactionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card border-secondary text-light">
                <div class="modal-header border-bottom border-secondary">
                    <h5 class="modal-title fw-bold">[[ modalTitle ]]</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('inventory.transaction') }}" method="POST" @submit="handleSubmit">
                    @csrf
                    <input type="hidden" name="inventory_item_id" :value="selectedItem.id">
                    <input type="hidden" name="transaction_type" :value="transactionType">
                    
                    <div class="modal-body">
                        <div class="alert alert-secondary glass-card border-secondary text-light mb-3">
                            <div class="row text-center">
                                <div class="col-6 border-end border-secondary">
                                    <span class="small text-secondary d-block">Item Name</span>
                                    <span class="fw-bold">[[ selectedItem.name ]]</span>
                                </div>
                                <div class="col-6">
                                    <span class="small text-secondary d-block">Current Stock</span>
                                    <span class="fw-bold">[[ Number(selectedItem.stock_quantity).toFixed(2) ]] [[ selectedItem.unit ]]</span>
                                </div>
                            </div>
                        </div>

                        <!-- Quantity -->
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity to [[ transactionType === 'in' ? 'Add' : 'Consume' ]]</label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="quantity" id="quantity" class="form-control" v-model="form.quantity" placeholder="0.00" min="0.01" required>
                                <span class="input-group-text bg-transparent text-secondary border-color">[[ selectedItem.unit ]]</span>
                            </div>
                            <span class="text-danger small" v-if="transactionType === 'out' && form.quantity > selectedItem.stock_quantity">
                                Cannot consume more than available stock quantity!
                            </span>
                        </div>

                        <!-- Unit Price (Only for In/Restock) -->
                        <div class="mb-3" v-if="transactionType === 'in'">
                            <label for="unit_price" class="form-label">Unit Purchase Price (BDT - Optional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent text-secondary border-color">৳</span>
                                <input type="number" step="0.01" name="unit_price" id="unit_price" class="form-control border-start-0" placeholder="0.00">
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes / Purpose</label>
                            <input type="text" name="notes" id="notes" class="form-control" placeholder="e.g. Bought from weekly bazaar, or Used for Friday dinner meal">
                        </div>
                    </div>
                    <div class="modal-footer border-top border-secondary">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn" :class="transactionType === 'in' ? 'btn-success glow-btn-success' : 'btn-warning glow-btn-warning'" :disabled="transactionType === 'out' && form.quantity > selectedItem.stock_quantity">
                            [[ transactionType === 'in' ? 'Log Restock' : 'Log Consumption' ]]
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection

@section('styles')
<style>
    .italic-text {
        font-style: italic;
    }
    .transaction-history-container::-webkit-scrollbar {
        width: 4px;
    }
    .transaction-history-container::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 4px;
    }
</style>
@endsection

@section('scripts')
<script>
    const inventoryApp = createApp({
        compilerOptions: {
            delimiters: ['[[', ']]']
        },
        setup() {
            const modalTitle = ref('');
            const transactionType = ref('in');
            const selectedItem = ref({ id: null, name: '', stock_quantity: 0, unit: '' });
            const form = ref({
                quantity: null
            });

            let bootstrapModal = null;

            onMounted(() => {
                const modalEl = document.getElementById('transactionModal');
                if (modalEl) {
                    bootstrapModal = new bootstrap.Modal(modalEl);
                }
            });

            const openTransactionModal = (item, type) => {
                selectedItem.value = item;
                transactionType.value = type;
                modalTitle.value = type === 'in' ? 'Restock Item Inventory' : 'Consume Item Stock';
                form.value = { quantity: null };
                
                if (bootstrapModal) bootstrapModal.show();
            };

            const handleSubmit = (e) => {
                if (transactionType.value === 'out' && form.value.quantity > selectedItem.value.stock_quantity) {
                    e.preventDefault();
                }
            };

            return {
                modalTitle,
                transactionType,
                selectedItem,
                form,
                openTransactionModal,
                handleSubmit
            };
        }
    });
    inventoryApp.use(pinia);
    inventoryApp.mount('#app');
</script>
@endsection
