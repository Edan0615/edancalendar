@extends('layouts.app')

@section('content')
    <div class="min-h-[80vh] flex flex-col items-center justify-center text-center space-y-12">
        <!-- Hero Section -->
        <div class="space-y-6 max-w-4xl">
            <div
                class="inline-flex items-center gap-3 px-4 py-2 bg-luxury-gold/10 border border-luxury-gold/20 rounded-full text-luxury-gold text-xs font-black uppercase tracking-[0.4em] animate-bounce">
                The Future of Personal Management
            </div>
            <h1 class="text-7xl md:text-8xl font-black text-luxury-gray-deep tracking-tighter font-display leading-[0.9]">
                Edan Dynamic <br>
                <span class="text-luxury-gold italic">Calendar</span>
            </h1>
            <p class="text-xl md:text-2xl text-luxury-gray/50 font-medium max-w-2xl mx-auto italic leading-relaxed">
                A premium cognitive ecosystem designed for the high-achiever. <br>
                Sync your vision, master your schedule, and amplify your growth.
            </p>
        </div>

        <!-- CTA -->
        <div class="flex flex-col md:flex-row items-center gap-6">
            @auth
                <a href="{{ route('dashboard') }}" class="luxury-button !py-5 !px-12 text-lg shadow-luxury-glow">Enter Command
                    Center</a>
            @else
                <a href="{{ route('register') }}" class="luxury-button !py-5 !px-12 text-lg shadow-luxury-glow">Begin Your
                    Journey</a>
                <a href="{{ route('login') }}"
                    class="text-luxury-gray-deep font-black uppercase tracking-[0.2em] border-b-2 border-luxury-gold/20 hover:border-luxury-gold transition-all pb-1">Sign
                    In</a>
            @endauth
        </div>

        <!-- Stats / Bento Preview Mini -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full max-w-5xl pt-20">
            <div class="luxury-card p-8 space-y-4">
                <div class="text-luxury-gold font-display text-4xl font-black">99.9%</div>
                <p class="text-xs font-black uppercase tracking-widest text-luxury-gray/40 leading-tight text-center">
                    Cognitive <br>Alignment</p>
            </div>
            <div class="luxury-card p-8 bg-luxury-gray-deep text-white space-y-4">
                <div class="text-luxury-gold font-display text-4xl font-black">200%</div>
                <p class="text-xs font-black uppercase tracking-widest text-white/40 leading-tight text-center">Vision
                    <br>Acceleration</p>
            </div>
            <div class="luxury-card p-8 space-y-4">
                <div class="text-luxury-gold font-display text-4xl font-black">∞</div>
                <p class="text-xs font-black uppercase tracking-widest text-luxury-gray/40 leading-tight text-center">
                    Personal <br>Evolution</p>
            </div>
        </div>
    </div>
@endsection