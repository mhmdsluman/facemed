<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PostCard from '@/Components/PostCard.vue';
import LeftSidebarDashboard from '@/Components/layout/LeftSidebarDashboard.vue';
import RightSidebarDashboard from '@/Components/layout/RightSidebarDashboard.vue';
import CreatePostForm from '@/Components/CreatePostForm.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    posts: Array,
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <div class="space-y-6">
            <CreatePostForm />
            <div v-if="posts && posts.length > 0" class="space-y-6">
                <PostCard v-for="post in posts" :key="post.id" :post="post" />
            </div>
            <div v-else class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <p class="text-center text-gray-500 dark:text-gray-400">Your feed is empty. Connect with professionals to see their updates!</p>
            </div>
        </div>

        <template #left-sidebar>
            <LeftSidebarDashboard />
        </template>
        <template #right-sidebar>
            <RightSidebarDashboard />
        </template>
    </AuthenticatedLayout>
</template>
