<script setup>
const props = defineProps({
    profileUser: Object,
    gamification: Object,
});
</script>

<template>
    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4">
            <h3 class="font-bold text-gray-900 dark:text-gray-100 mb-2">About Me</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                {{ profileUser.bio || 'This user has not written a bio yet.' }}
            </p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4">
            <h3 class="font-bold text-gray-900 dark:text-gray-100 mb-2">Level {{ gamification.level }}</h3>
            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                <div class="bg-primary h-2.5 rounded-full" :style="{ width: gamification.xp_progress_percent + '%' }"></div>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                {{ gamification.points_to_next_level > 0 ? `${gamification.points_to_next_level} XP to next level` : 'Max Level Reached!' }}
            </p>
        </div>

        <div v-if="profileUser.educations.length > 0" class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4">
            <h3 class="font-bold text-gray-900 dark:text-gray-100 mb-3">Education</h3>
            <ul class="space-y-3">
                <li v-for="edu in profileUser.educations" :key="edu.id">
                   <p class="font-semibold text-sm text-gray-800 dark:text-gray-200">{{ edu.school }}</p>
                   <p class="text-xs text-gray-500 dark:text-gray-400">{{ edu.degree }}</p>
                </li>
            </ul>
        </div>

        <div v-if="profileUser.skills.length > 0" class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4">
             <h3 class="font-bold text-gray-900 dark:text-gray-100 mb-3">Skills</h3>
             <div class="flex flex-wrap gap-2">
                <span v-for="skill in profileUser.skills" :key="skill.id" class="px-3 py-1 text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200 rounded-full">
                    {{ skill.name }}
                </span>
             </div>
        </div>
    </div>
</template>
