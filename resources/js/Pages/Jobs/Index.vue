<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import { Head, Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    jobListings: Object, // Paginated object
});
</script>

<template>
    <Head title="Job Board" />

    <AuthenticatedLayout>
        <div class="space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex justify-between items-center">
                    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                        Job Board
                    </h2>
                    <Link href="/jobs/create">
                        <PrimaryButton>Post a Job</PrimaryButton>
                    </Link>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                    <li v-for="job in jobListings.data" :key="job.id">
                        <Link :href="`/jobs/${job.id}`" class="block p-4 sm:p-6 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-bold text-primary dark:text-primary-light">{{ job.title }}</p>
                                    <p class="text-sm text-gray-800 dark:text-gray-200 mt-1">{{ job.company_name }} - <span class="text-gray-600 dark:text-gray-400">{{ job.location }}</span></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold capitalize text-gray-700 dark:text-gray-300">{{ job.employment_type.replace('-', ' ') }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Posted {{ new Date(job.created_at).toLocaleDateString() }}</p>
                                </div>
                            </div>
                        </Link>
                    </li>
                </ul>
            </div>
            <Pagination class="mt-6" :links="jobListings.links" />
        </div>

        <template #right-sidebar>
            </template>
    </AuthenticatedLayout>
</template>
