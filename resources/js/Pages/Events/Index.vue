<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import { Head, Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    events: Object, // Paginated object
});

const formatDate = (dateString) => {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
};
</script>

<template>
    <Head title="Events" />
    <AuthenticatedLayout>
        <div class="space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 flex justify-between items-center">
                    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Upcoming Events & Webinars</h2>
                    <Link href="/events/create">
                        <PrimaryButton>Create Event</PrimaryButton>
                    </Link>
                </div>
            </div>
            <div v-if="events.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <Link v-for="event in events.data" :key="event.id" :href="`/events/${event.id}`" class="block bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transform hover:-translate-y-1 transition-transform duration-200">
                    <img :src="event.image_url ? `/storage/${event.image_url}` : 'https://placehold.co/600x400/E2E8F0/AAAAAA?text=Event'" class="h-40 w-full object-cover">
                    <div class="p-4">
                        <p class="text-sm font-semibold text-primary dark:text-primary-light">{{ formatDate(event.start_time) }}</p>
                        <h3 class="font-bold text-lg text-gray-900 dark:text-gray-100 mt-1 truncate">{{ event.title }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ event.location }}</p>
                    </div>
                </Link>
            </div>
             <div v-else class="text-center py-8 text-gray-500 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                <p>There are no upcoming events.</p>
            </div>
            <Pagination class="mt-6" :links="events.links" />
        </div>
    </AuthenticatedLayout>
</template>
