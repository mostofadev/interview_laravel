@extends('layouts.layout')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-100 pt-16">
        <div class="bg-white p-10 rounded-2xl shadow-xl border border-gray-200 w-full max-w-md">
            <h1 class="text-3xl font-bold mb-8 text-gray-900 text-center">Create Your Account</h1>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-6">
                    <label for="name" class="block text-gray-700 mb-2 font-medium">Full Name</label>
                    <input id="name" type="text" name="name" required autofocus
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-300">
                </div>

                <div class="mb-6">
                    <label for="email" class="block text-gray-700 mb-2 font-medium">Email Address</label>
                    <input id="email" type="email" name="email" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-300">
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-gray-700 mb-2 font-medium">Password</label>
                    <input id="password" type="password" name="password" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition duration-300">
                </div>

                <div class="flex items-center justify-between mb-6">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition duration-300 shadow-md">
                        Register
                    </button>
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-medium">Login</a>
                </div>

            </form>
        </div>
    </div>
@endsection
