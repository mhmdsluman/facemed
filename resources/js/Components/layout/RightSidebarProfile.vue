<script setup>
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    connections: Array,
    groups: Array,
    badges: Array,
});
</script>

<template>
     <div class="space-y-6">
        <div v-if="connections.length > 0" class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4">
            <h3 class="font-bold text-gray-900 dark:text-gray-100 mb-3 text-sm">Connections</h3>
            <div class="grid grid-cols-3 gap-3">
                <Link v-for="user in connections" :key="user.id" :href="`/users/${user.id}`">
                     <img class="h-16 w-16 rounded-lg object-cover" :src="user.profile_image_url" :alt="user.name" :title="user.name">
                </Link>
            </div>
        </div>

        <div v-if="groups.length > 0" class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4">
            <h3 class="font-bold text-gray-900 dark:text-gray-100 mb-3 text-sm">Groups</h3>
             <ul class="space-y-3">
                <li v-for="group in groups" :key="group.id">
                    <Link :href="`/groups/${group.id}`" class="font-semibold text-sm text-gray-800 dark:text-gray-200 hover:underline">
                        {{ group.name }}
                    </Link>
                </li>
            </ul>
        </div>

         <div v-if="badges.length > 0" class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4">
            <h3 class="font-bold text-gray-900 dark:text-gray-100 mb-3 text-sm">Achievements</h3>
            <div class="flex flex-wrap gap-4">
                <div v-for="badge in badges" :key="badge.id" class="text-center" :title="badge.description">
                    <div class="w-12 h-12 bg-gray-200 dark:bg-gray-700 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-1 1v1.618a5.973 5.973 0 00-2.33.682A.993.993 0 005 6.252v1.542a1 1 0 00.553.894c.334.17.68.318 1.03.444v.216a4.01 4.01 0 00-2.613 3.676c0 .11.01.218.028.324a1 1 0 001.99.192A2.004 2.004 0 0110 13a2.004 2.004 0 011.972 1.696 1 1 0 101.99-.192c.018-.106.028-.215.028-.324a4.01 4.01 0 00-2.613-3.676v-.216c.35-.126.696-.273 1.03-.444A1 1 0 0015 7.794V6.252a.993.993 0 00-.67-.954A5.973 5.973 0 0012 4.618V3a1 1 0 00-1-1H9zM3 16a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path></svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
