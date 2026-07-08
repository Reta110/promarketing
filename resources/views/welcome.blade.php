<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ __('Player Note History — Promarketing') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col items-center justify-center bg-gray-100 px-6 py-12">
            <main class="text-center w-full max-w-3xl">
                <h1 class="text-2xl sm:text-3xl font-semibold text-gray-900 leading-tight">
                    {{ __('Player Note History') }}
                </h1>
                <p class="mt-2 text-lg text-gray-600">
                    Promarketing
                </p>

                @if (Route::has('login'))
                    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                        @auth
                            <a
                                href="{{ route('players.index') }}"
                                class="inline-flex items-center px-5 py-2.5 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-700 transition"
                            >
                                {{ __('Go to players') }}
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex items-center px-5 py-2.5 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-700 transition"
                            >
                                {{ __('Log in') }}
                            </a>

                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-flex items-center px-5 py-2.5 bg-white text-gray-800 text-sm font-medium rounded-md border border-gray-300 hover:bg-gray-50 transition"
                                >
                                    {{ __('Register') }}
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif

                <div class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-4 text-left">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                        <span class="inline-block px-2 py-0.5 text-xs font-medium rounded bg-red-100 text-red-800">
                            {{ __('Admin') }}
                        </span>
                        <p class="mt-3 text-sm font-medium text-gray-900">Usuario Admin</p>
                        <dl class="mt-3 space-y-2 text-sm">
                            <div>
                                <dt class="text-gray-500">{{ __('Email') }}</dt>
                                <dd class="font-mono text-gray-800">admin@example.com</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">{{ __('Password') }}</dt>
                                <dd class="font-mono text-gray-800">password</dd>
                            </div>
                        </dl>
                        @guest
                            <a
                                href="{{ route('login', ['email' => 'admin@example.com', 'password' => 'password']) }}"
                                class="mt-4 inline-flex w-full items-center justify-center px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-700 transition"
                            >
                                {{ __('Log in') }}
                            </a>
                        @endguest
                    </div>

                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                        <span class="inline-block px-2 py-0.5 text-xs font-medium rounded bg-blue-100 text-blue-800">
                            {{ __('Moderator') }}
                        </span>
                        <p class="mt-3 text-sm font-medium text-gray-900">Usuario Moderador</p>
                        <dl class="mt-3 space-y-2 text-sm">
                            <div>
                                <dt class="text-gray-500">{{ __('Email') }}</dt>
                                <dd class="font-mono text-gray-800">moderador@example.com</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">{{ __('Password') }}</dt>
                                <dd class="font-mono text-gray-800">password</dd>
                            </div>
                        </dl>
                        @guest
                            <a
                                href="{{ route('login', ['email' => 'moderador@example.com', 'password' => 'password']) }}"
                                class="mt-4 inline-flex w-full items-center justify-center px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-700 transition"
                            >
                                {{ __('Log in') }}
                            </a>
                        @endguest
                    </div>

                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                        <span class="inline-block px-2 py-0.5 text-xs font-medium rounded bg-green-100 text-green-800">
                            {{ __('Player') }}
                        </span>
                        <p class="mt-3 text-sm font-medium text-gray-900">Juan Jugador</p>
                        <dl class="mt-3 space-y-2 text-sm">
                            <div>
                                <dt class="text-gray-500">{{ __('Email') }}</dt>
                                <dd class="font-mono text-gray-800">john@example.com</dd>
                            </div>
                            <div>
                                <dt class="text-gray-500">{{ __('Password') }}</dt>
                                <dd class="font-mono text-gray-800">password</dd>
                            </div>
                        </dl>
                        @guest
                            <a
                                href="{{ route('login', ['email' => 'john@example.com', 'password' => 'password']) }}"
                                class="mt-4 inline-flex w-full items-center justify-center px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-700 transition"
                            >
                                {{ __('Log in') }}
                            </a>
                        @endguest
                </div>

                <p class="mt-10 text-sm text-gray-500">
                    {{ __('By') }}
                    <a
                        href="https://github.com/Reta110"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="font-medium text-gray-700 hover:text-gray-900 underline underline-offset-2"
                    >
                        @Reta110
                    </a>
                </p>
            </main>
        </div>
    </body>
</html>
