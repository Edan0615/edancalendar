@extends('layouts.app')

@section('content')
    <div class="space-y-10 pb-20">
        <!-- Breadcrumbs & Nav -->
        <nav class="flex items-center gap-4 text-xs font-black uppercase tracking-[0.3em] text-luxury-gray/40">
            <a href="/students" class="hover:text-luxury-gold transition-colors flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Hub
            </a>
            <span class="w-4 h-[1px] bg-luxury-gold/20"></span>
            <span class="text-luxury-gray-deep italic">{{ $student->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Sidebar Info -->
            <div class="lg:col-span-3 space-y-8">
                <div class="luxury-card p-10 space-y-8 relative overflow-hidden group">
                    <!-- Decoration -->
                    <div
                        class="absolute -top-10 -right-10 w-32 h-32 bg-luxury-gold/5 rounded-full blur-2xl group-hover:bg-luxury-gold/10 transition-colors">
                    </div>

                    <div
                        class="w-32 h-32 bg-luxury-gray-deep border-4 border-white shadow-luxury-glow rounded-[2.5rem] flex items-center justify-center text-5xl text-luxury-gold font-bold mx-auto transition-transform duration-700 group-hover:rotate-3 group-hover:scale-105">
                        {{ substr($student->name, 0, 1) }}
                    </div>
                    <div class="text-center space-y-2 relative z-10">
                        <h2 class="text-3xl font-bold text-luxury-gray-deep font-display">{{ $student->name }}</h2>
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1 bg-green-50 text-green-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-green-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                            Active Session
                        </div>
                    </div>

                    <div class="space-y-5 pt-8 border-t border-luxury-gold/10 relative z-10">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-luxury-gray/40 uppercase tracking-widest">Enrollment
                                ID</span>
                            <span
                                class="text-sm font-black text-luxury-gray-deep">{{ $student->classroom_id ?? 'EDC-TMP-001' }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span
                                class="text-[10px] font-bold text-luxury-gray/40 uppercase tracking-widest">Textbook</span>
                            <span
                                class="text-xs font-black text-luxury-gold uppercase italic bg-luxury-gold/5 px-2 py-1 rounded">{{ $student->textbook_slug }}</span>
                        </div>
                    </div>

                    <button onclick="toggleModal('progress-modal')"
                        class="luxury-button w-full shadow-luxury-glow !py-4 font-black text-xs uppercase tracking-widest relative z-10">Update
                        Progress</button>
                </div>

                <!-- Notes Card -->
                <div class="luxury-card p-8 space-y-4">
                    <h4
                        class="text-[10px] font-black text-luxury-gray/40 uppercase tracking-widest border-b border-luxury-gold/10 pb-2">
                        Academic Profile</h4>
                    <p class="text-sm font-medium italic text-luxury-gray/60 leading-relaxed">
                        {{ $student->notes ?? 'No encrypted notes found for this identity.' }}
                    </p>
                </div>
            </div>

            <!-- Main Content (Textbook Viewer) -->
            <div class="lg:col-span-9 space-y-8">
                <div
                    class="luxury-card min-h-[900px] flex flex-col relative group border-2 border-luxury-gold/5 shadow-2xll overflow-hidden">
                    <div
                        class="p-8 border-b border-luxury-gold/10 flex items-center justify-between bg-white/60 backdrop-blur-3xl sticky top-0 z-20">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 rounded-2xl bg-luxury-gray-deep flex items-center justify-center shadow-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-luxury-gold" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z" />
                                    <path d="M8 7h6" />
                                    <path d="M8 11h8" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-luxury-gray-deep font-display leading-tight">Elite
                                    Learning Engine</h3>
                                <p
                                    class="text-[10px] font-black text-luxury-gray/30 uppercase tracking-[0.2em] mt-1 italic">
                                    Mirroring: public/textbooks/{{ $student->textbook_slug }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <button
                                class="p-3 hover:bg-luxury-gold/10 rounded-xl transition-colors text-luxury-gray/40 hover:text-luxury-gold">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15 3h6v6" />
                                    <path d="M10 14 21 3" />
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- The Mirror Frame -->
                    <div class="flex-1 bg-pearl-soft relative group">
                        <iframe src="/textbooks/{{ $student->textbook_slug }}/index.html"
                            class="w-full h-full border-none absolute inset-0"></iframe>

                        <!-- Simulating the "Digital Mirror" Overlay -->
                        <div
                            class="absolute inset-0 bg-gold-shimmer opacity-0 group-hover:opacity-10 transition-opacity pointer-events-none">
                        </div>

                        <!-- Fallback -->
                        <div
                            class="absolute inset-0 flex flex-col items-center justify-center text-luxury-gray/5 pointer-events-none p-20 text-center space-y-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-48 h-48 opacity-10" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="0.5" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z" />
                                <polyline points="14 2 14 8 20 8" />
                            </svg>
                            <div class="space-y-2">
                                <p class="text-4xl font-bold text-luxury-gray/10 font-display">Ghost Terminal</p>
                                <p class="text-[10px] font-black uppercase tracking-[0.4em] text-luxury-gold/40">Waiting for
                                    textbook injection...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- RECORD PROGRESS MODAL -->
    <div id="progress-modal"
        class="fixed inset-0 z-[100] hidden bg-luxury-gray-deep/20 backdrop-blur-md flex items-center justify-center p-6 transition-all duration-500 opacity-0">
        <div class="luxury-card w-full max-w-lg p-10 space-y-8 translate-y-10 transition-all duration-500">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold text-luxury-gray-deep tracking-tight">Record Mastery</h3>
                <button onclick="toggleModal('progress-modal')"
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
                    <label class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Knowledge
                        Node</label>
                    <input type="text" class="luxury-input w-full" placeholder="e.g. Advanced Neuroscience - Pathogens">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Reflections</label>
                    <textarea class="luxury-input w-full h-32"
                        placeholder="Document the cognitive breakthroughs..."></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label
                            class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Intensity</label>
                        <select class="luxury-input w-full appearance-none italic">
                            <option>Flow State</option>
                            <option>High Focus</option>
                            <option>Casual Review</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Cycles
                            (Min)</label>
                        <input type="number" class="luxury-input w-full" placeholder="90">
                    </div>
                </div>

                <button class="luxury-button w-full py-4 font-bold uppercase tracking-widest text-sm shadow-luxury-glow">
                    Submit to Ledger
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