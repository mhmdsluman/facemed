<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const notifications = computed(() => usePage().props.notifications.pending_requests);
</script>

<template>
    <div class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg border dark:border-gray-700">
        <div class="p-4 font-bold border-b dark:border-gray-700 text-gray-900 dark:text-gray-100">Notifications</div>
        <ul v-if="notifications.length > 0" class="divide-y dark:divide-gray-700 max-h-96 overflow-y-auto">
            <li v-for="request in notifications" :key="request.id">
                <Link href="/connections" class="block p-4 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <div class="flex items-center space-x-3">
                        <img class="h-10 w-10 rounded-full object-cover" :src="request.requester.profile_image_url" :alt="request.requester.name">
                        <div>
                            <span class="font-bold">{{ request.requester.name }}</span>
                            <span class="text-sm text-gray-600 dark:text-gray-400"> sent you a connection request.</span>
                        </div>
                    </div>
                </Link>
            </li>
        </ul>
        <div v-else class="p-4 text-sm text-center text-gray-500 dark:text-gray-400">
            You have no new notifications.
        </div>
        <div class="p-2 border-t dark:border-gray-700 text-center">
            <Link href="/connections" class="text-sm font-semibold text-primary dark:text-primary-light hover:underline">View All Invitations</Link>
        </div>
    </div>
</template>
