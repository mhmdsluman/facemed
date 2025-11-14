<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ChatWindow from '@/Components/ChatWindow.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

const props = defineProps({
    conversations: { type: Array, default: () => [] },
});

const currentUser = usePage().props.auth.user;
const openChats = ref([]);
const mobileActiveConversation = ref(null);
const mobileMessages = ref([]);
const mobileForm = useForm({
    content: '',
    file: null,
});

function otherParticipant(convo) {
    if (!convo || !Array.isArray(convo.participants)) return null;
    return convo.participants.find(p => p.id !== currentUser.id);
}

function openChat(convo, isMobile = false) {
    if (isMobile) {
        axios.get(`/messages/${convo.id}/json`).then(response => {
            mobileMessages.value = response.data.messages.slice().reverse();
            mobileActiveConversation.value = convo;
            listenForMessages(convo.id);
        });
    } else {
        if (!openChats.value.find(c => c.id === convo.id)) {
            openChats.value.push(convo);
        }
    }
}

function closeChat(convoId) {
    openChats.value = openChats.value.filter(c => c.id !== convoId);
}

function closeMobileChat() {
    mobileActiveConversation.value = null;
    mobileMessages.value = [];
}

const submitMobileMessage = () => {
    mobileForm.post(`/messages/${mobileActiveConversation.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            mobileForm.reset();
            axios.get(`/messages/${mobileActiveConversation.value.id}/json`).then(response => {
                mobileMessages.value = response.data.messages.slice().reverse();
            });
        }
    });
}

function listenForMessages(conversationId) {
    window.Echo.private(`conversation.${conversationId}`)
        .listen('NewMessage', (e) => {
            mobileMessages.value.push(e.message);
        });
}

onMounted(() => {
    if (mobileActiveConversation.value) {
        listenForMessages(mobileActiveConversation.value.id);
    }
});

onUnmounted(() => {
    if (mobileActiveConversation.value) {
        window.Echo.leave(`conversation.${mobileActiveConversation.value.id}`);
    }
});

</script>

<template>
    <Head title="Messages" />
    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Messages</h2>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-700 max-h-[calc(100vh-200px)] overflow-y-auto">
                    <div v-for="convo in conversations" :key="convo.id" class="flex items-center p-4 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition" @click="openChat(convo, $page.props.isMobile)">
                        <img class="h-12 w-12 rounded-full object-cover mr-4" :src="otherParticipant(convo)?.profile_image_url" :alt="otherParticipant(convo)?.name || 'User'" />
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-center">
                                <p class="font-medium text-gray-900 dark:text-gray-100 truncate">{{ otherParticipant(convo)?.name }}</p>
                                <span v-if="convo.latest_message" class="text-xs text-gray-400">{{ new Date(convo.latest_message.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}</span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 truncate">
                                <span v-if="convo.latest_message?.user_id === currentUser?.id">You: </span>{{ convo.latest_message?.content }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hidden md:flex fixed bottom-0 right-0 space-x-4 p-4 z-40">
            <ChatWindow v-for="chat in openChats" :key="chat.id" :conversation="chat" @close="closeChat(chat.id)" />
        </div>

        <div v-if="mobileActiveConversation" class="fixed inset-0 z-50 flex flex-col bg-white dark:bg-gray-800 md:hidden">
            <div class="flex items-center p-3 border-b border-gray-200 dark:border-gray-700">
                <button @click="closeMobileChat" class="mr-2 text-gray-500 hover:text-gray-700">&larr;</button>
                <img class="h-8 w-8 rounded-full mr-2" :src="otherParticipant(mobileActiveConversation)?.profile_image_url" />
                <span class="font-medium text-gray-800 dark:text-gray-200">{{ otherParticipant(mobileActiveConversation)?.name }}</span>
            </div>
            <div class="flex-1 overflow-y-auto p-3 space-y-2 bg-gray-50 dark:bg-gray-900">
                <div v-for="message in mobileMessages" :key="message.id" class="flex" :class="message.user_id === currentUser.id ? 'justify-end' : 'justify-start'">
                    <div class="px-3 py-2 max-w-xs rounded-2xl text-sm" :class="message.user_id === currentUser.id ? 'bg-primary text-white rounded-br-none' : 'bg-white dark:bg-gray-700 rounded-bl-none'">
                        <p v-if="message.content">{{ message.content }}</p>
                        <a v-if="message.file_path" :href="`/storage/${message.file_path}`" target="_blank" class="text-blue-300 hover:underline">
                            {{ message.file_type }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="p-3 border-t border-gray-200 dark:border-gray-700">
                <form @submit.prevent="submitMobileMessage">
                    <input v-model="mobileForm.content" type="text" placeholder="Type a message..." class="w-full text-sm rounded-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 focus:ring-primary focus:border-primary" />
                    <input type="file" @input="mobileForm.file = $event.target.files[0]" class="mt-2" />
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
