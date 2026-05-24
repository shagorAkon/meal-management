@extends('layouts.app')

@section('title', 'Complaints & Feedback - MessMeal')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold"><span class="text-gradient">Complaints & Feedback Board</span></h2>
        <p class="text-secondary">File complaints or suggestions. Managers will review and update their status.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button class="btn glow-btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#fileComplaintModal">
            <i class="fa-solid fa-bullhorn me-1"></i> File Complaint
        </button>
    </div>
</div>

<!-- Complaints List -->
<div class="glass-card p-4 mb-5">
    <h4 class="fw-bold mb-4"><i class="fa-solid fa-list-ul me-2 text-primary"></i> Submissions Log</h4>

    @if($complaints->isEmpty())
        <div class="text-center py-5 text-secondary">
            <i class="fa-solid fa-envelope-open-text fs-2 mb-3"></i>
            <p>No complaints or suggestions registered yet.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle border-color mb-0">
                <thead>
                    <tr class="text-secondary border-bottom border-color">
                        <th scope="col">Date</th>
                        <th scope="col">Filer</th>
                        <th scope="col">Title</th>
                        <th scope="col">Status</th>
                        <th scope="col">Resolution</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($complaints as $c)
                        <tr class="border-bottom border-color">
                            <td class="small">{{ $c->created_at->format('M d, Y') }}</td>
                            <td class="fw-semibold text-light">{{ $c->filer->name }}</td>
                            <td>
                                <div class="fw-bold text-light mb-1">{{ $c->title }}</div>
                                <div class="text-secondary small text-wrap-description">{{ $c->description }}</div>
                            </td>
                            <td>
                                @if($c->status === 'pending')
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2.5 py-1.5 rounded-pill">Pending</span>
                                @elseif($c->status === 'in_progress')
                                    <span class="badge bg-info-subtle text-info border border-info-subtle px-2.5 py-1.5 rounded-pill">In Progress</span>
                                @elseif($c->status === 'resolved')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill">Resolved</span>
                                @elseif($c->status === 'rejected')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1.5 rounded-pill">Rejected</span>
                                @endif
                            </td>
                            <td>
                                @if($c->status === 'resolved' || $c->status === 'rejected')
                                    <div class="small text-light">
                                        <i class="fa-solid fa-user-check text-primary me-1"></i> {{ $c->resolver->name ?? 'System' }}
                                    </div>
                                    @if($c->resolution_notes)
                                        <div class="text-secondary small mt-1">[[ {{ json_encode($c->resolution_notes) }} ]]</div>
                                    @endif
                                @else
                                    <span class="text-secondary small">-</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    @if(Auth::user()->hasPermission('manage_complaints'))
                                        <button class="btn btn-sm btn-outline-primary" @click="openResolveModal({{ json_encode($c) }})" title="Update Resolution">
                                            <i class="fa-solid fa-gavel"></i>
                                        </button>
                                    @endif

                                    @if(Auth::user()->hasPermission('manage_complaints') || ($c->user_id === Auth::id() && $c->status === 'pending'))
                                        <form action="{{ route('complaints.destroy', $c->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this complaint record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- File Complaint Modal -->
<div class="modal fade" id="fileComplaintModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-secondary text-light">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">File Complaint / Suggestion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('complaints.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <!-- Title -->
                    <div class="mb-3">
                        <label for="title" class="form-label">Subject / Title</label>
                        <input type="text" name="title" id="title" class="form-control" placeholder="e.g. WiFi not working in Room 302" required>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Detail Description</label>
                        <textarea name="description" id="description" rows="5" class="form-control" placeholder="Provide as much detail as possible..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn glow-btn-primary">Submit Report</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if(Auth::user()->hasPermission('manage_complaints'))
    <!-- Resolve/Update Complaint Modal -->
    <div class="modal fade" id="resolveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card border-secondary text-light">
                <div class="modal-header border-bottom border-secondary">
                    <h5 class="modal-title fw-bold">Update Complaint Status</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form :action="formAction" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <!-- Status -->
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select form-control" v-model="form.status" required>
                                <option value="pending">Pending</option>
                                <option value="in_progress">In Progress</option>
                                <option value="resolved">Resolved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>

                        <!-- Resolution Notes -->
                        <div class="mb-3">
                            <label for="resolution_notes" class="form-label">Resolution / Action Notes</label>
                            <textarea name="resolution_notes" id="resolution_notes" rows="4" class="form-control" placeholder="e.g. Technician called. WiFi router replaced." v-model="form.resolution_notes"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top border-secondary">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn glow-btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection

@section('styles')
<style>
    .text-wrap-description {
        max-width: 400px;
        white-space: normal;
        word-break: break-word;
    }
</style>
@endsection

@section('scripts')
<script>
    const complaintApp = createApp({
        compilerOptions: {
            delimiters: ['[[', ']]']
        },
        setup() {
            const formAction = ref('');
            const form = ref({
                status: 'pending',
                resolution_notes: ''
            });

            let bootstrapModal = null;

            onMounted(() => {
                const modalEl = document.getElementById('resolveModal');
                if (modalEl) {
                    bootstrapModal = new bootstrap.Modal(modalEl);
                }
            });

            const openResolveModal = (complaint) => {
                formAction.value = `/complaints/${complaint.id}/status`;
                form.value = {
                    status: complaint.status,
                    resolution_notes: complaint.resolution_notes || ''
                };
                if (bootstrapModal) bootstrapModal.show();
            };

            return {
                formAction,
                form,
                openResolveModal
            };
        }
    });
    complaintApp.use(pinia);
    complaintApp.mount('#app');
</script>
@endsection
