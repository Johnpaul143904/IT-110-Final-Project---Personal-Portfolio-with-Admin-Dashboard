<script setup lang="ts">
import type { HTMLAttributes } from 'vue';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();

const page = usePage();

const initials = computed(() => {
    const name = page.props.auth?.user?.name?.trim();

    if (!name) {
        return 'MP';
    }

    const names = name.split(/\s+/);

    if (names.length === 1) {
        return name.substring(0, 2).toUpperCase();
    }

    return (
        names[0][0] +
        names[names.length - 1][0]
    ).toUpperCase();
});
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 40 40"
        :class="className"
        v-bind="$attrs"
    >
        <text
            x="20"
            y="21"
            text-anchor="middle"
            dominant-baseline="middle"
            font-family="Arial, sans-serif"
            font-size="23"
            font-weight="bold"
            fill="currentColor"
        >
            {{ initials }}
        </text>
    </svg>
</template>