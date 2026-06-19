<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LibraryHub</title>

    @vite(['resources/css/app.css'])

</head>

<body class="bg-slate-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->

    <aside class="w-64 bg-white shadow-lg">

        <div class="p-6 border-b">

            <h1 class="text-2xl font-bold text-indigo-600">
                📚 LibraryHub
            </h1>

        </div>

        <nav class="mt-5">

            <a href="/dashboard"
            class="block px-6 py-3 hover:bg-slate-100">
                Dashboard
            </a>

            {{-- Menu Member --}}
            <a href="/books"
            class="block px-6 py-3 hover:bg-slate-100">
                Books
            </a>

            <a href="/loans"
            class="block px-6 py-3 hover:bg-slate-100">
                Loan History
            </a>

            {{-- Menu Khusus Admin --}}
            @if(session('user.role') == 'admin')

                <div class="px-6 py-2 mt-4 text-xs font-bold text-gray-500 uppercase">
                    Admin Panel
                </div>

                <a href="/admin/categories"
                class="block px-6 py-3 hover:bg-slate-100">
                    Manage Categories
                </a>

                <a href="/admin/books"
                class="block px-6 py-3 hover:bg-slate-100">
                    Manage Books
                </a>

            @endif

            <form
                action="/logout"
                method="POST"
                class="mt-10">

                @csrf

                <button
                    class="w-full text-left px-6 py-3 text-red-600 hover:bg-red-50">

                    Logout

                </button>

            </form>

        </nav>

    </aside>

    <!-- Content -->

    <main class="flex-1 p-8">

        @yield('content')

    </main>

</div>

</body>
</html>
