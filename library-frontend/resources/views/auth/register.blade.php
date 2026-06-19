<!DOCTYPE html>
<html>

<head>

    <title>Register</title>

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
            Create New Account
        </p>

    </div>

    <form action="/register"
          method="POST"
          class="mt-8">

        @csrf

        <input
            type="text"
            name="name"
            placeholder="Full Name"
            class="w-full border rounded-lg p-3 mb-4">

        <input
            type="email"
            name="email"
            placeholder="Email"
            class="w-full border rounded-lg p-3 mb-4">

        <input
            type="password"
            name="password"
            placeholder="Password"
            class="w-full border rounded-lg p-3 mb-4">

        <button
            class="w-full bg-indigo-600 text-white py-3 rounded-lg">

            Register

        </button>

    </form>

    <div class="mt-5 text-center">

        <a href="/"
           class="text-indigo-600">

            Already have an account?

        </a>

    </div>

</div>

</div>

</body>

</html>
