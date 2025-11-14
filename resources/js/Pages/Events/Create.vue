<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    description: '',
    start_time: '',
    end_time: '',
    location: '',
    image: null,
});

const submit = () => {
    form.post('/events');
};
</script>
<template>
    <Head title="Create an Event" />
    <AuthenticatedLayout>
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight mb-6">
                Create a New Event or Webinar
            </h2>
            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <InputLabel for="title" value="Event Title" />
                    <TextInput id="title" type="text" class="mt-1 block w-full" v-model="form.title" required autofocus />
                    <InputError class="mt-2" :message="form.errors.title" />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <InputLabel for="start_time" value="Start Time" />
                        <TextInput id="start_time" type="datetime-local" class="mt-1 block w-full" v-model="form.start_time" required />
                        <InputError class="mt-2" :message="form.errors.start_time" />
                    </div>
                    <div>
                        <InputLabel for="end_time" value="End Time" />
                        <TextInput id="end_time" type="datetime-local" class="mt-1 block w-full" v-model="form.end_time" required />
                        <InputError class="mt-2" :message="form.errors.end_time" />
                    </div>
                </div>
                <div>
                    <InputLabel for="location" value="Location (or 'Online')" />
                    <TextInput id="location" type="text" class="mt-1 block w-full" v-model="form.location" required />
                    <InputError class="mt-2" :message="form.errors.location" />
                </div>
                 <div>
                    <InputLabel for="image" value="Event Banner Image (Optional)" />
                    <input type="file" @input="form.image = $event.target.files[0]" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20"/>
                    <InputError class="mt-2" :message="form.errors.image" />
                </div>
                <div>
                    <InputLabel for="description" value="Event Description" />
                    <textarea v-model="form.description" id="description" rows="8" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm text-sm"></textarea>
                    <InputError class="mt-2" :message="form.errors.description" />
                </div>
                <div class="flex justify-end">
                    <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                        Create Event
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
