<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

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

interface Statistics {
    totalProjects: number;
    totalSkills: number;
    totalHobbies: number;
    totalExperiences: number;
    totalMessages: number;
    unreadMessages: number;
}

interface RecentMessage {
    id: number;
    name: string;
    subject: string;
    is_read: boolean;
    created_at: string;
}

defineProps<{
    statistics: Statistics;
    recentMessages: RecentMessage[];
}>();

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

    <div class="flex flex-col gap-6 p-6">

        <!-- Dashboard Header -->
        <div>
            <h1 class="text-3xl font-bold">
                Dashboard
            </h1>

            <p class="mt-1 text-sm text-muted-foreground">
                Welcome back! Here's an overview of your portfolio.
            </p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

            <!-- Total Projects -->
            <Link
                href="/projects"
                class="rounded-xl border p-5 transition hover:bg-muted/50"
            >
                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-muted-foreground">
                            Total Projects
                        </p>

                        <h2 class="mt-2 text-3xl font-bold">
                            {{ statistics.totalProjects }}
                        </h2>
                    </div>

                    <div class="rounded-xl bg-blue-500/10 p-3">
                        <FolderKanban class="size-7 text-blue-500" />
                    </div>

                </div>
            </Link>

            <!-- Total Skills -->
            <Link
                href="/admin/skills"
                class="rounded-xl border p-5 transition hover:bg-muted/50"
            >
                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-muted-foreground">
                            Total Skills
                        </p>

                        <h2 class="mt-2 text-3xl font-bold">
                            {{ statistics.totalSkills }}
                        </h2>
                    </div>

                    <div class="rounded-xl bg-green-500/10 p-3">
                        <Code class="size-7 text-green-500" />
                    </div>

                </div>
            </Link>

            <!-- Total Hobbies -->
            <Link
                href="/admin/about"
                class="rounded-xl border p-5 transition hover:bg-muted/50"
            >
                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-muted-foreground">
                            Total Hobbies
                        </p>

                        <h2 class="mt-2 text-3xl font-bold">
                            {{ statistics.totalHobbies }}
                        </h2>
                    </div>

                    <div class="rounded-xl bg-pink-500/10 p-3">
                        <Heart class="size-7 text-pink-500" />
                    </div>

                </div>
            </Link>

            <!-- Experience -->
            <Link
                href="/admin/experience"
                class="rounded-xl border p-5 transition hover:bg-muted/50"
            >
                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-muted-foreground">
                            Experience Records
                        </p>

                        <h2 class="mt-2 text-3xl font-bold">
                            {{ statistics.totalExperiences }}
                        </h2>
                    </div>

                    <div class="rounded-xl bg-purple-500/10 p-3">
                        <GraduationCap class="size-7 text-purple-500" />
                    </div>

                </div>
            </Link>

            <!-- Total Messages -->
            <Link
                href="/admin/messages"
                class="rounded-xl border p-5 transition hover:bg-muted/50"
            >
                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-muted-foreground">
                            Total Messages
                        </p>

                        <h2 class="mt-2 text-3xl font-bold">
                            {{ statistics.totalMessages }}
                        </h2>
                    </div>

                    <div class="rounded-xl bg-orange-500/10 p-3">
                        <Mail class="size-7 text-orange-500" />
                    </div>

                </div>
            </Link>

            <!-- Unread Messages -->
            <Link
                href="/admin/messages"
                class="rounded-xl border p-5 transition hover:bg-muted/50"
            >
                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm text-muted-foreground">
                            Unread Messages
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-blue-500">
                            {{ statistics.unreadMessages }}
                        </h2>
                    </div>

                    <div class="rounded-xl bg-blue-500/10 p-3">
                        <MailOpen class="size-7 text-blue-500" />
                    </div>

                </div>
            </Link>

        </div>

        <!-- Recent Messages -->
        <div class="rounded-xl border">

            <div class="flex items-center justify-between border-b p-5">

                <div>
                    <h2 class="text-lg font-semibold">
                        Recent Messages
                    </h2>

                    <p class="text-sm text-muted-foreground">
                        Your latest received messages.
                    </p>
                </div>

                <Link
                    href="/admin/messages"
                    class="flex items-center gap-2 text-sm text-blue-500 hover:underline"
                >
                    View All
                    <ArrowRight class="size-4" />
                </Link>

            </div>

            <div
                v-for="message in recentMessages"
                :key="message.id"
                class="flex flex-wrap items-center gap-4 border-b p-5 last:border-b-0"
            >

                <!-- Message Icon -->
                <div class="rounded-full bg-muted p-3">

                    <MailOpen
                        v-if="message.is_read"
                        class="size-5 text-muted-foreground"
                    />

                    <Mail
                        v-else
                        class="size-5 text-blue-500"
                    />

                </div>

                <!-- Message Information -->
                <div class="min-w-0 flex-1">

                    <p class="break-words font-semibold">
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
                    v-if="message.is_read"
                    class="rounded-full bg-green-500/10 px-3 py-1 text-xs text-green-600"
                >
                    Read
                </span>

                <span
                    v-else
                    class="rounded-full bg-blue-500/10 px-3 py-1 text-xs text-blue-500"
                >
                    Unread
                </span>

            </div>

            <!-- Empty State -->
            <div
                v-if="recentMessages.length === 0"
                class="flex flex-col items-center gap-3 p-10"
            >
                <Mail class="size-10 text-muted-foreground" />

                <p class="text-sm text-muted-foreground">
                    No messages received yet.
                </p>
            </div>

        </div>

        <!-- Quick Actions -->
        <div class="rounded-xl border p-5">

            <h2 class="mb-4 text-lg font-semibold">
                Quick Actions
            </h2>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">

                <Link
                    href="/projects"
                    class="flex items-center gap-3 rounded-lg border p-4 transition hover:bg-muted"
                >
                    <FolderKanban class="size-5 text-blue-500" />

                    <span class="text-sm font-medium">
                        Manage Projects
                    </span>
                </Link>

                <Link
                    href="/admin/home"
                    class="flex items-center gap-3 rounded-lg border p-4 transition hover:bg-muted"
                >
                    <UserRound class="size-5 text-green-500" />

                    <span class="text-sm font-medium">
                        Edit Profile
                    </span>
                </Link>

                <Link
                    href="/admin/messages"
                    class="flex items-center gap-3 rounded-lg border p-4 transition hover:bg-muted"
                >
                    <Mail class="size-5 text-orange-500" />

                    <span class="text-sm font-medium">
                        View Messages
                    </span>
                </Link>

                <a
                    href="/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center gap-3 rounded-lg border p-4 transition hover:bg-muted"
                >
                    <Globe class="size-5 text-purple-500" />

                    <span class="text-sm font-medium">
                        View Portfolio
                    </span>
                </a>

            </div>

        </div>

    </div>

</template>