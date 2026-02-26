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
                <div class="h-[600px] w-full bg-pearl-soft/50 rounded-b-3xl overflow-hidden relative group">
                    <!-- iFrame Placeholder -->
                    <div
                        class="absolute inset-0 bg-white/40 backdrop-blur-sm z-10 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        <p class="text-luxury-gold font-bold uppercase tracking-widest text-sm italic">Click to expand
                            calendar</p>
                    </div>
                    <!-- Simulating iFrame -->
                    <div
                        class="absolute inset-0 flex flex-col items-center justify-center text-luxury-gray/30 p-12 text-center">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a5/Google_Calendar_icon_%282020%29.svg/512px-Google_Calendar_icon_%282020%29.svg.png"
                            class="w-16 h-16 mb-6 opacity-20 grayscale" alt="">
                        <p class="text-lg font-bold">Awaiting OAuth2 Handshake</p>
                        <p class="text-sm max-w-xs mx-auto">Connect your Google account in the <a href="#"
                                class="text-luxury-gold hover:underline">Integrations Panel</a> to visualize your schedule.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Todoist Tasks Card (Sidebar style in Grid) -->
            <div class="md:col-span-4 flex flex-col gap-8">
                <div class="luxury-card flex-1 flex flex-col">
                    <div class="p-6 border-b border-luxury-gold/10 flex items-center justify-between">
                        <h3 class="text-xl font-bold flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-luxury-gold" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="m9 11 3 3L22 4" />
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                            </svg>
                            Todoist Queue
                        </h3>
                        <div
                            class="w-8 h-8 rounded-full bg-luxury-gold/10 flex items-center justify-center text-luxury-gold font-bold text-xs ring-2 ring-white">
                            3</div>
                    </div>
                    <div class="p-6 flex-1 overflow-y-auto space-y-8">
                        <!-- Dev -->
                        <div class="space-y-4">
                            <h4
                                class="text-[10px] font-black text-luxury-gray/30 uppercase tracking-[0.2em] flex items-center gap-2">
                                <span class="w-5 h-[1px] bg-luxury-gold/30"></span>
                                App Development
                            </h4>
                            <div class="space-y-3">
                                <div
                                    class="flex items-start gap-4 p-4 rounded-2xl bg-white/50 border border-luxury-gold/5 hover:border-luxury-gold/20 transition-all group">
                                    <div
                                        class="mt-1 w-5 h-5 rounded-lg border-2 border-luxury-gold/20 flex-shrink-0 group-hover:bg-luxury-gold/10 transition-colors">
                                    </div>
                                    <div>
                                        <span class="text-sm font-bold text-luxury-gray-deep block">Model Schema
                                            Definition</span>
                                        <span class="text-[10px] font-bold text-luxury-gold/60">Priority: High</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- School -->
                        <div class="space-y-4">
                            <h4
                                class="text-[10px] font-black text-luxury-gray/30 uppercase tracking-[0.2em] flex items-center gap-2">
                                <span class="w-5 h-[1px] bg-luxury-gold/30"></span>
                                Academic Pursuit
                            </h4>
                            <div class="space-y-3">
                                <div
                                    class="flex items-start gap-4 p-4 rounded-2xl bg-white/50 border border-luxury-gold/5 group">
                                    <div class="mt-1 w-5 h-5 rounded-lg border-2 border-luxury-gold/20 flex-shrink-0"></div>
                                    <div>
                                        <span class="text-sm font-bold text-luxury-gray-deep block">Review IPAS
                                            Syllabus</span>
                                        <span class="text-[10px] font-bold text-luxury-gray/30">Due: Tomorrow</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 border-t border-luxury-gold/5">
                        <button
                            class="w-full py-3 text-xs font-bold text-luxury-gold hover:text-luxury-gold/70 transition-colors uppercase tracking-[0.3em] flex items-center justify-center gap-2">
                            Refresh Sync
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
                                <path d="M21 3v5h-5" />
                                <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
                                <path d="M3 21v-5h5" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Mini Vision Widget -->
                <div class="luxury-card bg-luxury-gray-deep p-8 text-white relative overflow-hidden group h-48">
                    <div class="relative z-10 flex flex-col h-full justify-between">
                        <span class="text-[10px] font-bold text-luxury-gold uppercase tracking-[0.3em]">Vision
                            Progress</span>
                        <h3 class="text-2xl font-bold italic tracking-tight">Level 5 Master</h3>
                        <div class="w-full h-1 bg-white/10 rounded-full">
                            <div class="w-[78%] h-full bg-luxury-gold shadow-luxury-glow"></div>
                        </div>
                    </div>
                    <div
                        class="absolute -top-10 -left-10 w-32 h-32 bg-luxury-gold/5 rounded-full blur-2xl group-hover:bg-luxury-gold/10 transition-colors">
                    </div>
                </div>
            </div>
        </div>

        <!-- AI Floating Assistant Snippet (Large) -->
        <div class="luxury-card p-10 bg-white border-2 border-luxury-gold/5 relative group">
            <div class="flex flex-col md:flex-row gap-10 items-center">
                <div
                    class="w-24 h-24 rounded-3xl bg-luxury-gray-deep flex items-center justify-center flex-shrink-0 shadow-luxury-glow group-hover:scale-110 transition-transform duration-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-luxury-gold" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 8V4H8" />
                        <rect width="16" height="12" x="4" y="8" rx="2" />
                        <path d="M2 14h2" />
                        <path d="M20 14h2" />
                        <path d="M15 13v2" />
                        <path d="M9 13v2" />
                    </svg>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <span
                            class="px-2 py-1 rounded bg-luxury-gold text-white text-[10px] font-bold uppercase italic tracking-widest">Groq
                            Engine v1</span>
                        <h3 class="text-2xl font-bold text-luxury-gray-deep">Artificial Intelligence Insight</h3>
                    </div>
                    <p class="text-lg text-luxury-gray/70 font-medium italic leading-relaxed">
                        "Edan, your recent logging frequency has dropped by 12%. I recommend a 5-minute reflection session
                        tonight to recalibrate your 2-year vision. Your study pace in <span
                            class="text-luxury-gray-deep font-bold underline decoration-luxury-gold decoration-2">Neuroscience</span>
                        remains optimal."
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- CAPTURE TASK MODAL -->
    <div id="task-modal"
        class="fixed inset-0 z-[100] hidden bg-luxury-gray-deep/20 backdrop-blur-md flex items-center justify-center p-6 transition-all duration-500 opacity-0">
        <div class="luxury-card w-full max-w-lg p-10 space-y-8 translate-y-10 transition-all duration-500">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold text-luxury-gray-deep tracking-tight">Capture Mission</h3>
                <button onclick="toggleModal('task-modal')"
                    class="p-2 hover:bg-luxury-gold/10 rounded-full transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-luxury-gray/40" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 6 6 18" />
                        <path d="m6 6 12 12" />
                    </svg>
                </button>
            </div>

            <div class="space-y-6">
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Task
                        Description</label>
                    <input type="text" class="luxury-input w-full" placeholder="What needs to be done?">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Category</label>
                        <select class="luxury-input w-full appearance-none">
                            <option>App Dev</option>
                            <option>Study</option>
                            <option>Personal</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Priority</label>
                        <select class="luxury-input w-full appearance-none">
                            <option>Normal</option>
                            <option>High</option>
                            <option>Urgent</option>
                        </select>
                    </div>
                </div>

                <button class="luxury-button w-full py-4 font-bold uppercase tracking-widest text-sm shadow-luxury-glow">
                    Deploy to Todoist
                </button>
            </div>
        </div>
    </div>

    <script>
        function toggleModal(id) {
            const modal = document.getElementById(id);
            const content = modal.querySelector('.luxury-card');

            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modal.classList.remove('opacity-0');
                    content.classList.remove('translate-y-10');
                }, 10);
            } else {
                modal.classList.add('opacity-0');
                content.classList.add('translate-y-10');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 500);
            }
        }
    </script>
@endsection