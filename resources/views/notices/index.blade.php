@extends('layouts.app')

@section('title', 'Noticeboard - MessMeal')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold"><span class="text-gradient">Mess Noticeboard</span></h2>
        <p class="text-secondary">Official announcements, rules, and updates for all mess members</p>
    </div>
    @if(Auth::user()->hasPermission('manage_notices'))
        <div class="col-md-4 text-md-end">
            <button class="btn glow-btn-primary px-4 py-2" @click="openCreateModal">
                <i class="fa-solid fa-plus me-1"></i> Post Notice
            </button>
        </div>
    @endif
</div>

<!-- Notices Grid -->
<div class="row g-4 mb-5">
    @if($notices->isEmpty())
        <div class="col-12 text-center py-5 text-secondary">
            <i class="fa-regular fa-clipboard fs-2 mb-3"></i>
            <p>No notices have been posted yet.</p>
        </div>
    @else
        @foreach($notices as $n)
            <div class="col-md-6 col-lg-4">
                <div class="glass-card h-100 p-4 border-color position-relative d-flex flex-column {{ $n->is_pinned ? 'border-primary notice-pinned' : '' }}">
                    @if($n->is_pinned)
                        <div class="position-absolute top-0 end-0 mt-3 me-3 text-primary" title="Pinned Notice">
                            <i class="fa-solid fa-thumbtack fs-5"></i>
                        </div>
                    @endif

                    <div class="flex-grow-1">
                        <h4 class="fw-bold text-light mb-2 pe-4">{{ $n->title }}</h4>
                        <p class="text-secondary-light small mb-3">
                            <i class="fa-regular fa-calendar-days me-1"></i> {{ $n->created_at->format('M d, Y h:i A') }}
                            <span class="mx-1">&bull;</span>
                            <i class="fa-solid fa-user me-1 text-primary"></i> {{ $n->creator->name }}
                        </p>
                        <div class="text-light-muted mb-4 style-content" style="white-space: pre-line;">
                            {{ $n->content }}
                        </div>
                    </div>

                    @if(Auth::user()->hasPermission('manage_notices'))
                        <div class="border-top border-secondary pt-3 d-flex justify-content-between align-items-center mt-auto">
                            <!-- Toggle Pin -->
                            <form action="{{ route('notices.toggle-pin', $n->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $n->is_pinned ? 'btn-primary' : 'btn-outline-secondary' }}" title="{{ $n->is_pinned ? 'Unpin Notice' : 'Pin Notice' }}">
                                    <i class="fa-solid fa-thumbtack me-1"></i> {{ $n->is_pinned ? 'Pinned' : 'Pin' }}
                                </button>
                            </form>

                            <div class="d-flex gap-2">
                                <!-- Edit -->
                                <button class="btn btn-sm btn-outline-primary" @click="openEditModal({{ json_encode($n) }})">
                                    <i class="fa-solid fa-edit"></i>
                                </button>

                                <!-- Delete -->
                                <form action="{{ route('notices.destroy', $n->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this notice?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    @endif
</div>

@if(Auth::user()->hasPermission('manage_notices'))
    <!-- Create / Edit Notice Modal -->
    <div class="modal fade" id="noticeModal" tabindex="-1" aria-hidden="true" ref="noticeModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card border-secondary text-light">
                <div class="modal-header border-bottom border-secondary">
                    <h5 class="modal-title fw-bold">[[ modalTitle ]]</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form :action="formAction" method="POST">
                    @csrf
                    <input type="hidden" name="_method" :value="formMethod">
                    
                    <div class="modal-body">
                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Notice Title</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="e.g. Monthly Meeting Scheduled" v-model="form.title" required>
                        </div>

                        <!-- Content -->
                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <textarea name="content" id="content" rows="6" class="form-control" placeholder="Write notice content here..." v-model="form.content" required></textarea>
                        </div>

                        <!-- Is Pinned -->
                        <div class="mb-3 form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_pinned" id="is_pinned" value="1" v-model="form.is_pinned">
                            <label class="form-check-label text-secondary" for="is_pinned">Pin to top of noticeboard</label>
                        </div>
                    </div>
                    
                    <div class="modal-footer border-top border-secondary">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn glow-btn-primary">[[ submitButtonText ]]</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection

@section('styles')
<style>
    .notice-pinned {
        box-shadow: 0 0 15px rgba(var(--primary-rgb), 0.15);
        background: linear-gradient(145deg, rgba(255,255,255,0.05) 0%, rgba(var(--primary-rgb), 0.05) 100%);
    }
    .text-light-muted {
        color: #d1d5db;
        line-height: 1.6;
    }
    .text-secondary-light {
        color: #9ca3af;
    }
</style>
@endsection

@section('scripts')
<script>
    const noticeApp = createApp({
        compilerOptions: {
            delimiters: ['[[', ']]']
        },
        setup() {
            const modalTitle = ref('Post Notice');
            const submitButtonText = ref('Post Notice');
            const formAction = ref("{{ route('notices.store') }}");
            const formMethod = ref('POST');

            const form = ref({
                title: '',
                content: '',
                is_pinned: false
            });

            let bootstrapModal = null;

            onMounted(() => {
                const modalEl = document.getElementById('noticeModal');
                if (modalEl) {
                    bootstrapModal = new bootstrap.Modal(modalEl);
                }
            });

            const openCreateModal = () => {
                modalTitle.value = 'Post Notice';
                submitButtonText.value = 'Post Notice';
                formAction.value = "{{ route('notices.store') }}";
                formMethod.value = 'POST';
                form.value = {
                    title: '',
                    content: '',
                    is_pinned: false
                };
                if (bootstrapModal) bootstrapModal.show();
            };

            const openEditModal = (notice) => {
                modalTitle.value = 'Edit Notice';
                submitButtonText.value = 'Update Notice';
                formAction.value = `/notices/${notice.id}`;
                formMethod.value = 'PUT';
                form.value = {
                    title: notice.title,
                    content: notice.content,
                    is_pinned: !!notice.is_pinned
                };
                if (bootstrapModal) bootstrapModal.show();
            };

            return {
                modalTitle,
                submitButtonText,
                formAction,
                formMethod,
                form,
                openCreateModal,
                openEditModal
            };
        }
    });
    noticeApp.use(pinia);
    noticeApp.mount('#app');
</script>
@endsection
