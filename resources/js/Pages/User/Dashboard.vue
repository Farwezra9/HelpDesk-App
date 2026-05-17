<script setup>
import UserLayout from '@/Layouts/UserLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({ stats: Object, recent_tickets: Array });
</script>

<template>
    <Head title="User Dashboard" />
    <UserLayout>
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Halo, {{ $page.props.auth.user.name }}!</h1>
            <p class="text-gray-600">Berikut adalah ringkasan laporan kendala kamu.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500 font-medium">Total Laporan</p>
                <p class="text-3xl font-bold text-indigo-600">{{ stats.total_my_tickets }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500 font-medium">Sedang Diproses</p>
                <p class="text-3xl font-bold text-orange-500">{{ stats.pending_tickets }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500 font-medium">Selesai</p>
                <p class="text-3xl font-bold text-green-600">{{ stats.resolved_tickets }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-bold">Laporan Terbaru</h2>
                <Link :href="route('user.tickets.index')" class="text-sm text-indigo-600 hover:underline">Lihat Semua</Link>
            </div>
            <div v-if="recent_tickets.length > 0" class="space-y-4">
                <div v-for="ticket in recent_tickets" :key="ticket.id" class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-bold text-gray-800">{{ ticket.title }}</p>
                        <p class="text-xs text-gray-500">{{ ticket.category.name }} • {{ ticket.created_at }}</p>
                    </div>
                    <span class="text-xs font-bold px-2 py-1 rounded bg-white border">{{ ticket.status }}</span>
                </div>
            </div>
            <p v-else class="text-gray-500 text-center py-4">Belum ada laporan.</p>
        </div>
    </UserLayout>
</template>