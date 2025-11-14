<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    company_name: '',
    location: '',
    employment_type: 'full-time',
    description: '',
});

const submit = () => {
    form.post('/jobs');
};
</script>

<template>
    <Head title="Post a New Job" />
    <AuthenticatedLayout>
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight mb-6">
                Create a New Job Listing
            </h2>
            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <InputLabel for="title" value="Job Title" />
                    <TextInput id="title" type="text" class="mt-1 block w-full" v-model="form.title" required autofocus />
                    <InputError class="mt-2" :message="form.errors.title" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <InputLabel for="company_name" value="Company Name" />
                        <TextInput id="company_name" type="text" class="mt-1 block w-full" v-model="form.company_name" required />
                        <InputError class="mt-2" :message="form.errors.company_name" />
                    </div>
                    <div>
                        <InputLabel for="location" value="Location (e.g., Hargeisa, Somalia)" />
                        <TextInput id="location" type="text" class="mt-1 block w-full" v-model="form.location" required />
                        <InputError class="mt-2" :message="form.errors.location" />
                    </div>
                </div>
                <div>
                    <InputLabel for="employment_type" value="Employment Type" />
                    <select v-model="form.employment_type" id="employment_type" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm text-sm">
                        <option value="full-time">Full-time</option>
                        <option value="part-time">Part-time</option>
                        <option value="contract">Contract</option>
                        <option value="internship">Internship</option>
                    </select>
                </div>
                <div>
                    <InputLabel for="description" value="Job Description" />
                    <textarea v-model="form.description" id="description" rows="8" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm text-sm"></textarea>
                    <InputError class="mt-2" :message="form.errors.description" />
                </div>
                <div class="flex justify-end">
                    <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                        Post Job Listing
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
