<script setup>
import UserLayout from '@/Layouts/UserLayout.vue';
import { useForm, Head } from '@inertiajs/vue3';

const props = defineProps({ ticket: Object });

// Tambahkan ticket_id ke dalam form
const form = useForm({ 
    message: '',
    ticket_id: props.ticket.id 
});

const submitComment = () => {
    // Panggil route resource store tanpa parameter tambahan di URL
    form.post(route('user.comments.store'), {
        onSuccess: () => form.reset('message'), // Reset pesan saja, ID jangan
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="'Detail Laporan - ' + ticket.title" />
    <UserLayout>
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">{{ ticket.title }}</h1>
                        <p class="text-sm text-gray-500">Status: <span class="font-bold uppercase">{{ ticket.status }}</span></p>
                    </div>
                    <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-xs font-bold">{{ ticket.category.name }}</span>
                </div>
                <div class="mt-4 p-4 bg-gray-50 rounded-lg text-gray-700">
                    {{ ticket.description }}
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <h3 class="font-bold mb-4">Percakapan</h3>
                <div class="space-y-4 mb-6 max-h-96 overflow-y-auto p-2">
                    <div v-for="comment in ticket.comments" :key="comment.id" 
                         :class="comment.user_id === $page.props.auth.user.id ? 'text-right' : 'text-left'">
                        <div class="inline-block max-w-[80%] p-3 rounded-lg shadow-sm"
                             :class="comment.user_id === $page.props.auth.user.id ? 'bg-indigo-600 text-white rounded-br-none' : 'bg-gray-100 text-gray-800 rounded-bl-none'">
                            <p class="text-[10px] opacity-75 mb-1">{{ comment.user.name }}</p>
                            <p class="text-sm">{{ comment.message }}</p>
                        </div>
                    </div>
                </div>

                <form @submit.prevent="submitComment" class="mt-4 flex gap-2">
                    <input v-model="form.message" type="text" class="flex-1 rounded-full border-gray-300 focus:ring-indigo-500" placeholder="Ketik balasan..." required />
                    <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white px-6 py-2 rounded-full font-bold hover:bg-indigo-700 transition">
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </UserLayout>
</template>