@extends('layouts.app')

@section('title', 'Log In | Floofers')

@section('content')

    <section class="max-w-md mx-auto px-6 pt-40" style="padding-bottom: 120px;">
        <div class="text-center mb-10">
            <h1 class="font-['Kalam'] text-4xl font-bold mb-3">
                Welcome Back!
            </h1>

            <p class="text-gray-500">
                Log in to your Floofers account.
            </p>
        </div>

        <form action="{{ route('login.store') }}" method="POST" class="space-y-5">

            @csrf

            <div>
                <label for="email" class="block font-semibold mb-2">
                    Email Address
                </label>

                <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                    required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500">

                @error('email')
                    <p class="text-red-600 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div>
                <label for="password" class="block font-semibold mb-2">
                    Password
                </label>

                <input type="password" id="password" name="password" autocomplete="current-password" required
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-pink-500">

                @error('password')
                    <p class="text-red-600 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <button type="submit"
                class="w-full !mt-8 bg-pink-500 hover:bg-pink-600 text-white font-bold py-4 rounded-xl transition-colors cursor-pointer">
                LOG IN
            </button>

        </form>

        <p class="text-center text-gray-500 mt-8">
            New to the pack?
            <a href="{{ route('register') }}" class="text-pink-600 font-semibold hover:underline">
                Create an account
            </a>
        </p>

    </section>

@endsection
