<script setup>
import { ref, computed } from 'vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

const props = defineProps({
  mustVerifyEmail: {
    type: Boolean,
  },
  status: {
    type: String,
  },
});

// safe unwrap of usePage().props (works whether page.props is a ref or plain object)
const page = usePage();
const rawProps = computed(() => ((page?.props && page.props.value) ? page.props.value : (page?.props ?? {})));

// current logged-in user (supports auth.user or user)
const user = computed(() => rawProps.value?.auth?.user ?? rawProps.value?.user ?? {});

// form (use POST for file uploads)
const form = useForm({
  _method: 'post',
  name: user.value?.name ?? '',
  email: user.value?.email ?? '',
  bio: user.value?.bio ?? '',
  workplace: user.value?.workplace ?? '',
  profile_image: null,
  cover_image: null,
});

// local previews
const profileImagePreview = ref(null);
const coverImagePreview = ref(null);

// helper: resolve image src (handles full URLs, leading slash paths, or storage filenames)
function resolveImagePath(path) {
  if (!path) return null;
  if (/^(https?:)?\/\//.test(path)) return path;
  if (path.startsWith('/')) return path;
  return `/storage/${path}`;
}

// computed src for avatar and cover (prefers preview, then multiple server fields, then placeholder)
const profileImageSrc = computed(() => {
  return profileImagePreview.value
    || resolveImagePath(user.value?.profile_image_url ?? user.value?.profile_image)
    || 'https://placehold.co/400x400/E2E8F0/AAAAAA?text=Avatar';
});

const coverImageSrc = computed(() => {
  return coverImagePreview.value
    || resolveImagePath(user.value?.cover_image_url ?? user.value?.cover_image)
    || 'https://placehold.co/1200x300/E2E8F0/AAAAAA?text=Cover+Photo';
});

function updateProfileImage(event) {
  const file = event.target.files?.[0];
  if (!file) return;
  form.profile_image = file;
  const reader = new FileReader();
  reader.onload = (e) => (profileImagePreview.value = e.target.result);
  reader.readAsDataURL(file);
}

function updateCoverImage(event) {
  const file = event.target.files?.[0];
  if (!file) return;
  form.cover_image = file;
  const reader = new FileReader();
  reader.onload = (e) => (coverImagePreview.value = e.target.result);
  reader.readAsDataURL(file);
}

const submit = () => {
  form.post('/profile', {
    preserveScroll: true,
  });
};
</script>

<template>
  <section>
    <header>
      <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Profile Information</h2>
      <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Update your account's profile information.</p>
    </header>

    <form @submit.prevent="submit" class="mt-6 space-y-6">
      <div>
        <InputLabel value="Profile & Cover Photo" />
        <div class="mt-2 relative">
          <!-- cover image (uses computed coverImageSrc) -->
          <div
            class="relative h-48 bg-gray-200 dark:bg-gray-700 rounded-lg bg-cover bg-center"
            :style="{ backgroundImage: `url(${coverImageSrc})` }"
          >
            <label for="cover_image" class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 opacity-0 hover:opacity-100 transition-opacity cursor-pointer">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </label>
            <input type="file" id="cover_image" class="hidden" @change="updateCoverImage" accept="image/*" />
          </div>

          <!-- profile avatar (positioned overlapping the cover) -->
          <div class="absolute -bottom-16 left-6 transform translate-y-1/2">
            <label for="profile_image" class="cursor-pointer group relative inline-block">
              <img
                class="h-32 w-32 rounded-full border-4 border-white dark:border-gray-800 object-cover"
                :src="profileImageSrc"
                :alt="user?.name || 'User'"
              />
              <div class="absolute inset-0 rounded-full flex items-center justify-center bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
              </div>
            </label>
            <input type="file" id="profile_image" class="hidden" @change="updateProfileImage" accept="image/*" />
          </div>
        </div>

        <InputError class="mt-20" :message="form.errors.profile_image" />
        <InputError class="mt-2" :message="form.errors.cover_image" />
      </div>

      <div class="mt-24">
        <InputLabel for="name" value="Name" />
        <TextInput id="name" type="text" class="mt-1 block w-full" v-model="form.name" required />
        <InputError class="mt-2" :message="form.errors.name" />
      </div>

      <div>
        <InputLabel for="email" value="Email" />
        <TextInput id="email" type="email" class="mt-1 block w-full" v-model="form.email" required />
        <InputError class="mt-2" :message="form.errors.email" />
      </div>

      <div>
        <InputLabel for="workplace" value="Workplace" />
        <TextInput id="workplace" type="text" class="mt-1 block w-full" v-model="form.workplace" />
        <InputError class="mt-2" :message="form.errors.workplace" />
      </div>

      <div>
        <InputLabel for="bio" value="Bio" />
        <textarea id="bio" v-model="form.bio" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm text-sm"></textarea>
        <InputError class="mt-2" :message="form.errors.bio" />
      </div>

      <div class="flex items-center gap-4">
        <PrimaryButton :disabled="form.processing">Save</PrimaryButton>
        <Transition enter-active-class="transition ease-in-out" enter-from-class="opacity-0" leave-active-class="transition ease-in-out" leave-to-class="opacity-0">
          <p v-if="form.recentlySuccessful" class="text-sm text-gray-600 dark:text-gray-400">Saved.</p>
        </Transition>
      </div>
    </form>
  </section>
</template>
