@extends('layouts.app')

@section('content')
    <div class="space-y-12 pb-20">
        <!-- Header -->
        <header class="flex flex-col md:flex-row md:items-end justify-between gap-8">
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-1 h-8 bg-luxury-gold rounded-full"></div>
                    <h1 class="text-5xl font-bold text-luxury-gray-deep tracking-tight font-display">Student Hub</h1>
                </div>
                <p class="text-luxury-gray/60 font-medium max-w-xl text-lg italic leading-relaxed">
                    "Education is the most powerful weapon which you can use to change the world."
                </p>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative group">
                    <input type="text" placeholder="Search students..." class="luxury-input w-80 pr-12 py-3">
                    <div
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-luxury-gold/50 group-hover:text-luxury-gold transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>
                </div>
                <button onclick="toggleModal('student-modal')"
                    class="luxury-button !bg-luxury-gold text-white font-black uppercase tracking-[0.2em] px-8 shadow-luxury-glow">Enroll</button>
            </div>
        </header>

        <!-- Student Bento Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($students as $student)
                <!-- Student Card -->
                <a href="/students/{{ $student->textbook_slug }}"
                    class="luxury-card group p-10 flex flex-col justify-between min-h-[400px] relative overflow-hidden transition-all duration-1000 hover:-translate-y-2">
                    <div class="relative z-10 space-y-6">
                        <div class="flex justify-between items-start">
                            <div
                                class="w-20 h-20 bg-luxury-gray-deep border-4 border-white shadow-luxury-glow rounded-[2rem] flex items-center justify-center text-3xl text-luxury-gold font-bold transition-all duration-700 group-hover:rotate-6 group-hover:scale-110">
                                {{ substr($student->name, 0, 1) }}
                            </div>
                            <span
                                class="text-[10px] font-black uppercase tracking-[0.3em] text-luxury-gold italic bg-luxury-gold/5 px-3 py-1 rounded-full border border-luxury-gold/10">Active
                                Mentorship</span>
                        </div>

                        <div class="space-y-2">
                            <h3
                                class="text-3xl font-bold text-luxury-gray-deep group-hover:text-luxury-gold transition-colors duration-500 font-display">
                                {{ $student->name }}
                            </h3>
                            <div
                                class="flex items-center gap-2 text-luxury-gray/40 font-bold text-xs uppercase tracking-widest leading-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-luxury-gold" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                    <path d="M6 12v5c3 3 9 3 12 0v-5" />
                                </svg>
                                Classroom: {{ $student->classroom_id ?? 'TBD' }}
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 flex flex-col gap-6 pt-8 border-t border-luxury-gold/10">
                        <div class="flex items-center justify-between">
                            <div class="flex -space-x-3">
                                <div
                                    class="w-10 h-10 rounded-full border-4 border-white bg-luxury-gray-deep flex items-center justify-center text-[10px] text-white font-black italic shadow-md">
                                    LV</div>
                                <div
                                    class="w-10 h-10 rounded-full border-4 border-white bg-luxury-gold flex items-center justify-center text-[10px] text-white font-black italic shadow-md">
                                    XP</div>
                            </div>
                            <div class="text-right">
                                <span
                                    class="block text-[10px] font-bold text-luxury-gray/30 uppercase tracking-widest">Enrollment
                                    Status</span>
                                <span class="text-sm font-bold text-luxury-gray-deep italic">Active</span>
                            </div>
                        </div>

                        <div
                            class="luxury-button !py-2 text-[10px] !bg-white !text-luxury-gray-deep border border-luxury-gold/10 group-hover:!bg-luxury-gray-deep group-hover:!text-white transition-all text-center">
                            Enter Workspace
                        </div>
                    </div>

                    <!-- Background Decoration -->
                    <div
                        class="absolute -bottom-20 -right-20 w-64 h-64 bg-luxury-gold/5 rounded-full blur-[80px] group-hover:bg-luxury-gold/10 transition-colors duration-1000">
                    </div>
                    <div
                        class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-gold-shimmer opacity-0 group-hover:opacity-100 transition-opacity duration-1000 pointer-events-none">
                    </div>
                </a>
            @empty
                <div
                    class="col-span-full p-20 text-center luxury-card bg-luxury-gold/5 border-dashed border-2 border-luxury-gold/20">
                    <p class="text-luxury-gray/30 font-bold uppercase tracking-widest">No candidates enrolled in the elite
                        mentorship program yet.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- STUDENT ENROLL MODAL -->
    <div id="student-modal"
        class="fixed inset-0 z-[100] hidden bg-luxury-gray-deep/20 backdrop-blur-md flex items-center justify-center p-6 transition-all duration-500 opacity-0">
        <div class="luxury-card w-full max-w-lg p-10 space-y-8 translate-y-10 transition-all duration-500">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-bold text-luxury-gray-deep tracking-tight">Enroll Student</h3>
                <button onclick="toggleModal('student-modal')"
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
                    <label class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Full Name</label>
                    <input type="text" class="luxury-input w-full" placeholder="e.g. Master Wayne">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Textbook
                        Slug</label>
                    <input type="text" class="luxury-input w-full" placeholder="e.g. neuro-101">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Private
                        Notes</label>
                    <textarea class="luxury-input w-full h-32"
                        placeholder="Describe the student's background..."></textarea>
                </div>

                <button class="luxury-button w-full py-4 font-bold uppercase tracking-widest text-sm shadow-luxury-glow">
                    Initialize Mentorship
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