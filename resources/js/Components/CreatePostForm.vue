<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { useEditor, EditorContent } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import { ref } from 'vue';

const props = defineProps({
    groupId: { type: Number, default: null },
});

const user = usePage().props.auth.user;

const form = useForm({
    title: '',
    content: '',
    image: null,
    group_id: props.groupId,
    takeaway_title: '',
    takeaway_content: '',
});

const editor = useEditor({
    content: '',
    extensions: [StarterKit],
    editorProps: {
        attributes: {
            class: 'min-h-[100px] w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary focus:ring-primary shadow-sm text-sm p-3',
        },
    },
    onUpdate: ({ editor }) => {
        form.content = editor.getHTML();
    },
});

const imagePreview = ref(null);
const imageInput = ref(null);

function selectImage() { imageInput.value.click(); }

function handleFileChange(event) {
    const file = event.target.files[0];
    if (!file) return;
    form.image = file;
    const reader = new FileReader();
    reader.onload = (e) => (imagePreview.value = e.target.result);
    reader.readAsDataURL(file);
}

function removeImage() {
    form.image = null;
    imagePreview.value = null;
    if (imageInput.value) imageInput.value.value = '';
}

const submit = () => {
    form.post('/posts', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            editor.value?.commands.clearContent();
            removeImage();
        },
    });
};
</script>

<template>
    <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4">
        <form @submit.prevent="submit">
            <div class="flex items-start space-x-4">
                <img class="h-12 w-12 rounded-full object-cover" :src="user.profile_image_url" :alt="user.name">
                <div class="flex-1">
                    <TextInput v-model="form.title" placeholder="Add a title..." class="w-full font-bold text-lg mb-2" />
                    <div v-if="editor" class="border dark:border-gray-700 rounded-md">
                        <div class="flex items-center space-x-1 border-b dark:border-gray-700 p-2 bg-gray-50 dark:bg-gray-900/50 rounded-t-md">
                            <button @click="editor.chain().focus().toggleBold().run()" type="button" :class="{ 'bg-gray-200 dark:bg-gray-700': editor.isActive('bold') }" class="p-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300">
                                <span class="font-bold">B</span>
                            </button>
                            <button @click="editor.chain().focus().toggleItalic().run()" type="button" :class="{ 'bg-gray-200 dark:bg-gray-700': editor.isActive('italic') }" class="p-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300">
                                <span class="italic">I</span>
                            </button>
                            <button @click="editor.chain().focus().toggleBulletList().run()" type="button" :class="{ 'bg-gray-200 dark:bg-gray-700': editor.isActive('bulletList') }" class="p-2 rounded hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300">
                                &bull; List
                            </button>
                        </div>
                        <EditorContent :editor="editor" />
                    </div>
                    <InputError class="mt-1" :message="form.errors.content || form.errors.image" />
                </div>
            </div>
            <div v-if="imagePreview" class="mt-4 pl-16 relative">
                <img :src="imagePreview" class="rounded-lg w-full object-cover max-h-96" />
                <button @click="removeImage" type="button" class="absolute top-2 right-2 bg-gray-800/70 text-white rounded-full p-1.5 hover:bg-gray-800"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <div class="mt-4 pl-16 flex justify-between items-center">
                <div class="flex space-x-4 items-center">
                     <button @click="selectImage" type="button" class="flex items-center space-x-2 text-sm text-gray-500 hover:text-primary dark:text-gray-400 dark:hover:text-primary-light">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Photo</span>
                    </button>
                    <input id="image-upload" ref="imageInput" type="file" @change="handleFileChange" class="hidden" accept="image/*">
                </div>
                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing || (form.content.length < 10 && !form.image)">Post</PrimaryButton>
            </div>
        </form>
    </div>
</template>
