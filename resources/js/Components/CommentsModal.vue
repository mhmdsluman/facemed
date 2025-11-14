<script setup>
import { onMounted, onUnmounted } from 'vue';
import { useForm, usePage, Link } from '@inertiajs/vue3';

const props = defineProps({
    post: Object, // The 'show' prop is no longer needed
});
const emit = defineEmits(['close']);
const user = usePage().props.auth.user;

const commentForm = useForm({
    content: '',
});

const submitComment = () => {
    commentForm.post(`/posts/${props.post.id}/comments`, {
        preserveScroll: true,
        onSuccess: () => commentForm.reset(),
    });
};

const close = () => {
    emit('close');
};

onMounted(() => document.body.classList.add('overflow-hidden'));
onUnmounted(() => document.body.classList.remove('overflow-hidden'));
</script>

<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div @click="close" class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>

        <div class="relative w-full max-w-2xl bg-white dark:bg-gray-800 rounded-lg shadow-xl flex flex-col max-h-[90vh]">
            <div class="p-4 border-b dark:border-gray-700 flex items-center justify-between">
                <h3 class="font-bold text-lg text-gray-900 dark:text-gray-100">Comments on {{ post.user.name }}'s Post</h3>
                <button @click="close" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-6 space-y-4">
                <div v-if="post.comments.length > 0">
                    <div v-for="comment in post.comments" :key="comment.id" class="flex items-start space-x-3">
                        <Link :href="`/users/${comment.user.id}`">
                            <img class="h-8 w-8 rounded-full object-cover" :src="comment.user.profile_image_url" :alt="comment.user.name">
                        </Link>
                        <div class="flex-1 bg-gray-100 dark:bg-gray-700 rounded-lg px-3 py-2">
                            <Link :href="`/users/${comment.user.id}`" class="font-bold text-xs text-gray-900 dark:text-gray-100">{{ comment.user.name }}</Link>
                            <p class="text-sm text-gray-800 dark:text-gray-200">{{ comment.content }}</p>
                        </div>
                    </div>
                </div>
                <p v-else class="text-center text-gray-500">No comments yet.</p>
            </div>

            <div class="p-4 border-t dark:border-gray-700">
                <div class="flex items-center space-x-3">
                    <img class="h-8 w-8 rounded-full object-cover" :src="user.profile_image_url" :alt="user.name">
                    <form @submit.prevent="submitComment" class="flex-1">
                        <input
                            v-model="commentForm.content"
                            type="text"
                            placeholder="Write a comment..."
                            class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 focus:border-primary focus:ring-primary rounded-full shadow-sm text-sm"
                        >
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>
