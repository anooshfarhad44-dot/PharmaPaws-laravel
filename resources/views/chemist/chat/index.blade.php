@extends('layouts.chemist')

@section('heading', 'Messages')

@section('content')
<div class="flex h-[calc(100vh-10rem)] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <!-- Rooms List -->
    <div class="w-80 flex-shrink-0 border-r border-slate-200 bg-slate-50/50">
        <div class="border-b border-slate-200 p-4 bg-white">
            <h2 class="text-sm font-bold text-slate-900">Conversations</h2>
        </div>
        <div class="overflow-y-auto h-full pb-16">
            @forelse($rooms as $room)
                <button 
                    onclick="loadRoom({{ $room->id }})"
                    id="room-{{ $room->id }}"
                    class="room-item w-full flex items-center gap-3 p-4 hover:bg-white transition-colors border-b border-slate-100 {{ request('room') == $room->id ? 'bg-white' : '' }}"
                >
                    <div class="relative h-10 w-10 flex-shrink-0 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold">
                        {{ substr($room->customer->name, 0, 1) }}
                    </div>
                    <div class="flex-1 text-left min-w-0">
                        <div class="flex items-center justify-between">
                            <span class="block text-sm font-semibold text-slate-900 truncate">{{ $room->customer->name }}</span>
                            @if($room->latestMessage)
                                <span class="text-[10px] text-slate-400">{{ $room->latestMessage->created_at->diffForHumans(null, true) }}</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-xs text-slate-500 truncate flex-1">
                                {{ $room->latestMessage->message ?? 'No messages yet' }}
                            </p>
                            @if($room->unread_count > 0)
                                <span class="ml-2 flex h-4 w-4 items-center justify-center rounded-full bg-emerald-500 text-[10px] font-bold text-white">
                                    {{ $room->unread_count }}
                                </span>
                            @endif
                        </div>
                    </div>
                </button>
            @empty
                <div class="p-8 text-center text-slate-500">
                    <p class="text-sm">No conversations found.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Chat Area -->
    <div class="flex-1 flex flex-col bg-white" id="chat-container">
        <div id="no-room-selected" class="flex-1 flex flex-col items-center justify-center text-slate-500">
            <svg class="h-12 w-12 mb-4 text-slate-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            <p>Select a conversation to start chatting</p>
        </div>

        <div id="active-room" class="hidden flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <div class="border-b border-slate-200 p-4 flex items-center justify-between bg-white">
                <div class="flex items-center gap-3">
                    <div id="active-user-avatar" class="h-8 w-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-bold text-sm"></div>
                    <div>
                        <h3 id="active-user-name" class="text-sm font-bold text-slate-900"></h3>
                        <div class="flex items-center gap-1">
                            <span id="online-status-dot" class="h-1.5 w-1.5 rounded-full bg-slate-300"></span>
                            <p id="online-status-text" class="text-[10px] text-slate-500">Offline</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Messages -->
            <div id="messages-list" class="flex-1 overflow-y-auto p-4 space-y-4 bg-slate-50/30"></div>

            <!-- Input -->
            <div class="p-4 border-t border-slate-200">
                <form id="message-form" class="flex items-center gap-2">
                    <input 
                        type="text" 
                        id="message-input"
                        placeholder="Type a message..."
                        class="flex-1 rounded-xl border border-slate-200 px-4 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500"
                        autocomplete="off"
                    >
                    <button type="submit" class="rounded-xl bg-emerald-600 p-2 text-white hover:bg-emerald-700 shadow-sm transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentRoomId = null;
    const authId = {{ auth()->id() }};

    function loadRoom(roomId) {
        currentRoomId = roomId;
        
        // UI updates
        document.querySelectorAll('.room-item').forEach(el => el.classList.remove('bg-white'));
        document.getElementById(`room-${roomId}`).classList.add('bg-white');
        document.getElementById('no-room-selected').classList.add('hidden');
        document.getElementById('active-room').classList.remove('hidden');

        // Fetch messages
        fetch(`/chat/${roomId}`)
            .then(res => res.json())
            .then(data => {
                const userName = data.room.customer.name;
                document.getElementById('active-user-name').textContent = userName;
                document.getElementById('active-user-avatar').textContent = userName.charAt(0);
                
                // Set online status
                const statusDot = document.getElementById('online-status-dot');
                const statusText = document.getElementById('online-status-text');
                if (data.other_user_online) {
                    statusDot.classList.remove('bg-slate-300');
                    statusDot.classList.add('bg-emerald-500');
                    statusText.textContent = 'Online';
                    statusText.classList.add('text-emerald-600');
                } else {
                    statusDot.classList.remove('bg-emerald-500');
                    statusDot.classList.add('bg-slate-300');
                    statusText.textContent = 'Offline';
                    statusText.classList.remove('text-emerald-600');
                }

                const list = document.getElementById('messages-list');
                list.innerHTML = '';
                data.messages.forEach(msg => appendMessage(msg));
                scrollToBottom();

                // Listen for real-time messages
                window.Echo.private(`chat.${roomId}`)
                    .listen('MessageSent', (e) => {
                        if (currentRoomId === roomId) {
                            appendMessage(e.message);
                            scrollToBottom();
                        }
                    });
            });
    }

    function appendMessage(msg) {
        const list = document.getElementById('messages-list');
        const isMe = msg.user_id === authId;
        const time = new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        
        const div = document.createElement('div');
        div.className = `flex ${isMe ? 'justify-end' : 'justify-start'}`;
        
        div.innerHTML = `
            <div class="max-w-[70%]">
                <div class="rounded-2xl px-4 py-2 text-sm shadow-sm ${
                    isMe ? 'bg-emerald-600 text-white rounded-tr-none' : 'bg-slate-100 text-slate-900 rounded-tl-none border border-slate-200'
                }">
                    ${msg.message}
                </div>
                <div class="mt-1 text-[10px] text-slate-400 ${isMe ? 'text-right' : 'text-left'}">
                    ${time}
                </div>
            </div>
        `;
        
        list.appendChild(div);
    }

    function scrollToBottom() {
        const list = document.getElementById('messages-list');
        list.scrollTop = list.scrollHeight;
    }

    document.getElementById('message-form').onsubmit = function(e) {
        e.preventDefault();
        const input = document.getElementById('message-input');
        const message = input.value.trim();
        
        if (!message || !currentRoomId) return;

        input.value = '';

        fetch(`/chat/${currentRoomId}/messages`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ message })
        })
        .then(res => res.json())
        .then(data => {
            appendMessage(data.message);
            scrollToBottom();
        });
    };

    // Auto-load if room in URL
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('room')) {
        loadRoom(urlParams.get('room'));
    }
</script>
@endpush
@endsection
