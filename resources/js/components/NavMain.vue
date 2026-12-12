<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';

import { useCurrentUrl } from '@/composables/useCurrentUrl';
import type { NavItem } from '@/types';

defineProps<{
    items: NavItem[];
}>();

const { isCurrentUrl } = useCurrentUrl();
</script>

<template>
    <SidebarGroup class="px-3 py-2">

        <!-- Navigation Label -->
        <SidebarGroupLabel
            class="mb-3 text-[10px] font-semibold
            uppercase tracking-wider text-sidebar-foreground/60"
        >
            Portfolio Management
        </SidebarGroupLabel>

        <!-- Navigation Items -->
        <SidebarMenu class="gap-1.5">

            <SidebarMenuItem
                v-for="item in items"
                :key="item.title"
            >
                <SidebarMenuButton
                    as-child
                    :is-active="isCurrentUrl(item.href)"
                    :tooltip="item.title"
                    class="h-10 rounded-lg px-3
                    transition-colors duration-200
                    hover:bg-sidebar-accent
                    hover:text-sidebar-accent-foreground
                    data-[active=true]:bg-sidebar-accent
                    data-[active=true]:text-sidebar-accent-foreground
                    data-[active=true]:font-semibold"
                >
                    <Link :href="item.href">

                        <!-- Navigation Icon -->
                        <component
                            :is="item.icon"
                            class="size-5 shrink-0"
                        />

                        <!-- Navigation Name -->
                        <span class="flex-1">
                            {{ item.title }}
                        </span>

                        <!-- Active Page Indicator -->
                        <span
                            v-if="isCurrentUrl(item.href)"
                            class="ml-auto h-5 w-1 shrink-0
                            rounded-full bg-sidebar-primary
                            group-data-[collapsible=icon]:hidden"
                        />

                    </Link>
                </SidebarMenuButton>
            </SidebarMenuItem>

        </SidebarMenu>
    </SidebarGroup>
</template>