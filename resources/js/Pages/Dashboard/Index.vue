<template>

    <Head :title="title" />

    <h1
        v-text="title"
        class="xl:text-4xl text-3xl font-medium text-neutral-900 xl:mb-8 mb-4"
    ></h1>

    <div class="bg-white rounded-2xl xl:p-10 p-6 border border-brand-200">
        <!-- <p v-if="userCan($page.props, 'create-items')">User can create items.</p>
        <p v-else>User can't create items.</p> -->

        <p class="font-bold">Hi {{ $page.props.auth.user.first_name }}!</p>
        <br>
        <p><Link href="/items" class="text-blue-400 hover:text-blue-800 hover:underline">Click here</Link> to manage items.</p>
    </div>
</template>

<script setup>
    import { ref } from "vue";
    import { Link } from "@inertiajs/vue3";

    const title = ref("Dashboard");
</script>
