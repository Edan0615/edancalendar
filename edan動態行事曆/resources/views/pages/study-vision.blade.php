@extends('layouts.app')

@section('content')
    <div class="space-y-12 pb-20">
        <!-- Header -->
        <header class="flex flex-col md:flex-row md:items-end justify-between gap-8">
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-1 h-8 bg-luxury-gold rounded-full"></div>
                    <h1 class="text-5xl font-bold text-luxury-gray-deep tracking-tight font-display">Study & Vision</h1>
                </div>
                <p class="text-luxury-gray/60 font-medium max-w-xl text-lg italic leading-relaxed">
                    "The only way to do great work is to love what you do. If you haven't found it yet, keep looking."
                </p>
            </div>
            <div class="flex items-center gap-6">
                <button onclick="toggleModal('vision-modal')"
                    class="luxury-button !bg-luxury-gold text-white font-black uppercase tracking-[0.2em] px-8 shadow-luxury-glow">Expand
                    Vision</button>
            </div>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Daily Study Logs (Room) -->
            <div class="lg:col-span-8 space-y-10">
                <div class="luxury-card p-1 relative overflow-hidden">
                    <div
                        class="p-8 border-b border-luxury-gold/10 flex items-center justify-between bg-white relative z-10">
                        <div>
                            <h3
                                class="text-2xl font-bold text-luxury-gray-deep tracking-tight font-display underline decoration-luxury-gold decoration-4 underline-offset-8">
                                Cognitive Ledger</h3>
                            <p class="text-[10px] font-black text-luxury-gray/30 uppercase tracking-[0.2em] mt-3">
                                Chronological record of intellectual growth</p>
                        </div>
                    </div>
                    <div class="p-10 space-y-12 bg-pearl-soft/30 relative z-10">
                        <!-- Log Item Sample -->
                        <div class="relative pl-12 border-l-2 border-luxury-gold/20 space-y-4 pb-12 last:pb-0 group">
                            <div
                                class="absolute -left-[11px] top-0 w-5 h-5 bg-luxury-gold rounded-full border-4 border-white shadow-luxury-glow transition-transform group-hover:scale-125 duration-500">
                            </div>
                            <div class="flex items-center justify-between">
                                <span
                                    class="text-[10px] font-black text-luxury-gold uppercase tracking-[0.4em] italic bg-luxury-gold/5 px-3 py-1 rounded">Cycle:
                                    Today • Feb 26</span>
                                <span
                                    class="text-[10px] font-black px-3 py-1 bg-white text-luxury-gray/40 rounded-full border border-luxury-gold/5 italic shadow-sm">Location:
                                    Library Room B</span>
                            </div>
                            <div class="space-y-2">
                                <h4
                                    class="text-3xl font-bold text-luxury-gray-deep font-display group-hover:text-luxury-gold transition-colors duration-500">
                                    Neuroscience of Addiction</h4>
                                <p
                                    class="text-base text-luxury-gray/70 leading-relaxed font-medium bg-white/50 p-6 rounded-3xl border border-luxury-gold/5 shadow-soft-pearl">
                                    Immersed in the biological pathways of dependency. Deciphered the delta-FosB protein's
                                    role in chronic drug exposure and its structural impact on the nucleus accumbens. Focus
                                    next on synaptic plasticity.
                                </p>
                            </div>
                            <div
                                class="flex items-center gap-4 text-[10px] font-black text-luxury-gray/40 pt-2 uppercase tracking-widest">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-luxury-gold"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>
                                    3.5 Hours Invested
                                </div>
                                <span class="w-1 h-1 rounded-full bg-luxury-gold/20"></span>
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-luxury-gold"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                    </svg>
                                    Mastery Target: Pathophysiology
                                </div>
                            </div>
                        </div>

                        <!-- Another Log Item Sample -->
                        <div
                            class="relative pl-12 border-l-2 border-luxury-gold/20 space-y-4 pb-12 last:pb-0 group opacity-60">
                            <div
                                class="absolute -left-[11px] top-0 w-5 h-5 bg-luxury-gray-deep rounded-full border-4 border-white shadow-lg">
                            </div>
                            <div class="flex items-center justify-between">
                                <span
                                    class="text-[10px] font-black text-luxury-gray/30 uppercase tracking-[0.4em] italic">Cycle:
                                    Yesterday • Feb 25</span>
                            </div>
                            <div class="space-y-2">
                                <h4 class="text-3xl font-bold text-luxury-gray-deep font-display">EDC Core Architecture</h4>
                                <p class="text-base text-luxury-gray/70 leading-relaxed font-medium p-4 italic">
                                    Finalized the Service Layer pattern for the Edan Dynamic Calendar. Integrated Tailwind
                                    design tokens and GSAP engine.
                                </p>
                            </div>
                            <div
                                class="flex items-center gap-4 text-[10px] font-black text-luxury-gray/40 pt-2 uppercase tracking-widest">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>
                                    2.0 Hours Invested
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Decoration -->
                    <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-luxury-gold/5 rounded-full blur-[100px]"></div>
                </div>
            </div>

            <!-- Vision Board Sidebar -->
            <div class="lg:col-span-4 space-y-10">
                <div class="luxury-card p-1 bg-luxury-gray-deep text-white relative overflow-hidden group">
                    <div class="p-10 border-b border-white/10 relative z-10">
                        <h3
                            class="text-3xl font-bold text-luxury-gold tracking-tighter font-display italic underline decoration-white/20 underline-offset-8">
                            Vision Matrix</h3>
                        <p class="text-[10px] font-black text-white/30 uppercase tracking-[0.4em] mt-4">Long-term strategic
                            objectives</p>
                    </div>
                    <div class="p-10 space-y-12 relative z-10">
                        <!-- Goal Item -->
                        <div class="space-y-6">
                            <div class="flex justify-between items-end">
                                <div class="space-y-1">
                                    <span class="text-[10px] uppercase tracking-[0.4em] text-luxury-gold font-black">Medium
                                        Range • 2028</span>
                                    <h4 class="text-xl font-bold leading-tight font-display italic">Master Computational
                                        Neuroscience</h4>
                                </div>
                                <span class="text-3xl font-black italic text-luxury-gold font-display">45%</span>
                            </div>
                            <div class="w-full h-1.5 bg-white/10 rounded-full p-[1px]">
                                <div
                                    class="h-full bg-luxury-gold rounded-full shadow-[0_0_25px_rgba(212,175,55,1)] transition-all duration-1000 w-[45%]">
                                </div>
                            </div>
                        </div>

                        <!-- Goal Item 2 -->
                        <div class="space-y-6">
                            <div class="flex justify-between items-end">
                                <div class="space-y-1">
                                    <span class="text-[10px] uppercase tracking-[0.4em] text-luxury-gold font-black">Short
                                        Range • 2026</span>
                                    <h4 class="text-xl font-bold leading-tight font-display italic">The EDC Ecosystem Launch
                                    </h4>
                                </div>
                                <span class="text-3xl font-black italic text-luxury-gold font-display">15%</span>
                            </div>
                            <div class="w-full h-1.5 bg-white/10 rounded-full p-[1px]">
                                <div
                                    class="h-full bg-luxury-gold rounded-full shadow-luxury-glow transition-all duration-1000 w-[15%]">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Decoration -->
                    <div
                        class="absolute -top-20 -right-20 w-64 h-64 bg-luxury-gold/10 rounded-full blur-[80px] group-hover:scale-110 transition-transform duration-1000">
                    </div>
                </div>

                <!-- AI Strategic Counsel Widget -->
                <div
                    class="luxury-card p-10 bg-white border-2 border-luxury-gold/10 flex flex-col gap-6 relative group overflow-hidden">
                    <div class="flex items-center gap-4 relative z-10">
                        <div
                            class="w-12 h-12 rounded-2xl bg-luxury-gold/10 flex items-center justify-center text-luxury-gold shadow-sm group-hover:scale-110 transition-transform duration-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                        </div>
                        <span class="text-[10px] font-black uppercase tracking-[0.4em] text-luxury-gray-deep italic">AI
                            Synergy Advisor</span>
                    </div>
                    <div
                        class="bg-pearl-soft/80 p-6 rounded-[2rem] border border-luxury-gold/10 italic relative z-10 shadow-inner">
                        <p class="text-base text-luxury-gray/70 leading-relaxed font-medium">
                            "Your current study frequency aligns with the <span class="text-luxury-gray-deep font-bold">45%
                                progress</span> on Neuroscience. To reach <span
                                class="text-luxury-gold font-bold italic">Level 6</span>, increase your deep-work sessions
                            by 15% next week."
                        </p>
                    </div>
                    <button
                        class="text-[10px] font-black text-luxury-gold uppercase tracking-[0.4em] hover:underline text-left relative z-10">Synchronize
                        Strategy</button>

                    <!-- Decoration -->
                    <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-gold-shimmer opacity-10 rounded-full blur-xl">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- VISION MODAL -->
    <div id="vision-modal"
        class="fixed inset-0 z-[100] hidden bg-luxury-gray-deep/20 backdrop-blur-md flex items-center justify-center p-6 transition-all duration-500 opacity-0">
        <div class="luxury-card w-full max-w-lg p-10 space-y-8 translate-y-10 transition-all duration-500">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold text-luxury-gray-deep tracking-tight">Expand Vision</h3>
                <button onclick="toggleModal('vision-modal')"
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
                    <label class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Objective
                        Title</label>
                    <input type="text" class="luxury-input w-full" placeholder="What is the ultimate goal?">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Strategic
                        Horizon</label>
                    <select class="luxury-input w-full appearance-none">
                        <option>Short Term (6 Months)</option>
                        <option>Medium Term (2 Years)</option>
                        <option>Long Term (5 Years+)</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Core
                        Motivation</label>
                    <textarea class="luxury-input w-full h-32" placeholder="Why must this be achieved?"></textarea>
                </div>

                <button class="luxury-button w-full py-4 font-bold uppercase tracking-widest text-sm shadow-luxury-glow">
                    Cast Into Future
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