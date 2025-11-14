<script setup>
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
  query: String,
  users: Object, // Laravel Paginator object
});

// safe unwrap of usePage().props (works whether page.props is a ref or plain object)
const page = usePage();
const rawProps = computed(() => ((page?.props && page.props.value) ? page.props.value : (page?.props ?? {})));

// logged-in user (supports auth.user or user)
const loggedInUser = computed(() => rawProps.value?.auth?.user ?? rawProps.value?.user ?? null);

const connectForm = useForm({});

// send / cancel requests (using global route() helper expected in Ziggy setups)
const sendConnectionRequest = (userId) => {
  connectForm.post(route('connections.store', userId), {
    preserveScroll: true,
  });
};

const cancelConnectionRequest = (connectionId) => {
  connectForm.delete(route('connections.destroy', connectionId), {
    preserveScroll: true,
  });
};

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
  <Head title="Search" />

  <AuthenticatedLayout>
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
      <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Search Results for "{{ query }}"</h2>
    </div>

    <div v-if="users?.data?.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="user in users.data" :key="user.id" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg flex flex-col transform hover:-translate-y-1 transition-transform duration-200">
        <Link :href="`/users/${user.id}`" class="p-6 flex-grow flex items-center space-x-4">
          <img
            class="h-16 w-16 rounded-full object-cover"
            :src="profileSrc(user)"
            :alt="user.name || 'User'"
          />
          <div>
            <h3 class="font-bold text-lg text-gray-900 dark:text-gray-100">{{ user.name }}</h3>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ user.job_role?.title }} <span v-if="user.workplace">at {{ user.workplace }}</span></p>
          </div>
        </Link>

        <div class="p-6 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700 flex justify-end space-x-2">
          <PrimaryButton
            v-if="user.connectionStatus === 'none'"
            @click="sendConnectionRequest(user.id)"
            :disabled="connectForm.processing"
          >
            Connect
          </PrimaryButton>

          <PrimaryButton
            v-else-if="user.connectionStatus === 'pending_sent'"
            class="bg-yellow-500 hover:bg-yellow-400"
            @click="cancelConnectionRequest(user.connection_id)"
            :disabled="connectForm.processing"
          >
            Pending
          </PrimaryButton>

          <PrimaryButton
            v-else-if="user.connectionStatus === 'pending_received'"
            class="bg-blue-500 hover:bg-blue-400"
            :disabled="true"
          >
            Respond
          </PrimaryButton>

          <PrimaryButton
            v-else-if="user.connectionStatus === 'friends'"
            class="bg-green-500 hover:bg-green-400"
            :disabled="true"
          >
            Connected
          </PrimaryButton>

          <PrimaryButton v-else class="bg-gray-400" :disabled="true">
            Self
          </PrimaryButton>
        </div>
      </div>
    </div>

    <div v-else class="text-center py-8 text-gray-500 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
      <p>No users found matching your search query.</p>
    </div>

    <div v-if="users?.links?.length > 3" class="mt-6 flex justify-center">
      <nav class="flex items-center space-x-2">
        <Link
          v-for="(link, index) in users.links"
          :key="index"
          :href="link.url"
          v-html="link.label"
          class="px-3 py-2 rounded-md text-sm font-medium"
          :class="{
            'bg-primary text-white': link.active,
            'text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700': !link.active && link.url,
            'text-gray-400 dark:text-gray-600 cursor-not-allowed': !link.url
          }"
        />
      </nav>
    </div>

    <template #right-sidebar>
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
        <h3 class="font-bold text-gray-900 dark:text-gray-100">Search Filters</h3>
        <p class="mt-4 text-sm text-gray-500">Filters for specialty, location, etc., could go here.</p>
      </div>
    </template>
  </AuthenticatedLayout>
</template>
