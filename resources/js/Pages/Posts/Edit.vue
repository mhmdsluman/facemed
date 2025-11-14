<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    post: Object,
});

const form = useForm({
    content: props.post.content,
});

const submit = () => {
    form.patch(`/posts/${props.post.id}`);
};
</script>

<template>
    <Head title="Edit Post" />

    <AuthenticatedLayout>
        <div class="max-w-2xl mx-auto bg-white dark:bg-gray-800 rounded-2xl shadow p-6">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight mb-6">
                Edit Your Post
            </h2>
            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <InputLabel for="content" value="Content" />
                    <textarea
                        v-model="form.content"
                        id="content"
                        rows="8"
                        class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary focus:ring-primary rounded-md shadow-sm text-sm"
                    ></textarea>
                    <InputError class="mt-2" :message="form.errors.content" />
                </div>
                 <div class="flex justify-end">
                    <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                        Save Changes
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
