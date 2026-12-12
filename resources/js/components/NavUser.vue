<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { ChevronsUpDown } from '@lucide/vue';
import { computed } from 'vue';

import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';

import {
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    useSidebar,
} from '@/components/ui/sidebar';

import UserMenuContent from '@/components/UserMenuContent.vue';

const page = usePage();

const user = computed(() => page.props.auth.user);

const { isMobile, state } = useSidebar();

// Generate initials from the authenticated user's name.
const initials = computed(() => {
    const name = user.value?.name?.trim();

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
    <SidebarMenu>
        <SidebarMenuItem>

            <DropdownMenu>

                <DropdownMenuTrigger as-child>

                    <SidebarMenuButton
                        size="lg"
                        class="h-14 rounded-xl px-2
                        transition-colors duration-200
                        hover:bg-sidebar-accent
                        hover:text-sidebar-accent-foreground
                        data-[state=open]:bg-sidebar-accent
                        data-[state=open]:text-sidebar-accent-foreground"
                        data-test="sidebar-menu-button"
                    >

                        <!-- Dynamic User Avatar -->
                        <div
                            class="flex size-9 shrink-0
                            items-center justify-center
                            rounded-full bg-sidebar-primary
                            text-sm font-bold
                            text-sidebar-primary-foreground
                            group-data-[collapsible=icon]:size-8"
                        >
                            {{ initials }}
                        </div>

                        <!-- User Information -->
                        <div
                            class="grid flex-1 text-left
                            group-data-[collapsible=icon]:hidden"
                        >
                            <span
                                class="truncate text-sm font-semibold"
                            >
                                {{ user.name }}
                            </span>

                            <span class="truncate text-xs opacity-70">
                                Portfolio Owner
                            </span>
                        </div>

                        <!-- Dropdown Icon -->
                        <ChevronsUpDown
                            class="ml-auto size-4 opacity-70
                            group-data-[collapsible=icon]:hidden"
                        />

                    </SidebarMenuButton>

                </DropdownMenuTrigger>

                <!-- Account Dropdown -->
                <DropdownMenuContent
                    class="w-(--reka-dropdown-menu-trigger-width)
                    min-w-56 rounded-xl border-border
                    bg-popover p-1 text-popover-foreground shadow-lg"
                    :side="
                        isMobile
                            ? 'bottom'
                            : state === 'collapsed'
                              ? 'left'
                              : 'bottom'
                    "
                    align="end"
                    :side-offset="8"
                >
                    <UserMenuContent :user="user" />
                </DropdownMenuContent>

            </DropdownMenu>

        </SidebarMenuItem>
    </SidebarMenu>
</template>