<script setup>
import { computed, ref, inject } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { formatDistanceToNow } from 'date-fns';

const props = defineProps({
    post: Object,
    index: Number,
});

const emit = defineEmits(['open-comments-modal', 'show-image-lightbox']);

const user = usePage().props.auth.user;

const formattedDate = computed(() => {
    return formatDistanceToNow(new Date(props.post.created_at), { addSuffix: true });
});

const specialtyColor = computed(() => props.post.user?.specialty?.color_code || '#6B7280');
const backgroundColor = computed(() => props.post.user?.specialty?.background_color || '#FFFFFF');

const openComments = () => {
    emit('open-comments-modal', props.post);
};

function openLightbox() {
    if (props.post.image_url) {
        emit('show-image-lightbox', props.index);
    }
}
</script>

<template>
    <article class="rounded-2xl shadow overflow-hidden" :style="{ backgroundColor: backgroundColor }">
        <div class="p-4 sm:p-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <Link :href="`/users/${post.user.id}`">
                        <img class="h-11 w-11 rounded-full object-cover" :src="post.user.profile_image_url" :alt="post.user.name" />
                    </Link>
                    <div>
                        <Link :href="`/users/${post.user.id}`" class="font-semibold text-gray-900 dark:text-gray-100">{{ post.user.name }}</Link>
                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ post.user.job_role?.name }}</div>
                    </div>
                </div>
                <div class="flex items-center space-x-2 text-xs text-gray-400">
                    <span>{{ formattedDate }}</span>
                     <div v-if="user && (post.user.id === user.id || user.hasRole('admin'))">
                        <Dropdown align="right" width="48">
                            <template #trigger>
                                <button class="p-1 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path></svg>
                                </button>
                            </template>
                            <template #content>
                                <DropdownLink v-if="post.user.id === user.id" :href="`/posts/${post.id}/edit`">Edit Post</DropdownLink>
                                <DropdownLink :href="`/posts/${post.id}`" method="delete" as="button" class="text-red-600">Delete Post</DropdownLink>
                            </template>
                        </Dropdown>
                    </div>
                </div>
            </div>

            <div class="mt-4 text-gray-800 dark:text-gray-200">
                <h3 v-if="post.title" class="text-xl font-bold mb-2" :style="{ color: specialtyColor }">{{ post.title }}</h3>
                <div v-if="post.content" class="text-base prose dark:prose-invert max-w-none" v-html="post.content"></div>
                <div v-if="post.image_url" class="mt-3 rounded-lg overflow-hidden border dark:border-black/10">
                    <img :src="`/storage/${post.image_url}`" @click="openLightbox" alt="Post image" class="w-full object-cover cursor-pointer" />
                </div>
            </div>

            <div class="mt-4 pt-3 border-t dark:border-gray-700/50 flex items-center justify-between text-gray-600 dark:text-gray-400">
                <div class="flex space-x-4">
                    <Link v-if="post.is_liked_by_user" :href="`/posts/${post.id}/unlike`" method="delete" as="button" preserve-scroll class="flex items-center gap-2 text-primary font-semibold">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333V17a1 1 0 001 1h6.768a2 2 0 001.945-1.549l1.825-6.116A2 2 0 0015.232 8H12V5a2 2 0 00-2-2l-1.5 1-1 .957V10.333z"></path></svg>
                        <span>{{ post.likes_count }}</span>
                    </Link>
                    <Link v-else :href="`/posts/${post.id}/like`" method="post" as="button" preserve-scroll class="flex items-center gap-2 hover:text-primary font-semibold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 20 20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.833 8.333V5.417a2.5 2.5 0 00-2.5-2.5h-1.25a2.5 2.5 0 00-2.5 2.5V8.333m-2.917.416a2.5 2.5 0 00-4.167 2.083v4.167a2.5 2.5 0 002.5 2.5h6.667a2.5 2.5 0 002.5-2.5v-4.167a2.5 2.5 0 00-2.5-2.5h-2.5z"></path></svg>
                        <span>{{ post.likes_count }}</span>
                    </Link>
                    <button @click="openComments" class="flex items-center gap-2 hover:text-primary font-semibold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 20 20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 16.667v-1.667a5 5 0 00-5-5H4.167a5 5 0 000 10h1.666a5 5 0 005-5zM15.833 5h-1.667a5 5 0 00-5 5v1.667"></path></svg>
                        <span>{{ post.comments_count }}</span>
                    </button>
                </div>
            </div>
        </div>
    </article>
</template>
