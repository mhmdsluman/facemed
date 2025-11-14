<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const connectionsCount = computed(() => page.props.shared.connections_count);
const isActive = (path) => page.url.startsWith(path);
</script>

<template>
    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4">
            <Link href="/profile" class="block text-center">
                <img class="h-16 w-16 rounded-full object-cover mx-auto" :src="user.profile_image_url" />
                <div class="mt-2 font-semibold text-gray-900 dark:text-gray-100">{{ user.name }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">{{ user.job_role?.name || 'Medical Professional' }}</div>
            </Link>
            <div class="mt-4 grid grid-cols-2 gap-2 text-center text-xs border-t dark:border-gray-700 pt-4">
                <div>
                    <div class="font-semibold text-gray-900 dark:text-gray-100">{{ connectionsCount }}</div>
                    <div class="text-gray-400">Connections</div>
                </div>
                <div>
                    <div class="font-semibold text-gray-900 dark:text-gray-100">{{ user.xp_points }}</div>
                    <div class="text-gray-400">XP</div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-3">
            <ul class="space-y-2">
                <li>
                    <Link href="/dashboard" class="flex items-center gap-3 p-2 rounded-lg" :class="isActive('/dashboard') ? 'bg-gray-100 dark:bg-gray-700' : 'hover:bg-gray-100 dark:hover:bg-gray-700'">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-sky-500 to-indigo-500 text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                        </span>
                        <div>
                            <div class="font-medium text-sm">Feed</div>
                            <div class="text-xs text-gray-500">Latest Updates</div>
                        </div>
                    </Link>
                </li>
                <li>
                    <Link href="/connections" class="flex items-center gap-3 p-2 rounded-lg" :class="isActive('/connections') ? 'bg-gray-100 dark:bg-gray-700' : 'hover:bg-gray-100 dark:hover:bg-gray-700'">
                         <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-amber-500 to-orange-500 text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path></svg>
                        </span>
                        <div>
                            <div class="font-medium text-sm">My Network</div>
                            <div class="text-xs text-gray-500">Connections & Invites</div>
                        </div>
                    </Link>
                </li>
                 <li>
                    <Link href="/groups" class="flex items-center gap-3 p-2 rounded-lg" :class="isActive('/groups') ? 'bg-gray-100 dark:bg-gray-700' : 'hover:bg-gray-100 dark:hover:bg-gray-700'">
                         <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-emerald-500 to-teal-500 text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"></path></svg>
                        </span>
                        <div>
                            <div class="font-medium text-sm">Groups</div>
                            <div class="text-xs text-gray-500">Communities</div>
                        </div>
                    </Link>
                </li>
                 <li>
                    <Link href="/jobs" class="flex items-center gap-3 p-2 rounded-md" :class="isActive('/jobs') ? 'bg-gray-100 dark:bg-gray-700' : 'hover:bg-gray-100 dark:hover:bg-gray-700'">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-rose-500 to-pink-500 text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h2a1 1 0 110 2h-2a1 1 0 01-1-1z" clip-rule="evenodd"></path></svg>
                        </span>
                        <div>
                            <div class="font-medium text-sm">Jobs</div>
                            <div class="text-xs text-gray-500">Career opportunities</div>
                        </div>
                    </Link>
                </li>
            </ul>
        </div>
    </div>
</template>
