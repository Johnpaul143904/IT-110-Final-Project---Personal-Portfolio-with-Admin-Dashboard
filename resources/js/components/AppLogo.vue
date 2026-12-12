<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
</script>

<template>
    <div
        class="flex aspect-square size-9 shrink-0 items-center
        justify-center rounded-lg bg-sidebar-primary
        text-sidebar-primary-foreground"
    >
        <AppLogoIcon class="size-8" />
    </div>

    <div class="ml-1 grid flex-1 text-left">
        <span class="truncate text-sm font-bold leading-tight">
            My Portfolio
        </span>

        <span class="truncate text-xs opacity-70">
            Admin Panel
        </span>
    </div>
</template>