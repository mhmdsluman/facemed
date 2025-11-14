<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ProfileHeader from '@/Components/Profile/ProfileHeader.vue';
import PostCard from '@/Components/PostCard.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    profileUser: Object,
    posts: Array,
    connectionStatus: String,
    connections: Array,
    groups: Array,
    connectionsCount: Number,
    gamification: Object,
});
</script>

<template>
    <Head :title="profileUser.name" />

    <AuthenticatedLayout>
        <template #left-sidebar>
            <div class="space-y-6">
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">About Me</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ profileUser.bio || 'This user has not written a bio yet.' }}
                    </p>
                </div>

                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">Level {{ gamification.level }}</h3>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                        <div class="bg-primary h-2.5 rounded-full" :style="{ width: gamification.xp_progress_percent + '%' }"></div>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                        {{ gamification.points_to_next_level > 0 ? `${gamification.points_to_next_level} XP to next level` : 'Max Level Reached!' }}
                    </p>
                </div>

                <div v-if="profileUser.educations.length > 0" class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Education</h3>
                    <ul class="space-y-4">
                        <li v-for="edu in profileUser.educations" :key="edu.id">
                           <p class="font-semibold text-sm text-gray-800 dark:text-gray-200">{{ edu.school }}</p>
                           <p class="text-xs text-gray-500 dark:text-gray-400">{{ edu.degree }}</p>
                           <p class="text-xs text-gray-500 dark:text-gray-400">{{ edu.start_date }} - {{ edu.end_date || 'Present' }}</p>
                        </li>
                    </ul>
                </div>

                <div v-if="profileUser.work_experiences.length > 0" class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                   <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Work Experience</h3>
                   <ul class="space-y-4">
                       <li v-for="exp in profileUser.work_experiences" :key="exp.id">
                           <p class="font-semibold text-sm text-gray-800 dark:text-gray-200">{{ exp.title }}</p>
                           <p class="text-xs text-gray-500 dark:text-gray-400">{{ exp.company }}</p>
                           <p class="text-xs text-gray-500 dark:text-gray-400">{{ exp.start_date }} - {{ exp.end_date || 'Present' }}</p>
                       </li>
                   </ul>
               </div>

                <div v-if="profileUser.skills.length > 0" class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                     <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Skills</h3>
                     <div class="flex flex-wrap gap-2">
                        <span v-for="skill in profileUser.skills" :key="skill.id" class="px-3 py-1 text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300 rounded-full">
                            {{ skill.name }}
                        </span>
                     </div>
                </div>
            </div>
        </template>

        <div class="space-y-6">
            <ProfileHeader :profileUser="profileUser" :connectionStatus="connectionStatus" :connectionsCount="connectionsCount" />

            <div v-if="posts.length > 0" class="space-y-6">
                <PostCard v-for="post in posts" :key="post.id" :post="post" />
            </div>
            <div v-else class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <p class="text-center text-gray-500 dark:text-gray-400">This user hasn't posted anything yet.</p>
            </div>
        </div>

        <template #right-sidebar>
             <div class="space-y-6">
                <div v-if="connections.length > 0" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-bold text-gray-900 dark:text-gray-100">Connections</h3>
                    <div class="grid grid-cols-3 gap-3 mt-4">
                        <Link v-for="user in connections" :key="user.id" :href="`/users/${user.id}`">
                             <img class="h-16 w-16 rounded-lg object-cover" :src="user.profile_image_url" :alt="user.name">
                        </Link>
                    </div>
                </div>
                <div v-if="groups.length > 0" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-bold text-gray-900 dark:text-gray-100">Groups</h3>
                     <ul class="mt-4 space-y-4">
                        <li v-for="group in groups" :key="group.id">
                            <Link :href="`/groups/${group.id}`" class="font-semibold text-sm text-gray-800 dark:text-gray-200 hover:underline">
                                {{ group.name }}
                            </Link>
                        </li>
                    </ul>
                </div>
                 <div v-if="profileUser.badges.length > 0" class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Achievements</h3>
                    <div class="flex flex-wrap gap-4">
                        <div v-for="badge in profileUser.badges" :key="badge.id" class="text-center" :title="badge.description">
                            <div class="w-16 h-16 bg-gray-200 dark:bg-gray-700 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M9 2a1 1 0 00-1 1v1.618a5.973 5.973 0 00-2.33.682A.993.993 0 005 6.252v1.542a1 1 0 00.553.894c.334.17.68.318 1.03.444v.216a4.01 4.01 0 00-2.613 3.676c0 .11.01.218.028.324a1 1 0 001.99.192A2.004 2.004 0 0110 13a2.004 2.004 0 011.972 1.696 1 1 0 101.99-.192c.018-.106.028-.215.028-.324a4.01 4.01 0 00-2.613-3.676v-.216c.35-.126.696-.273 1.03-.444A1 1 0 0015 7.794V6.252a.993.993 0 00-.67-.954A5.973 5.973 0 0012 4.618V3a1 1 0 00-1-1H9zM3 16a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path></svg>
                            </div>
                            <p class="text-xs mt-2 font-semibold">{{ badge.name }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </AuthenticatedLayout>
</template>
