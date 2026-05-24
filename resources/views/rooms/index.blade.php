@extends('layouts.app')

@section('title', 'Rooms & Seats - MessMeal')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold"><span class="text-gradient">Rooms & Seats Configuration</span></h2>
        <p class="text-secondary">Configure room numbers and seat allocations for your mess</p>
    </div>
    <div class="col-md-4 text-md-end">
        <button class="btn glow-btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#addRoomModal">
            <i class="fa-solid fa-plus me-1"></i> Add Room
        </button>
    </div>
</div>

@if($rooms->isEmpty())
    <div class="glass-card p-5 text-center my-5">
        <i class="fa-solid fa-door-open fs-1 text-secondary mb-3"></i>
        <h4 class="fw-bold">No Rooms Created Yet</h4>
        <p class="text-secondary mb-4">Get started by creating your first room (e.g., Room 101, Room 202).</p>
        <button class="btn glow-btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#addRoomModal">
            <i class="fa-solid fa-plus me-1"></i> Add Your First Room
        </button>
    </div>
@else
    <div class="row">
        @foreach($rooms as $room)
            <div class="col-lg-6 mb-4">
                <div class="glass-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold mb-0 text-gradient">
                            <i class="fa-solid fa-door-closed me-2 text-primary"></i> Room {{ $room->room_no }}
                        </h4>
                        <div>
                            <button 
                                class="btn btn-sm btn-outline-primary me-2" 
                                data-bs-toggle="modal" 
                                data-bs-target="#addSeatModal"
                                data-room-id="{{ $room->id }}"
                                data-room-no="{{ $room->room_no }}"
                                @click="setSelectedRoom({{ $room->id }}, '{{ $room->room_no }}')"
                            >
                                <i class="fa-solid fa-plus"></i> Add Seat
                            </button>
                            
                            <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this room and all its seats?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Seats Grid -->
                    <div class="row row-cols-2 row-cols-sm-3 g-3">
                        @forelse($room->seats as $seat)
                            <div class="col">
                                <div class="p-3 rounded border text-center h-100 position-relative d-flex flex-column justify-content-between transition-all"
                                     style="background: rgba(255,255,255,0.02); border-color: {{ $seat->status === 'occupied' ? 'rgba(239, 68, 68, 0.3)' : 'rgba(16, 185, 129, 0.3)' }};">
                                    
                                    <div>
                                        <h6 class="fw-bold mb-1">{{ $seat->seat_no }}</h6>
                                        @if($seat->status === 'occupied')
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle small px-2 py-0.5 rounded-pill mb-2">
                                                <i class="fa-solid fa-user me-1"></i> 
                                                {{ $seat->activeMember->name ?? 'Occupied' }}
                                            </span>
                                        @else
                                            <span class="badge bg-success-subtle text-success border border-success-subtle small px-2 py-0.5 rounded-pill mb-2">
                                                Vacant
                                            </span>
                                        @endif
                                    </div>

                                    <div class="mt-2">
                                        <form action="{{ route('seats.destroy', $seat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this seat?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-secondary p-0 m-0 text-decoration-none hover-danger">
                                                <i class="fa-regular fa-trash-can fs-6"></i> Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4 text-secondary">
                                <i class="fa-solid fa-chair mb-2 fs-5"></i>
                                <p class="small mb-0">No seats added to this room yet.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

<!-- Add Room Modal -->
<div class="modal fade" id="addRoomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-secondary text-light">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Add New Room</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('rooms.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="room_no" class="form-label">Room Number / Name</label>
                        <input type="text" name="room_no" id="room_no" class="form-control" placeholder="e.g. 101, 3B, North Hall" required>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn glow-btn-primary">Create Room</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Seat Modal -->
<div class="modal fade" id="addSeatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-secondary text-light">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title fw-bold">Add Seat to Room @{{ selectedRoomNo }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('seats.store') }}" method="POST">
                @csrf
                <input type="hidden" name="room_id" :value="selectedRoomId">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="seat_no" class="form-label">Seat Number / Name</label>
                        <input type="text" name="seat_no" id="seat_no" class="form-control" placeholder="e.g. Seat-A, Bed-1, Left Window" required>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn glow-btn-primary">Add Seat</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const roomsApp = createApp({
        setup() {
            const selectedRoomId = ref(null);
            const selectedRoomNo = ref('');

            const setSelectedRoom = (id, no) => {
                selectedRoomId.value = id;
                selectedRoomNo.value = no;
            };

            return {
                selectedRoomId,
                selectedRoomNo,
                setSelectedRoom
            };
        }
    });
    roomsApp.use(pinia);
    roomsApp.mount('#app');
</script>
@endsection
