@extends('layouts.app')

@section('content')
    <div class="space-y-10 pb-20">
        <!-- Welcome Header -->
        <header class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-4xl font-bold text-luxury-gray-deep tracking-tight font-display">Command Center</h1>
                <p class="text-luxury-gray/60 mt-1 font-medium italic">"The secret of getting ahead is getting started."</p>
            </div>
            <div class="flex items-center gap-4">
                <button onclick="toggleModal('task-modal')" class="luxury-button shadow-luxury-glow group">
                    <span class="relative z-10 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition-transform group-hover:rotate-90"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M5 12h14" />
                            <path d="M12 5v14" />
                        </svg>
                        Capture Task
                    </span>
                </button>
            </div>
        </header>

        <!-- Bento Grid Dashboard -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
            <!-- Calendar Card (Main Hub) -->
            <div class="md:col-span-8 luxury-card p-1">
                <div class="p-6 border-b border-luxury-gold/10 flex items-center justify-between">
                    <h3 class="text-xl font-bold flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-luxury-gold" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                            <line x1="16" x2="16" y1="2" y2="6" />
                            <line x1="8" x2="8" y1="2" y2="6" />
                            <line x1="3" x2="21" y1="10" y2="10" />
                        </svg>
                        Integrated Calendar
                    </h3>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-luxury-gray/40">Live Sync</span>
                    </div>
                </div>
                <div class="h-[600px] w-full bg-white rounded-b-3xl overflow-hidden relative group">
                    @if(env('GOOGLE_CALENDAR_IFRAME_URL'))
                        <iframe 
                            src="{{ env('GOOGLE_CALENDAR_IFRAME_URL') }}&showTitle=0&showPrint=0&showTabs=1&showCalendars=0&showTz=0&bgcolor=%23ffffff" 
                            style="border-width:0" 
                            width="100%" 
                            height="100%" 
                            frameborder="0" 
                            scrolling="no"
                            class="opacity-90 hover:opacity-100 transition-opacity duration-500">
                        </iframe>
                    @else
                        <!-- Placeholder if URL is missing -->
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-luxury-gray/30 p-12 text-center bg-pearl-soft/50">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a5/Google_Calendar_icon_%282020%29.svg/512px-Google_Calendar_icon_%282020%29.svg.png"
                                class="w-16 h-16 mb-6 opacity-20 grayscale" alt="">
                            <p class="text-lg font-bold">Integrated Calendar Offline</p>
                            <p class="text-sm max-w-xs mx-auto">Please add <code class="text-luxury-gold">GOOGLE_CALENDAR_IFRAME_URL</code> to your <code class="text-luxury-gold">.env</code> to activate the neural schedule visualization.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Todoist Tasks Card (Vue Dynamic Hub) -->
            <div class="md:col-span-4 flex flex-col gap-8">
                <todoist-deck></todoist-deck>

                <!-- Mini Vision Widget -->
                @php 
                    $avgProgress = $goals->avg('progress') ?? 0;
                    $level = floor($avgProgress / 10) + 1;
                @endphp
                <div class="luxury-card bg-luxury-gray-deep p-8 text-white relative overflow-hidden group h-48">
                    <div class="relative z-10 flex flex-col h-full justify-between">
                        <span class="text-[10px] font-bold text-luxury-gold uppercase tracking-[0.3em]">Vision Progress</span>
                        <h3 class="text-2xl font-bold italic tracking-tight">Level {{ $level }} Master</h3>
                        <div class="w-full h-1 bg-white/10 rounded-full">
                            <div class="h-full bg-luxury-gold shadow-luxury-glow transition-all duration-1000" style="width: {{ $avgProgress }}%"></div>
                        </div>
                        <p class="text-[10px] text-white/40 font-medium">Average across {{ $goals->count() }} objectives</p>
                    </div>
                    <div class="absolute -top-10 -left-10 w-32 h-32 bg-luxury-gold/5 rounded-full blur-2xl group-hover:bg-luxury-gold/10 transition-colors"></div>
                </div>
            </div>
        </div>

        <!-- AI Floating Assistant (Interactive) -->
        <div class="luxury-card p-10 bg-white border-2 border-luxury-gold/5 relative group overflow-hidden">
            <!-- AI interface code omitted for brevity but keeping structure -->
            <div class="flex flex-col lg:flex-row gap-10 items-start">
                <div class="w-24 h-24 rounded-3xl bg-luxury-gray-deep flex items-center justify-center flex-shrink-0 shadow-luxury-glow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-luxury-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8" /><rect width="16" height="12" x="4" y="8" rx="2" /><path d="M2 14h2" /><path d="M20 14h2" /><path d="M15 13v2" /><path d="M9 13v2" /></svg>
                </div>
                <div class="space-y-6 flex-1 w-full">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="px-2 py-1 rounded bg-luxury-gold text-white text-[10px] font-bold uppercase italic tracking-widest">Cognitive Advisor</span>
                            <h3 class="text-2xl font-bold text-luxury-gray-deep font-display">Elite Neural Link</h3>
                        </div>
                        
                        <!-- AI Mode Selector -->
                        <div class="flex bg-pearl-soft p-1 rounded-xl border border-luxury-gold/10 self-start">
                            <button onclick="setAiMode('tactical')" id="mode-tactical" class="ai-mode-btn active px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest transition-all">Tactical</button>
                            <button onclick="setAiMode('casual')" id="mode-casual" class="ai-mode-btn px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest transition-all opacity-40 hover:opacity-100">Casual</button>
                            <button onclick="setAiMode('strategic')" id="mode-strategic" class="ai-mode-btn px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest transition-all opacity-40 hover:opacity-100">Strategic</button>
                        </div>

                        <div id="ai-status" class="hidden">
                            <span class="flex h-3 w-3 relative">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-luxury-gold opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-luxury-gold"></span>
                            </span>
                        </div>
                    </div>
                    
                    <div id="ai-response-container" class="min-h-[80px] p-6 rounded-2xl bg-pearl-soft/30 border border-luxury-gold/5 italic text-lg text-luxury-gray/70 leading-relaxed transition-all duration-500">
                        "Elite Neural Link established. Selecting <span id="current-mode-display" class="text-luxury-gold font-bold">TACTICAL</span> parameters for mission execution."
                    </div>

                    <div class="relative">
                        <input type="text" id="ai-chat-input" 
                            class="luxury-input w-full pr-16 py-4" 
                            placeholder="Awaiting command..."
                            onkeypress="if(event.key === 'Enter') sendAiCommand()">
                        <button onclick="sendAiCommand()" class="absolute right-4 top-1/2 -translate-y-1/2 text-luxury-gold hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
                        </button>
                    </div>
                </div>
            </div>
            <style>
                .ai-mode-btn.active {
                    background: white;
                    color: var(--luxury-gray-deep);
                    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
                    opacity: 1 !important;
                }
            </style>
            <!-- Decorative neural background -->
            <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-luxury-gold/5 rounded-full blur-3xl -z-10"></div>
        </div>
    </div>

    <!-- CAPTURE TASK MODAL -->
    <div id="task-modal" class="fixed inset-0 z-[100] hidden bg-luxury-gray-deep/40 backdrop-blur-md flex items-center justify-center p-6">
        <div class="luxury-card w-full max-w-lg p-10 space-y-8 animate-in zoom-in-95 duration-300">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold text-luxury-gray-deep tracking-tight">Capture Mission</h3>
                <button onclick="toggleModal('task-modal')" class="p-2 hover:bg-luxury-gold/10 rounded-full transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-luxury-gray/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg>
                </button>
            </div>
            <div class="space-y-6">
                <!-- Simple capture form -->
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Task Description</label>
                    <input type="text" class="luxury-input w-full" placeholder="Project details...">
                </div>
                <button class="luxury-button w-full py-4 font-bold uppercase tracking-widest text-sm shadow-luxury-glow">Deploy Intelligence</button>
            </div>
        </div>
    </div>

    <script>
        function toggleModal(id) {
            const modal = document.getElementById(id);
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            } else {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        let currentAiMode = 'tactical';

        function setAiMode(mode) {
            currentAiMode = mode;
            document.querySelectorAll('.ai-mode-btn').forEach(btn => {
                btn.classList.remove('active');
                btn.classList.add('opacity-40');
            });
            const activeBtn = document.getElementById(`mode-${mode}`);
            activeBtn.classList.add('active');
            activeBtn.classList.remove('opacity-40');
            
            const modeDisplay = document.getElementById('current-mode-display');
            if (modeDisplay) modeDisplay.innerText = mode.toUpperCase();
            
            const container = document.getElementById('ai-response-container');
            const placeholderMap = {
                'tactical': "Tactical Mode: Neural link focused on mission logs and Todoist deployment.",
                'casual': "Casual Mode: Protocols relaxed. Standing by for general cognitive exchange.",
                'strategic': "Strategic Mode: Analyzing long-term architecture and systemic optimization."
            };
            container.innerHTML = `"${placeholderMap[mode]}"`;
        }

        async function sendAiCommand() {
            const input = document.getElementById('ai-chat-input');
            const container = document.getElementById('ai-response-container');
            const status = document.getElementById('ai-status');
            const prompt = input.value.trim();

            if (!prompt) return;

            input.value = '';
            input.disabled = true;
            status.classList.remove('hidden');
            
            container.innerHTML = `<div class="flex items-center gap-4 animate-pulse text-luxury-gold">
                <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Synchronizing Neural Core...</span>
            </div>`;

            try {
                const response = await axios.post("{{ route('ai.chat') }}", {
                    prompt: prompt,
                    mode: currentAiMode
                });

                container.classList.add('opacity-0');
                setTimeout(() => {
                    container.innerHTML = `"${response.data.answer}"`;
                    container.classList.remove('opacity-0');
                }, 300);
                
                if (response.data.action) {
                    const toast = document.createElement('div');
                    toast.className = "fixed bottom-10 right-10 z-[200] bg-luxury-gray-deep text-luxury-gold p-6 rounded-2xl shadow-luxury-glow flex items-center gap-4 animate-bounce";
                    toast.innerHTML = `<span>${response.data.action}</span>`;
                    document.body.appendChild(toast);
                    setTimeout(() => toast.remove(), 5000);
                }
            } catch (error) {
                container.innerHTML = "Neural Link Severed.";
                console.error(error);
            } finally {
                input.disabled = false;
                status.classList.add('hidden');
                input.focus();
            }
        }
    </script>
@endsection