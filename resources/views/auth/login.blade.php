@extends('layouts.app')

@section('title', 'Log In | Floofers')

@section('content')

    <section class="relative overflow-hidden bg-floofers-surface">

        {{-- BACKGROUND EFFECTS --}}
        <div class="pointer-events-none absolute -left-20 top-16 h-72 w-72 rounded-full bg-floofers-pink/20 blur-3xl"></div>

        <div class="pointer-events-none absolute -right-20 bottom-0 h-80 w-80 rounded-full bg-cyan-400/25 blur-3xl"></div>

        <div class="pointer-events-none absolute right-1/4 top-16 h-32 w-32 rounded-full bg-fuchsia-300/30 blur-2xl"></div>

        <div class="relative z-10 mx-auto max-w-lg px-4 pt-28 pb-12 sm:px-6 lg:pt-40 lg:pb-20">

            {{-- LOGIN CARD --}}
            <div class="rounded-3xl border border-floofers-pink/30 bg-white p-6 shadow-sm sm:p-10">

                {{-- HEADING --}}
                <div class="mb-8 text-center">

                    <div
                        class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full border border-floofers-pink/20 bg-floofers-pink/10 text-2xl text-floofers-pink">

                        <i class="fa-regular fa-user" aria-hidden="true"></i>

                    </div>

                    <h1 class="font-kalam text-3xl font-bold text-floofers-dark sm:text-4xl">
                        Welcome <span class="text-floofers-pink">Back!</span>
                    </h1>

                    <p class="mt-3 text-sm leading-relaxed text-gray-500 sm:text-base">
                        Log in to your Floofers account.
                    </p>

                </div>

                {{-- LOGIN FORM --}}
                <form action="{{ route('login.store') }}" method="POST" class="space-y-5" x-data="{ showPassword: false }">

                    @csrf

                    {{-- EMAIL ADDRESS --}}
                    <div>

                        <label for="email" class="mb-2 block text-sm font-semibold text-floofers-dark">
                            Email Address
                        </label>

                        <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                            required placeholder="you@example.com"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-base transition focus:border-floofers-pink focus:outline-none focus:ring-2 focus:ring-floofers-pink/20 @error('email') border-red-500 @enderror">

                        @error('email')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- PASSWORD --}}
                    <div>

                        <label for="password" class="mb-2 block text-sm font-semibold text-floofers-dark">
                            Password
                        </label>

                        <div class="relative">

                            <input type="password" :type="showPassword ? 'text' : 'password'" id="password" name="password"
                                autocomplete="current-password" required placeholder="Enter your password"
                                class="w-full rounded-xl border border-gray-300 bg-white py-3 pl-4 pr-12 text-base transition focus:border-floofers-pink focus:outline-none focus:ring-2 focus:ring-floofers-pink/20 @error('password') border-red-500 @enderror">

                            {{-- SHOW / HIDE PASSWORD --}}
                            <button type="button" @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                                :title="showPassword ? 'Hide password' : 'Show password'"
                                class="absolute inset-y-0 right-0 flex w-12 cursor-pointer items-center justify-center text-gray-400 transition hover:text-floofers-pink">

                                <i class="fa-regular" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"
                                    aria-hidden="true"></i>

                            </button>

                        </div>

                        @error('password')
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

                    {{-- LOGIN BUTTON --}}
                    <button type="submit"
                        class="mt-2 flex w-full cursor-pointer items-center justify-center gap-3 rounded-xl bg-floofers-pink px-5 py-3.5 font-kalam text-xl font-bold text-white transition hover:opacity-90">

                        <i class="fa-solid fa-right-to-bracket text-base" aria-hidden="true"></i>

                        LOG IN

                    </button>

                </form>

                {{-- REGISTER SECTION --}}
                <div class="mt-8 border-t border-floofers-pink/20 pt-6 text-center">

                    <h2 class="font-kalam text-xl font-bold text-floofers-dark">
                        New to the pack?
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-gray-500">
                        Join the Floofers family and add a little colour to your life.
                    </p>

                    <a href="{{ route('register') }}"
                        class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl border-2 border-floofers-pink px-5 py-3 font-kalam text-lg font-bold text-floofers-pink transition hover:bg-floofers-pink/5">

                        <i class="fa-solid fa-paw text-sm" aria-hidden="true"></i>

                        CREATE AN ACCOUNT

                    </a>

                </div>

            </div>

            {{-- BACK TO SHOP --}}
            <div class="mt-6 text-center">

                <a href="{{ route('products.index') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-floofers-pink transition hover:underline">

                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>

                    Back to Shop

                </a>

            </div>

        </div>

    </section>

@endsection
