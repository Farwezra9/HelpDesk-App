<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    departments: Array,
    job_titles: Array,
});

const form = useForm({
    department_id: '',
    job_title_id: '',
});

const submit = () => {
    form.post(route('setup.update'), {
        onFinish: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Lengkapi Profil" />

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-50">
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-lg overflow-hidden sm:rounded-xl border border-gray-100">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">
                Lengkapi Profil Anda
            </h2>
            <p class="text-sm text-gray-600 mb-8">
                Pilih departemen dan jabatan Anda untuk mempermudah koordinasi tiket bantuan.
            </p>

            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <InputLabel for="department_id" value="Departemen" />
                    <select
                        id="department_id"
                        v-model="form.department_id"
                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm transition duration-150"
                        required
                    >
                        <option value="" disabled>Pilih Departemen</option>
                        <option v-for="dept in departments" :key="dept.id" :value="dept.id">
                            {{ dept.name }}
                        </option>
                    </select>
                    <InputError class="mt-2" :message="form.errors.department_id" />
                </div>

                <div>
                    <InputLabel for="job_title_id" value="Jabatan" />
                    <select
                        id="job_title_id"
                        v-model="form.job_title_id"
                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm transition duration-150"
                        required
                    >
                        <option value="" disabled>Pilih Jabatan</option>
                        <option v-for="job in job_titles" :key="job.id" :value="job.id">
                            {{ job.name }}
                        </option>
                    </select>
                    <InputError class="mt-2" :message="form.errors.job_title_id" />
                </div>

                <div class="flex items-center justify-end pt-4">
                    <PrimaryButton 
                        class="w-full justify-center py-3 bg-indigo-600 hover:bg-indigo-700" 
                        :class="{ 'opacity-25': form.processing }" 
                        :disabled="form.processing"
                    >
                        Simpan & Lanjutkan
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </div>
</template>