
@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-12 p-8 bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50 rounded-3xl shadow-2xl">
	<div class="flex items-center gap-3 mb-6">
		<img src="/icons/users-outline.svg" alt="User" class="w-8 h-8 text-indigo-500">
		<h1 class="text-2xl font-extrabold text-purple-800 tracking-tight">Add New Staff</h1>
	</div>
	<form method="POST" action="{{ route('users.store') }}" class="space-y-6">
		@csrf

		<div>
			<label class="block text-xs font-bold text-purple-700 mb-2 uppercase tracking-widest">Name</label>
			<input type="text" name="name" value="{{ old('name') }}" required
				   class="w-full px-4 py-3 rounded-xl border-2 border-purple-200 bg-white focus:ring-2 focus:ring-purple-300 text-purple-900 font-semibold">
		</div>

		<div>
			<label class="block text-xs font-bold text-purple-700 mb-2 uppercase tracking-widest">Email</label>
			<input type="email" name="email" value="{{ old('email') }}" required
				   class="w-full px-4 py-3 rounded-xl border-2 border-indigo-200 bg-white focus:ring-2 focus:ring-indigo-300 text-indigo-900 font-semibold">
		</div>

		<div>
			<label class="block text-xs font-bold text-purple-700 mb-2 uppercase tracking-widest">Password</label>
			<input type="password" name="password" required
				   class="w-full px-4 py-3 rounded-xl border-2 border-pink-200 bg-white focus:ring-2 focus:ring-pink-300 text-pink-900 font-semibold">
		</div>

		<div>
			<label class="block text-xs font-bold text-purple-700 mb-2 uppercase tracking-widest">Role</label>
			<select name="role" required
					class="w-full px-4 py-3 rounded-xl border-2 border-indigo-200 bg-white focus:ring-2 focus:ring-indigo-300 text-indigo-900 font-semibold">
				<option value="admin" @if(old('role') == 'admin') selected @endif>Admin</option>
				<option value="staff" @if(old('role') == 'staff') selected @endif>Staff</option>
			</select>
		</div>

		<div class="flex justify-end gap-2">
			<a href="{{ route('users.index') }}" class="px-5 py-2 rounded-lg bg-gray-100 text-gray-700 font-semibold hover:bg-gray-200 transition">Cancel</a>
			<button type="submit" class="px-7 py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-bold shadow-lg transition text-base flex items-center gap-2">
				<svg xmlns='http://www.w3.org/2000/svg' class='w-5 h-5' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M5 13l4 4L19 7' /></svg>
				Save Staff
			</button>
		</div>
	</form>
</div>
@endsection
