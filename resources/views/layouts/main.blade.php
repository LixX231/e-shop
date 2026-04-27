<!DOCTYPE html>
<html lang="ru" class="{{ request()->cookie('theme', 'light') === 'dark' ? 'dark' : '' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'maksim-shop' }}</title>
    <meta name="keywords" content="{{ $keywords }}">
    <meta name="description" content="{{ $description }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-stone-50 text-stone-900 dark:bg-stone-950 dark:text-stone-100 flex flex-col min-h-screen transition-colors duration-300">

    <!-- 🔝 ХЕДЕР: Ссылки слева | Логотип по центру | Поиск и корзина справа -->
    <header class="bg-white shadow-sm border-b border-black dark:bg-amber-950 sticky top-0 z-50 transition-colors duration-300">
        <div class="container mx-auto px-4 py-3">
            <div class="flex items-center justify-between gap-4 relative">

                <!-- Левая часть: навигация -->
                <nav class="flex items-center gap-3 text-sm font-medium z-10">
                    <a href="{{ route('products.index') }}" class="link-slide text-stone-700 dark:text-stone-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors duration-200 hidden sm:inline">Главная</a>
                    <a href="{{ route('categories.index') }}" class="link-slide text-stone-700 dark:text-stone-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors duration-200 hidden sm:inline">Каталог</a>
                    <a href="{{ route('products.index') }}" class="link-slide text-stone-700 dark:text-stone-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors duration-200 hidden sm:inline">Контакты</a>
                    <a href="{{ route('products.create') }}" class="link-slide text-stone-700 dark:text-stone-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors duration-200 hidden sm:inline">Создать продукт</a>

                    <button id="theme-toggle"
                        class="px-3 py-1 text-sm font-medium rounded-md 
                                   bg-white dark:bg-amber-950 text-black dark:text-white
                                   hover:bg-emerald-600 hover:text-white dark:hover:bg-emerald-600 
                                   transition-all duration-200 hover-elevate"
                        type="button">
                        @if (request()->cookie('theme') === 'dark')
                        Светлая тема
                        @else
                        Темная тема
                        @endif
                    </button>
                </nav>

                <!-- Центр: логотип -->
                <a href="{{ route('products.index') }}" class="absolute left-1/2 -translate-x-1/2 text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 tracking-tight hover:text-emerald-700 dark:hover:text-emerald-300 transition-colors duration-200 whitespace-nowrap z-10">
                    maksim-shop
                </a>

                <!-- Правая часть: поиск и корзина -->
                <div class="flex items-center gap-3 z-10">
                    <form class="hidden md:flex" action="#" method="GET">
                        <div class="relative">
                            <input type="text" name="query" placeholder="Поиск..."
                                class="w-40 lg:w-56 pl-4 pr-9 py-2 text-sm border border-stone-300 dark:border-stone-600 rounded-lg 
                                          bg-stone-100 dark:bg-stone-800 
                                          focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent 
                                          transition-colors duration-200 dark:text-stone-100 dark:placeholder-stone-400
                                          focus-glow">
                            <button type="submit" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 dark:text-stone-500 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check" viewBox="0 0 16 16">
                                    <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z" />
                                </svg>
                            </button>
                        </div>
                    </form>

                    <a href="#" class="relative p-2 text-stone-700 dark:text-stone-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors duration-200 hover-elevate rounded-md" aria-label="Корзина">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-cart4" viewBox="0 0 16 16">
                            <path d="M0 2.5A.5.5 0 0 1 .5 2H2a.5.5 0 0 1 .485.379L2.89 4H14.5a.5.5 0 0 1 .485.621l-1.5 6A.5.5 0 0 1 13 11H4a.5.5 0 0 1-.485-.379L1.61 3H.5a.5.5 0 0 1-.5-.5M3.14 5l.5 2H5V5zM6 5v2h2V5zm3 0v2h2V5zm3 0v2h1.36l.5-2zm1.11 3H12v2h.61zM11 8H9v2h2zM8 8H6v2h2zM5 8H3.89l.5 2H5zm0 5a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0m9-1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m-2 1a2 2 0 1 1 4 0 2 2 0 0 1-4 0" />
                        </svg>
                    </a>
                    <div class="basket-count {{ session()->has('count') && session('count') != 0 ? '' : 'invisible' }} 
                              flex items-center justify-center w-5 h-5 text-xs font-bold 
                              bg-emerald-600 text-white rounded-full animate-fade"
                        id="basket-count">
                        {{ session('count') }}
                    </div>
                </div>

            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 py-8 flex-1 animate-fade">
        {{ $slot }}
    </main>

    <!-- 🔻 ФУТЕР: Логотип+копирайт слева | Категории справа -->
    <footer class="bg-white dark:bg-amber-950 text-black dark:text-white mt-auto border-t border-gray-800 transition-colors duration-300">
        <div class="container mx-auto px-4 py-8">
            <div class="flex flex-col md:flex-row justify-between items-start gap-8">
                <!-- Левая часть -->
                <div class="flex flex-col gap-2">
                    <a href="{{ route('products.index') }}" class="text-2xl font-bold text-emerald-500 dark:text-emerald-400 hover:text-emerald-400 dark:hover:text-emerald-300 transition-colors duration-200">
                        maksim-shop
                    </a>
                    <p class="text-sm text-black dark:text-white">&copy; Галлямов Максим ПИ-232</p>
                </div>

                <!-- Правая часть -->
                <div class="flex flex-col gap-2">
                    <h3 class="text-lg font-semibold text-black dark:text-white">Категории</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="link-slide text-black dark:text-white hover:text-emerald-400 dark:hover:text-emerald-300 transition-colors duration-200">Мебель для кухни</a></li>
                        <li><a href="#" class="link-slide text-black dark:text-white hover:text-emerald-400 dark:hover:text-emerald-300 transition-colors duration-200">Мебель для дачи</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('theme-toggle').addEventListener('click', function() {
            fetch("{{ route('theme.toggle') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.ok ? location.reload() : alert('Ошибка'))
                .catch(error => console.error(error));
        });

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.animate-fade').forEach((el, i) => {
                el.style.animationDelay = `${i * 60}ms`;
            });
        });
    </script>
</body>

</html>