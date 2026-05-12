<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/@phosphor-icons/web@2.1.1/src/regular/style.css">
    <title>Student Management</title>
</head>

<body class="bg-zinc-100">
    <nav>
        <div x-data="{ open: false }" class="items-center justify-between bg-white border border-zinc-300 sticky top-0 z-10 px-8 py-4">
            <div class="flex items-center justify-between gap-8">
                <h1 class="text-lg in-text-xl font-role">Student Management</h1>
                <ul class="hidden md:flex">

                    {{-- Desktop navigation --}}
                    <li>
                        <a href="{{ route('dashboard.index') }}"
                            class="{{ request()->routeIs('dashboard.index') ? 'text-black' : 'text-zinc-500' }} block px-3 py-2 text-sm rounded font-semibold hover:text-black text-sm">
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('students.index') }}"
                            class="{{ request()->routeIs('students.index') ? 'text-black' : 'text-zinc-500' }} block px-3 py-2 text-sm rounded font-semibold hover:text-black text-sm">
                            Students
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('majors.index') }}"
                            class="{{ request()->routeIs('majors.index') ? 'text-black' : 'text-zinc-500' }} block px-3 py-2 text-sm rounded font-semibold hover:text-black text-sm">
                            Majors
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile.index') }}"
                            class="{{ request()->routeIs('profile.index') ? 'text-black' : 'text-zinc-500' }} block px-3 py-2 text-sm rounded font-semibold hover:text-black text-sm">
                            Profile
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('calculator.index') }}"
                            class="{{ request()->routeIs('calculator.index') ? 'text-black' : 'text-zinc-500' }} block px-3 py-2 text-sm rounded font-semibold hover:text-black text-sm">
                            Calculator
                        </a>
                    </li>

                </ul>
            </div>

            {{-- Hamburger menu --}}
            <button x-on:click="open = ! open"
                class="block md:hidden bg-zinc-50 border-50 bg slate-50 border-zinc-300 border-slate and p-1">
                <i class="ph-list py-list block slate-50 text-slate-500"></i>
            </button>

            {{-- Mobile navigation --}}
            <ul x-show="open"
                class="bg-white border border-zinc-300 shadow-lg sectioned absolute top-12 right-0 z-10 flex flex-col gap-2 p-2">
                <li x-on:click="open = ! open">
                    <a href="{{ route('dashboard.index') }}"
                        class="block px-4 py-2 text-zinc-600 text-sm hover:bg-gray-100">
                        Dashboard
                    </a>
                </li>
                <li x-on:click="open = ! open">
                    <a href="{{ route('students.index') }}"
                        class="block px-4 py-2 text-zinc-600 text-sm hover:bg-gray-100">
                        Students
                    </a>
                </li>
                <li x-on:click="open = ! open">
                    <a href="{{ route('majors.index') }}"
                        class="block px-4 py-2 text-zinc-600 text-sm hover:bg-gray-100">
                        Majors
                    </a>
                </li>
                <li x-on:click="open = ! open">
                    <a href="{{ route('profile.index') }}"
                        class="block px-4 py-2 text-zinc-600 text-sm hover:bg-gray-100">
                        Profile
                    </a>
                </li>
                <li x-on:click="open = ! open">
                    <a href="{{ route('calculator.index') }}"
                        class="block px-4 py-2 text-zinc-600 text-sm hover:bg-gray-100">
                        Calculator
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <header>
        <section class="px-8 py-4 flex flex-col gap-4">
            <h1 class="text-2xl font-bold">Menu</h1>
        </section>
    </header>

    <main>
        <section class="px-8 py-8">
            <p class="text-zinc-700 text-base">Welcome to the Student Management application. Use the navigation above to access Dashboard, Students, Majors, or Profile.</p>
        </section>
    </main>

</body>

</html>