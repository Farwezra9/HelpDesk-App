<script setup>
import UserLayout from '@/Layouts/UserLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({ tickets: Array });

// Fungsi untuk mewarnai status agar user mudah melihat
const statusClass = (status) => {
    const classes = {
        'open': 'bg-blue-100 text-blue-700 border-blue-200',
        'pending': 'bg-yellow-100 text-yellow-700 border-yellow-200',
        'resolved': 'bg-green-100 text-green-700 border-green-200',
        'closed': 'bg-gray-100 text-gray-700 border-gray-200'
    };
    return classes[status] || 'bg-gray-100 text-gray-700';
};
</script>

<template>
    <Head title="Laporan Saya" />
    <UserLayout>
        <div class="max-w-6xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Riwayat Laporan</h1>
                    <p class="text-gray-600 text-sm">Pantau status perbaikan perangkat atau sistem kamu di sini.</p>
                </div>
                <Link :href="route('user.tickets.create')" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg font-semibold transition flex items-center gap-2">
                    <span>+</span> Buat Laporan
                </Link>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Judul Kendala</th>
                            <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Prioritas</th>
                            <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr v-for="ticket in tickets" :key="ticket.id" class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ ticket.title }}</div>
                                <div class="text-xs text-gray-400 mt-1">{{ new Date(ticket.created_at).toLocaleDateString() }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ ticket.category.name }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-medium capitalize" :class="ticket.priority === 'high' ? 'text-red-600' : 'text-gray-600'">
                                    {{ ticket.priority }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span :class="statusClass(ticket.status)" class="px-2.5 py-1 rounded-full text-xs font-bold border">
                                    {{ ticket.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <Link :href="route('user.tickets.show', ticket.id)" class="text-indigo-600 hover:text-indigo-900 font-semibold text-sm">
                                    Lihat Detail →
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="tickets.length === 0">
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <span class="text-4xl mb-2">📄</span>
                                    <p>Kamu belum pernah membuat laporan kendala.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </UserLayout>
</template>