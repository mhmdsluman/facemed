<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    categories: Array,
});

const form = useForm({
    title: '',
    description: '',
    resource_category_id: '',
    url: '',
    file: null,
});

const submit = () => {
    form.post('/resources');
};
</script>

<template>
    <Head title="Upload Resource" />
    <AuthenticatedLayout>
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight mb-6">
                Upload a New Resource
            </h2>
            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <InputLabel for="title" value="Title" />
                    <TextInput id="title" type="text" class="mt-1 block w-full" v-model="form.title" required autofocus />
                    <InputError class="mt-2" :message="form.errors.title" />
                </div>
                <div>
                    <InputLabel for="resource_category_id" value="Category" />
                    <select v-model="form.resource_category_id" id="resource_category_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm text-sm">
                        <option value="" disabled>Select a category</option>
                        <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                    </select>
                    <InputError class="mt-2" :message="form.errors.resource_category_id" />
                </div>
                <div>
                    <InputLabel for="description" value="Description" />
                    <textarea v-model="form.description" id="description" rows="4" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm text-sm"></textarea>
                    <InputError class="mt-2" :message="form.errors.description" />
                </div>
                <div class="border-t border-b border-gray-200 dark:border-gray-700 py-6">
                    <p class="text-center text-gray-500 font-semibold">Provide a link OR upload a file</p>
                </div>
                 <div>
                    <InputLabel for="url" value="External URL (if any)" />
                    <TextInput id="url" type="url" class="mt-1 block w-full" v-model="form.url" placeholder="https://example.com/resource" />
                    <InputError class="mt-2" :message="form.errors.url" />
                </div>
                <div>
                    <InputLabel for="file" value="File Upload (if any)" />
                    <input type="file" @input="form.file = $event.target.files[0]" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20"/>
                    <InputError class="mt-2" :message="form.errors.file" />
                </div>
                <div class="flex justify-end">
                    <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                        Upload Resource
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
