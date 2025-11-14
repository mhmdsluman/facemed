<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    event: Object,
    isAttending: Boolean,
});

const formatDateTime = (dateString) => {
    const options = { dateStyle: 'full', timeStyle: 'short' };
    return new Date(dateString).toLocaleString(undefined, options);
};
</script>
<template>
    <Head :title="event.title" />
    <AuthenticatedLayout>
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <img :src="event.image_url ? `/storage/${event.image_url}` : 'https://placehold.co/1200x400/E2E8F0/AAAAAA?text=Event'" class="h-64 w-full object-cover">
            <div class="p-6 sm:p-8">
                <div class="flex justify-between items-start">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ event.title }}</h1>
                        <p class="mt-2 text-md text-gray-600 dark:text-gray-400">Hosted by <Link :href="`/users/${event.creator.id}`" class="font-semibold text-primary hover:underline">{{ event.creator.name }}</Link></p>
                    </div>
                    <div>
                        <div v-if="isAttending" class="flex flex-col items-center">
                            <div class="px-4 py-2 bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-200 rounded-md text-sm font-semibold">
                                You are attending
                            </div>
                             <Link :href="`/events/${event.id}/rsvp`" method="delete" as="button" class="mt-2 text-xs text-gray-500 hover:underline">
                                Cancel RSVP
                            </Link>
                        </div>
                        <Link v-else :href="`/events/${event.id}/rsvp`" method="post" as="button">
                            <PrimaryButton>RSVP Now</PrimaryButton>
                        </Link>
                    </div>
                </div>
                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white">Details</h2>
                        <div class="mt-4 prose dark:prose-invert max-w-none text-gray-800 dark:text-gray-200" v-html="event.description"></div>
                    </div>
                    <div class="md:col-span-1">
                        <div class="bg-gray-100 dark:bg-gray-700/50 rounded-lg p-4 space-y-4">
                            <div>
                                <h4 class="font-semibold">Date & Time</h4>
                                <p class="text-sm">{{ formatDateTime(event.start_time) }} - {{ formatDateTime(event.end_time) }}</p>
                            </div>
                             <div>
                                <h4 class="font-semibold">Location</h4>
                                <p class="text-sm">{{ event.location }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
