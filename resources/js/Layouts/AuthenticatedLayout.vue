<script setup>
import { ref, computed } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const notificationsCount = computed(() => page.props.notifications.pending_requests_count);
const specialtyColor = computed(() => {
    if (!user.value || !user.value.specialty) {
        return 'bg-primary'; // Default color
    }
    switch (user.value.specialty.name.toLowerCase()) {
        case 'cardiology':
            return 'bg-specialty-cardiology';
        case 'neurology':
            return 'bg-specialty-neurology';
        case 'pediatrics':
            return 'bg-specialty-pediatrics';
        default:
            return 'bg-primary';
    }
});


const searchQuery = ref('');
function submitSearch() {
  if (!searchQuery.value) return;
  router.get('/search', { q: searchQuery.value });
}

const isActive = (path) => page.url.startsWith(path);
</script>

<template>
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        <nav class="border-b border-gray-200 dark:border-gray-700 fixed w-full z-30" :class="specialtyColor">
            <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <Link href="/dashboard" class="flex-shrink-0 flex items-center gap-2">
                            <ApplicationLogo class="block h-8 w-auto fill-current text-white" />
                            <span class="font-semibold text-lg text-white">Facemed</span>
                        </Link>
                    </div>

                    <div class="flex-1 flex justify-center px-6">
                        <form @submit.prevent="submitSearch" class="w-full max-w-lg">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
                                </div>
                                <input v-model="searchQuery" type="text" placeholder="Search..." class="w-full pl-10 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm text-sm"/>
                            </div>
                        </form>
                    </div>

                    <div class="hidden sm:flex sm:items-center sm:ml-6">
                        <div class="flex items-center space-x-2">
                            <Link href="/messages" title="Messages" class="p-2 rounded-full text-white hover:bg-white/20">
                               <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
                            </Link>
                            <Link href="/connections" title="Notifications" class="relative p-2 rounded-full text-white hover:bg-white/20">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a6 6 0 00-6 6v3.586l-1.707 1.707A1 1 0 003 15v1a1 1 0 001 1h12a1 1 0 001-1v-1a1 1 0 00-.293-.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path></svg>
                                <span v-if="notificationsCount > 0" class="absolute top-1 right-1 flex h-3 w-3"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span><span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span></span>
                            </Link>
                            <div class="ml-3 relative">
                                <Dropdown align="right" width="48">
                                    <template #trigger><button class="flex text-sm border-2 border-transparent rounded-full focus:outline-none transition"><img class="h-9 w-9 rounded-full object-cover" :src="user.profile_image_url" :alt="user.name"/></button></template>
                                    <template #content>
                                        <div class="px-4 py-3 border-b dark:border-gray-700">
                                            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ user.name }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ user.job_role?.name }}</p>
                                        </div>
                                        <DropdownLink href="/profile">My Profile</DropdownLink>
                                        <DropdownLink href="/logout" method="post" as="button">Log Out</DropdownLink>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <main class="pt-24">
             <div class="max-w-screen-xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <aside class="hidden lg:block lg:col-span-3">
                        <div class="sticky top-24">
                           <slot name="left-sidebar" />
                        </div>
                    </aside>
                    <section class="lg:col-span-6">
                        <slot />
                    </section>
                    <aside class="hidden lg:block lg:col-span-3">
                         <div class="sticky top-24">
                            <slot name="right-sidebar" />
                         </div>
                    </aside>
                </div>
            </div>
        </main>
    </div>
</template>
