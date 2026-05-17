<aside class="w-64 min-h-screen bg-slate-900 text-slate-100 flex flex-col">

    <!-- LOGO -->
    <div class="px-6 py-5 text-xl font-extrabold tracking-wide border-b border-slate-700">
        🛒 MINI-MART
    </div>

    <!-- MENU -->
    <nav class="flex-1 px-3 py-4 space-y-6 text-sm">

        <!-- MAIN (ALL ROLES) -->
        <div>
            <p class="px-3 mb-2 text-xs font-semibold text-slate-400 uppercase">
                Main
            </p>

            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a href="{{ route('pos.create') }}"
               class="sidebar-link {{ request()->routeIs('pos.*') ? 'active' : '' }}">
                <i class="bi bi-upc-scan"></i> POS
            </a>

            <a href="{{ route('sales.index') }}"
               class="sidebar-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Sales
            </a>
             <a href="{{ route('refunds.search') }}"
               class="sidebar-link {{ request()->routeIs('refunds.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-counterclockwise"></i>
                <span>Refunds</span>
            </a>
        </div>

        {{-- ================= ADMIN ONLY ================= --}}
        @if(auth()->user()->role === 'admin')

        <!-- INVENTORY -->
        <div>
            <p class="px-3 mb-2 text-xs font-semibold text-slate-400 uppercase">
                Inventory
            </p>

            <a href="{{ route('products.index') }}" class="sidebar-link">
                <i class="bi bi-box-seam"></i> Products
            </a>

            <a href="{{ route('categories.index') }}" class="sidebar-link">
                <i class="bi bi-folder2-open"></i> Categories
            </a>

            <a href="{{ route('suppliers.index') }}" class="sidebar-link">
                <i class="bi bi-truck"></i> Suppliers
            </a>

            <a href="{{ route('purchase.index') }}" class="sidebar-link">
                <i class="bi bi-cart-plus"></i> Purchases
            </a>

            <a href="{{ route('stock.logs') }}" class="sidebar-link">
                <i class="bi bi-clipboard-data"></i> Stock Logs
            </a>
        </div>

        <!-- MANAGEMENT -->
        <div>
            <p class="px-3 mb-2 text-xs font-semibold text-slate-400 uppercase">
                Management
            </p>

            <a href="{{ route('users.index') }}" class="sidebar-link">
                <i class="bi bi-people"></i> Staff
            </a>

            <a href="{{ route('reports.profit') }}" class="sidebar-link">
                <i class="bi bi-graph-up-arrow"></i> Profit Report
            </a>

            <a href="{{ route('reports.store') }}" class="sidebar-link">
                <i class="bi bi-graph-up"></i> Store Profit
            </a>

            <a href="{{ route('reports.stock') }}" class="sidebar-link">
                <i class="bi bi-boxes"></i> Stock Report
            </a>
        </div>

        @endif
        {{-- =============== END ADMIN ONLY =============== --}}

    </nav>

    <!-- FOOTER -->
    <div class="mt-auto border-t border-slate-700 px-6 py-4 space-y-3">
        <div class="text-xs text-slate-400">
            Logged in as
            <div class="font-semibold text-slate-200">
                {{ auth()->user()->name }}
            </div>
             <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-2 px-4 py-2 rounded-lg
                       text-red-400 hover:text-white hover:bg-red-600 transition">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
        </div>

       
    </div>

</aside>