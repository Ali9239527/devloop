@extends('main.layout.main')

@section('content')
    <div class="container py-3 py-md-5 mb-4">
        <!-- Header -->
        <div class="d-flex flex-column justify-content-between align-items-start mb-4 mb-md-5 gap-2">
            <div class="w-100">
                <h1 class="fw-bold mb-2 h4 h2-md">Message Inbox</h1>
                <div class="d-flex align-items-center flex-wrap gap-2 gap-md-3">
                    <span class="badge bg-primary rounded-pill">{{ $data->total() }} messages</span>
                    <span class="text-muted small">{{ $data->count() }} showing</span>
                </div>
            </div>
        </div>

        <form id="bulkDeleteForm" action="{{ route('user.message.bulkDestroy') }}" method="POST">
            @csrf
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="selectAll">
                    <label class="form-check-label" for="selectAll">Select All</label>
                </div>
                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete selected messages?');">
                    <i class="fas fa-trash me-2"></i>Delete Selected
                </button>
            </div>
        <!-- Messages Grid -->
        <div class="row g-3 g-md-4">
            @forelse ($data as $message)
                <div class="col-12 col-md-6">
                    <div class="message-card card border-0 shadow-sm overflow-hidden" data-message-id="{{ $message->id }}">
                        <!-- Message Header (Always Visible) -->
                        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center p-3 p-md-4">
                            <div class="d-flex align-items-center gap-2 gap-md-3 flex-grow-1 pe-3">
                                <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px;">
                                    {{ strtoupper(substr($message->name, 0, 1)) }}
                                </div>
                                <div class="flex-grow-1 overflow-hidden">
                                    <h5 class="mb-0 mb-md-1 text-truncate">{{ $message->name }}</h5>
                                    <div class="text-muted small text-truncate">{{ $message->email }}</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-1 gap-md-2">
                                <span class="badge bg-light text-dark d-none d-md-inline">
                                    {{ $message->created_at->format('M d, Y') }}
                                </span>
                                <button type="button" class="btn btn-sm btn-light rounded-circle toggle-message">
                                    <i class="fas fa-chevron-down text-dark"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Collapsible Message Content -->
                        <div class="message-detail collapse" data-message-id="{{ $message->id }}">
                            <div class="card-body pt-0 pb-3 pb-md-4 px-3 px-md-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="border-top pt-3 pt-md-4 mb-3 mb-md-4"></div>
                                    <div class="form-check ms-3">
                                        <input class="form-check-input message-check" type="checkbox" name="ids[]" value="{{ $message->id }}">
                                    </div>
                                </div>

                                <!-- Message Content -->
                                <div class="message-content bg-light rounded-3 p-3 p-md-4 mb-3 mb-md-4">
                                    <p class="mb-0">{{ $message->message }}</p>
                                </div>

                                <!-- Message Metadata -->
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 gap-md-3">
                                    <div class="text-muted small">
                                        Received {{ $message->created_at->format('M d, Y \a\t h:i A') }}
                                    </div>

                                    <!-- Actions -->
                                    <div class="d-flex gap-2 mt-2 mt-md-0">
                                        <a href="mailto:{{ $message->email }}" class="btn btn-primary px-3 px-md-4 btn-sm">
                                            <i class="fas fa-reply me-1 me-md-2"></i>Reply
                                        </a>
                                        <button type="submit" form="deleteForm-{{ $message->id }}" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this message?');">
                                            <i class="fas fa-trash-alt me-1 me-md-2"></i>Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="col-12">
                    <div class="empty-state text-center py-4 py-md-5">
                        <div class="empty-icon mb-3 mb-md-4">
                            <i class="fas fa-inbox fa-3x fa-md-4x text-muted opacity-25"></i>
                        </div>
                        <h4 class="mb-2 mb-md-3 h5 h4-md">No Messages Found</h4>
                        <p class="text-muted mb-3 mb-md-4 small">Your inbox is currently empty. New messages will appear here.</p>
                    </div>
                </div>
            @endforelse
        </div>
        </form>

        @foreach ($data as $message)
            <form id="deleteForm-{{ $message->id }}" action="{{ route('user.message.destroy', $message->id) }}" method="POST" style="display:none;">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

        <!-- Pagination -->
        @if ($data->hasPages())
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 mt-md-5 pt-2 pt-md-3 gap-2 gap-md-3">
                <div class="text-muted small">
                    Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} messages
                </div>
                <nav aria-label="Messages pagination">
                    <ul class="pagination mb-0">
                        <li class="page-item {{ $data->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $data->previousPageUrl() }}" aria-label="Previous">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>

                        @foreach ($data->getUrlRange(1, $data->lastPage()) as $page => $url)
                            <li class="page-item {{ $page == $data->currentPage() ? 'active' : '' }}">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endforeach

                        <li class="page-item {{ $data->hasMorePages() ? '' : 'disabled' }}">
                            <a class="page-link" href="{{ $data->nextPageUrl() }}" aria-label="Next">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        @endif
    </div>

    <style>
        /* Base Styles */
        .message-card {
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .message-card:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        /* Avatar Styles */
        .avatar {
            font-weight: 600;
            font-size: 1rem;
            flex-shrink: 0;
        }

        /* Message Content */
        .message-content {
            background-color: #f8fafc;
            border-left: 3px solid #6c63ff;
        }

        /* Toggle Button */
        .toggle-message {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
            flex-shrink: 0;
        }

        .message-detail.show+.card-header .toggle-message,
        .message-detail.collapsing+.card-header .toggle-message {
            transform: rotate(180deg);
        }

        /* Empty State */
        .empty-state {
            max-width: 500px;
            margin: 0 auto;
        }

        .empty-icon {
            opacity: 0.5;
        }

        /* Pagination */
        .pagination .page-item.active .page-link {
            background-color: #6c63ff;
            border-color: #6c63ff;
        }

        .pagination .page-link {
            color: #6c63ff;
            margin: 0 2px;
            border-radius: 6px;
            min-width: 32px;
            text-align: center;
            font-size: 0.875rem;
            padding: 0.375rem 0.5rem;
        }

        /* Responsive Adjustments */
        @media (max-width: 767.98px) {
            .message-card .card-header {
                padding: 0.75rem;
            }
            
            .message-content {
                padding: 0.75rem !important;
            }
            
            .pagination .page-link {
                min-width: 30px;
                padding: 0.25rem 0.5rem;
                font-size: 0.8125rem;
            }
        }

        @media (min-width: 768px) {
            .h2-md {
                font-size: 2rem;
            }
            
            .h4-md {
                font-size: 1.5rem;
            }
            
            .fa-md-4x {
                font-size: 3.5rem;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Bootstrap collapse
            const collapses = document.querySelectorAll('.message-detail');

            collapses.forEach(collapse => {
                // Initialize each collapse instance
                const bsCollapse = new bootstrap.Collapse(collapse, {
                    toggle: false
                });

                // Find corresponding toggle button
                const toggleBtn = document.querySelector(
                    `.message-card[data-message-id="${collapse.dataset.messageId}"] .toggle-message`);

                // Toggle on button click
                toggleBtn.addEventListener('click', function() {
                    bsCollapse.toggle();
                });
            });

            // Close other messages when opening a new one
            document.querySelectorAll('.toggle-message').forEach(btn => {
                btn.addEventListener('click', function() {
                    const currentId = this.closest('.message-card').dataset.messageId;

                    document.querySelectorAll('.message-detail').forEach(collapse => {
                        if (collapse.dataset.messageId !== currentId && collapse.classList
                            .contains('show')) {
                            bootstrap.Collapse.getInstance(collapse).hide();
                        }
                    });
                });
            });

            const selectAll = document.getElementById('selectAll');
            const checks = document.querySelectorAll('.message-check');
            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    checks.forEach(c => c.checked = selectAll.checked);
                });
            }
        });
    </script>
@endsection
