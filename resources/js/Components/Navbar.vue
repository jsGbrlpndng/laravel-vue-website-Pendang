<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <nav class="bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex">
                    <div class="shrink-0 flex items-center">
                        <Link href="/" class="font-bold text-xl text-indigo-600">
                            MyBrand
                        </Link>
                    </div>
                    <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                        <Link href="/" :class="route().current('home') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            Home
                        </Link>
                        <Link href="/products" :class="route().current('products') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            Products
                        </Link>
                        <Link href="/about" :class="route().current('about') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            About Us
                        </Link>
                        <Link href="/contact" :class="route().current('contact') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                            Contact Us
                        </Link>
                    </div>
                </div>
                <!-- Mobile menu button, keeping it simple for now or could implement standard mobile menu -->
            </div>
        </div>
    </nav>
</template>
