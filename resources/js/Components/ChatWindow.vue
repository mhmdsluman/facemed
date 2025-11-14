<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useForm, usePage, Link } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
    conversation: Object,
});
const emit = defineEmits(['close']);
const currentUser = usePage().props.auth.user;
const messages = ref([]);
const messageContainer = ref(null);
let polling = null;

const otherParticipant = props.conversation.participants.find(p => p.id !== currentUser.id);

const form = useForm({ content: '' });

const submit = () => {
    form.post(`/messages/${props.conversation.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            fetchMessages(); // Refetch immediately after sending
        },
    });
};

const fetchMessages = () => {
    axios.get(`/messages/${props.conversation.id}/json`).then(response => {
        messages.value = response.data.messages.slice().reverse();
    });
};

onMounted(() => {
    fetchMessages();
    polling = setInterval(fetchMessages, 5000); // Poll for new messages every 5 seconds
});

onUnmounted(() => {
    clearInterval(polling);
});
</script>

<template>
    <div class="w-80 bg-white dark:bg-gray-800 shadow-lg rounded-t-lg flex flex-col h-[450px]">
        <div class="flex items-center justify-between p-2 border-b border-gray-200 dark:border-gray-700">
            <Link :href="`/users/${otherParticipant.id}`" class="flex items-center space-x-2">
                <img class="h-8 w-8 rounded-full object-cover" :src="otherParticipant.profile_image_url" />
                <span class="text-sm font-medium text-gray-800 dark:text-gray-200">{{ otherParticipant.name }}</span>
            </Link>
            <button @click="emit('close')" class="p-1 rounded-full text-gray-500 hover:bg-gray-200 dark:hover:bg-gray-700 text-2xl leading-none">&times;</button>
        </div>

        <div ref="messageContainer" class="flex-1 overflow-y-auto p-3 space-y-3 bg-gray-50 dark:bg-gray-900">
             <div v-for="message in messages" :key="message.id" class="flex" :class="message.user_id === currentUser.id ? 'justify-end' : 'justify-start'">
                <div class="px-3 py-2 max-w-xs rounded-2xl text-sm" :class="message.user_id === currentUser.id ? 'bg-primary text-white rounded-br-none' : 'bg-white dark:bg-gray-700 rounded-bl-none'">
                    {{ message.content }}
                </div>
            </div>
        </div>

        <div class="p-2 border-t border-gray-200 dark:border-gray-700">
            <form @submit.prevent="submit">
                <input v-model="form.content" type="text" placeholder="Type a message..." class="w-full text-sm rounded-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:ring-primary focus:border-primary" />
            </form>
        </div>
    </div>
</template>
