<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Mini-Mart POS') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 500;
    transition: .2s;
}
.btn-primary { background:#4f46e5; color:white; }
.btn-primary:hover { background:#4338ca; }

.btn-warning { background:#fef3c7; color:#92400e; }
.btn-warning:hover { background:#fde68a; }

.btn-danger { background:#fee2e2; color:#991b1b; }
.btn-danger:hover { background:#fecaca; }

.btn-info { background:#e0f2fe; color:#075985; }
.btn-info:hover { background:#bae6fd; }

.glass {
    background: rgba(255,255,255,0.65);
    backdrop-filter: blur(14px);
}
</style>
<style>
.card {
    background: rgba(255,255,255,.85);
    backdrop-filter: blur(12px);
    border-radius: 16px;
    padding: 16px;
    position: relative;
    box-shadow: 0 8px 25px rgba(0,0,0,.06);
}
.badge-red {
    position: absolute;
    top: 12px;
    right: 12px;
    background: #ef4444;
    color: white;
    font-size: 12px;
    padding: 3px 8px;
    border-radius: 999px;
}
.btn-primary {
    display:flex;
    align-items:center;
    gap:8px;
    background:#4f46e5;
    color:white;
    padding:10px 14px;
    border-radius:12px;
    font-weight:600;
}
.btn-edit {
    display:flex;
    align-items:center;
    gap:6px;
    padding:6px 10px;
    background:#facc15;
    color:#111;
    border-radius:10px;
    font-size:14px;
}
.btn-delete {
    display:flex;
    align-items:center;
    gap:6px;
    padding:6px 10px;
    background:#ef4444;
    color:white;
    border-radius:10px;
    font-size:14px;
}
.btn-edit svg,
.btn-delete svg,
.btn-primary svg {
    width:18px;
    height:18px;
}
.form-label {
    display:block;
    font-size:14px;
    font-weight:500;
    color:#334155;
    margin-bottom:6px;
}

.form-input {
    width:100%;
    padding:10px 12px;
    border:1px solid #e5e7eb;
    border-radius:10px;
    background:white;
}
.form-input:focus {
    outline:none;
    border-color:#6366f1;
    box-shadow:0 0 0 2px rgba(99,102,241,.15);
}

.form-actions {
    display:flex;
    justify-content:flex-end;
    gap:12px;
}
.page-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 10px 25px rgba(0,0,0,.06);
}

.form-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 6px;
    color: #334155;
}

.form-input {
    width: 100%;
    padding: 10px 12px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
}
.form-input:focus {
    outline: none;
    border-color: #6366f1;
}
</style>


    <!-- POPPINS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://unpkg.com/@heroicons/react@2.1.1/24/outline"></script>
    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- JQUERY -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- CHART -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- SWEETALERT2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- ICON  -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .input {
    width: 100%;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    outline: none;
}
.input:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 2px rgba(99,102,241,.2);
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 12px;
    font-weight: 500;
    font-size: 14px;
    transition: .2s;
}
.btn-primary {
    background: #4f46e5;
    color: white;
}
.btn-primary:hover { background: #4338ca; }

.btn-outline {
    border: 1px solid #d1d5db;
    color: #374151;
}
.btn-outline:hover {
    background: #f3f4f6;
}

.btn-warning {
    background: #facc15;
    color: #111827;
}

.btn-danger {
    background: #ef4444;
    color: white;
}

.card {
    background: white;
    border-radius: 18px;
    padding: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,.05);
}
</style>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .glass {
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.3);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 min-h-screen">

<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    @auth
        @include('layouts.sidebar')
    @endauth

    {{-- MAIN --}}
    <div class="flex-1 overflow-y-auto p-6">
        @yield('content')
    </div>
    
    

</div>

</body>
<script>
    setInterval(() => {
        fetch('/heartbeat', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(res => {
            if (res.status === 401 || res.status === 419) {
                window.location.href = '/login';
            }
        }).catch(() => {
            window.location.href = '/login';
        });
    }, 15000); // every 15 seconds
</script>
</html>
@php
function icon($name) {
    return view("icons.$name");
}
@endphp

