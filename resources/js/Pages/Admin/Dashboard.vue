<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    stats: Object
});
</script>

<template>
    <Head title="Admin Dashboard" />

    <AdminLayout>
        <div class="space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Welcome back, Admin!
                </h2>
                <p class="text-sm text-gray-500">Berikut adalah ringkasan sistem bantuan hari ini.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-5 bg-white border-l-4 border-blue-500 shadow-sm rounded-lg">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Tiket</p>
                    <p class="text-2xl font-black text-gray-800">{{ stats.total_tickets }}</p>
                </div>

                <div class="p-5 bg-white border-l-4 border-red-500 shadow-sm rounded-lg">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Tiket Open</p>
                    <p class="text-2xl font-black text-red-600">{{ stats.open_tickets }}</p>
                </div>

                <div class="p-5 bg-white border-l-4 border-yellow-500 shadow-sm rounded-lg">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Tiket Pending</p>
                    <p class="text-2xl font-black text-yellow-600">{{ stats.pending_tickets }}</p>
                </div>

                <div class="p-5 bg-white border-l-4 border-green-500 shadow-sm rounded-lg">
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total User</p>
                    <p class="text-2xl font-black text-green-600">{{ stats.total_users }}</p>
                </div>
            </div>

            <div class="bg-indigo-50 p-4 rounded-lg border border-indigo-100 flex items-center justify-between">
                <div class="text-sm text-indigo-800">
                    Sistem mendeteksi <strong>{{ stats.open_tickets }}</strong> tiket yang membutuhkan respon segera.
                </div>
                <a :href="route('admin.tickets.index')" class="text-sm font-bold text-indigo-600 hover:underline">
                    Lihat Semua Tiket &rarr;
                </a>
            </div>
        </div>
    </AdminLayout>
</template>