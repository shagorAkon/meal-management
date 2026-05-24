@extends('layouts.app')

@section('title', 'Member Management - MessMeal')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold"><span class="text-gradient">Member Directory</span></h2>
        <p class="text-secondary">Manage mess members, profiles, and seat allocations</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button class="btn glow-btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#addMemberModal">
            <i class="fa-solid fa-user-plus me-1"></i> Add Member
        </button>
    </div>
</div>

<div class="glass-card p-4">
    <!-- Filters / Search bar -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0 text-secondary border-color">
                    <i class="fa-solid fa-search"></i>
                </span>
                <input type="text" class="form-control border-start-0" placeholder="Search by name, phone or email..." v-model="searchQuery">
            </div>
        </div>
        <div class="col-md-3 col-lg-2">
            <select class="form-select form-control" v-model="statusFilter">
                <option value="all">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
    </div>

    <!-- Members Table -->
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle border-color mb-0">
            <thead>
                <tr class="text-secondary border-bottom border-color">
                    <th scope="col">Name</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Email</th>
                    <th scope="col">Room & Seat</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="member in filteredMembers" :key="member.id" class="border-bottom border-color">
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fa-regular fa-user fs-5"></i>
                            </div>
                            <div>
                                <span class="fw-semibold d-block text-light">@{{ member.name }}</span>
                                <span class="text-secondary small" v-if="member.user_id">
                                    <i class="fa-solid fa-link me-1"></i> Linked Account
                                </span>
                            </div>
                        </div>
                    </td>
                    <td>@{{ member.phone }}</td>
                    <td>@{{ member.email || 'N/A' }}</td>
                    <td>
                        <span v-if="member.room && member.seat">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">
                                Room @{{ member.room.room_no }} - @{{ member.seat.seat_no }}
                            </span>
                        </span>
                        <span v-else class="text-secondary small">
                            <i class="fa-solid fa-chair text-secondary me-1"></i> Unassigned
                        </span>
                    </td>
                    <td>
                        <span :class="['badge-custom', member.status === 'active' ? 'badge-member' : 'badge-admin']">
                            @{{ member.status === 'active' ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-primary me-2" @click="openEditModal(member)">
                            <i class="fa-solid fa-pencil"></i> Edit
                        </button>
                        
                        <form :action="'/members/' + member.id" method="POST" class="d-inline" @submit="confirmDelete">
                            @csrf
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="fa-solid fa-trash"></i>
                            </td>
                        </form>
                    </td>
                </tr>
                <tr v-if="filteredMembers.length === 0">
                    <td colspan="6" class="text-center py-5 text-secondary">
                        <i class="fa-solid fa-user-slash fs-2 mb-3"></i>
                        <p class="mb-0">No members found matching the search criteria.</p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-secondary text-light">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Add New Member</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('members.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="add_name" class="form-label">Full Name</label>
                        <input type="text" name="name" id="add_name" class="form-control" placeholder="Enter name" required>
                    </div>
                    <div class="mb-3">
                        <label for="add_phone" class="form-label">Phone Number</label>
                        <input type="text" name="phone" id="add_phone" class="form-control" placeholder="Enter phone number" required>
                    </div>
                    <div class="mb-3">
                        <label for="add_email" class="form-label">Email Address (Optional)</label>
                        <input type="email" name="email" id="add_email" class="form-control" placeholder="Enter email">
                    </div>
                    <div class="mb-3">
                        <label for="add_seat_id" class="form-label">Assign Seat (Optional)</label>
                        <select name="seat_id" id="add_seat_id" class="form-select form-control">
                            <option value="">-- Choose Vacant Seat --</option>
                            @foreach($rooms as $room)
                                <optgroup label="Room {{ $room->room_no }}">
                                    @foreach($room->seats as $seat)
                                        @if($seat->status === 'vacant')
                                            <option value="{{ $seat->id }}">{{ $seat->seat_no }}</option>
                                        @endif
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn glow-btn-primary">Add Member</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Member Modal -->
<div class="modal fade" id="editMemberModal" tabindex="-1" aria-hidden="true" ref="editModalRef">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-secondary text-light" v-if="editingMember">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Edit Member: @{{ editingMember.name }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form :action="'/members/' + editingMember.id" method="POST">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Full Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" v-model="editingMember.name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_phone" class="form-label">Phone Number</label>
                        <input type="text" name="phone" id="edit_phone" class="form-control" v-model="editingMember.phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label">Email Address</label>
                        <input type="email" name="email" id="edit_email" class="form-control" v-model="editingMember.email">
                    </div>
                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status</label>
                        <select name="status" id="edit_status" class="form-select form-control" v-model="editingMember.status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" v-if="editingMember.status === 'active'">
                        <label for="edit_seat_id" class="form-label">Assign Seat</label>
                        <select name="seat_id" id="edit_seat_id" class="form-select form-control" v-model="editingMember.seat_id">
                            <option value="">-- Choose Seat / Leave Vacant --</option>
                            <template v-for="room in rooms">
                                <optgroup :label="'Room ' + room.room_no">
                                    <option 
                                        v-for="seat in room.seats" 
                                        :key="seat.id" 
                                        :value="seat.id"
                                        v-show="seat.status === 'vacant' || seat.id == editingMember.original_seat_id"
                                    >
                                        @{{ seat.seat_no }} @{{ seat.id == editingMember.original_seat_id ? '(Current)' : '' }}
                                    </option>
                                </optgroup>
                            </template>
                        </select>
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
@endsection

@section('scripts')
<script>
    const membersData = @json($members);
    const roomsData = @json($rooms);

    const membersApp = createApp({
        setup() {
            const searchQuery = ref('');
            const statusFilter = ref('all');
            const members = ref(membersData);
            const rooms = ref(roomsData);
            const editingMember = ref(null);
            
            const filteredMembers = computed(() => {
                return members.value.filter(member => {
                    const matchesSearch = 
                        member.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                        member.phone.includes(searchQuery.value) ||
                        (member.email && member.email.toLowerCase().includes(searchQuery.value.toLowerCase()));
                        
                    const matchesStatus = 
                        statusFilter.value === 'all' || 
                        member.status === statusFilter.value;
                        
                    return matchesSearch && matchesStatus;
                });
            });

            const openEditModal = (member) => {
                // Clone member object so inputs don't mutate list until saved
                editingMember.value = { 
                    ...member,
                    original_seat_id: member.seat_id 
                };
                
                // Trigger Bootstrap Modal
                const editModal = new bootstrap.Modal(document.getElementById('editMemberModal'));
                editModal.show();
            };

            const confirmDelete = (e) => {
                if (!confirm('Are you sure you want to delete this member? If assigned a seat, the seat will be freed.')) {
                    e.preventDefault();
                }
            };

            return {
                searchQuery,
                statusFilter,
                members,
                rooms,
                editingMember,
                filteredMembers,
                openEditModal,
                confirmDelete
            };
        }
    });
    membersApp.use(pinia);
    membersApp.mount('#app');
</script>
@endsection
