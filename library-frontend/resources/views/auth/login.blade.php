<!DOCTYPE html>
<html>

<head>

    <title>Login</title>

    @vite(['resources/css/app.css'])

</head>

<body class="bg-gradient-to-r from-indigo-600 to-purple-600">

<div class="flex justify-center items-center h-screen">

    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8">

        <div class="text-center">

            <h1 class="text-4xl font-bold text-indigo-600">
                📚 LibraryHub
            </h1>

            <p class="text-gray-500 mt-2">
                Digital Library System
            </p>

        </div>

        <form action="/login"
              method="POST"
              class="mt-8">

            @csrf

            <div class="mb-4">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    class="w-full border rounded-lg p-3 mt-1">

            </div>

            <div class="mb-4">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    class="w-full border rounded-lg p-3 mt-1">

            </div>

            <button
                class="w-full bg-indigo-600 text-white p-3 rounded-lg hover:bg-indigo-700">

                Login

            </button>

            <div class="mt-5 text-center">

                <a href="/register"
                class="text-indigo-600">

                    Don't have an account?

                </a>

            </div>

        </form>

    </div>

</div>

</body>

</html>
