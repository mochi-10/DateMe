@extends('layouts.backend')

@section('content')
<style>
    :root {
        --primary-color: #6c5ce7;
        --primary-light: #a29bfe;
        --secondary-color: #fd79a8;
        --dark-color: #2d3436;
        --light-color: #f8f9fa;
        --gray-color: #dfe6e9;
        --success-color: #00b894;
    }
    
    .message-container {
        height: calc(100vh - 150px);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin: 0 15px;
    }
    
    .conversation-list {
        border-right: 1px solid rgba(0,0,0,0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .conversation-header {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        color: white;
        padding: 1rem 1.25rem;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .conversation-search {
        background: rgba(255,255,255,0.1);
        border: none;
        color: white;
    }
    
    .conversation-search::placeholder {
        color: rgba(255,255,255,0.7);
    }
    
    .conversation-item {
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }
    
    .conversation-item:hover, .conversation-item.active {
        background: rgba(108, 92, 231, 0.1);
        border-left: 3px solid var(--primary-color);
    }
    
    .chat-container {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    
    .chat-header {
        background: white;
        padding: 0.75rem 1.25rem;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 1rem 1.5rem;
        background: #f8f9fa;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23e9ecef' fill-opacity='0.1' fill-rule='evenodd'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
        scroll-behavior: smooth;
    }
    
    .message {
        max-width: 65%;
        margin-bottom: 0.75rem;
        animation: fadeIn 0.25s ease;
    }
    
    .received .message-content {
        background: white;
        border-radius: 0 16px 16px 16px;
        padding: 10px 14px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        line-height: 1.4;
        font-size: 0.95rem;
    }
    
    .sent {
        margin-left: auto;
    }
    
    .sent .message-content {
        background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
        color: white;
        border-radius: 16px 0 16px 16px;
        padding: 10px 14px;
        box-shadow: 0 1px 4px rgba(108, 92, 231, 0.25);
    }
    
    .message-time {
        font-size: 0.75rem;
        color: #95a5a6;
        margin-top: 4px;
    }
    
    .sent .message-time {
        text-align: right;
        color: rgba(255,255,255,0.8);
    }
    
    .typing-indicator {
        display: inline-flex;
        padding: 10px 14px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        margin-top: 8px;
    }
    
    .typing-dot {
        width: 8px;
        height: 8px;
        background: var(--primary-light);
        border-radius: 50%;
        margin: 0 2px;
        animation: typing 1.4s infinite;
    }
    
    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }
    
    @keyframes typing {
        0%, 60%, 100% { transform: translateY(0); }
        30% { transform: translateY(-6px); }
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .chat-input {
        background: white;
        padding: 0.75rem 1.25rem;
        border-top: 1px solid rgba(0,0,0,0.05);
        position: sticky;
        bottom: 0;
    }
    
    .input-group-text {
        background: transparent;
        border: none;
        color: var(--primary-color);
    }
    
    .form-control {
        border: none;
        background: var(--light-color);
        border-radius: 20px !important;
        padding: 10px 18px;
        font-size: 0.95rem;
        min-height: 45px;
    }
    
    .btn-send {
        background: var(--primary-color);
        border: none;
        width: 42px;
        height: 42px;
        border-radius: 50% !important;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    
    .btn-send:hover {
        background: var(--primary-light);
        transform: translateY(-2px);
    }
    
    .user-avatar {
        width: 44px;
        height: 44px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid white;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    
    .online-status {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--success-color);
        border: 2px solid white;
    }
    
    .unread-count {
        background: var(--secondary-color);
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 600;
    }
</style>


<div class="container-fluid py-4">
    <div class="row g-4 message-container">
        <!-- Conversations List -->
        <div class="col-lg-4 p-0">
            <div class="conversation-list">
                <div class="conversation-header">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0"><i class="fas fa-comment-alt me-2"></i>Messages</h4>
                        <button class="btn btn-light btn-sm rounded-pill">
                            <i class="fas fa-edit me-1"></i> New Chat
                        </button>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text conversation-search">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" class="form-control conversation-search" placeholder="Search messages...">
                    </div>
                </div>
                <div class="flex-grow-1 overflow-auto">
                    @foreach($conversations as $conversation)
                        <a href="#" class="d-block text-decoration-none conversation-item {{ $activeChat == $conversation['id'] ? 'active' : '' }}">
                            <div class="p-3">
                                <div class="d-flex align-items-center">
                                    <div class="position-relative me-3">
                                        <img src="{{ $conversation['user']['image'] }}" class="user-avatar" alt="{{ $conversation['user']['name'] }}">
                                        @if($conversation['user']['is_online'])
                                            <span class="online-status"></span>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0 fw-bold text-dark">{{ $conversation['user']['name'] }}</h6>
                                            <small class="text-muted">{{ $conversation['time_ago'] }}</small>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <p class="mb-0 text-muted text-truncate" style="max-width: 180px;">
                                                {{ $conversation['last_message'] }}
                                            </p>
                                            @if($conversation['unread_count'] > 0)
                                                <span class="unread-count">
                                                    {{ $conversation['unread_count'] }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="col-lg-8 p-0">
            <div class="chat-container h-100">
                <!-- Chat Header -->
                <div class="chat-header d-flex align-items-center">
                    <div class="d-flex align-items-center flex-grow-1">
                        <div class="position-relative me-3">
                            <img src="{{ $conversations[0]['user']['image'] }}" class="user-avatar" alt="{{ $conversations[0]['user']['name'] }}">
                            @if($conversations[0]['user']['is_online'])
                                <span class="online-status"></span>
                            @endif
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">{{ $conversations[0]['user']['name'] }}</h5>
                            <small class="text-muted">
                                @if($conversations[0]['user']['is_online'])
                                    <span class="text-success"><i class="fas fa-circle"></i> Online</span>
                                @else
                                    <i class="far fa-clock"></i> Last seen recently
                                @endif
                            </small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <button class="btn btn-light rounded-circle me-2" data-bs-toggle="tooltip" title="Voice Call">
                            <i class="fa fa-phone-alt text-primary"></i>
                        </button>
                        <button class="btn btn-light rounded-circle me-2" data-bs-toggle="tooltip" title="Video Call">
                            <i class="fa fa-video text-primary"></i>
                        </button>
                        <div class="dropdown">
                            <button class="btn btn-light rounded-circle" type="button" data-bs-toggle="dropdown">
                                <i class="fa fa-ellipsis-v text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#"><i class="fa fa-user me-2"></i>View Profile</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fa fa-bell-slash me-2"></i>Mute Notifications</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="#"><i class="fa fa-trash me-2"></i>Delete Chat</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Messages -->
                <div class="chat-messages">
                    <div class="text-center mb-4">
                        <span class="badge bg-white text-muted px-3 py-2 fw-normal">Today</span>
                    </div>

                    <!-- Received Message -->
                    <div class="message received">
                        <div class="d-flex">
                            <img src="{{ $conversations[0]['user']['image'] }}" class="user-avatar me-2" width="36" height="36" alt="{{ $conversations[0]['user']['name'] }}">
                            <div>
                                <div class="message-content">
                                    Hey there! How are you doing today? 😊
                                </div>
                                <div class="message-time">10:30 AM</div>
                            </div>
                        </div>
                    </div>

                    <!-- Sent Message -->
                    <div class="message sent">
                        <div>
                            <div class="message-content">
                                Hi! I'm doing great, thanks for asking! How about you?
                            </div>
                            <div class="message-time">10:32 AM <i class="fas fa-check-double ms-1"></i></div>
                        </div>
                    </div>

                    <!-- Received Message -->
                    <div class="message received">
                        <div class="d-flex">
                            <img src="{{ $conversations[0]['user']['image'] }}" class="user-avatar me-2" width="36" height="36" alt="{{ $conversations[0]['user']['name'] }}">
                            <div>
                                <div class="message-content">
                                    I'm good too! I was thinking, would you like to grab coffee this weekend?
                                </div>
                                <div class="message-time">10:33 AM</div>
                            </div>
                        </div>
                    </div>

                    <!-- Typing Indicator -->
                    <div class="typing-indicator">
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                    </div>
                </div>

                <!-- Message Input -->
                <div class="chat-input">
                    <form class="d-flex align-items-center">
                        <button type="button" class="btn btn-link text-muted me-2">
                            <i class="far fa-smile fs-5"></i>
                        </button>
                        <div class="flex-grow-1 me-2">
                            <input type="text" class="form-control" placeholder="Type a message...">
                        </div>
                        <button type="button" class="btn btn-link text-muted me-2">
                            <i class="fas fa-paperclip fs-5"></i>
                        </button>
                        <button type="submit" class="btn-send">
                            <i class="fas fa-paper-plane text-white"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        // Auto-scroll chat to bottom
        const chatMessages = document.querySelector('.chat-messages');
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    });
</script>
@endsection
