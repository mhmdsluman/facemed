<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

const props = defineProps({
    specialties: Array,
    jobRoles: Array,
    countries: Object,
});

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    workplace: '',
    country: '',
    specialty_id: '',
    job_role_id: '',
    verification_document: null,
});

const filteredJobRoles = computed(() => {
    if (!form.specialty_id) {
        return [];
    }
    return props.jobRoles.filter(role => role.specialty_id == form.specialty_id);
});

watch(() => form.specialty_id, (newValue) => {
    form.job_role_id = '';
});

const submit = () => {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="name" value="Full Name" />
                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.name"
                    required
                    autocomplete="name"
                />
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div class="mt-4">
                <InputLabel for="email" value="Email" />
                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full"
                    v-model="form.email"
                    required
                    autocomplete="username"
                />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="workplace" value="Workplace/Institution" />
                <TextInput
                    id="workplace"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="form.workplace"
                    required
                    autocomplete="organization"
                />
                <InputError class="mt-2" :message="form.errors.workplace" />
            </div>

            <div class="mt-4">
                <InputLabel for="country" value="Country" />
                <select
                    id="country"
                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                    v-model="form.country"
                    required
                    autocomplete="country-name">
                    <option value="" disabled>Select a country</option>
                    <option v-for="countryName in countries" :key="countryName" :value="countryName">
                        {{ countryName }}
                    </option>
                </select>
                <InputError class="mt-2" :message="form.errors.country" />
            </div>

            <div class="mt-4">
                <InputLabel for="specialty_id" value="Specialty" />
                <select id="specialty_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" v-model="form.specialty_id" required>
                    <option value="" disabled>Select a specialty</option>
                    <option v-for="specialty in specialties" :key="specialty.id" :value="specialty.id">{{ specialty.name }}</option>
                </select>
                <InputError class="mt-2" :message="form.errors.specialty_id" />
            </div>

            <div class="mt-4">
                <InputLabel for="job_role_id" value="Job Role" />
                <select id="job_role_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" v-model="form.job_role_id" :disabled="!form.specialty_id" required>
                    <option value="" disabled>Select a job role</option>
                    <option v-for="role in filteredJobRoles" :key="role.id" :value="role.id">{{ role.name }}</option>
                </select>
                <InputError class="mt-2" :message="form.errors.job_role_id" />
            </div>

            <div class="mt-4">
                <InputLabel for="verification_document" value="Verification Document (ID, License, etc.)" />
                <input type="file" @input="form.verification_document = $event.target.files[0]" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" required />
                <InputError class="mt-2" :message="form.errors.verification_document" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Password" />
                <TextInput id="password" type="password" class="mt-1 block w-full" v-model="form.password" required autocomplete="new-password" />
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4">
                <InputLabel for="password_confirmation" value="Confirm Password" />
                <TextInput id="password_confirmation" type="password" class="mt-1 block w-full" v-model="form.password_confirmation" required autocomplete="new-password" />
                <InputError class="mt-2" :message="form.errors.password_confirmation" />
            </div>

            <div class="flex items-center justify-end mt-4">
                <Link
                    href="/login"
                    class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                >
                    Already registered?
                </Link>

                <PrimaryButton class="ms-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Register
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
