<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

import {
    Mail,
    MailOpen,
    Inbox,
    Search,
    MessageSquare,
    Trash2,
    X,
    Clock,
    LoaderCircle,
    CheckCircle,
} from '@lucide/vue';

interface ContactMessage {
    id: number;
    name: string;
    email: string;
    subject: string;
    message: string;
    is_read: boolean;
    created_at: string;
    updated_at: string;
}

const props = defineProps<{
    messages: ContactMessage[];
    totalMessages: number;
    unreadMessages: number;
    readMessages: number;
}>();

// Inbox state
const filter = ref('all');
const search = ref('');
const selectedId = ref<number | null>(null);
const processing = ref(false);

// Summary cards
const statistics = computed(() => [
    {
        label: 'Total Messages',
        value: props.totalMessages,
        icon: Mail,
        description: 'All received messages',
    },
    {
        label: 'Read Messages',
        value: props.readMessages,
        icon: MailOpen,
        description: 'Previously opened messages',
    },
    {
        label: 'Unread Messages',
        value: props.unreadMessages,
        icon: MessageSquare,
        description: 'Messages awaiting your attention',
    },
]);

// Message filters
const filters = computed(() => [
    {
        label: 'All Messages',
        value: 'all',
        count: props.totalMessages,
    },
    {
        label: 'Unread',
        value: 'unread',
        count: props.unreadMessages,
    },
    {
        label: 'Read',
        value: 'read',
        count: props.readMessages,
    },
]);

// Currently selected message
const selectedMessage = computed(() =>
    props.messages.find(
        message => message.id === selectedId.value
    ) ?? null
);

// Search and filter messages
const filteredMessages = computed(() => {
    return props.messages.filter(message => {
        const matchesFilter =
            filter.value === 'all' ||
            (filter.value === 'read' && message.is_read) ||
            (filter.value === 'unread' && !message.is_read);

        const keyword = search.value.trim().toLowerCase();

        const matchesSearch = [
            message.name,
            message.email,
            message.subject,
            message.message,
        ].some(value =>
            value.toLowerCase().includes(keyword)
        );

        return matchesFilter && matchesSearch;
    });
});

// Format date using Philippine time
function formatDate(date: string) {
    return new Date(date).toLocaleString('en-PH', {
        dateStyle: 'medium',
        timeStyle: 'short',
        timeZone: 'Asia/Manila',
    });
}

// Generate sender avatar initials
function getInitials(name: string) {
    const names = name.trim().split(/\s+/);

    if (!name.trim()) return '?';

    if (names.length === 1) {
        return names[0].substring(0, 2).toUpperCase();
    }

    return (
        names[0][0] +
        names[names.length - 1][0]
    ).toUpperCase();
}

// Open message
function viewMessage(message: ContactMessage) {
    if (processing.value) return;

    selectedId.value = message.id;

    if (!message.is_read) {
        markAsRead(message.id);
    }
}

// Close message
function closeMessage() {
    selectedId.value = null;
}

// Mark message as read
function markAsRead(id: number) {
    if (processing.value) return;

    router.patch(`/admin/messages/${id}/read`, {}, {
        preserveScroll: true,

        onStart: () => {
            processing.value = true;
        },

        onFinish: () => {
            processing.value = false;
        },
    });
}

// Mark message as unread
function markAsUnread(id: number) {
    if (processing.value) return;

    router.patch(`/admin/messages/${id}/unread`, {}, {
        preserveScroll: true,

        onStart: () => {
            processing.value = true;
        },

        onFinish: () => {
            processing.value = false;
        },
    });
}

// Delete message
function deleteMessage(id: number) {
    if (processing.value) return;

    if (!confirm('Are you sure you want to delete this message?')) {
        return;
    }

    router.delete(`/admin/messages/${id}`, {
        preserveScroll: true,

        onStart: () => {
            processing.value = true;
        },

        onSuccess: () => {
            if (selectedId.value === id) {
                closeMessage();
            }
        },

        onFinish: () => {
            processing.value = false;
        },
    });
}
</script>

<template>
    <Head title="Messages" />

    <div class="flex flex-col gap-6 p-4 sm:p-6">

        <!-- PAGE HEADER -->
        <section
            class="rounded-2xl bg-gradient-to-br
            from-[#1f4d3a] to-[#2e7658]
            p-6 text-white shadow-sm"
        >
            <div class="flex items-center gap-4">

                <div
                    class="flex size-14 shrink-0 items-center
                    justify-center rounded-xl bg-white/15"
                >
                    <Mail class="size-7" />
                </div>

                <div>
                    <h1 class="text-2xl font-bold sm:text-3xl">
                        Messages
                    </h1>

                    <p class="mt-1 text-sm text-[#dceadf]">
                        Manage messages received from your portfolio.
                    </p>
                </div>

            </div>
        </section>


        <!-- SUMMARY CARDS -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div
                v-for="stat in statistics"
                :key="stat.label"
                class="rounded-xl border border-border
                bg-card p-5 text-card-foreground shadow-sm"
            >
                <div class="flex items-center justify-between gap-3">

                    <div>
                        <p class="text-sm font-medium text-muted-foreground">
                            {{ stat.label }}
                        </p>

                        <h2 class="mt-2 text-3xl font-bold text-primary">
                            {{ stat.value }}
                        </h2>
                    </div>

                    <div
                        class="flex size-12 shrink-0 items-center
                        justify-center rounded-xl
                        bg-primary/10 text-primary"
                    >
                        <component
                            :is="stat.icon"
                            class="size-6"
                        />
                    </div>

                </div>

                <p class="mt-3 text-xs text-muted-foreground">
                    {{ stat.description }}
                </p>
            </div>

        </div>


        <!-- MESSAGE INBOX -->
        <section
            class="min-w-0 overflow-hidden rounded-xl
            border border-border bg-card
            text-card-foreground shadow-sm"
        >

            <!-- Inbox Header -->
            <div class="border-b p-5">

                <div class="flex items-center gap-3">

                    <div
                        class="rounded-lg bg-primary/10
                        p-2.5 text-primary"
                    >
                        <Inbox class="size-5" />
                    </div>

                    <div>
                        <h2 class="text-lg font-bold">
                            Message Inbox
                        </h2>

                        <p class="text-sm text-muted-foreground">
                            View and organize visitor messages.
                        </p>
                    </div>

                    <LoaderCircle
                        v-if="processing"
                        class="ml-auto size-5 animate-spin text-primary"
                    />

                </div>

            </div>


            <!-- SEARCH AND FILTERS -->
            <div class="space-y-4 border-b p-4 sm:p-5">

                <!-- Search Bar -->
                <div class="relative">

                    <Search
                        class="absolute left-3 top-1/2 size-4
                        -translate-y-1/2 text-muted-foreground"
                    />

                    <input
                        v-model="search"
                        type="search"
                        aria-label="Search messages"
                        placeholder="Search by sender, email, subject, or message..."
                        class="w-full rounded-lg border border-input
                        bg-background py-3 pl-10 pr-4
                        text-sm outline-none transition
                        focus:border-primary
                        focus:ring-2 focus:ring-primary/20"
                    />

                </div>


                <!-- Filter Buttons -->
                <div class="flex flex-wrap items-center gap-2">

                    <button
                        v-for="item in filters"
                        :key="item.value"
                        type="button"
                        :aria-pressed="filter === item.value"
                        class="inline-flex items-center gap-2
                        rounded-lg px-3 py-2
                        text-xs font-semibold transition-colors"
                        :class="
                            filter === item.value
                                ? 'bg-primary text-primary-foreground'
                                : 'bg-muted text-muted-foreground hover:bg-accent hover:text-accent-foreground'
                        "
                        @click="filter = item.value"
                    >
                        {{ item.label }}

                        <span
                            class="rounded-full px-2 py-0.5 text-xs"
                            :class="
                                filter === item.value
                                    ? 'bg-white/20 dark:bg-black/10'
                                    : 'bg-background'
                            "
                        >
                            {{ item.count }}
                        </span>

                    </button>

                </div>

            </div>


            <!-- INBOX LAYOUT -->
            <div
                class="grid grid-cols-1 items-start
                xl:grid-cols-5"
            >

                <!-- MESSAGE LIST -->
                <div
                    class="min-w-0 border-b
                    xl:col-span-2 xl:border-b-0 xl:border-r"
                    :class="selectedMessage ? 'hidden xl:block' : ''"
                >

                    <!-- Message List Header -->
                    <div
                        class="flex items-center justify-between
                        border-b bg-muted/30 px-4 py-3"
                    >
                        <p class="text-xs font-semibold text-muted-foreground">
                            Messages
                        </p>

                        <p class="text-xs text-muted-foreground">
                            {{ filteredMessages.length }} results
                        </p>
                    </div>


                    <!-- Message Items -->
                    <div
                        v-if="filteredMessages.length > 0"
                        class="max-h-[650px] overflow-y-auto"
                    >

                        <button
                            v-for="message in filteredMessages"
                            :key="message.id"
                            type="button"
                            :disabled="processing"
                            class="block w-full border-b
                            p-4 text-left transition-colors
                            last:border-b-0 hover:bg-muted/50
                            disabled:cursor-wait"
                            :class="[
                                selectedId === message.id
                                    ? 'bg-primary/10'
                                    : !message.is_read
                                        ? 'bg-primary/5'
                                        : ''
                            ]"
                            @click="viewMessage(message)"
                        >

                            <div class="flex items-start gap-3">

                                <!-- Sender Avatar -->
                                <div
                                    class="flex size-11 shrink-0
                                    items-center justify-center
                                    rounded-full text-sm font-bold"
                                    :class="
                                        message.is_read
                                            ? 'bg-muted text-muted-foreground'
                                            : 'bg-primary text-primary-foreground'
                                    "
                                >
                                    {{ getInitials(message.name) }}
                                </div>


                                <!-- Message Summary -->
                                <div class="min-w-0 flex-1">

                                    <div
                                        class="flex items-center
                                        justify-between gap-2"
                                    >
                                        <p
                                            class="truncate text-sm"
                                            :class="
                                                message.is_read
                                                    ? 'font-medium'
                                                    : 'font-bold'
                                            "
                                        >
                                            {{ message.name }}
                                        </p>

                                        <!-- Unread Indicator -->
                                        <span
                                            v-if="!message.is_read"
                                            class="size-2 shrink-0
                                            rounded-full bg-primary"
                                            aria-label="Unread message"
                                        />
                                    </div>

                                    <p
                                        class="mt-0.5 truncate
                                        text-xs text-muted-foreground"
                                    >
                                        {{ message.email }}
                                    </p>

                                    <p
                                        class="mt-2 truncate text-sm"
                                        :class="
                                            message.is_read
                                                ? 'font-medium'
                                                : 'font-bold'
                                        "
                                    >
                                        {{ message.subject }}
                                    </p>

                                    <p
                                        class="mt-1 line-clamp-2
                                        break-words text-xs
                                        leading-relaxed
                                        text-muted-foreground"
                                    >
                                        {{ message.message }}
                                    </p>

                                    <div
                                        class="mt-3 flex flex-wrap
                                        items-center justify-between gap-2"
                                    >
                                        <span
                                            class="flex items-center gap-1
                                            text-xs text-muted-foreground"
                                        >
                                            <Clock class="size-3" />

                                            {{ formatDate(message.created_at) }}
                                        </span>

                                        <span
                                            class="rounded-full px-2 py-1
                                            text-[10px] font-semibold"
                                            :class="
                                                message.is_read
                                                    ? 'bg-muted text-muted-foreground'
                                                    : 'bg-primary/10 text-primary'
                                            "
                                        >
                                            {{ message.is_read ? 'Read' : 'Unread' }}
                                        </span>
                                    </div>

                                </div>

                            </div>

                        </button>

                    </div>


                    <!-- Empty Inbox -->
                    <div
                        v-else
                        class="flex flex-col items-center
                        gap-3 px-5 py-14 text-center"
                    >

                        <div
                            class="flex size-16 items-center
                            justify-center rounded-full
                            bg-primary/10 text-primary"
                        >
                            <Inbox class="size-8" />
                        </div>

                        <h3 class="font-semibold">
                            No messages found
                        </h3>

                        <p
                            class="max-w-xs text-sm
                            text-muted-foreground"
                        >
                            {{
                                search || filter !== 'all'
                                    ? 'Try another search or message filter.'
                                    : 'Messages from your portfolio visitors will appear here.'
                            }}
                        </p>

                        <button
                            v-if="search || filter !== 'all'"
                            type="button"
                            class="rounded-lg bg-primary/10
                            px-4 py-2 text-xs font-semibold
                            text-primary hover:bg-primary
                            hover:text-primary-foreground"
                            @click="search = ''; filter = 'all'"
                        >
                            Clear Filters
                        </button>

                    </div>

                </div>


                <!-- MESSAGE VIEWING PANEL -->
                <div
                    class="min-w-0 xl:col-span-3"
                    :class="!selectedMessage ? 'hidden xl:block' : ''"
                >

                    <div v-if="selectedMessage">

                        <!-- Message Details Header -->
                        <div
                            class="flex items-center
                            justify-between gap-3 border-b p-4 sm:p-5"
                        >

                            <div class="flex items-center gap-2">
                                <MailOpen class="size-5 text-primary" />

                                <h2 class="font-bold">
                                    Message Details
                                </h2>
                            </div>

                            <button
                                type="button"
                                aria-label="Close message"
                                class="rounded-lg p-2
                                text-muted-foreground
                                transition-colors hover:bg-muted"
                                @click="closeMessage"
                            >
                                <X class="size-5" />
                            </button>

                        </div>


                        <!-- Message Content -->
                        <div class="space-y-6 p-5 sm:p-6">

                            <!-- Subject and Status -->
                            <div class="space-y-3">

                                <span
                                    class="inline-flex items-center
                                    gap-1.5 rounded-full
                                    px-3 py-1 text-xs font-semibold"
                                    :class="
                                        selectedMessage.is_read
                                            ? 'bg-muted text-muted-foreground'
                                            : 'bg-primary/10 text-primary'
                                    "
                                >
                                    <CheckCircle
                                        v-if="selectedMessage.is_read"
                                        class="size-3.5"
                                    />

                                    <Mail
                                        v-else
                                        class="size-3.5"
                                    />

                                    {{
                                        selectedMessage.is_read
                                            ? 'Read'
                                            : 'Unread'
                                    }}
                                </span>

                                <h2
                                    class="break-words text-xl
                                    font-bold sm:text-2xl"
                                >
                                    {{ selectedMessage.subject }}
                                </h2>

                            </div>


                            <!-- Sender Information -->
                            <div
                                class="rounded-xl border
                                border-border bg-muted/30 p-4"
                            >

                                <div class="flex items-center gap-3">

                                    <div
                                        class="flex size-12 shrink-0
                                        items-center justify-center
                                        rounded-full bg-primary
                                        font-bold text-primary-foreground"
                                    >
                                        {{ getInitials(selectedMessage.name) }}
                                    </div>

                                    <div class="min-w-0 flex-1">

                                        <p class="break-words font-semibold">
                                            {{ selectedMessage.name }}
                                        </p>

                                        <p
                                            class="mt-1 break-all text-sm
                                            text-muted-foreground"
                                        >
                                            {{ selectedMessage.email }}
                                        </p>

                                    </div>

                                </div>

                                <div
                                    class="mt-4 flex items-center gap-2
                                    border-t pt-3 text-xs
                                    text-muted-foreground"
                                >
                                    <Clock class="size-4 shrink-0" />

                                    {{ formatDate(selectedMessage.created_at) }}
                                </div>

                            </div>


                            <!-- Full Message -->
                            <div>

                                <h3 class="mb-3 text-sm font-semibold">
                                    Message
                                </h3>

                                <div
                                    class="min-h-40 whitespace-pre-wrap
                                    break-words rounded-xl border
                                    border-border bg-background
                                    p-5 text-sm leading-relaxed"
                                >
                                    {{ selectedMessage.message }}
                                </div>

                            </div>


                            <!-- MESSAGE ACTIONS -->
                            <div
                                class="flex flex-wrap items-center
                                gap-3 border-t pt-5"
                            >

                                <!-- Mark as Unread -->
                                <button
                                    v-if="selectedMessage.is_read"
                                    type="button"
                                    :disabled="processing"
                                    class="inline-flex items-center
                                    justify-center gap-2 rounded-lg
                                    bg-primary/10 px-4 py-2.5
                                    text-sm font-semibold text-primary
                                    transition-colors hover:bg-primary
                                    hover:text-primary-foreground
                                    disabled:opacity-50"
                                    @click="markAsUnread(selectedMessage.id)"
                                >
                                    <Mail class="size-4" />

                                    Mark as Unread
                                </button>


                                <!-- Mark as Read -->
                                <button
                                    v-else
                                    type="button"
                                    :disabled="processing"
                                    class="inline-flex items-center
                                    justify-center gap-2 rounded-lg
                                    bg-primary px-4 py-2.5
                                    text-sm font-semibold
                                    text-primary-foreground
                                    hover:bg-primary/90
                                    disabled:opacity-50"
                                    @click="markAsRead(selectedMessage.id)"
                                >
                                    <MailOpen class="size-4" />

                                    Mark as Read
                                </button>


                                <!-- Delete Message -->
                                <button
                                    type="button"
                                    :disabled="processing"
                                    class="inline-flex items-center
                                    justify-center gap-2 rounded-lg
                                    bg-destructive/10 px-4 py-2.5
                                    text-sm font-semibold
                                    text-destructive transition-colors
                                    hover:bg-destructive
                                    hover:text-white
                                    disabled:opacity-50"
                                    @click="deleteMessage(selectedMessage.id)"
                                >
                                    <Trash2 class="size-4" />

                                    Delete Message
                                </button>

                            </div>

                        </div>

                    </div>


                    <!-- No Selected Message -->
                    <div
                        v-else
                        class="flex min-h-[450px] flex-col
                        items-center justify-center
                        gap-4 p-8 text-center"
                    >

                        <div
                            class="flex size-24 items-center
                            justify-center rounded-full
                            bg-primary/10 text-primary"
                        >
                            <MailOpen class="size-12" />
                        </div>

                        <h3 class="text-lg font-bold">
                            Select a Message
                        </h3>

                        <p
                            class="max-w-xs text-sm
                            leading-relaxed text-muted-foreground"
                        >
                            Choose a message from your inbox
                            to view its full content and
                            available actions.
                        </p>

                    </div>

                </div>

            </div>


            <!-- INBOX FOOTER -->
            <div
                class="flex flex-wrap items-center
                justify-between gap-2 border-t
                bg-muted/30 px-5 py-4
                text-xs text-muted-foreground"
            >

                <p>
                    Showing

                    <span class="font-semibold text-primary">
                        {{ filteredMessages.length }}
                    </span>

                    of {{ totalMessages }} messages
                </p>

                <p>
                    {{ unreadMessages }} unread messages
                </p>

            </div>

        </section>

    </div>
</template>