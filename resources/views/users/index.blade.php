{{-- resources/views/users/index.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">

    <h1 class="text-3xl font-bold text-purple-800 mb-6">
        👥 Staff Management
    </h1>

    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-purple-100 text-purple-800">
                <tr>
                    <th class="p-4 text-left">Name</th>
                    <th class="p-4 text-center">Role</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach($users as $u)
                <tr class="hover:bg-purple-50 transition">

                    <!-- NAME -->
                    <td class="p-4 font-semibold text-purple-900">
                        {{ $u->name }}
                    </td>

                    <!-- ROLE -->
                    <td class="p-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-bold
                        {{ $u->role === 'admin'
                            ? 'bg-indigo-100 text-indigo-700'
                            : 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst($u->role) }}
                        </span>
                    </td>

                    <!-- STATUS -->
                    <td class="p-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-bold
                        {{ $u->active
                            ? 'bg-green-100 text-green-700'
                            : 'bg-gray-200 text-gray-600' }}">
                            {{ $u->active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>

                    <!-- ACTIONS -->
                    <td class="p-4 text-right">
                        <div class="flex justify-end gap-2">

                            <!-- EDIT -->
                            <a href="{{ route('users.edit', $u) }}"
                               class="px-3 py-2 rounded-lg border border-indigo-300
                                      text-indigo-700 text-xs font-bold
                                      hover:bg-indigo-50">
                                ✏️ Edit
                            </a>

                            <!-- ENABLE / DISABLE -->
                            @if($u->id !== auth()->id())
                            <form method="POST"
                                 action="{{ route('users.toggleStatus', $u) }}">
                                @csrf
                                @method('PATCH')
                                <button
                                    class="px-3 py-2 rounded-lg text-xs font-bold
                                    {{ $u->active
                                        ? 'bg-red-100 text-red-700 hover:bg-red-200'
                                        : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                    {{ $u->active ? '🚫 Disable' : '✅ Enable' }}
                                </button>
                            </form>
                            @endif

                        </div>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function toggleUserStatus(userId, action) {
    Swal.fire({
        title: action === 'disable' ? 'Disable staff?' : 'Enable staff?',
        text: action === 'disable'
            ? 'This staff will NOT be able to login'
            : 'This staff will be able to login again',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: action === 'disable' ? '#ef4444' : '#22c55e',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, ' + action,
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('toggle-form-' + userId).submit();
        }
    });
}
</script>

@endsection
