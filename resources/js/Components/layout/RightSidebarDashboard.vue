<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const suggestedConnections = computed(() => page.props.shared.suggested_connections);
const trendingGroups = computed(() => page.props.shared.trending_groups);
</script>

<template>
    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4">
            <h4 class="text-sm font-semibold mb-4 text-gray-600 dark:text-gray-400">Suggested Connections</h4>
            <ul class="space-y-4">
                <li v-for="s_user in suggestedConnections" :key="s_user.id" class="flex items-center gap-3">
                    <Link :href="`/users/${s_user.id}`">
                        <img class="h-10 w-10 rounded-full object-cover" :src="s_user.profile_image_url"/>
                    </Link>
                    <div class="flex-1 min-w-0">
                        <Link :href="`/users/${s_user.id}`" class="font-semibold text-sm hover:underline">{{ s_user.name }}</Link>
                        <p class="text-xs text-gray-500 truncate">{{ s_user.job_role?.name || 'Professional' }}</p>
                    </div>
                    <Link :href="`/connections/${s_user.id}`" method="post" as="button" class="text-xs px-3 py-1 rounded-full bg-sky-100 dark:bg-sky-900/50 text-sky-600 dark:text-sky-300 hover:bg-sky-200 font-semibold">Connect</Link>
                </li>
            </ul>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4">
            <h4 class="text-sm font-semibold mb-4 text-gray-600 dark:text-gray-400">Trending Groups</h4>
            <ul class="space-y-3">
                <li v-for="group in trendingGroups" :key="group.id" class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 flex-shrink-0 flex items-center justify-center font-bold text-indigo-600">
                        #
                    </div>
                    <div>
                        <Link :href="`/groups/${group.id}`" class="font-medium text-sm hover:underline">{{ group.name }}</Link>
                        <div class="text-xs text-gray-500">{{ group.members_count || 0 }} members</div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</template>
