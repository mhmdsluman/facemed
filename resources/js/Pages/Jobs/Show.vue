<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    jobListing: Object,
    hasApplied: Boolean,
});

const formatDateTime = (dateString) => {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
};
</script>

<template>
    <Head :title="jobListing.title" />

    <AuthenticatedLayout>
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start">
                    <div class="mb-4 sm:mb-0">
                        <p class="text-xs uppercase font-semibold text-gray-500">{{ jobListing.company_name }} &middot; {{ jobListing.location }}</p>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ jobListing.title }}</h1>
                        <p class="mt-1 text-md font-semibold capitalize text-primary dark:text-primary-light">{{ jobListing.employment_type.replace('-', ' ') }}</p>
                    </div>
                    <div>
                        <div v-if="hasApplied" class="px-4 py-2 bg-gray-200 text-gray-500 rounded-md text-sm font-semibold">
                            Applied
                        </div>
                        <Link v-else :href="`/jobs/${jobListing.id}/apply`" method="post" as="button">
                            <PrimaryButton>Apply Now</PrimaryButton>
                        </Link>
                    </div>
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Job Description</h2>
                    <div class="mt-4 prose dark:prose-invert max-w-none text-gray-800 dark:text-gray-200" v-html="jobListing.description"></div>
                </div>
            </div>
        </div>

        <template #right-sidebar>
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-bold text-gray-900 dark:text-gray-100">About the Employer</h3>
                <div class="mt-4 flex items-center space-x-3">
                    <Link :href="`/users/${jobListing.user.id}`">
                        <img class="h-12 w-12 rounded-full object-cover" :src="jobListing.user.profile_image || 'https://placehold.co/100x100/E2E8F0/AAAAAA?text=A'" :alt="jobListing.user.name">
                    </Link>
                    <div>
                        <p class="font-semibold text-sm">{{ jobListing.user.name }}</p>
                        <p class="text-xs text-gray-500">{{ jobListing.user.workplace }}</p>
                    </div>
                </div>
            </div>
        </template>
    </AuthenticatedLayout>
</template>
