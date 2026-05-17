<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Left -->
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="font-bold text-lg">
                    Mini-Mart
                </a>

                <a href="{{ route('dashboard') }}"
                   class="text-sm text-gray-700 hover:text-blue-600">
                    Dashboard
                </a>
            </div>

            <!-- Right (Desktop) -->
            <div class="hidden sm:flex items-center gap-4">
                <span class="text-sm text-gray-700">
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                        Logout
                    </button>
                </form>
            </div>

            <!-- Hamburger -->
            <div class="sm:hidden flex items-center">
                <button @click="open = !open" class="p-2 text-gray-500">
                    ☰
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" class="sm:hidden border-t border-gray-200">
        <div class="px-4 py-3 space-y-2">
            <div class="text-gray-800 font-medium">
                {{ Auth::user()->name }}
            </div>

            <a href="{{ route('dashboard') }}"
               class="block text-gray-700 hover:text-blue-600">
                Dashboard
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left text-red-600 hover:underline">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>
