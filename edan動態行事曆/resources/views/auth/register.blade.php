@extends('layouts.app')

@section('content')
    <div class="min-h-[70vh] flex items-center justify-center">
        <div class="luxury-card w-full max-w-md p-10 space-y-8 relative overflow-hidden">
            <!-- Decoration -->
            <div class="absolute -top-12 -right-12 w-32 h-32 bg-luxury-gold/10 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-12 -left-12 w-32 h-32 bg-luxury-gold/5 rounded-full blur-2xl"></div>

            <div class="relative z-10 text-center space-y-2">
                <h2 class="text-3xl font-bold text-luxury-gray-deep tracking-tight">Join EDC</h2>
                <p class="text-luxury-gray/50 font-medium">Create your elite workspace today.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="relative z-10 space-y-5">
                @csrf

                <div class="space-y-2">
                    <label for="name" class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Full
                        Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="luxury-input w-full @error('name') border-red-500 @enderror" placeholder="John Doe">
                    @error('name')
                        <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="email" class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Email
                        Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        class="luxury-input w-full @error('email') border-red-500 @enderror" placeholder="name@example.com">
                    @error('email')
                        <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="password"
                        class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Password</label>
                    <input id="password" type="password" name="password" required
                        class="luxury-input w-full @error('password') border-red-500 @enderror" placeholder="••••••••">
                    @error('password')
                        <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="password-confirm"
                        class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Confirm
                        Password</label>
                    <input id="password-confirm" type="password" name="password_confirmation" required
                        class="luxury-input w-full" placeholder="••••••••">
                </div>

                <button type="submit"
                    class="luxury-button w-full shadow-luxury-glow py-4 text-sm font-bold uppercase tracking-widest mt-4">
                    Create Account
                </button>
            </form>

            <div class="relative z-10 text-center pt-2">
                <p class="text-xs font-medium text-luxury-gray/40">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-luxury-gold font-bold hover:underline">Sign In</a>
                </p>
            </div>
        </div>
    </div>
@endsection