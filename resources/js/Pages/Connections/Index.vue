<script setup>
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
  pendingRequests: {
    type: Array,
    default: () => [],
  },
  connections: {
    type: Array,
    default: () => [],
  },
});

// safe unwrap of usePage().props (works whether page.props is a ref or plain object)
const page = usePage();
const rawProps = computed(() => ((page?.props && page.props.value) ? page.props.value : (page?.props ?? {})));
// logged-in user (supports auth.user or user)
const loggedInUser = computed(() => rawProps.value?.auth?.user ?? rawProps.value?.user ?? null);

// helper: resolve image src (handles full URLs, leading slash paths, or storage filenames)
function resolveImagePath(path) {
  if (!path) return null;
  // full URL or protocol-relative
  if (/^(https?:)?\/\//.test(path)) return path;
  // already absolute path starting with /
  if (path.startsWith('/')) return path;
  // otherwise assume storage filename
  return `/storage/${path}`;
}

// helper: get profile src for a user-like object (supports profile_image_url, profile_image)
function profileSrc(userObj) {
  if (!userObj) return 'https://placehold.co/100x100/E2E8F0/AAAAAA?text=A';
  const img = userObj.profile_image_url ?? userObj.profile_image ?? null;
  return resolveImagePath(img) || 'https://placehold.co/100x100/E2E8F0/AAAAAA?text=A';
}
</script>

<template>
  <Head title="My Network" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">My Network</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <h3 class="text-lg font-medium">Pending Invitations ({{ pendingRequests.length }})</h3>

            <div v-if="pendingRequests.length > 0" class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
              <div v-for="request in pendingRequests" :key="request.id" class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 flex flex-col items-center text-center">
                <Link :href="`/users/${request.requester.id}`">
                  <img
                    class="h-20 w-20 rounded-full object-cover"
                    :src="profileSrc(request.requester)"
                    :alt="request.requester.name || 'User'"
                  />
                </Link>
                <Link :href="`/users/${request.requester.id}`" class="mt-2 font-bold hover:underline">{{ request.requester.name }}</Link>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ request.requester.job_role?.name || 'Medical Professional' }}</p>

                <div class="mt-4 flex space-x-2 w-full">
                  <Link :href="`/connections/${request.id}`" method="delete" as="button" class="w-1/2 text-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-md text-sm font-medium hover:bg-gray-300 dark:hover:bg-gray-600">
                    Decline
                  </Link>
                  <Link :href="`/connections/${request.id}`" method="patch" as="button" class="w-1/2 text-center inline-flex items-center justify-center px-4 py-2 bg-primary border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-light">
                    Accept
                  </Link>
                </div>
              </div>
            </div>

            <div v-else class="mt-4 text-gray-500 dark:text-gray-400">
              You have no pending connection requests.
            </div>
          </div>
        </div>

        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">
            <h3 class="text-lg font-medium">My Connections ({{ connections.length }})</h3>

            <div v-if="connections.length > 0" class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
              <div v-for="user in connections" :key="user.id" class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 flex flex-col items-center text-center">
                <Link :href="`/users/${user.id}`">
                  <img
                    class="h-20 w-20 rounded-full object-cover"
                    :src="profileSrc(user)"
                    :alt="user.name || 'User'"
                  />
                </Link>
                <Link :href="`/users/${user.id}`" class="mt-2 font-bold hover:underline">{{ user.name }}</Link>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ user.job_role?.name || 'Medical Professional' }}</p>

                <div class="mt-4 w-full">
                  <Link :href="`/messages/users/${user.id}`" method="post" as="button" class="w-full text-center px-4 py-2 border border-primary text-primary rounded-md text-sm font-medium hover:bg-primary/10">
                    Message
                  </Link>
                </div>
              </div>
            </div>

            <div v-else class="mt-4 text-gray-500 dark:text-gray-400">
              You haven't made any connections yet.
            </div>
          </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>
