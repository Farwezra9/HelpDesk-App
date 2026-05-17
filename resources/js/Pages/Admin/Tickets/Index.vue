<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { Head, router } from '@inertiajs/vue3'

const props = defineProps({
    tickets: Object,
    filters: Object
})

const filter = (key, value) => {
    router.get(route('admin.tickets.index'), {
        ...props.filters,
        [key]: value
    }, { preserveState: true })
}
</script>

<template>
<Head title="Manage Tickets" />

<AdminLayout>
<div class="bg-white p-6 rounded shadow">

    <div class="flex gap-3 mb-4">
        <input type="text"
               :value="filters.search"
               @input="filter('search', $event.target.value)"
               placeholder="Cari judul..."
               class="border px-3 py-2 rounded text-sm">

        <select @change="filter('status', $event.target.value)"
                class="border px-3 py-2 rounded text-sm">
            <option value="">Semua Status</option>
            <option value="open">Open</option>
            <option value="pending">Pending</option>
            <option value="resolved">Resolved</option>
            <option value="closed">Closed</option>
        </select>

        <select @change="filter('priority', $event.target.value)"
                class="border px-3 py-2 rounded text-sm">
            <option value="">Semua Priority</option>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
        </select>
    </div>

    <table class="w-full">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-3 text-left">User</th>
                <th class="p-3 text-left">Judul</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="ticket in tickets.data" :key="ticket.id">
                <td class="p-3">{{ ticket.user.name }}</td>
                <td class="p-3">{{ ticket.title }}</td>
                <td class="p-3 uppercase font-bold">{{ ticket.status }}</td>
                <td class="p-3">
                    <a :href="route('admin.tickets.show', ticket.id)"
                       class="text-indigo-600">Detail</a>
                </td>
            </tr>
        </tbody>
    </table>

</div>
</AdminLayout>
</template>