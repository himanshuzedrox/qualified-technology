<template>
    <div>
        <Head :title="title" />

        <h1
            v-text="title"
            class="xl:text-4xl text-3xl font-medium text-neutral-900 xl:mb-8 mb-4"
        ></h1>

        <div class="bg-white rounded-2xl xl:p-10 p-6 border border-brand-200">
        <form
            @submit.prevent="submitForm"
            enctype="multipart/form-data"
        >
            <div class="form-row">
                <div class="form-col">
                    <label
                        class="label font-bold"
                        for="title"
                    >
                        Title <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="title"
                        class="input"
                        type="text"
                        required
                        v-model="itemForm.title"
                    />
                    <div
                        v-if="itemForm.errors.title"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ itemForm.errors.title }}
                    </div>
                </div>

                <div class="form-col">
                    <label
                        class="label font-bold"
                        for="description"
                    >
                        Description
                    </label>
                        <QuillEditor
                        id="description"
                        v-model:content="itemForm.description"
                        content-type="html"
                        theme="snow"
                        :toolbar="toolbarOptions"
                        class="quill-editor"
                    />
                    <div
                        v-if="itemForm.errors.description"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ itemForm.errors.description }}
                    </div>
                </div>

                <div class="form-col mt-48 md:mt-20">
                    <label
                        class="label font-bold"
                        for="image"
                    >
                        Image
                    </label>
                    <input
                        id="image"
                        ref="imageInput"
                        class="input"
                        type="file"
                        accept="image/*"
                        @change="handleImageChange"
                    />
                    <div
                        v-if="itemForm.errors.image"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ itemForm.errors.image }}
                    </div>
                    <div
                        v-if="previewImage"
                        class="mt-4 relative inline-block"
                    >
                        <img
                            :src="previewImage"
                            alt="Preview"
                            class="w-32 h-32 object-cover rounded"
                        />
                        <button
                            type="button"
                            @click="removeImage"
                            class="absolute top-0 right-0 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 -mt-2 -mr-2"
                            title="Remove image"
                        >
                            ×
                        </button>
                    </div>
                </div>

                <div class="form-col">
                    <div class="flex gap-3">
                        <button
                            class="button"
                            type="submit"
                            :disabled="itemForm.processing"
                        >
                            {{ itemForm.processing ? 'Creating...' : 'Create Item' }}
                        </button>
                        <Link
                            :href="index()"
                            class="button button-outline"
                        >
                            Cancel
                        </Link>
                    </div>
                </div>
            </div>
        </form>
        </div>
    </div>
</template>

<script setup>
    import { ref } from "vue";
    import { Link, useForm } from "@inertiajs/vue3";
    import { QuillEditor } from '@vueup/vue-quill';
    import '@vueup/vue-quill/dist/vue-quill.snow.css';
    import { store, index } from "@js/actions/App/Http/Controllers/ItemsController";

    const title = ref("Create Item");

    const toolbarOptions = [
        ['bold', 'italic', 'underline', 'strike'],
        ['blockquote', 'code-block'],
        [{ 'header': 1 }, { 'header': 2 }],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        [{ 'script': 'sub'}, { 'script': 'super' }],
        [{ 'indent': '-1'}, { 'indent': '+1' }],
        [{ 'direction': 'rtl' }],
        [{ 'size': ['small', false, 'large', 'huge'] }],
        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'font': [] }],
        [{ 'align': [] }],
        ['clean'],
        ['link', 'image']
    ];

    const itemForm = useForm({
        title: "",
        description: "",
        image: null,
    });

    const previewImage = ref(null);
    const imageInput = ref(null);

    const handleImageChange = (event) => {
        const file = event.target.files[0];
        if (file) {
            itemForm.image = file;
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImage.value = e.target.result;
            };
            reader.readAsDataURL(file);
        } else {
            itemForm.image = null;
            previewImage.value = null;
        }
    };

    const removeImage = () => {
        itemForm.image = null;
        previewImage.value = null;
        if (imageInput.value) {
            imageInput.value.value = '';
        }
    };

    const submitForm = () => {
        itemForm.post(store(), {
            preserveScroll: true,
            preserveState: true,
        });
    };
</script>

<style scoped>
    :deep(.quill-editor .ql-container) {
        min-height: 200px;
        font-size: 1rem;
    }

    :deep(.quill-editor .ql-editor) {
        min-height: 200px;
    }

    :deep(.quill-editor .ql-toolbar) {
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
        border: 1px solid rgb(229 231 235);
        background-color: #f9fafb;
    }

    :deep(.quill-editor .ql-container) {
        border-bottom-left-radius: 0.5rem;
        border-bottom-right-radius: 0.5rem;
        border: 1px solid rgb(229 231 235);
        border-top: none;
    }

    :deep(.quill-editor .ql-editor.ql-blank::before) {
        color: rgb(156 163 175);
        font-style: normal;
    }
</style>
