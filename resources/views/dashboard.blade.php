<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Система повідомлень') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="chatComponent({{ Auth::id() }}, {{ Js::from($users) }})">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex" style="min-height: 500px;">
                <!-- Users List -->
                <div class="w-1/3 border-r p-4">
                    <h3 class="font-bold mb-4">Користувачі</h3>
                    <ul>
                        <!-- Saved Messages (Current User) Always Top -->
                        <li @click="selectUser(authId, 'Збережене', true)" 
                            :class="selectedUser && selectedUser.id == authId ? 'bg-blue-100' : ''"
                            class="p-2 cursor-pointer hover:bg-gray-100 rounded mb-1 flex items-center gap-2">
                            <span class="text-blue-600">🔖</span> <strong>Збережене</strong>
                        </li>

                        <!-- Other Users -->
                        <template x-for="user in otherUsers" :key="user.id">
                            <li @click="selectUser(user.id, user.name, false)" 
                                :class="selectedUser && selectedUser.id == user.id ? 'bg-blue-100' : ''"
                                class="p-2 cursor-pointer hover:bg-gray-100 rounded mb-1"
                                x-text="user.name">
                            </li>
                        </template>
                    </ul>
                </div>

                <!-- Chat Area -->
                <div class="w-2/3 flex flex-col p-4">
                    <template x-if="selectedUser">
                        <div class="flex flex-col h-full">
                            <div>
                                <h3 class="font-bold" x-text="selectedUser.name"></h3>
                                <p class="text-xs text-gray-500 mb-4" x-show="selectedUser.isSelf">Діалог з самим собою</p>
                                <p class="text-xs text-gray-500 mb-4" x-show="!selectedUser.isSelf">Онлайн</p>
                            </div>
                            
                            <!-- Messages -->
                            <div class="flex-1 overflow-y-auto mb-4 border p-2 rounded" id="messages-container">
                                <template x-for="msg in messages" :key="msg.id">
                                    <div :class="msg.sender_id == authId ? 'text-right' : 'text-left'" class="mb-2">
                                        <div :class="msg.sender_id == authId ? 'bg-blue-500 text-white' : 'bg-gray-200'" 
                                             class="inline-block p-2 rounded-lg max-w-xs text-left">
                                            <p x-text="msg.message"></p>
                                            <div class="flex justify-end gap-1 items-center">
                                                <span class="text-[10px] opacity-75" x-text="new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <!-- Input -->
                            <div class="flex gap-2">
                                <input type="text" x-model="newMessage" @keydown.enter="sendMessage" 
                                       class="flex-1 border rounded p-2" placeholder="Введіть повідомлення...">
                                <button @click="sendMessage" class="bg-blue-600 text-white px-4 py-2 rounded">Надіслати</button>
                            </div>
                        </div>
                    </template>
                    <template x-if="!selectedUser">
                        <div class="flex items-center justify-center h-full text-gray-500">
                            Оберіть користувача для початку чату
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <script>
        function chatComponent(authId, initialUsers) {
            return {
                authId: authId,
                users: initialUsers,
                selectedUser: null,
                messages: [],
                newMessage: '',
                
                get otherUsers() {
                    return this.users.filter(u => u.id !== this.authId);
                },

                init() {
                    const setupEcho = () => {
                        if (window.Echo) {
                            // Listen for new messages
                            window.Echo.private(`messenger.${this.authId}`)
                                .listen('MessageSent', (e) => {
                                    if (this.selectedUser && e.message.sender_id === this.selectedUser.id) {
                                        this.messages.push(e.message);
                                        this.scrollToBottom();
                                    }
                                });

                            // Listen for new users
                            window.Echo.channel('messenger-public')
                                .listen('UserJoined', (e) => {
                                    if (!this.users.find(u => u.id === e.user.id)) {
                                        this.users.push(e.user);
                                    }
                                });
                        } else {
                            setTimeout(setupEcho, 100);
                        }
                    };
                    setupEcho();
                },

                selectUser(id, name, isSelf = false) {
                    this.selectedUser = { id, name, isSelf };
                    this.fetchMessages();
                },

                fetchMessages() {
                    fetch(`/messages/${this.selectedUser.id}`)
                        .then(res => res.json())
                        .then(data => {
                            this.messages = data;
                            this.scrollToBottom();
                        });
                },

                sendMessage() {
                    if (!this.newMessage.trim()) return;

                    const data = {
                        receiver_id: this.selectedUser.id,
                        message: this.newMessage
                    };

                    fetch('/messages', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(data)
                    })
                    .then(res => res.json())
                    .then(res => {
                        this.messages.push(res.message);
                        this.newMessage = '';
                        this.scrollToBottom();
                    });
                },

                scrollToBottom() {
                    setTimeout(() => {
                        const container = document.getElementById('messages-container');
                        if (container) container.scrollTop = container.scrollHeight;
                    }, 50);
                }
            }
        }
    </script>
</x-app-layout>
