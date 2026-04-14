<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Messages') }}
        </h2>
    </x-slot>

    <div class="py-8" x-data="chatComponent({{ Auth::id() }}, {{ $user->id }}, {{ $messages->toJson() }})">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex h-[75vh] border border-gray-200">
                
                <!-- Sidebar -->
                <div class="w-1/3 border-r border-gray-200 flex-col hidden md:flex">
                    <div class="p-4 border-b border-gray-200 bg-gray-50 h-[70px] flex items-center">
                        <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wide">Recent Chats</h3>
                    </div>
                    <div class="flex-1 overflow-y-auto">
                        <ul class="divide-y divide-gray-100">
                            @foreach ($users as $u)
                                <li>
                                    <a href="{{ route('chat.show', $u->id) }}" class="flex items-center px-4 py-4 hover:bg-gray-50 transition duration-150 {{ $u->id == $user->id ? 'bg-blue-50 border-l-4 border-blue-600' : 'border-l-4 border-transparent' }}">
                                        <div class="flex-shrink-0 relative">
                                            <span class="inline-block h-10 w-10 rounded-full overflow-hidden bg-gray-200 border border-gray-300">
                                                <svg class="h-full w-full text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="ml-3 flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $u->name }}</p>
                                            <p class="text-xs text-gray-500 truncate mt-0.5">Click to view messages</p>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Chat Area -->
                <div class="flex-1 flex flex-col w-full md:w-2/3 bg-gray-50">
                    
                    <!-- Chat Header -->
                    <div class="px-6 border-b border-gray-200 bg-white flex items-center justify-between h-[70px] shadow-sm z-10">
                        <div class="flex items-center">
                            <a href="{{ route('chat.index') }}" class="md:hidden mr-4 text-gray-500 hover:text-gray-900 transition flex items-center justify-center p-2 -ml-2 rounded-full hover:bg-gray-100">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </a>
                            <span class="inline-block h-10 w-10 rounded-full overflow-hidden bg-gray-200 border border-gray-300">
                                <svg class="h-full w-full text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </span>
                            <div class="ml-3">
                                <p class="text-base font-bold text-gray-900">{{ $user->name }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Messages Container -->
                    <div class="flex-1 p-6 overflow-y-auto" id="messages-container">
                        
                        <!-- Empty State -->
                        <template x-if="messages.length === 0">
                            <div class="h-full flex flex-col items-center justify-center text-center">
                                <span class="bg-gray-100 text-gray-500 text-sm px-4 py-2 rounded-full font-medium">No messages here yet</span>
                            </div>
                        </template>

                        <div class="flex flex-col space-y-4">
                            <template x-for="message in messages" :key="message.id">
                                <div class="flex" :class="message.sender_id == authId ? 'justify-end' : 'justify-start'">
                                    <div class="max-w-[75%] px-4 py-2 shadow-sm text-[15px] flex flex-col"
                                         :class="message.sender_id == authId 
                                            ? 'bg-blue-600 text-white rounded-2xl rounded-br-sm' 
                                            : 'bg-white text-gray-900 rounded-2xl rounded-bl-sm border border-gray-200'">
                                        <p x-text="message.content" class="whitespace-pre-wrap word-break"></p>
                                        <div class="text-[11px] mt-1 text-right flex justify-end items-center" 
                                             :class="message.sender_id == authId ? 'text-blue-200' : 'text-gray-500'">
                                            <span x-text="new Date(message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Input Area -->
                    <div class="p-4 bg-white border-t border-gray-200 z-10">
                        <form @submit.prevent="sendMessage" class="flex space-x-4 items-center">
                            <input type="text" x-model="newMessage" x-ref="messageInput" class="flex-1 block w-full rounded-full border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 bg-gray-50 py-3 px-5 text-[15px]" placeholder="Type a message...">
                            <button type="submit" class="inline-flex items-center justify-center p-3 border border-transparent rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors" :disabled="newMessage.trim() === ''">
                                <svg class="h-5 w-5 rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                  <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('chatComponent', (authId, receiverId, initialMessages) => ({
                authId: authId,
                receiverId: receiverId,
                messages: initialMessages,
                newMessage: '',

                init() {
                    if (window.Echo) {
                        window.Echo.private(`chat.${this.authId}`)
                            .listen('MessageSent', (e) => {
                                if (e.message.sender_id === this.receiverId) {
                                    this.messages.push(e.message);
                                    this.scrollToBottom();
                                }
                            });
                    }

                    this.$nextTick(() => {
                        this.scrollToBottom();
                        // Optional autofocus, only when large
                        if (this.$refs.messageInput && window.innerWidth > 768) {
                            this.$refs.messageInput.focus();
                        }
                    });
                },

                sendMessage() {
                    if (this.newMessage.trim() === '') return;

                    let contentToSend = this.newMessage;
                    let tempMessage = {
                        id: 'temp_' + Date.now(),
                        sender_id: this.authId,
                        receiver_id: this.receiverId,
                        content: contentToSend,
                        created_at: new Date().toISOString(),
                    };
                    
                    this.messages.push(tempMessage);
                    this.newMessage = '';
                    this.scrollToBottom();

                    fetch(`/chat/${this.receiverId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ content: contentToSend })
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Network error');
                        return response.json();
                    })
                    .then(data => {
                        const index = this.messages.findIndex(m => m.id === tempMessage.id);
                        if (index !== -1) {
                            this.messages[index] = data;
                        }
                    })
                    .catch(error => {
                        const index = this.messages.findIndex(m => m.id === tempMessage.id);
                        if (index !== -1) {
                            this.messages[index].content += ' ⚠️';
                        }
                    });
                },

                scrollToBottom() {
                    this.$nextTick(() => {
                        let container = document.getElementById('messages-container');
                        if(container) {
                            container.scrollTo({
                                top: container.scrollHeight,
                                behavior: 'smooth'
                            });
                        }
                    });
                }
            }));
        });
    </script>
    @endpush
</x-app-layout>
