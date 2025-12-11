<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import pineappleHq from '../../../images/pineapple_hq.png';
</script>

<template>
    <Head title="About Us" />
    
    <AppLayout>
        <div class="bg-white dark:bg-gray-900 overflow-hidden">
            <div class="relative max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
                <div class="hidden lg:block bg-gray-50 dark:bg-gray-800 absolute top-0 bottom-0 left-3/4 w-screen"></div>
                <div class="mx-auto text-base max-w-prose lg:grid lg:grid-cols-2 lg:gap-8 lg:max-w-none">
                    <div>
                        <h2 class="text-base text-teal-600 font-semibold tracking-wide uppercase">About Pineapple</h2>
                        <h3 class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl">Meet the Creators</h3>
                    </div>
                </div>
                <div class="mt-8 lg:grid lg:grid-cols-2 lg:gap-8">
                    <div class="relative lg:row-start-1 lg:col-start-2">
                        <!-- Pineapple HQ Image -->
                         <div class="relative text-base mx-auto max-w-prose lg:max-w-none">
                             <figure>
                                 <div class="aspect-w-12 aspect-h-7 lg:aspect-none rounded-lg shadow-lg overflow-hidden">
                                     <img 
                                         :src="pineappleHq" 
                                         alt="Pineapple HQ" 
                                         class="w-full h-full object-cover"
                                     />
                                 </div>
                                 <figcaption class="mt-3 flex text-sm text-gray-500 dark:text-gray-400">
                                     <svg class="flex-none w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                         <path fill-rule="evenodd" d="M4 5a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V7a2 2 0 00-2-2H4zm1 2a1 1 0 00-1 1v6a1 1 0 001 1h6a1 1 0 001-1V8a1 1 0 00-1-1H5zM16 13a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                                     </svg>
                                     <span class="ml-2">Pineapple HQ</span>
                                 </figcaption>
                             </figure>
                         </div>
                    </div>
                    <div class="mt-8 lg:mt-0">
                        <div class="text-base max-w-prose mx-auto lg:max-w-none">
                            <p class="text-lg text-gray-500 dark:text-gray-400">
                                Pineapple Store isn't just a retailer; it's a movement. We believe technology should be fun, fresh, and accessible.
                            </p>
                        </div>
                        <div class="mt-5 prose prose-teal text-gray-500 dark:text-gray-400 mx-auto lg:max-w-none lg:row-start-1 lg:col-start-1">
                            <p>
                                Born from a desire to shake up the tech world, Pineapple Store focuses on curated gadgets that stand out. We ditched the boring beige for bold colors and innovative designs.
                            </p>
                            <p>
                                Our mission is to bring you the sweetest deals on the freshest tech. Whether you're a creative professional or a casual user, we have something to spice up your digital life.
                            </p>
                        </div>
                        
                        <!-- Stats Section -->
                        <div class="mt-10 pb-12 bg-white dark:bg-gray-900 sm:pb-16">
                            <div class="relative">
                                <div class="absolute inset-0 h-1/2 bg-white dark:bg-gray-900"></div>
                                <div class="relative max-w-7xl mx-auto px-0 sm:px-0 lg:px-0">
                                    <div class="max-w-4xl mx-auto">
                                        <dl class="rounded-lg bg-white dark:bg-gray-800 shadow-lg sm:grid sm:grid-cols-3">
                                            <div class="flex flex-col border-b border-gray-100 dark:border-gray-700 p-6 text-center sm:border-0 sm:border-r">
                                                <dt class="order-2 mt-2 text-lg leading-6 font-medium text-gray-500 dark:text-gray-400">Pineapple Lovers</dt>
                                                <dd class="order-1 text-5xl font-extrabold text-teal-600">500+</dd>
                                            </div>
                                            <div class="flex flex-col border-t border-b border-gray-100 dark:border-gray-700 p-6 text-center sm:border-0 sm:border-l sm:border-r">
                                                <dt class="order-2 mt-2 text-lg leading-6 font-medium text-gray-500 dark:text-gray-400">Team Members</dt>
                                                <dd class="order-1 text-5xl font-extrabold text-teal-600">50+</dd>
                                            </div>
                                            <div class="flex flex-col border-t border-gray-100 dark:border-gray-700 p-6 text-center sm:border-0 sm:border-l">
                                                <dt class="order-2 mt-2 text-lg leading-6 font-medium text-gray-500 dark:text-gray-400">Years Fresh</dt>
                                                <dd class="order-1 text-5xl font-extrabold text-teal-600">5+</dd>
                                            </div>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
