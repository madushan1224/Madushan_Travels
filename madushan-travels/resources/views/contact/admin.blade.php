@extends('layouts.app')

@section('title', 'Contact Messages - Madushan Travels Admin')

@section('additional-styles')
<style>
    body::before {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        z-index: 0;
        background: rgba(24, 40, 72, 0.35);
        backdrop-filter: blur(8px) saturate(160%);
        -webkit-backdrop-filter: blur(8px) saturate(160%);
        pointer-events: none;
    }
    .admin-container {
        margin-top: 150px;
        position: relative;
        z-index: 1;
    }
    .contact-card {
        background: rgba(14, 43, 82, 0.85);
        border-radius: 1rem;
        box-shadow: 0 4px 16px rgba(28,102,197,0.13);
        padding: 1.5rem;
        margin-bottom: 1rem;
        color: #e3f2fd;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .contact-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(28,102,197,0.18);
    }
    .contact-card.unread {
        border-left: 4px solid #ffc107;
        background: rgba(14, 43, 82, 0.95);
    }
    .contact-card.read {
        border-left: 4px solid #28a745;
    }
    .contact-card.replied {
        border-left: 4px solid #17a2b8;
    }
    .contact-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 1rem;
    }
    .contact-name {
        color: #a8dc18;
        font-weight: 600;
        font-size: 1.1rem;
    }
    .contact-email {
        color: #7cbbee;
        font-size: 0.9rem;
    }
    .contact-date {
        color: #b3e5fc;
        font-size: 0.8rem;
    }
    .contact-subject {
        color: #e3f2fd;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }
    .contact-message {
        color: #b3e5fc;
        line-height: 1.5;
    }
    .status-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-weight: 600;
    }
    .status-unread {
        background: #ffc107;
        color: #000;
    }
    .status-read {
        background: #28a745;
        color: #fff;
    }
    .status-replied {
        background: #17a2b8;
        color: #fff;
    }
    .btn-action {
        background: linear-gradient(90deg, #1976d2 0%, #0a1a2f 100%);
        border: none;
        color: #e3f2fd;
        font-size: 0.8rem;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        transition: background 0.2s;
    }
    .btn-action:hover {
        background: linear-gradient(90deg, #0a1a2f 0%, #1976d2 100%);
        color: #e3f2fd;
    }
    .stats-card {
        background: rgba(14, 43, 82, 0.85);
        border-radius: 1rem;
        box-shadow: 0 4px 16px rgba(28,102,197,0.13);
        padding: 1.5rem;
        color: #e3f2fd;
        text-align: center;
    }
    .stats-number {
        font-size: 2rem;
        font-weight: 700;
        color: #a8dc18;
    }
    .stats-label {
        color: #7cbbee;
        font-size: 0.9rem;
    }
</style>
@endsection

@section('content')
    <div class="container admin-container">
        <h1 class="fw-bold mb-4 text-center" style="color: #a8dc18;">Contact Messages</h1>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number">{{ $contacts->total() }}</div>
                    <div class="stats-label">Total Messages</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number">{{ $contacts->where('is_read', false)->count() }}</div>
                    <div class="stats-label">Unread</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number">{{ $contacts->where('is_read', true)->whereNull('replied_at')->count() }}</div>
                    <div class="stats-label">Read</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-number">{{ $contacts->whereNotNull('replied_at')->count() }}</div>
                    <div class="stats-label">Replied</div>
                </div>
            </div>
        </div>
        
        <!-- Contact Messages -->
        @forelse($contacts as $contact)
            <div class="contact-card {{ $contact->replied_at ? 'replied' : ($contact->is_read ? 'read' : 'unread') }}">
                <div class="row">
                    <div class="col-md-8">
                        <div class="contact-header">
                            <div>
                                <div class="contact-name">{{ $contact->name }}</div>
                                <div class="contact-email">{{ $contact->email }}</div>
                            </div>
                        </div>
                        <div class="contact-subject">{{ $contact->subject }}</div>
                        <div class="contact-message">{{ Str::limit($contact->message, 200) }}</div>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="mb-2">
                            @if($contact->replied_at)
                                <span class="status-badge status-replied">Replied</span>
                            @elseif($contact->is_read)
                                <span class="status-badge status-read">Read</span>
                            @else
                                <span class="status-badge status-unread">Unread</span>
                            @endif
                        </div>
                        <div class="contact-date mb-3">{{ $contact->created_at->format('M j, Y g:i A') }}</div>
                        <div class="d-flex flex-column gap-2">
                            @if(!$contact->is_read)
                                <form action="{{ route('contact.read', $contact) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-action">Mark as Read</button>
                                </form>
                            @endif
                            @if($contact->is_read && !$contact->replied_at)
                                <form action="{{ route('contact.replied', $contact) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-action">Mark as Replied</button>
                                </form>
                            @endif
                            <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}" class="btn btn-action">Reply via Email</a>
                        </div>
                    </div>
                </div>
                @if(strlen($contact->message) > 200)
                    <div class="mt-3">
                        <button class="btn btn-sm btn-outline-light" onclick="toggleMessage({{ $contact->id }})">Show Full Message</button>
                        <div id="fullMessage{{ $contact->id }}" class="mt-2 d-none">
                            <strong>Full Message:</strong><br>
                            {{ $contact->message }}
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center py-5">
                <h4 style="color: #7cbbee;">No contact messages yet</h4>
                <p class="text-muted">Contact messages will appear here when customers send inquiries.</p>
            </div>
        @endforelse
        
        <!-- Pagination -->
        @if($contacts->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $contacts->links() }}
            </div>
        @endif
    </div>
@endsection

@section('scripts')
<script>
function toggleMessage(contactId) {
    const messageDiv = document.getElementById('fullMessage' + contactId);
    const button = event.target;
    
    if (messageDiv.classList.contains('d-none')) {
        messageDiv.classList.remove('d-none');
        button.textContent = 'Hide Full Message';
    } else {
        messageDiv.classList.add('d-none');
        button.textContent = 'Show Full Message';
    }
}
</script>
@endsection
