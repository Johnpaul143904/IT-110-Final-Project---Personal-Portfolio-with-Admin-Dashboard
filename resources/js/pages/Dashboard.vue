<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

import {
    FolderKanban,
    Code,
    Heart,
    GraduationCap,
    Mail,
    MailOpen,
    UserRound,
    Globe,
    ArrowRight,
} from '@lucide/vue';

// Statistics received from Laravel
interface Statistics {
    totalProjects: number;
    totalSkills: number;
    totalHobbies: number;
    totalExperiences: number;
    totalMessages: number;
    unreadMessages: number;
}

// Recent messages received from Laravel
interface RecentMessage {
    id: number;
    name: string;
    subject: string;
    is_read: boolean;
    created_at: string;
}

const props = defineProps<{
    statistics: Statistics;
    recentMessages: RecentMessage[];
}>();

// Authenticated user
const page = usePage();

const userName = computed(() => {
    return page.props.auth?.user?.name || 'Portfolio Owner';
});

// Dynamic statistics cards
const statisticCards = computed(() => [
    {
        title: 'Total Projects',
        value: props.statistics.totalProjects,
        description: 'Published portfolio projects',
        icon: FolderKanban,
        href: '/projects',
    },
    {
        title: 'Total Skills',
        value: props.statistics.totalSkills,
        description: 'Technical and personal skills',
        icon: Code,
        href: '/admin/skills',
    },
    {
        title: 'Total Hobbies',
        value: props.statistics.totalHobbies,
        description: 'Personal interests and hobbies',
        icon: Heart,
        href: '/admin/about',
    },
    {
        title: 'Experience Records',
        value: props.statistics.totalExperiences,
        description: 'Education and experience',
        icon: GraduationCap,
        href: '/admin/experience',
    },
    {
        title: 'Total Messages',
        value: props.statistics.totalMessages,
        description: 'All received inquiries',
        icon: Mail,
        href: '/admin/messages',
    },
    {
        title: 'Unread Messages',
        value: props.statistics.unreadMessages,
        description: 'Messages awaiting your attention',
        icon: MailOpen,
        href: '/admin/messages',
    },
]);

// Quick action links
const quickActions = [
    {
        title: 'Manage Projects',
        description: 'Add or update your projects',
        icon: FolderKanban,
        href: '/projects',
    },
    {
        title: 'Edit Profile',
        description: 'Update personal information',
        icon: UserRound,
        href: '/admin/home',
    },
    {
        title: 'Manage Skills',
        description: 'Update your technical skills',
        icon: Code,
        href: '/admin/skills',
    },
    {
        title: 'View Messages',
        description: 'Check portfolio inquiries',
        icon: Mail,
        href: '/admin/messages',
    },
];

// Philippine date and time format
function formatDate(date: string) {
    return new Date(date).toLocaleString('en-PH', {
        dateStyle: 'medium',
        timeStyle: 'short',
        timeZone: 'Asia/Manila',
    });
}
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-col gap-6 p-4 sm:p-6">

        <!-- ========================================
             WELCOME BANNER
        ========================================= -->

        <section
            class="relative isolate overflow-hidden rounded-2xl
            bg-gradient-to-br from-[#1f4d3a] to-[#2e7658]
            p-6 text-white shadow-sm sm:p-8"
        >

            <!-- Decorative Circles -->
            <div
                aria-hidden="true"
                class="pointer-events-none absolute -right-16
                -top-24 -z-10 size-72 rounded-full bg-white/5"
            />

            <div
                aria-hidden="true"
                class="pointer-events-none absolute -bottom-24
                right-24 -z-10 size-56 rounded-full bg-white/5"
            />

            <!-- Banner Content -->
            <div class="relative max-w-2xl">

                <p
                    class="mb-3 text-xs font-semibold uppercase
                    tracking-widest text-[#dceadf]"
                >
                    Portfolio Overview
                </p>

                <h1
                    class="text-2xl font-bold leading-tight
                    sm:text-3xl lg:text-4xl"
                >
                    Welcome back, {{ userName }}!
                </h1>

                <p class="mt-3 text-sm leading-relaxed text-[#dceadf]">
                    Manage your portfolio, update your personal
                    information, and monitor your received messages
                    in one place.
                </p>

                <a
                    href="/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-6 inline-flex items-center gap-2
                    rounded-lg bg-[#84c0a6] px-4 py-2.5
                    text-sm font-semibold text-[#16382a]
                    transition-colors hover:bg-[#dceadf]"
                >
                    <Globe class="size-4" />

                    View Portfolio

                    <ArrowRight class="size-4" />
                </a>

            </div>
        </section>


        <!-- ========================================
             STATISTICS SECTION
        ========================================= -->

        <section>

            <div class="mb-4">
                <h2 class="text-xl font-bold">
                    Portfolio Statistics
                </h2>

                <p class="mt-1 text-sm text-muted-foreground">
                    An overview of your portfolio content.
                </p>
            </div>

            <div
                class="grid grid-cols-1 gap-4
                sm:grid-cols-2 xl:grid-cols-3"
            >

                <Link
                    v-for="card in statisticCards"
                    :key="card.title"
                    :href="card.href"
                    class="group rounded-xl border border-border
                    bg-card p-5 text-card-foreground shadow-sm
                    transition-all duration-200
                    hover:-translate-y-1
                    hover:border-primary/40 hover:shadow-md"
                >

                    <div class="flex items-start justify-between gap-4">

                        <!-- Statistics Information -->
                        <div class="min-w-0">

                            <p class="text-sm font-medium text-muted-foreground">
                                {{ card.title }}
                            </p>

                            <h3 class="mt-2 text-3xl font-bold text-primary">
                                {{ card.value }}
                            </h3>

                        </div>

                        <!-- Statistics Icon -->
                        <div
                            class="flex size-12 shrink-0 items-center
                            justify-center rounded-xl bg-primary/10
                            text-primary transition-colors
                            group-hover:bg-primary
                            group-hover:text-primary-foreground"
                        >
                            <component
                                :is="card.icon"
                                class="size-6"
                            />
                        </div>

                    </div>

                    <!-- Card Description -->
                    <div
                        class="mt-4 flex items-center
                        justify-between gap-2"
                    >
                        <p class="text-xs text-muted-foreground">
                            {{ card.description }}
                        </p>

                        <ArrowRight
                            class="size-4 shrink-0 text-primary
                            transition-transform
                            group-hover:translate-x-1"
                        />
                    </div>

                </Link>

            </div>

        </section>


        <!-- ========================================
             MESSAGES AND QUICK ACTIONS
        ========================================= -->

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">

            <!-- Recent Messages -->
            <section
                class="min-w-0 overflow-hidden rounded-xl
                border border-border bg-card
                text-card-foreground shadow-sm xl:col-span-2"
            >

                <!-- Section Header -->
                <div
                    class="flex flex-wrap items-center
                    justify-between gap-3 border-b p-5"
                >

                    <div>
                        <h2 class="text-lg font-bold">
                            Recent Messages
                        </h2>

                        <p class="mt-1 text-sm text-muted-foreground">
                            Latest inquiries from your portfolio.
                        </p>
                    </div>

                    <Link
                        href="/admin/messages"
                        class="inline-flex items-center gap-2
                        rounded-lg bg-primary/10 px-3 py-2
                        text-sm font-semibold text-primary
                        transition-colors hover:bg-primary
                        hover:text-primary-foreground"
                    >
                        View All
                        <ArrowRight class="size-4" />
                    </Link>

                </div>

                <!-- Message List -->
                <div
                    v-for="message in recentMessages"
                    :key="message.id"
                    class="flex flex-wrap items-center gap-4
                    border-b p-5 transition-colors
                    last:border-b-0 hover:bg-muted/50"
                >

                    <!-- Message Icon -->
                    <div
                        class="flex size-11 shrink-0 items-center
                        justify-center rounded-full"
                        :class="
                            message.is_read
                                ? 'bg-muted text-muted-foreground'
                                : 'bg-primary/10 text-primary'
                        "
                    >

                        <MailOpen
                            v-if="message.is_read"
                            class="size-5"
                        />

                        <Mail
                            v-else
                            class="size-5"
                        />

                    </div>

                    <!-- Message Details -->
                    <div class="min-w-0 flex-1">

                        <p class="break-words text-sm font-semibold">
                            {{ message.name }}
                        </p>

                        <p class="break-words text-sm text-muted-foreground">
                            {{ message.subject }}
                        </p>

                        <p class="mt-1 text-xs text-muted-foreground">
                            {{ formatDate(message.created_at) }}
                        </p>

                    </div>

                    <!-- Message Status -->
                    <span
                        class="rounded-full px-3 py-1
                        text-xs font-medium"
                        :class="
                            message.is_read
                                ? 'bg-muted text-muted-foreground'
                                : 'bg-primary/10 text-primary'
                        "
                    >
                        {{ message.is_read ? 'Read' : 'Unread' }}
                    </span>

                </div>

                <!-- Empty State -->
                <div
                    v-if="recentMessages.length === 0"
                    class="flex flex-col items-center
                    justify-center gap-3 px-5 py-14 text-center"
                >

                    <div
                        class="flex size-16 items-center
                        justify-center rounded-full bg-primary/10"
                    >
                        <Mail class="size-8 text-primary" />
                    </div>

                    <h3 class="font-semibold">
                        No messages yet
                    </h3>

                    <p class="max-w-xs text-sm text-muted-foreground">
                        Messages submitted through your portfolio
                        contact form will appear here.
                    </p>

                </div>

            </section>


            <!-- Quick Actions -->
            <section
                class="rounded-xl border border-border
                bg-card p-5 text-card-foreground shadow-sm"
            >

                <div class="mb-5">

                    <h2 class="text-lg font-bold">
                        Quick Actions
                    </h2>

                    <p class="mt-1 text-sm text-muted-foreground">
                        Frequently used management tools.
                    </p>

                </div>

                <div class="flex flex-col gap-3">

                    <Link
                        v-for="action in quickActions"
                        :key="action.title"
                        :href="action.href"
                        class="group flex items-center gap-3
                        rounded-xl border border-border p-3
                        transition-all hover:border-primary/30
                        hover:bg-accent"
                    >

                        <!-- Action Icon -->
                        <div
                            class="flex size-10 shrink-0
                            items-center justify-center
                            rounded-lg bg-primary/10 text-primary"
                        >
                            <component
                                :is="action.icon"
                                class="size-5"
                            />
                        </div>

                        <!-- Action Information -->
                        <div class="min-w-0 flex-1">

                            <p class="text-sm font-semibold">
                                {{ action.title }}
                            </p>

                            <p class="mt-0.5 text-xs text-muted-foreground">
                                {{ action.description }}
                            </p>

                        </div>

                        <ArrowRight
                            class="size-4 shrink-0 text-primary
                            transition-transform
                            group-hover:translate-x-1"
                        />

                    </Link>

                </div>

            </section>

        </div>

    </div>
</template>