<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { useForm, Head } from '@inertiajs/vue3';

const props = defineProps({ ticket: Object });

// Perbaikan: Tambahkan ticket_id ke dalam form komentar
const commentForm = useForm({ 
    message: '',
    ticket_id: props.ticket.id 
});

// Form tambahan untuk update status
const statusForm = useForm({
    status: props.ticket.status
});

const sendComment = () => {
    // Karena rute resource, kita kirim ke index store
    commentForm.post(route('admin.comments.store'), {
        onSuccess: () => commentForm.reset('message'), // Reset message saja, ticket_id tetap
        preserveScroll: true,
    });
};

// Fungsi tambahan untuk eksekusi update status
const updateStatus = () => {
    statusForm.put(route('admin.tickets.update', props.ticket.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="'Detail - ' + ticket.title" />
    <AdminLayout>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 space-y-4">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h1 class="text-2xl font-bold mb-2">{{ ticket.title }}</h1>
                    <p class="text-gray-600 mb-4 italic">"{{ ticket.description }}"</p>
                    <hr />
                    <div class="mt-6 space-y-4">
                        <div v-for="comment in ticket.comments" :key="comment.id" 
                             :class="comment.user_id === $page.props.auth.user.id ? 'text-right' : 'text-left'">
                            <div class="inline-block p-3 rounded-lg" 
                                 :class="comment.user_id === $page.props.auth.user.id ? 'bg-indigo-100' : 'bg-gray-100'">
                                <p class="text-xs font-bold text-gray-500">{{ comment.user.name }}</p>
                                <p>{{ comment.message }}</p>
                            </div>
                        </div>
                    </div>
                    <form @submit.prevent="sendComment" class="mt-6">
                        <textarea v-model="commentForm.message" rows="3" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="Tulis balasan..."></textarea>
                        <button type="submit" :disabled="commentForm.processing" class="mt-2 bg-indigo-600 text-white px-4 py-2 rounded shadow disabled:opacity-50">
                            Kirim Balasan
                        </button>
                    </form>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow h-fit">
                <h3 class="font-bold border-b pb-2">Informasi Tiket</h3>
                <div class="mt-4 space-y-2 text-sm">
                    <p><strong>Pengirim:</strong> {{ ticket.user.name }}</p>
                    <p><strong>Kategori:</strong> {{ ticket.category.name }}</p>
                    <p><strong>Status Saat Ini:</strong> <span class="uppercase font-bold text-indigo-600">{{ ticket.status }}</span></p>
                    
                    <div class="mt-6 pt-4 border-t">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Update Status</label>
                        <select 
                            v-model="statusForm.status" 
                            @change="updateStatus"
                            class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500"
                            :disabled="statusForm.processing"
                        >
                            <option value="open">Open</option>
                            <option value="pending">Pending</option>
                            <option value="resolved">Resolved</option>
                            <option value="closed">Closed</option>
                        </select>
                        <p v-if="statusForm.recentlySuccessful" class="text-green-600 text-xs mt-1">Berhasil diperbarui!</p>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>