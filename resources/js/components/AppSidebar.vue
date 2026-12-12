<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

import {
    LayoutGrid,
    House,
    UserRound,
    Code,
    FolderKanban,
    GraduationCap,
    Mail,
    Globe,
    MessageSquare,
} from '@lucide/vue';

import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';

import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';

import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
        icon: LayoutGrid,
    },
    {
        title: 'Home',
        href: '/admin/home',
        icon: House,
    },
    {
        title: 'About Me',
        href: '/admin/about',
        icon: UserRound,
    },
    {
        title: 'Skills',
        href: '/admin/skills',
        icon: Code,
    },
    {
        title: 'Projects',
        href: '/projects',
        icon: FolderKanban,
    },
    {
        title: 'Experience',
        href: '/admin/experience',
        icon: GraduationCap,
    },
    {
        title: 'Contact',
        href: '/admin/contact',
        icon: Mail,
    },
    {
        title: 'Messages',
        href: '/admin/messages',
        icon: MessageSquare,
    },
    {
        title: 'View Portfolio',
        href: '/',
        icon: Globe,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">

        <!-- Portfolio Branding -->
        <SidebarHeader class="border-b border-sidebar-border pb-4 pt-4">
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <!-- Main Navigation -->
        <SidebarContent class="pt-3">
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <!-- User Account -->
        <SidebarFooter class="border-t border-sidebar-border pt-3">
            <NavUser />
        </SidebarFooter>

    </Sidebar>

    <slot />
</template>