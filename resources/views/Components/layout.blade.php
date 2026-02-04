<!DOCTYPE html>
<html lang="en" dir="ltr" class="h-full bg-grey-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plain HTML Template</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="h-full">

    <div class="min-h-full">
        <nav class="bg-gray-800">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center">
                        <div class="hidden md:block">
                            <div class="ml-10 flex items-baseline space-x-4">
                                <x-nav-link href='/' :active="request()->is('/')">
                                    Home
                                </x-nav-link>
                                <x-nav-link href='/jobs' :active="request()->is('jobs')">
                                    Job
                                </x-nav-link>
                                <x-nav-link href='/contact' :active="request()->is('contact')">
                                    Contact
                                </x-nav-link>
                            </div>

                        </div>
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-4 flex items-center md:ml-6 space-x-4">
                            @auth
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit"
                                        class="text-sm font-semibold text-white hover:text-gray-200">Logout</button>
                                </form>
                            @endauth
                            @guest
                                <a href="/login" class="text-sm font-semibold text-white hover:text-gray-200">Login</a>
                                <a href="/register"
                                    class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Register</a>
                            @endguest
                        </div>
                    </div>
                    <div class="-mr-2 flex md:hidden">
                        <!-- Mobile menu button -->
                        <button type="button" command="--toggle" commandfor="mobile-menu"
                            class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-white/5 hover:text-white focus:outline-2 focus:outline-offset-2 focus:outline-indigo-500">
                            <span class="absolute -inset-0.5"></span>
                            <span class="sr-only">Open main menu</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                data-slot="icon" aria-hidden="true" class="size-6 in-aria-expanded:hidden">
                                <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                data-slot="icon" aria-hidden="true" class="size-6 not-in-aria-expanded:hidden">
                                <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <el-disclosure id="mobile-menu" hidden class="block md:hidden">
                <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
                    <!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
                    <a href="/"
                        class="{{ request()->is('/') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-grey-700 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">
                        Home
                    </a>
                    <a href="/about"
                        class="{{ request()->is('/about') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-grey-700 not-first:hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">
                        About
                    </a>
                    <a href='/contact'
                        class="{{ request()->is('/contact') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">
                        Contact
                    </a>

                </div>
                <div class="border-t border-white/10 pt-4 pb-3">
                    <div class="flex items-center px-5 space-x-4">
                        @auth
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-sm font-semibold text-white">Logout</button>
                            </form>
                        @endauth
                        @guest
                            <a href="/login" class="text-sm font-semibold text-white">Login</a>
                            <a href="/register" class="text-sm font-semibold text-white">Register</a>
                        @endguest
                    </div>

                </div>
            </el-disclosure>
        </nav>

        <header class="bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8
                flex items-center justify-between">

                <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                    {{ $heading }}
                </h1>
                <x-button href="/jobs/create">Create Job</x-button>

            </div>
        </header>

        <main>
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                {{ $slot }}

            </div>
        </main>
    </div>

    </nav>
</body>

</html>
