<x-main-layout>
    <div class="bg-white dark:bg-amber-950 py-20">
        <div class="container mx-auto px-4">
            <div class="bg-white dark:bg-amber-900 rounded-2xl shadow-sm p-8 md:p-12 max-w-4xl mx-auto">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Добро пожаловать в maksim-shop
                </h1>
                <p class="text-black dark:text-white text-lg mb-8">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut consectetur rerum ducimus placeat officiis delectus odit.
                </p>
                <a href="{{ route('categories.index') }}" class="ml-75 inline-block   bg-white dark:bg-amber-950 text-black dark:text-white py-3 px-8 rounded-2xl hover:bg-emerald-600 dark:hover:bg-amber-900 hover:text-white dark:hover:text-white transition-all duration-300">
                    Перейти в каталог
                </a>
            </div>
            <div class="ml-8 mr-8 mt-8">
                <h2 class="text-3xl font-bold text-black dark:text-white mb-6 text-center">
                    Информация о компании
                </h2>
                <div class="text-black dark:text-white space-y-4">
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                    </p>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Veritatis quasi ratione molestiae impedit repellendus dolore quidem odio nostrum sequi. Nihil inventore similique nam itaque quisquam eveniet quo. Reprehenderit, quae cum?
                    </p>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Saepe atque porro eaque similique. Impedit molestias blanditiis tempora quae cupiditate consequatur, temporibus, cum velit pariatur nemo provident libero expedita ea eos.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>