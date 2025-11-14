<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    groups: Array,
});
</script>

<template>
    <Head title="Browse Groups" />

    <AuthenticatedLayout>
        <div class="space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex justify-between items-center">
                    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                        Groups
                    </h2>
                    <Link href="/groups/create">
                        <PrimaryButton>Create Group</PrimaryButton>
                    </Link>
                </div>
            </div>

            <div v-if="groups.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div v-for="group in groups" :key="group.id" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg flex flex-col transform hover:-translate-y-1 transition-transform duration-200">
                    <div class="p-6 flex-grow">
                        <h3 class="font-bold text-lg text-gray-900 dark:text-gray-100">{{ group.name }}</h3>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400 line-clamp-3">{{ group.description }}</p>
                    </div>
                    <div class="p-6 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center">
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ group.members_count }} Members</span>
                        <Link :href="`/groups/${group.id}`" class="text-sm font-semibold text-primary dark:text-primary-light hover:underline">
                            View Group
                        </Link>
                    </div>
                </div>
            </div>
            <div v-else class="text-center py-8 text-gray-500 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                <p>No groups have been created yet. Be the first!</p>
            </div>
        </div>

        <template #right-sidebar>
             <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-bold text-gray-900 dark:text-gray-100">Find Groups</h3>
                <p class="mt-4 text-sm text-gray-500">A group search or filter could go here.</p>
            </div>
        </template>
    </AuthenticatedLayout>
</template>
