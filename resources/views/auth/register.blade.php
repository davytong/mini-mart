@extends('layouts.guest')

@section('content')
<div class="w-full max-w-md p-8 rounded-2xl
            bg-white/20 backdrop-blur-xl shadow-2xl
            border border-white/30">

    <h1 class="text-3xl font-bold text-white text-center mb-2">
        Create Account
    </h1>
    <p class="text-white/80 text-center mb-6">
        Admin creates staff accounts
    </p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="role" value="cashier">

        <!-- Name -->
        <input type="text" name="name" placeholder="Full name" required
            class="w-full px-4 py-3 rounded-xl bg-white/30 text-white">

        <!-- Email -->
        <input type="email" name="email" placeholder="Email" required
            class="w-full px-4 py-3 rounded-xl bg-white/30 text-white">

        <!-- Password -->
        <input type="password" name="password" placeholder="Password" required
            class="w-full px-4 py-3 rounded-xl bg-white/30 text-white">

        <!-- Confirm -->
        <input type="password" name="password_confirmation" placeholder="Confirm password" required
            class="w-full px-4 py-3 rounded-xl bg-white/30 text-white">

        <button
            class="w-full py-3 rounded-xl font-semibold text-lg
                   bg-black/80 hover:bg-black text-white transition">
            Register
        </button>
    </form>
</div>
@endsection
