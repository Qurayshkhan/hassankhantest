<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';

const name = usePage().props.name;
</script>

<template>
    <!-- <div
        class="flex aspect-square size-8 items-center justify-center rounded-md bg-sidebar-primary text-sidebar-primary-foreground"
    >
        <AppLogoIcon class="size-5 fill-current text-white dark:text-black" />
    </div>
    <div class="ml-1 grid flex-1 text-left text-sm">
        <span class="mb-0.5 truncate leading-tight font-semibold">{{
            name
        }}</span>
    </div> -->
    <div class="flex w-full items-center justify-center py-1">
        <img src="/assets/images/logo/logo.png" :alt="name"
            class="h-50 w-auto max-w-full object-contain transition-all group-data-[collapsible=icon]:h-8" />
    </div>
</template>
