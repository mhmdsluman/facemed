<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PostCard from '@/Components/PostCard.vue';
import CreatePostForm from '@/Components/CreatePostForm.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    posts: Array,
});
</script>

<template>
    <Head title="Home" />

    <AuthenticatedLayout>
        <CreatePostForm />

        <div v-if="posts.length > 0" class="space-y-6">
            <PostCard v-for="post in posts" :key="post.id" :post="post" />
        </div>
        <div v-else class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
            <p class="text-center text-gray-500 dark:text-gray-400">
                Welcome! Your feed will show posts from your connections and groups.
            </p>
            <p class="text-center text-gray-500 dark:text-gray-400 mt-2">
                Start by finding some connections or joining groups.
            </p>
        </div>

         <template #right-sidebar>
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-bold text-gray-900 dark:text-gray-100 mb-4">Trending Topics</h3>
                <ul class="space-y-2">
                    <li class="text-sm text-gray-600 dark:text-gray-400">#CardiologyInsights</li>
                    <li class="text-sm text-gray-600 dark:text-gray-400">#NewResearch</li>
                    <li class="text-sm text-gray-600 dark:text-gray-400">#MedicalTech</li>
                </ul>
            </div>
        </template>
    </AuthenticatedLayout>
</template>
