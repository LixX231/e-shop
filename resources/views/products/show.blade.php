<x-main-layout title="{{ $product->page_title }}" description="{{ $product->page_description }}" keywords="{{ $product->keywords }}">
    <div class="min-h-screen bg-white dark:bg-amber-900 py-12">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto bg-white dark:bg-amber-700 rounded-2xl shadow-sm p-8">
                <div class="flex flex-col md:flex-row gap-8">
                    <div class="md:w-1/3">
                        <img class="w-full h-auto rounded-lg object-cover" src="{{ Vite::asset($product->path_img) }}" alt="{{ $product->title }}">
                    </div>
                    <div class="md:w-2/3">
                        <h1 class="text-3xl font-bold text-black dark:text-white mb-4">{{ $product->title }}</h1>
                        <p class="text-black dark:text-white mb-6">{{ $product->description }}</p>
                        <p class="text-3xl font-bold text-black dark:text-white mb-6">{{ $product->price }}</p>
                        <form action="{{ route('order.add-item') }}" method="POST" id="addToCartForm">
                            @csrf
                            <input type="hidden" name="product_id" id="product_id" value="{{ $product->id }}" min="1" class="w-20 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-center bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-sky-500">
                            <button type="submit" class="bg-white dark:bg-amber-700 hover:bg-emerald-600 hover:text-white dark:hover:bg-emerald-600 text-black dark:text-white py-2 px-6 rounded-lg transition-colors btn btn-primary">Купить</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const addToCartForm = document.getElementById('addToCartForm');
            addToCartForm.addEventListener('submit', (e) => {
                e.preventDefault();
                fetch('/order/add-item', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: document.getElementById('product_id').value
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (document.getElementById('basket-count').classList.contains('invisible')) {
                        document.getElementById('basket-count').classList.remove('invisible')
                    }
                    document.getElementById('basket-count').textContent = data.count
                })
                .catch(error => console.error('Error:', error));
            })
        })
    </script>
</x-main-layout>