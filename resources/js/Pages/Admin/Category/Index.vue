<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { useForm, Head } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({ category: Array });

const isEditing = ref(false);
const editId = ref(null);
const form = useForm({ name: '' });

const startEdit = (cat) => {
    isEditing.value = true;
    editId.value = cat.id;
    form.name = cat.name;
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

const cancelEdit = () => {
    isEditing.value = false;
    editId.value = null;
    form.reset();
    form.clearErrors();
};

const submit = () => {
    if (isEditing.value) {
        // Menggunakan rute admin.category.update
        form.put(route('admin.category.update', editId.value), {
            onSuccess: () => cancelEdit(),
        });
    } else {
        form.post(route('admin.category.store'), {
            onSuccess: () => form.reset(),
        });
    }
};

const deleteCategory = (id) => {
    if (confirm('Hapus kategori ini?')) {
        form.delete(route('admin.category.destroy', id));
    }
};
</script>

<template>
    <Head title="Category Management" />
    <AdminLayout>
        <div class="max-w-2xl mx-auto py-6">
            <div class="bg-white p-6 rounded-lg shadow-sm border">
                <h2 class="text-xl font-bold mb-4 text-gray-800">
                    {{ isEditing ? 'Edit Category' : 'Add New Category' }}
                </h2>
                
                <form @submit.prevent="submit" class="mb-8">
                    <div class="flex gap-2">
                        <input v-model="form.name" type="text" placeholder="Category Name..." 
                            class="flex-1 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500" 
                            :class="{'border-red-500': form.errors.name}" />
                        
                        <button type="submit" :disabled="form.processing" 
                            class="px-4 py-2 rounded-md text-white font-bold transition shadow-sm"
                            :class="isEditing ? 'bg-amber-500 hover:bg-amber-600' : 'bg-indigo-600 hover:bg-indigo-700'">
                            {{ isEditing ? 'Update' : 'Save' }}
                        </button>

                        <button v-if="isEditing" type="button" @click="cancelEdit" 
                            class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300">
                            Cancel
                        </button>
                    </div>
                    <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                </form>

                <h2 class="text-lg font-bold mb-4 border-t pt-4">Category List</h2>
                <div class="border rounded-md">
                    <table class="w-full text-left border-collapse">
                        <tbody class="divide-y">
                            <tr v-for="cat in category" :key="cat.id" class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-700">{{ cat.name }}</td>
                                <td class="px-4 py-3 text-right space-x-4">
                                    <button @click="startEdit(cat)" class="text-indigo-600 hover:text-indigo-900 font-bold text-sm">Edit</button>
                                    <button @click="deleteCategory(cat.id)" class="text-red-600 hover:text-red-900 font-bold text-sm">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>