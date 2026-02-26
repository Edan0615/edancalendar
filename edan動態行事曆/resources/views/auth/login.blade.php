@extends('layouts.app')

@section('content')
    <div class="min-h-[70vh] flex items-center justify-center">
        <div class="luxury-card w-full max-w-md p-10 space-y-8 relative overflow-hidden">
            <!-- Decoration -->
            <div class="absolute -top-12 -right-12 w-32 h-32 bg-luxury-gold/10 rounded-full blur-2xl"></div>
            <div class="absolute -bottom-12 -left-12 w-32 h-32 bg-luxury-gold/5 rounded-full blur-2xl"></div>

            <div class="relative z-10 text-center space-y-2">
                <h2 class="text-3xl font-bold text-luxury-gray-deep tracking-tight">Welcome Back</h2>
                <p class="text-luxury-gray/50 font-medium">Please enter your credentials to access EDC.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="relative z-10 space-y-6">
                @csrf

                <div class="space-y-2">
                    <label for="email" class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40 ml-1">Email
                        Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="luxury-input w-full @error('email') border-red-500 @enderror" placeholder="name@example.com">
                    @error('email')
                        <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <div class="flex items-center justify-between ml-1">
                        <label for="password"
                            class="text-xs font-bold uppercase tracking-widest text-luxury-gray/40">Password</label>
                        @if (Route::has('password.request'))
                            <a class="text-[10px] font-bold text-luxury-gold uppercase hover:underline"
                                href="{{ route('password.request') }}">Forgot?</a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required
                        class="luxury-input w-full @error('password') border-red-500 @enderror" placeholder="••••••••">
                    @error('password')
                        <p class="text-red-500 text-[10px] font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center ml-1">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-luxury-gold/20 text-luxury-gold focus:ring-luxury-gold/20">
                    <label class="ml-2 text-xs font-medium text-luxury-gray/60" for="remember">Remember me</label>
                </div>

                <button type="submit"
                    class="luxury-button w-full shadow-luxury-glow py-4 text-sm font-bold uppercase tracking-widest mt-4">
                    Sign In
                </button>
            </form>

            <div class="relative z-10 text-center pt-4">
                <p class="text-xs font-medium text-luxury-gray/40">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-luxury-gold font-bold hover:underline">Create one</a>
                </p>
            </div>
        </div>
    </div>
@endsection