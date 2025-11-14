<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import pickBy from 'lodash/pickBy';

const props = defineProps({
    users: Object,
    specialties: Array,
    countries: Array,
    filters: Object,
});

const filters = ref({
    specialty: props.filters.specialty || '',
    country: props.filters.country || '',
});

// Watch for changes in the filters and refetch the data
watch(filters, (newFilters) => {
    // pickBy removes any empty filters so we don't have empty query parameters
    router.get('/leaderboard', pickBy(newFilters), {
        preserveState: true,
        replace: true,
    });
}, { deep: true });
</script>

<template>
    <Head title="Leaderboard" />

    <AuthenticatedLayout>
        <div class="space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                        Leaderboard
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">See the top contributing members across the platform.</p>

                    <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <select v-model="filters.specialty" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm text-sm">
                            <option value="">All Specialties</option>
                            <option v-for="specialty in specialties" :key="specialty.id" :value="specialty.id">{{ specialty.name }}</option>
                        </select>
                        <select v-model="filters.country" class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm text-sm">
                            <option value="">All Countries</option>
                            <option v-for="country in countries" :key="country" :value="country">{{ country }}</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Rank</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Member</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Specialty</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">XP</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            <tr v-for="(user, index) in users.data" :key="user.id">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold">{{ (users.current_page - 1) * users.per_page + index + 1 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ user.name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ user.specialty?.name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 font-semibold">{{ user.xp_points }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <Pagination class="mt-6" :links="users.links" />
        </div>
    </AuthenticatedLayout>
</template>
