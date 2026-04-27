<x-main-layout>
    <div class="min-h-screen bg-white dark:bg-amber-900 py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-black dark:text-white mb-20 text-center">
                {{ $category->title }}
            </h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                @foreach($products as $product)
                <div class="group block bg-white dark:bg-abmer-700 rounded-2xl shadow-sm hover:shadow-xl hover:bg-emerald-600 dark:hover:bg-emerald-600 p-6">
                    <h3 class="text-xl font-bold text-black dark:text-white mb-2 group-hover:bg-emerald-600 dark:group-hover:bg-emerald-600 ">
                        {{ $product->title }}
                    </h3>
                    <p class="text-black dark:text-white mb-4 line-clamp-3">
                        {{ $product->description }}
                    </p>
                    <p class="text-2xl font-bold text-black dark:text-white">
                        {{ $product->price }}
                    </p>
                    <a href="{{ route('products.show', $product) }}" class="hover:text-white">Посмотреть</a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-main-layout>