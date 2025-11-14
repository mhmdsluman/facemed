<script setup>
import { computed } from 'vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
  profileUser: {
    type: Object,
    required: true,
  },
  connectionStatus: {
    type: String,
    default: 'none',
  },
  connectionsCount: {
    type: Number,
    default: 0,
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

// computed src for profile avatar (prefers profile_image_url, then profile_image, then placeholder)
const profileImage = computed(() => {
  const img = props.profileUser?.profile_image_url ?? props.profileUser?.profile_image ?? null;
  return resolveImagePath(img) || 'https://placehold.co/400x400/E2E8F0/AAAAAA?text=Avatar';
});

// computed src for cover image (prefers cover_image_url, then cover_image, then placeholder)
const coverImage = computed(() => {
  const img = props.profileUser?.cover_image_url ?? props.profileUser?.cover_image ?? null;
  return resolveImagePath(img) || 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?q=80&w=2070&auto=format&fit=crop';
});

// small derived strings
const jobTitle = computed(() => props.profileUser?.job_role?.name ?? 'Medical Professional');
const workplace = computed(() => props.profileUser?.workplace ?? '');
const specialtyName = computed(() => props.profileUser?.specialty?.name ?? '');
const specialtyColor = computed(() => props.profileUser?.specialty?.color_code ?? '#06b6d4');
</script>

<template>
  <section class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm overflow-hidden">
    <!-- Cover -->
    <div
      class="h-52 sm:h-64 bg-center bg-cover relative"
      :style="{ backgroundImage: `url(${coverImage})` }"
    >
      <!-- dark gradient for readability -->
      <div class="absolute inset-0 bg-gradient-to-b from-black/10 to-black/10"></div>
    </div>

    <!-- main body -->
    <div class="px-5 sm:px-8 pb-6 -mt-20">
      <div class="flex flex-col md:flex-row md:items-end md:gap-6">
        <!-- avatar -->
        <div class="flex-none">
          <div class="relative w-36 h-36 sm:w-44 sm:h-44 rounded-full overflow-hidden ring-4 ring-white dark:ring-gray-800 shadow-lg">
            <img :src="profileImage" :alt="props.profileUser?.name || 'Avatar'" class="w-full h-full object-cover" />
            <div v-if="props.profileUser?.verification_status === 'verified'" class="absolute bottom-0 right-0 translate-x-1/4 translate-y-1/4 bg-white rounded-full p-1 shadow-sm">
              <svg class="w-5 h-5 text-sky-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
            </div>
          </div>
        </div>

        <!-- name & meta -->
        <div class="flex-1 min-w-0 mt-4 md:mt-0">
          <div class="flex items-center gap-3">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white truncate">{{ props.profileUser?.name }}</h1>

            <span v-if="props.profileUser?.verification_status === 'verified'" class="hidden sm:inline-flex items-center text-xs text-sky-600 bg-sky-50 px-2 py-0.5 rounded-full font-medium">Verified</span>
          </div>

          <div class="mt-2 text-sm text-gray-600 dark:text-gray-300 flex items-center gap-2 flex-wrap">
            <div class="truncate">
              <span class="font-medium">{{ jobTitle }}</span>
              <span v-if="workplace"> · <span class="text-gray-700 dark:text-gray-200 font-normal">{{ workplace }}</span></span>
            </div>

            <span class="mx-1 text-gray-300">·</span>

            <div class="flex items-center gap-2">
              <div class="h-3 w-28 rounded-full" :style="{ backgroundColor: specialtyColor }"></div>
              <div class="text-xs text-gray-500 dark:text-gray-400">{{ specialtyName }}</div>
            </div>
          </div>

          <p v-if="props.profileUser?.tagline" class="mt-3 text-sm text-gray-500 dark:text-gray-400 max-w-2xl">
            {{ props.profileUser.tagline }}
          </p>
        </div>

        <!-- actions -->
        <div class="mt-4 md:mt-0 md:flex-none flex items-center gap-3">
          <div v-if="loggedInUser && loggedInUser.id === props.profileUser?.id">
            <Link href="/profile" class="inline-block">
              <PrimaryButton>Edit Profile</PrimaryButton>
            </Link>
          </div>

          <template v-else>
            <Link v-if="connectionStatus === 'none' && loggedInUser" :href="`/connections/${props.profileUser?.id}`" method="post" as="button" class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-rose-500 hover:bg-rose-600 text-white font-semibold shadow">
              Connect
            </Link>

            <div v-if="connectionStatus === 'pending_sent'" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-full text-sm font-medium">
              Request Sent
            </div>

            <Link v-if="connectionStatus === 'pending_received'" href="/connections" as="button">
              <PrimaryButton>Respond</PrimaryButton>
            </Link>

            <Link v-if="connectionStatus === 'friends'" :href="`/messages/users/${props.profileUser?.id}`" method="post" as="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white dark:bg-gray-700 text-sm font-medium border hover:bg-gray-50 dark:hover:bg-gray-600">
              Message
            </Link>
          </template>
        </div>
      </div>

      <!-- stats row -->
      <div class="mt-6 border-t border-gray-100 dark:border-gray-700 pt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-6">
          <div class="flex flex-col">
            <span class="text-lg font-bold text-gray-900 dark:text-white">{{ props.profileUser?.followers_count ?? connectionsCount }}</span>
            <span class="text-xs text-gray-500 dark:text-gray-400">Followers</span>
          </div>

          <div class="flex flex-col">
            <span class="text-lg font-bold text-gray-900 dark:text-white">{{ connectionsCount }}</span>
            <span class="text-xs text-gray-500 dark:text-gray-400">Connections</span>
          </div>

          <div class="flex flex-col">
            <span class="text-lg font-bold text-gray-900 dark:text-white">{{ props.profileUser?.posts_count ?? 0 }}</span>
            <span class="text-xs text-gray-500 dark:text-gray-400">Posts</span>
          </div>
        </div>

        <div class="flex items-center gap-3">
          <Link v-if="props.profileUser?.website" :href="props.profileUser.website" class="text-xs text-sky-600 hover:underline">{{ new URL(props.profileUser.website).hostname }}</Link>
          <div v-if="props.profileUser?.location" class="text-xs text-gray-500 dark:text-gray-400">{{ props.profileUser.location }}</div>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
/* small visual tuning to better match reference */
.section-avatar-offset { margin-top: -4.5rem; }
@media (min-width: 768px) {
  .section-avatar-offset { margin-top: -5.5rem; }
}
</style>
