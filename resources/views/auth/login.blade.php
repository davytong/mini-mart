@extends('layouts.guest')

@section('content')
<div class="w-full max-w-md p-8 rounded-2xl
            bg-white/20 backdrop-blur-xl shadow-2xl
            border border-white/30">

    <h1 class="text-3xl font-bold text-white text-center mb-2">
        Mini-Mart POS
    </h1>
    <p class="text-white/80 text-center mb-6">
        Sign in to continue
    </p>

    @if ($errors->any())
        <div class="bg-red-500/20 text-red-100 px-4 py-2 rounded mb-4 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email -->
        <div>
            <label class="text-white text-sm">Email</label>
            <input type="email" name="email" required autofocus
                class="w-full px-4 py-3 rounded-xl
                       bg-white/30 text-white placeholder-white/70
                       focus:outline-none focus:ring-2 focus:ring-white">
        </div>

        <!-- Password -->
        <div>
            <label class="text-white text-sm">Password</label>
            <input type="password" name="password" required
                class="w-full px-4 py-3 rounded-xl
                       bg-white/30 text-white placeholder-white/70
                       focus:outline-none focus:ring-2 focus:ring-white">
        </div>

        <!-- Remember -->
        <div class="flex items-center gap-2 text-white text-sm">
            <input type="checkbox" name="remember" class="rounded">
            Remember me
        </div>

        <!-- Button -->
        <button
            class="w-full py-3 rounded-xl font-semibold text-lg
                   bg-black/80 hover:bg-black text-white transition">
            Login
        </button>
    </form>

    <p class="text-center text-white/80 text-sm mt-6">
        No account?
        <a href="{{ route('register') }}" class="underline">Register</a>
    </p>
</div>
@endsection
