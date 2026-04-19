<script>
    function chatAssistant() {
        return {
            isOpen: false,
            userInput: '',
            isTyping: false,
            messages: [],
            
            toggleChat() {
                this.isOpen = !this.isOpen;
                if(this.isOpen) {
                    this.scrollToBottom();
                }
            },
            
            closeChat() {
                this.isOpen = false;
            },
            
            async sendMessage() {
                if(this.userInput.trim() === '') return;
                
                const message = this.userInput;
                this.messages.push({ type: 'user', text: message });
                this.userInput = '';
                this.isTyping = true;
                
                this.scrollToBottom();
                
                try {
                    const response = await fetch('{{ route("chat.message") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ message: message })
                    });
                    
                    const data = await response.json();
                    
                    setTimeout(() => {
                        this.isTyping = false;
                        this.messages.push({ type: 'bot', text: data.answer });
                        this.scrollToBottom();
                    }, 800);
                    
                } catch (error) {
                    this.isTyping = false;
                    this.messages.push({ type: 'bot', text: "Mes excuses, une perturbation temporaire m'empêche de vous répondre. Veuillez réessayer prochainement." });
                }
            },
            
            scrollToBottom() {
                setTimeout(() => {
                    const container = document.getElementById('chat-messages');
                    if(container) {
                        container.scrollTop = container.scrollHeight;
                    }
                }, 50);
            }
        }
    }
</script>

<div x-data="chatAssistant()" 
     class="chat-concierge-wrapper"
     style="position: fixed; bottom: 32px; right: 32px; z-index: 99999; min-width: 64px; min-height: 64px;"
     @keydown.escape.window="closeChat()">
    
    <!-- Floating Luxury Button -->
    <button @click="toggleChat()" 
            class="relative group"
            :class="isOpen ? 'scale-0 opacity-0' : 'scale-100 opacity-100'"
            style="position: relative; transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); display: flex; align-items: center; justify-content: center; width: 64px; height: 64px; border-radius: 9999px; background-color: #0B0E14; border: 1px solid rgba(212, 175, 55, 0.3); box-shadow: 0 0 30px rgba(212, 175, 55, 0.3);">
        <div class="absolute -inset-1 bg-gradient-to-r from-[#D4AF37] to-[#B8860B] rounded-full blur opacity-40 group-hover:opacity-100 transition duration-1000 group-hover:duration-200 animate-pulse"></div>
        <div class="relative flex items-center justify-center w-full h-full rounded-full">
            <svg class="w-7 h-7 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 28px; height: 28px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
            </svg>
            <span class="absolute -top-1 -right-1 flex h-4 w-4" style="position: absolute; top: -4px; right: -4px; display: flex; width: 16px; height: 16px;">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#D4AF37] opacity-75" style="position: absolute; display: inline-flex; width: 100%; height: 100%; border-radius: 9999px; background-color: #D4AF37; opacity: 0.75;"></span>
              <span class="relative inline-flex rounded-full h-4 w-4 bg-[#D4AF37]" style="position: relative; display: inline-flex; width: 16px; height: 16px; border-radius: 9999px; background-color: #D4AF37;"></span>
            </span>
        </div>
    </button>

    <!-- Chat Window (Glassmorphic) -->
    <div x-show="isOpen" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="translate-y-10 opacity-0 scale-95"
         x-transition:enter-end="translate-y-0 opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="translate-y-0 opacity-100 scale-100"
         x-transition:leave-end="translate-y-10 opacity-0 scale-95"
         class="absolute bottom-0 right-0 w-[400px] h-[600px] bg-[#0B0E14]/80 backdrop-blur-2xl border border-white/10 rounded-[2.5rem] shadow-[0_20px_80px_rgba(0,0,0,0.8)] flex flex-col overflow-hidden"
         style="display: none;">
        
        <!-- Header -->
        <div class="p-8 bg-gradient-to-r from-[#0B0E14] to-[#1a1c22] border-b border-white/5 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gradient-to-br from-[#D4AF37] to-[#B8860B] rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="text-black font-black text-xl">O</span>
                </div>
                <div>
                    <h3 class="text-sm font-black text-white uppercase tracking-widest Outfit leading-none">Concierge</h3>
                    <p class="text-[9px] text-[#D4AF37] font-black uppercase tracking-[0.3em] mt-1.5 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Elite Assistant
                    </p>
                </div>
            </div>
            <button @click="closeChat()" class="p-2 text-gray-500 hover:text-white transition group">
                <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <!-- Messages Area -->
        <div id="chat-messages" class="flex-1 overflow-y-auto p-8 space-y-6 scrollbar-hide">
            <!-- Welcome message -->
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-[#D4AF37]/10 flex items-center justify-center text-[10px] text-[#D4AF37] font-black border border-[#D4AF37]/20 shrink-0">O</div>
                <div class="bg-white/5 border border-white/5 px-5 py-4 rounded-2xl rounded-tl-none max-w-[85%] shadow-xl">
                    <p class="text-xs text-gray-200 leading-relaxed font-medium italic">Bienvenue au salon **L'Obsidienne**. Je suis votre assistant personnel. Comment puis-je parfaire votre style aujourd'hui ?</p>
                </div>
            </div>

            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.type === 'user' ? 'flex justify-end' : 'flex items-start gap-3 animate-fade-in'">
                    <div x-show="msg.type === 'bot'" class="w-8 h-8 rounded-xl bg-[#D4AF37]/10 flex items-center justify-center text-[10px] text-[#D4AF37] font-black border border-[#D4AF37]/20 shrink-0">O</div>
                    <div :class="msg.type === 'user' ? 'bg-[#D4AF37] text-black px-5 py-4 rounded-2xl rounded-tr-none shadow-xl border border-[#D4AF37]/20' : 'bg-white/5 border border-white/5 px-5 py-4 rounded-2xl rounded-tl-none shadow-xl'" class="max-w-[85%]">
                        <p class="text-xs font-semibold leading-relaxed" x-html="msg.text"></p>
                    </div>
                </div>
            </template>
            
            <div x-show="isTyping" class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-[#D4AF37]/10 flex items-center justify-center text-[10px] text-[#D4AF37] font-black border border-[#D4AF37]/20 shrink-0">O</div>
                <div class="bg-white/5 border border-white/5 px-5 py-4 rounded-2xl rounded-tl-none shadow-xl">
                    <div class="flex gap-1">
                        <span class="w-1 h-1 bg-gray-500 rounded-full animate-bounce"></span>
                        <span class="w-1 h-1 bg-gray-500 rounded-full animate-bounce [animation-delay:0.2s]"></span>
                        <span class="w-1 h-1 bg-gray-500 rounded-full animate-bounce [animation-delay:0.4s]"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="p-8 bg-[#050505]/50 border-t border-white/5">
            <div class="relative group">
                <input type="text" 
                       x-model="userInput" 
                       @keyup.enter="sendMessage()"
                       placeholder="Étoffer votre style..." 
                       class="w-full bg-[#0B0E14] border-2 border-white/5 rounded-2xl px-6 py-4 pr-16 text-xs text-white placeholder-gray-600 focus:border-[#D4AF37]/50 focus:ring-0 transition-all">
                <button @click="sendMessage()" 
                        class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-[#D4AF37] text-black rounded-xl flex items-center justify-center hover:scale-105 transition shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
            <p class="text-[8px] text-gray-700 font-black uppercase tracking-[0.3em] mt-4 text-center">Service Excellence — L'Obsidienne Haute Coiffure</p>
        </div>
    </div>
</div>

<style>
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.4s ease-out forwards; }
</style>
