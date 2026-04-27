<x-main-layout>
    <div class="min-h-screen bg-white dark:bg-amber-900 py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-black dark:text-white mb-4 text-center">Каталог товаров</h1>
            <p class="text-black dark:text-white text-center mb-12 text-lg">Выберите категорию для просмотра товаров</p>
            <div class="flex justify-center">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-5xl">
                    @foreach($categories as $category)
                        <ul>
                             <li class="text-2xl font-bold text-black dark:text-white mt-8">
                                <a href="{{ route('categories.show', $category) }}" class="group bg-white dark:bg-amber-700 rounded-2xl shadow-sm hover:shadow-xl hover:bg-emerald-600 dark:hover:border-emerald-600 py-12 px-8 text-center">
                                    {{ $category->title }}
                                </a>
                            </li>
                        </ul>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-main-layout>