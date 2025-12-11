<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import product1 from '../../../images/product1.jpg';
import product2 from '../../../images/product2.jpg';
import product3 from '../../../images/product3.jpg';

const images = {
    product1,
    product2,
    product3,
};

defineProps({
    products: Array
});
</script>

<template>
    <Head title="Products" />
    
    <AppLayout>
        <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2 class="text-base text-teal-600 font-semibold tracking-wide uppercase">Pineapple Picks</h2>
                    <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
                        Explore the Lineup
                    </p>
                    <p class="mt-4 max-w-2xl text-xl text-gray-500 dark:text-gray-400 lg:mx-auto mb-12">
                        Premium devices tailored to elevate your lifestyle.
                    </p>
                </div>
                
                <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-3">
                    <div v-for="product in products" :key="product.id" class="group flex flex-col rounded-2xl shadow-lg hover:shadow-2xl overflow-hidden bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 transition-all duration-300 transform hover:-translate-y-1">
                        <!-- Product Image -->
                        <div class="relative h-64 bg-gray-200 dark:bg-gray-700 overflow-hidden">
                             <img 
                                :src="images[product.image_key]" 
                                :alt="product.name" 
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                             />
                             <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                        </div>

                        <div class="flex-1 p-8 flex flex-col justify-between">
                            <div class="flex-1">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                                            {{ product.name }}
                                        </h3>
                                        <p class="text-sm font-medium text-teal-600 mt-1">
                                            Starting at {{ product.price }}
                                        </p>
                                    </div>
                                    <span v-if="product.id === 1" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-600 dark:bg-rose-900 dark:text-rose-200 uppercase tracking-wide">
                                        New
                                    </span>
                                </div>
                                
                                <p class="text-base text-gray-500 dark:text-gray-400 mb-6 leading-relaxed">
                                    {{ product.description }}
                                </p>
                                
                                <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                                    <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-3 uppercase tracking-wider text-xs">Highlights</h4>
                                    <ul class="space-y-3">
                                        <li v-for="(feature, index) in product.features" :key="index" class="flex items-center">
                                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-teal-50 dark:bg-teal-900 flex items-center justify-center">
                                                <svg class="h-4 w-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                            <p class="ml-3 text-sm text-gray-600 dark:text-gray-300">
                                                {{ feature }}
                                            </p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="mt-8">
                                <button class="w-full flex items-center justify-center px-6 py-3 border border-transparent rounded-xl shadow-sm text-base font-bold text-white bg-teal-600 hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-all duration-200">
                                    Buy Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
