<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

const isSidebarOpen = ref(true);
</script>

<template>
    <div class="flex h-screen bg-gray-100">
        <aside :class="isSidebarOpen ? 'w-64' : 'w-20'" class="bg-slate-800 text-white transition-all duration-300 flex flex-col shadow-xl">
            <div class="p-4 flex items-center justify-center border-b border-slate-700 h-16">
                <ApplicationLogo class="block h-8 w-auto fill-current text-white" />
                <span v-if="isSidebarOpen" class="ml-3 font-bold text-lg uppercase tracking-wider truncate">Admin IT</span>
            </div>

            <nav class="flex-grow mt-5 px-3 space-y-1">
                <Link :href="route('admin.dashboard')" 
                    class="flex items-center p-3 rounded-lg transition duration-200" 
                    :class="route().current('admin.dashboard') ? 'bg-indigo-600 text-white shadow-lg' : 'text-slate-300 hover:bg-slate-700 hover:text-white'">
                    <span class="text-xl">📊</span>
                    <span v-if="isSidebarOpen" class="ml-3 font-medium">Dashboard</span>
                </Link>

                <Link :href="route('admin.tickets.index')" 
                    class="flex items-center p-3 rounded-lg transition duration-200" 
                    :class="route().current('admin.tickets.*') ? 'bg-indigo-600 text-white shadow-lg' : 'text-slate-300 hover:bg-slate-700 hover:text-white'">
                    <span class="text-xl">🎫</span>
                    <span v-if="isSidebarOpen" class="ml-3 font-medium">Semua Tiket</span>
                </Link>

                <Link :href="route('admin.category.index')" 
                    class="flex items-center p-3 rounded-lg transition duration-200" 
                    :class="route().current('admin.category.index') ? 'bg-indigo-600 text-white shadow-lg' : 'text-slate-300 hover:bg-slate-700 hover:text-white'">
                    <span class="text-xl">📁</span>
                    <span v-if="isSidebarOpen" class="ml-3 font-medium">Kategori</span>
                </Link>
            </nav>

            <div class="p-4 border-t border-slate-700 text-center text-xs text-slate-500">
                <span v-if="isSidebarOpen">Helpdesk v1.0</span>
                <span v-else>v1</span>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 z-10">
                <button @click="isSidebarOpen = !isSidebarOpen" class="p-2 rounded-md text-gray-400 hover:text-gray-600 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="flex items-center gap-4">
                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 focus:outline-none transition border border-transparent hover:border-gray-200 px-3 py-1 rounded-full">
                                {{ $page.props.auth.user.name }}
                                <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </template>
                        <template #content>
                            <DropdownLink :href="route('profile.edit')"> Profile </DropdownLink>
                            <DropdownLink :href="route('logout')" method="post" as="button"> Log Out </DropdownLink>
                        </template>
                    </Dropdown>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6 bg-gray-50">
                <div class="max-w-7xl mx-auto">
                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>