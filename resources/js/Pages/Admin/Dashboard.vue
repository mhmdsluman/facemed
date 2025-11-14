<script setup>
import { ref, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
  pendingUsers: {
    type: Array,
    default: () => [],
  },
  reportedPosts: {
    type: Array,
    default: () => [],
  },
  reportedComments: {
    type: Array,
    default: () => [],
  },
});

// safe unwrap of usePage().props (works whether page.props is a ref or plain object)
import { usePage } from '@inertiajs/vue3';
const page = usePage();
const rawProps = computed(() => ((page?.props && page.props.value) ? page.props.value : (page?.props ?? {})));

// logged-in user (supports auth.user or user)
const loggedInUser = computed(() => rawProps.value?.auth?.user ?? rawProps.value?.user ?? null);

// UI state
const currentTab = ref('users'); // 'users', 'posts', or 'comments'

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
  <Head title="Admin Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Admin Dashboard</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900 dark:text-gray-100">

            <div class="border-b border-gray-200 dark:border-gray-700 mb-6">
              <nav class="-mb-px flex space-x-6" aria-label="Tabs">
                <button
                  @click="currentTab = 'users'"
                  :class="[currentTab === 'users' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:hover:text-gray-300 dark:hover:border-gray-600']"
                  class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200"
                >
                  User Verifications <span class="bg-gray-200 dark:bg-gray-700 text-xs font-semibold ml-2 px-2 py-0.5 rounded-full">{{ pendingUsers.length }}</span>
                </button>

                <button
                  @click="currentTab = 'posts'"
                  :class="[currentTab === 'posts' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:hover:text-gray-300 dark:hover:border-gray-600']"
                  class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200"
                >
                  Reported Posts <span class="bg-gray-200 dark:bg-gray-700 text-xs font-semibold ml-2 px-2 py-0.5 rounded-full">{{ reportedPosts.length }}</span>
                </button>

                <button
                  @click="currentTab = 'comments'"
                  :class="[currentTab === 'comments' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:hover:text-gray-300 dark:hover:border-gray-600']"
                  class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200"
                >
                  Reported Comments <span class="bg-gray-200 dark:bg-gray-700 text-xs font-semibold ml-2 px-2 py-0.5 rounded-full">{{ reportedComments.length }}</span>
                </button>
              </nav>
            </div>

            <!-- USERS TAB -->
            <div v-if="currentTab === 'users'" class="space-y-4">
              <div v-if="pendingUsers.length > 0">
                <div v-for="user in pendingUsers" :key="user.id" class="p-4 border dark:border-gray-700 rounded-lg flex flex-col sm:flex-row sm:items-center sm:justify-between">
                  <div class="flex items-center space-x-4">
                    <img
                      class="h-12 w-12 rounded-full object-cover"
                      :src="profileSrc(user)"
                      :alt="user.name || 'User'"
                    />
                    <div>
                      <p class="font-bold">{{ user.name }}</p>
                      <p class="text-sm text-gray-500 dark:text-gray-400">{{ user.email }}</p>
                      <a :href="`/storage/${user.verification_document_path}`" target="_blank" class="text-sm text-primary dark:text-primary-light hover:underline">View Document</a>
                    </div>
                  </div>

                  <div class="mt-4 sm:mt-0 flex-shrink-0 flex space-x-2">
                    <Link :href="`/admin/users/${user.id}/reject`" method="post" as="button" class="px-3 py-1 bg-red-600 text-white rounded-md text-xs font-semibold hover:bg-red-500">Reject</Link>
                    <Link :href="`/admin/users/${user.id}/approve`" method="post" as="button" class="px-3 py-1 bg-green-600 text-white rounded-md text-xs font-semibold hover:bg-green-500">Approve</Link>
                  </div>
                </div>
              </div>
              <p v-else class="text-gray-500">No pending user verifications.</p>
            </div>

            <!-- POSTS TAB -->
            <div v-if="currentTab === 'posts'" class="space-y-4">
              <div v-if="reportedPosts.length > 0">
                <div v-for="post in reportedPosts" :key="post.id" class="p-4 border dark:border-gray-700 rounded-lg">
                  <div class="flex items-center space-x-3 mb-2">
                    <img
                      class="h-8 w-8 rounded-full object-cover"
                      :src="profileSrc(post.user)"
                      :alt="post.user?.name || 'User'"
                    />
                    <span class="font-semibold text-sm">{{ post.user?.name }}</span>
                  </div>

                  <p class="text-sm bg-gray-100 dark:bg-gray-700 p-3 rounded-md">"{{ post.content }}"</p>

                  <div class="mt-3 flex-shrink-0 flex justify-end space-x-2">
                    <Link :href="`/admin/posts/${post.id}`" method="delete" as="button" class="px-3 py-1 bg-red-600 text-white rounded-md text-xs font-semibold hover:bg-red-500">Delete</Link>
                    <Link :href="`/admin/posts/${post.id}/approve`" method="post" as="button" class="px-3 py-1 bg-green-600 text-white rounded-md text-xs font-semibold hover:bg-green-500">Approve</Link>
                  </div>
                </div>
              </div>
              <p v-else class="text-gray-500">No reported posts.</p>
            </div>

            <!-- COMMENTS TAB -->
            <div v-if="currentTab === 'comments'" class="space-y-4">
              <div v-if="reportedComments.length > 0">
                <div v-for="comment in reportedComments" :key="comment.id" class="p-4 border dark:border-gray-700 rounded-lg">
                  <div class="flex items-center space-x-3 mb-2">
                    <img
                      class="h-8 w-8 rounded-full object-cover"
                      :src="profileSrc(comment.user)"
                      :alt="comment.user?.name || 'User'"
                    />
                    <span class="font-semibold text-sm">{{ comment.user?.name }}</span>
                  </div>

                  <p class="text-sm bg-gray-100 dark:bg-gray-700 p-3 rounded-md">"{{ comment.content }}"</p>

                  <div class="mt-3 flex items-center justify-between">
                    <Link :href="`/users/${comment.post.user_id}`" class="text-xs text-primary dark:text-primary-light hover:underline">View original post</Link>
                    <div class="flex-shrink-0 flex space-x-2">
                      <Link :href="`/admin/comments/${comment.id}`" method="delete" as="button" class="px-3 py-1 bg-red-600 text-white rounded-md text-xs font-semibold hover:bg-red-500">Delete</Link>
                      <Link :href="`/admin/comments/${comment.id}/approve`" method="post" as="button" class="px-3 py-1 bg-green-600 text-white rounded-md text-xs font-semibold hover:bg-green-500">Approve</Link>
                    </div>
                  </div>
                </div>
              </div>
              <p v-else class="text-gray-500">No reported comments.</p>
            </div>

          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
