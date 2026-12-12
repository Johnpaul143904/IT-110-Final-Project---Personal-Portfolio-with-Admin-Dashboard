<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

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

const filter = ref('all');
const search = ref('');
const selectedId = ref<number | null>(null);
const processing = ref(false);

const selectedMessage = computed(() =>
    props.messages.find(
        message => message.id === selectedId.value
    ) ?? null
);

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

function formatDate(date: string) {
    return new Date(date).toLocaleString('en-PH', {
        dateStyle: 'medium',
        timeStyle: 'short',
        timeZone: 'Asia/Manila',
    });
}

function viewMessage(message: ContactMessage) {
    selectedId.value = message.id;

    if (!message.is_read) {
        markAsRead(message.id);
    }
}

function closeMessage() {
    selectedId.value = null;
}

function markAsRead(id: number) {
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

function markAsUnread(id: number) {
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

function deleteMessage(id: number) {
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

    <div class="flex flex-col gap-6 p-6">

        <!-- Page Header -->
        <div>
            <h1 class="text-2xl font-bold">
                Messages
            </h1>

            <p class="text-sm text-muted-foreground">
                Manage messages received from your portfolio.
            </p>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl border p-5">
                <p class="text-sm text-muted-foreground">
                    Total Messages
                </p>

                <h2 class="mt-2 text-3xl font-bold">
                    {{ totalMessages }}
                </h2>
            </div>

            <div class="rounded-xl border p-5">
                <p class="text-sm text-muted-foreground">
                    Unread Messages
                </p>

                <h2 class="mt-2 text-3xl font-bold text-blue-500">
                    {{ unreadMessages }}
                </h2>
            </div>

            <div class="rounded-xl border p-5">
                <p class="text-sm text-muted-foreground">
                    Read Messages
                </p>

                <h2 class="mt-2 text-3xl font-bold text-green-500">
                    {{ readMessages }}
                </h2>
            </div>

        </div>

        <!-- Search and Filter -->
        <div class="flex flex-col gap-3 sm:flex-row">

            <input
                v-model="search"
                type="search"
                placeholder="Search messages..."
                class="w-full rounded-lg border bg-background px-4 py-2 sm:max-w-sm"
            />

            <select
                v-model="filter"
                class="rounded-lg border bg-background px-4 py-2"
            >
                <option value="all">All Messages</option>
                <option value="unread">Unread</option>
                <option value="read">Read</option>
            </select>

        </div>

        <!-- Message Table -->
        <div class="overflow-x-auto rounded-xl border">

            <table class="w-full text-left text-sm">

                <thead class="border-b bg-muted/50">
                    <tr>
                        <th class="p-4">Sender</th>
                        <th class="p-4">Subject</th>
                        <th class="p-4">Date Received</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <tr
                        v-for="message in filteredMessages"
                        :key="message.id"
                        class="border-b"
                        :class="{
                            'bg-blue-500/5': !message.is_read
                        }"
                    >

                        <td class="p-4">
                            <p class="font-semibold">
                                {{ message.name }}
                            </p>

                            <p class="text-xs text-muted-foreground">
                                {{ message.email }}
                            </p>
                        </td>

                        <td class="p-4">
                            {{ message.subject }}
                        </td>

                        <td class="whitespace-nowrap p-4">
                            {{ formatDate(message.created_at) }}
                        </td>

                        <td class="p-4">

                            <span
                                v-if="message.is_read"
                                class="rounded-full bg-green-500/10 px-3 py-1 text-xs font-medium text-green-600"
                            >
                                Read
                            </span>

                            <span
                                v-else
                                class="rounded-full bg-blue-500/10 px-3 py-1 text-xs font-medium text-blue-600"
                            >
                                Unread
                            </span>

                        </td>

                        <td class="p-4">

                            <div class="flex flex-wrap gap-2">

                                <button
                                    type="button"
                                    @click="viewMessage(message)"
                                    :disabled="processing"
                                    class="rounded-md bg-blue-600 px-3 py-2 text-xs text-white disabled:opacity-50"
                                >
                                    View
                                </button>

                                <button
                                    v-if="message.is_read"
                                    type="button"
                                    @click="markAsUnread(message.id)"
                                    :disabled="processing"
                                    class="rounded-md border px-3 py-2 text-xs disabled:opacity-50"
                                >
                                    Mark Unread
                                </button>

                                <button
                                    type="button"
                                    @click="deleteMessage(message.id)"
                                    :disabled="processing"
                                    class="rounded-md bg-red-600 px-3 py-2 text-xs text-white disabled:opacity-50"
                                >
                                    Delete
                                </button>

                            </div>

                        </td>

                    </tr>

                    <tr v-if="filteredMessages.length === 0">
                        <td
                            colspan="5"
                            class="p-10 text-center text-muted-foreground"
                        >
                            No messages found.
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <!-- Message Details -->
        <div
            v-if="selectedMessage"
            class="rounded-xl border p-6"
        >

            <div class="mb-5 flex items-center justify-between">

                <h2 class="text-xl font-bold">
                    Message Details
                </h2>

                <button
                    type="button"
                    @click="closeMessage"
                    class="rounded-md border px-4 py-2 text-sm"
                >
                    Close
                </button>

            </div>

            <div class="space-y-4">

                <div>
                    <p class="text-sm text-muted-foreground">
                        Sender
                    </p>

                    <p class="font-semibold">
                        {{ selectedMessage.name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-muted-foreground">
                        Email Address
                    </p>

                    <p class="break-all">
                        {{ selectedMessage.email }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-muted-foreground">
                        Subject
                    </p>

                    <p class="font-semibold">
                        {{ selectedMessage.subject }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-muted-foreground">
                        Date Received
                    </p>

                    <p>
                        {{ formatDate(selectedMessage.created_at) }}
                    </p>
                </div>

                <div>
                    <p class="mb-2 text-sm text-muted-foreground">
                        Message
                    </p>

                    <div class="whitespace-pre-wrap break-words rounded-lg bg-muted/50 p-4">
                        {{ selectedMessage.message }}
                    </div>
                </div>

            </div>

        </div>

    </div>
</template>