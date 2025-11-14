<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
    resources: Object,
    categories: Array,
    currentCategory: String,
});

const user = usePage().props.auth.user;
</script>

<template>
    <Head title="Resource Library" />

    <AuthenticatedLayout>
        <div class="space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex justify-between items-center">
                    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Resource Library</h2>
                    <Link v-if="user.roles.some(r => r.name === 'admin')" href="/resources/create">
                        <PrimaryButton>Upload New Resource</PrimaryButton>
                    </Link>
                </div>
            </div>
            <div v-if="resources.data.length > 0" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                    <li v-for="resource in resources.data" :key="resource.id" class="p-4 sm:p-6">
                        <h3 class="font-bold text-lg text-primary dark:text-primary-light">{{ resource.title }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            In <span class="font-semibold">{{ resource.category.name }}</span> by {{ resource.uploader.name }}
                        </p>
                        <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">{{ resource.description }}</p>
                        <div class="mt-4">
                            <a v-if="resource.url" :href="resource.url" target="_blank" class="text-sm font-semibold text-indigo-600 hover:underline">View Link &rarr;</a>
                            <a v-if="resource.file_path" :href="`/storage/${resource.file_path}`" target="_blank" class="text-sm font-semibold text-indigo-600 hover:underline">Download File &rarr;</a>
                        </div>
                    </li>
                </ul>
            </div>
             <div v-else class="text-center py-8 text-gray-500 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                <p>No resources found in this category.</p>
            </div>
            <Pagination class="mt-6" :links="resources.links" />
        </div>

        <template #left-sidebar>
             <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4">
                <h4 class="text-lg font-semibold mb-3">Categories</h4>
                <ul class="space-y-2">
                    <li>
                        <Link href="/resources" class="text-sm font-semibold" :class="!currentCategory ? 'text-primary' : 'text-gray-700 dark:text-gray-300 hover:text-primary'">
                            All Resources
                        </Link>
                    </li>
                    <li v-for="category in categories" :key="category.id">
                        <Link :href="`/resources?category=${category.slug}`" class="text-sm" :class="currentCategory === category.slug ? 'text-primary font-semibold' : 'text-gray-700 dark:text-gray-300 hover:text-primary'">
                            {{ category.name }}
                        </Link>
                    </li>
                </ul>
            </div>
        </template>
    </AuthenticatedLayout>
</template>
