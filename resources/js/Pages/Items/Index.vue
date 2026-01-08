<template>
    <div>
        <Head :title="title" />

        <div class="flex justify-between items-center xl:mb-8 mb-4">
        <h1
            v-text="title"
            class="xl:text-4xl text-3xl font-medium text-neutral-900"
        ></h1>
        <Link
            :href="create()"
            class="button"
        >
            Create Item
        </Link>
    </div>

    <div
        v-if="items.data.length === 0"
        class="bg-white rounded-2xl xl:p-10 p-6 border border-brand-200"
    >
        <p class="text-center text-neutral-600">No items found. Create your first item to get started.</p>
    </div>

    <InfiniteScroll
        v-else
        data="items"
    >
        <div class="grid gap-4 xl:gap-6">
            <div
                v-for="item in items.data"
                :key="item.id"
                class="bg-white rounded-2xl border border-brand-200 overflow-hidden hover:shadow-lg transition-shadow"
            >
                <div class="flex gap-4 xl:gap-6 p-4 xl:p-6">
                    <div
                        v-if="item.image_path"
                        class="shrink-0"
                    >
                        <img
                            :src="item.image_path"
                            :alt="item.title"
                            class="w-20 h-20 xl:w-24 xl:h-24 object-cover rounded-lg"
                        />
                    </div>
                    <div
                        v-else
                        class="shrink-0 w-20 h-20 xl:w-24 xl:h-24 bg-neutral-100 rounded-lg flex items-center justify-center"
                    >
                        <span class="text-neutral-400 text-xs">No image</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg xl:text-xl font-semibold text-neutral-900 mb-1">
                            {{ item.title }}
                        </h3>
                        <p
                            v-if="item.description"
                            v-html="item.description"
                            class="text-sm xl:text-base text-neutral-600 line-clamp-2 mb-3"
                        >
                           
                        </p>
                        <div class="flex items-center gap-4">
                            <span class="text-xs xl:text-sm text-neutral-500">
                                {{ new Date(item.created_at).toLocaleDateString() }}
                            </span>
                            <div class="flex gap-3">
                                <Link
                                    :href="edit(item.id)"
                                    class="text-link text-sm"
                                >
                                    Edit
                                </Link>
                                <button
                                    type="button"
                                    @click="deleteItem(item.id)"
                                    class="text-link text-sm text-red-600"
                                >
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <template #loading>
            <div class="mt-6 flex justify-center text-neutral-600">
                Loading more items...
            </div>
        </template>
    </InfiniteScroll>
    </div>
</template>

<script setup>
    import { Link, router, InfiniteScroll } from "@inertiajs/vue3";
    import { create, edit, destroy } from "@js/actions/App/Http/Controllers/ItemsController";

    const title = "All Items";
    defineProps(['items']);

    const deleteItem = (id) => {
        if (confirm('Are you sure you want to delete this item?')) {
            router.delete(destroy(id), {
                preserveScroll: true,
            });
        }
    };
</script>
