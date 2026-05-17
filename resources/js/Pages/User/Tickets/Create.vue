<script setup>
import UserLayout from '@/Layouts/UserLayout.vue';
import { useForm, Head } from '@inertiajs/vue3';

defineProps({ category: Array });

const form = useForm({
    title: '',
    category_id: '',
    priority: 'medium',
    description: '',
});

const submit = () => {
    form.post(route('user.tickets.store'));
};
</script>

<template>
    <Head title="Buat Laporan" />
    <UserLayout>
        <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-sm">
            <h1 class="text-2xl font-bold mb-6">Buat Laporan Kendala</h1>
            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Subjek Kendala</label>
                    <input v-model="form.title" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: WiFi Mati di Lantai 2" required />
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kategori</label>
                        <select v-model="form.category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option value="" disabled>Pilih Kategori</option>
                            <option v-for="cat in category" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Prioritas</label>
                        <select v-model="form.priority" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="low">Rendah</option>
                            <option value="medium">Sedang</option>
                            <option value="high">Darurat</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Detail Masalah</label>
                    <textarea v-model="form.description" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Jelaskan secara detail kendala yang dialami..."></textarea>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 transition">
                        Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </UserLayout>
</template>