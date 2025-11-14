<script setup>
import { ref, computed } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

const page = usePage();

// safe unwrap of page.props (works whether page.props is a ref or plain object)
const rawProps = computed(() => ((page?.props && page.props.value) ? page.props.value : (page?.props ?? {})));

const user = computed(() => rawProps.value?.auth?.user ?? {});
const notificationsCount = computed(() => rawProps.value?.notifications?.pending_requests_count ?? 0);

const searchQuery = ref('');
const mobileSearchOpen = ref(false);

function submitSearch() {
  if (!searchQuery.value) return;
  router.get('/search', { q: searchQuery.value });
  mobileSearchOpen.value = false;
}
</script>

<template>
  <nav class="fixed inset-x-0 top-4 z-40 flex justify-center pointer-events-none">
    <div class="max-w-7xl w-full px-4 sm:px-6 lg:px-8 pointer-events-auto">
      <div class="bg-gradient-to-r from-sky-700 to-cyan-500 text-white rounded-2xl shadow-xl overflow-hidden">
        <div class="flex items-center gap-4 px-4 md:px-6 lg:px-8 h-14 md:h-16">
          <!-- left: logo + nav toggle (mobile) -->
          <div class="flex items-center gap-3">
            <button aria-label="Open menu" class="p-2 rounded-md md:hidden hover:bg-white/10 text-white">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            <Link href="/dashboard" class="flex items-center gap-3">
              <ApplicationLogo class="h-8 w-auto fill-white" />
              <span class="hidden md:inline font-semibold tracking-tight">Facemed</span>
            </Link>
          </div>

          <!-- center: desktop search -->
          <div class="flex-1 px-4">
            <form @submit.prevent="submitSearch" class="max-w-2xl mx-auto">
              <div class="relative">
                <input
                  v-model="searchQuery"
                  type="text"
                  placeholder="Search professionals, groups, research..."
                  class="w-full rounded-full py-2.5 pl-4 pr-10 text-sm bg-white/20 placeholder-white/75 focus:outline-none focus:ring-2 focus:ring-white/30 backdrop-blur-sm hidden md:block"
                />
                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-full p-2 hover:bg-white/20 hidden md:inline-flex">
                  <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                </button>

                <!-- mobile search toggle + input -->
                <div class="flex md:hidden items-center gap-2">
                  <button @click="mobileSearchOpen = !mobileSearchOpen" type="button" class="p-2 rounded-full hover:bg-white/10">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                  </button>
                </div>
              </div>

              <!-- mobile inline search input -->
              <div v-if="mobileSearchOpen" class="mt-2 md:hidden">
                <div class="relative">
                  <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Search..."
                    class="w-full rounded-full py-2 pl-4 pr-10 text-sm bg-white text-gray-800 focus:outline-none"
                  />
                  <button @click="submitSearch" type="button" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-full p-2 text-sky-600">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                  </button>
                </div>
              </div>
            </form>
          </div>

          <!-- right: icons + avatar -->
          <div class="flex items-center gap-2 ms-auto">
            <Link href="/messages" class="hidden sm:inline-flex relative p-2 rounded-full hover:bg-white/10">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            </Link>

            <Link href="/connections" class="relative p-2 rounded-full hover:bg-white/10">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>

              <span v-if="notificationsCount > 0" class="absolute top-0 right-0 flex h-3 w-3 -translate-y-1/2 translate-x-1/2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
              </span>
            </Link>

            <Link href="/posts/create" class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 hover:bg-white/20">
              <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
              <span class="text-sm hidden lg:inline">Create</span>
            </Link>

            <div class="relative ms-2">
              <Dropdown align="right" width="48">
                <template #trigger>
                  <button class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:ring-2 focus:ring-white/30">
                    <img class="h-8 w-8 rounded-full object-cover" :src="user.profile_image_url || user.profile_image || 'https://placehold.co/100x100/E2E8F0/AAAAAA?text=A'" :alt="user.name" />
                  </button>
                </template>

                <template #content>
                  <div class="px-4 py-3">
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ user.name }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ user.email }}</p>
                  </div>

                  <DropdownLink href="/profile">Profile</DropdownLink>
                  <DropdownLink href="/settings">Settings</DropdownLink>
                  <DropdownLink href="/logout" method="post" as="button">Log Out</DropdownLink>
                </template>
              </Dropdown>
            </div>
          </div>
        </div>
      </div>
    </div>
  </nav>
</template>

<style scoped>
/* small adjustments to match the look from the layout */
nav { -webkit-tap-highlight-color: transparent; }
.rounded-2xl { border-radius: 1rem; }
</style>
