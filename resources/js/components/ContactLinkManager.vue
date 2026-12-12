<script setup lang="ts">
import { ref, computed } from 'vue';
import { useForm, router } from '@inertiajs/vue3';

import {
    Mail,
    Phone,
    MapPin,
    Globe,
    Link,
    Plus,
    Pencil,
    Trash2,
    Save,
    X,
    Eye,
    EyeOff,
    LoaderCircle,
    CheckCircle,
} from '@lucide/vue';

interface ContactLink {
    id: number;
    platform: string;
    label: string;
    value: string;
    icon: string | null;
    is_active: boolean;
    sort_order: number;
}

const props = defineProps<{
    contactLinks: ContactLink[];
}>();

const platforms = [
    { value: 'email', label: 'Email', icon: 'mail' },
    { value: 'facebook', label: 'Facebook', icon: 'globe' },
    { value: 'github', label: 'GitHub', icon: 'globe' },
    { value: 'linkedin', label: 'LinkedIn', icon: 'globe' },
    { value: 'instagram', label: 'Instagram', icon: 'globe' },
    { value: 'messenger', label: 'Messenger', icon: 'globe' },
    { value: 'discord', label: 'Discord', icon: 'globe' },
    { value: 'telegram', label: 'Telegram', icon: 'globe' },
    { value: 'youtube', label: 'YouTube', icon: 'globe' },
    { value: 'tiktok', label: 'TikTok', icon: 'globe' },
    { value: 'phone', label: 'Phone Number', icon: 'phone' },
    { value: 'location', label: 'Location', icon: 'map-pin' },
    { value: 'website', label: 'Website', icon: 'globe' },
    { value: 'other', label: 'Other', icon: 'link' },
];

const editingId = ref<number | null>(null);
const deletingId = ref<number | null>(null);
const successMessage = ref('');
const formSection = ref<HTMLElement | null>(null);

const form = useForm({
    platform: '',
    label: '',
    value: '',
    icon: '',
    is_active: true,
    sort_order: 0,
});

const inputClass =
    'w-full rounded-lg border border-input bg-background ' +
    'px-4 py-3 text-sm outline-none transition ' +
    'focus:border-primary focus:ring-2 focus:ring-primary/20';

const buttonClass =
    'inline-flex items-center justify-center gap-2 rounded-lg ' +
    'px-4 py-2.5 text-sm font-semibold transition-colors ' +
    'disabled:cursor-not-allowed disabled:opacity-50';

// Statistics
const visibleCount = computed(() =>
    props.contactLinks.filter(contact => contact.is_active).length
);

const hiddenCount = computed(() =>
    props.contactLinks.filter(contact => !contact.is_active).length
);

// Dynamic input type
const valueInputType = computed(() => {
    switch (form.platform) {
        case 'email':
            return 'email';

        case 'phone':
            return 'tel';

        case 'location':
            return 'text';

        case '':
            return 'text';

        default:
            return 'url';
    }
});

// Dynamic placeholder
const valuePlaceholder = computed(() => {
    switch (form.platform) {
        case 'email':
            return 'you@example.com';

        case 'phone':
            return '+63 912 345 6789';

        case 'location':
            return 'Enter your location';

        case 'facebook':
            return 'https://facebook.com/username';

        case 'github':
            return 'https://github.com/username';

        case 'linkedin':
            return 'https://linkedin.com/in/username';

        default:
            return 'https://example.com/profile';
    }
});

// Automatic platform icon
function getIcon(platform: string) {
    switch (platform) {
        case 'email':
            return Mail;

        case 'phone':
            return Phone;

        case 'location':
            return MapPin;

        case 'other':
            return Link;

        default:
            return Globe;
    }
}

// Platform display name
function getPlatformLabel(platform: string) {
    return platforms.find(item => item.value === platform)?.label
        ?? platform;
}

// Handle platform selection
function selectPlatform() {
    const selected = platforms.find(
        item => item.value === form.platform
    );

    if (!selected) return;

    form.label = selected.label;
    form.icon = selected.icon;
    form.clearErrors('platform', 'label', 'value', 'icon');
}

// Reset form
function resetForm() {
    editingId.value = null;

    form.reset();
    form.clearErrors();

    form.sort_order = props.contactLinks.length
        ? Math.max(
            ...props.contactLinks.map(contact => contact.sort_order)
        ) + 1
        : 1;

    form.sort_order = Math.min(form.sort_order, 9999);
}

resetForm();

// Create or update contact
function saveContact() {
    if (form.processing) return;

    successMessage.value = '';

    if (editingId.value !== null) {
        form.put(`/admin/contact-links/${editingId.value}`, {
            preserveScroll: true,

            onSuccess: () => {
                resetForm();

                successMessage.value =
                    'Contact link updated successfully.';
            },
        });

        return;
    }

    form.post('/admin/contact-links', {
        preserveScroll: true,

        onSuccess: () => {
            resetForm();

            successMessage.value =
                'Contact link added successfully.';
        },
    });
}

// Edit contact
function editContact(contact: ContactLink) {
    if (form.processing || deletingId.value !== null) return;

    editingId.value = contact.id;
    successMessage.value = '';

    form.platform = contact.platform;
    form.label = contact.label;
    form.value = contact.value;
    form.icon = contact.icon ?? '';
    form.is_active = contact.is_active;
    form.sort_order = contact.sort_order;

    form.clearErrors();

    formSection.value?.scrollIntoView({
        behavior: 'smooth',
        block: 'start',
    });
}

// Cancel editing
function cancelEdit() {
    resetForm();
    successMessage.value = '';
}

// Delete contact
function deleteContact(contact: ContactLink) {
    if (deletingId.value !== null || form.processing) return;

    const confirmed = window.confirm(
        `Are you sure you want to delete "${contact.label}"?`
    );

    if (!confirmed) return;

    deletingId.value = contact.id;
    successMessage.value = '';

    router.delete(`/admin/contact-links/${contact.id}`, {
        preserveScroll: true,

        onSuccess: () => {
            if (editingId.value === contact.id) {
                resetForm();
            }

            successMessage.value =
                'Contact link deleted successfully.';
        },

        onFinish: () => {
            deletingId.value = null;
        },
    });
}
</script>

<template>
    <section class="flex min-w-0 flex-col gap-6">

        <!-- SECTION HEADER -->
        <div>
            <h2 class="text-xl font-bold text-foreground">
                Contact & Social Links
            </h2>

            <p class="mt-1 text-sm text-muted-foreground">
                Manage the contact channels displayed in your
                public Contact Me section.
            </p>
        </div>

        <!-- STATISTICS -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <!-- Total Contacts -->
            <div class="rounded-xl border border-border bg-card p-5">
                <div class="flex items-center gap-3">

                    <div class="rounded-lg bg-primary/10 p-3 text-primary">
                        <Link class="size-5" />
                    </div>

                    <div>
                        <p class="text-sm text-muted-foreground">
                            Total Contacts
                        </p>

                        <p class="text-2xl font-bold">
                            {{ contactLinks.length }}
                        </p>
                    </div>

                </div>
            </div>

            <!-- Visible Contacts -->
            <div class="rounded-xl border border-border bg-card p-5">
                <div class="flex items-center gap-3">

                    <div class="rounded-lg bg-primary/10 p-3 text-primary">
                        <Eye class="size-5" />
                    </div>

                    <div>
                        <p class="text-sm text-muted-foreground">
                            Visible
                        </p>

                        <p class="text-2xl font-bold">
                            {{ visibleCount }}
                        </p>
                    </div>

                </div>
            </div>

            <!-- Hidden Contacts -->
            <div class="rounded-xl border border-border bg-card p-5">
                <div class="flex items-center gap-3">

                    <div class="rounded-lg bg-muted p-3 text-muted-foreground">
                        <EyeOff class="size-5" />
                    </div>

                    <div>
                        <p class="text-sm text-muted-foreground">
                            Hidden
                        </p>

                        <p class="text-2xl font-bold">
                            {{ hiddenCount }}
                        </p>
                    </div>

                </div>
            </div>

        </div>

        <!-- SUCCESS MESSAGE -->
        <div
            v-if="successMessage"
            role="status"
            class="flex items-center gap-3 rounded-lg
            border border-primary/20 bg-primary/10
            p-4 text-sm font-medium text-primary"
        >
            <CheckCircle class="size-5 shrink-0" />

            {{ successMessage }}
        </div>

        <!-- ADD / EDIT FORM -->
        <section
            ref="formSection"
            class="scroll-mt-6 rounded-xl border border-border
            bg-card text-card-foreground shadow-sm"
        >

            <!-- Form Header -->
            <div class="flex items-center gap-3 border-b p-5">

                <div class="rounded-lg bg-primary/10 p-3 text-primary">

                    <Pencil
                        v-if="editingId !== null"
                        class="size-5"
                    />

                    <Plus
                        v-else
                        class="size-5"
                    />

                </div>

                <div>
                    <h3 class="text-lg font-bold">
                        {{
                            editingId !== null
                                ? 'Edit Contact Link'
                                : 'Add Contact Link'
                        }}
                    </h3>

                    <p class="text-sm text-muted-foreground">
                        Enter your contact or social media details.
                    </p>
                </div>

            </div>

            <!-- Contact Form -->
            <form
                class="space-y-5 p-5 sm:p-6"
                @submit.prevent="saveContact"
            >

                <fieldset
                    :disabled="form.processing || deletingId !== null"
                    class="space-y-5"
                >

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <!-- Platform -->
                        <div>
                            <label
                                for="contact-platform"
                                class="mb-2 block text-sm font-semibold"
                            >
                                Platform
                            </label>

                            <select
                                id="contact-platform"
                                v-model="form.platform"
                                :class="inputClass"
                                required
                                @change="selectPlatform"
                            >
                                <option value="" disabled>
                                    Select a platform
                                </option>

                                <option
                                    v-if="form.platform && !platforms.some(
                                        item => item.value === form.platform
                                    )"
                                    :value="form.platform"
                                >
                                    {{ form.platform }}
                                </option>

                                <option
                                    v-for="platform in platforms"
                                    :key="platform.value"
                                    :value="platform.value"
                                >
                                    {{ platform.label }}
                                </option>

                            </select>

                            <p class="mt-1 text-sm text-destructive">
                                {{ form.errors.platform }}
                            </p>
                        </div>

                        <!-- Display Label -->
                        <div>
                            <label
                                for="contact-label"
                                class="mb-2 block text-sm font-semibold"
                            >
                                Display Label
                            </label>

                            <input
                                id="contact-label"
                                v-model="form.label"
                                type="text"
                                maxlength="255"
                                placeholder="Example: My GitHub"
                                :class="inputClass"
                                required
                            />

                            <p class="mt-1 text-sm text-destructive">
                                {{ form.errors.label }}
                            </p>
                        </div>

                    </div>

                    <!-- Contact Value -->
                    <div>
                        <label
                            for="contact-value"
                            class="mb-2 block text-sm font-semibold"
                        >
                            Contact Value
                        </label>

                        <input
                            id="contact-value"
                            v-model="form.value"
                            :type="valueInputType"
                            :placeholder="valuePlaceholder"
                            :maxlength="
                                form.platform === 'phone' ? 30 :
                                form.platform === 'email' ? 255 :
                                form.platform === 'location' ? 500 :
                                2048
                            "
                            :class="inputClass"
                            required
                        />

                        <p class="mt-2 text-xs text-muted-foreground">
                            Enter the complete URL for social media
                            platforms, or the actual email, phone
                            number, or location.
                        </p>

                        <p class="mt-1 text-sm text-destructive">
                            {{ form.errors.value }}
                        </p>

                        <p class="mt-1 text-sm text-destructive">
                            {{ form.errors.icon }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <!-- Sort Order -->
                        <div>
                            <label
                                for="contact-sort-order"
                                class="mb-2 block text-sm font-semibold"
                            >
                                Sort Order
                            </label>

                            <input
                                id="contact-sort-order"
                                v-model.number="form.sort_order"
                                type="number"
                                min="0"
                                max="9999"
                                step="1"
                                :class="inputClass"
                                required
                            />

                            <p class="mt-2 text-xs text-muted-foreground">
                                Lower numbers appear first.
                            </p>

                            <p class="mt-1 text-sm text-destructive">
                                {{ form.errors.sort_order }}
                            </p>
                        </div>

                        <!-- Visibility -->
                        <div>
                            <p class="mb-2 text-sm font-semibold">
                                Visibility
                            </p>

                            <label
                                class="flex cursor-pointer items-center
                                gap-3 rounded-lg border border-input p-3"
                            >
                                <input
                                    v-model="form.is_active"
                                    type="checkbox"
                                    class="size-4 accent-[#2e7658]"
                                />

                                <div>
                                    <p class="text-sm font-medium">
                                        Show on public portfolio
                                    </p>

                                    <p class="text-xs text-muted-foreground">
                                        Uncheck to hide this contact link.
                                    </p>
                                </div>
                            </label>

                            <p class="mt-1 text-sm text-destructive">
                                {{ form.errors.is_active }}
                            </p>
                        </div>

                    </div>

                </fieldset>

                <!-- FORM BUTTONS -->
                <div class="flex flex-wrap justify-end gap-3 border-t pt-5">

                    <button
                        v-if="editingId !== null"
                        type="button"
                        :disabled="form.processing"
                        :class="buttonClass"
                        class="border border-border hover:bg-muted"
                        @click="cancelEdit"
                    >
                        <X class="size-4" />

                        Cancel
                    </button>

                    <button
                        type="submit"
                        :disabled="form.processing || deletingId !== null"
                        :class="buttonClass"
                        class="bg-primary text-primary-foreground
                        hover:bg-primary/90"
                    >
                        <LoaderCircle
                            v-if="form.processing"
                            class="size-4 animate-spin"
                        />

                        <Save
                            v-else-if="editingId !== null"
                            class="size-4"
                        />

                        <Plus
                            v-else
                            class="size-4"
                        />

                        {{
                            form.processing
                                ? 'Saving...'
                                : editingId !== null
                                    ? 'Save Changes'
                                    : 'Add Contact Link'
                        }}
                    </button>

                </div>

            </form>

        </section>

        <!-- SAVED CONTACT LINKS -->
        <section
            class="min-w-0 overflow-hidden rounded-xl
            border border-border bg-card shadow-sm"
        >

            <div class="border-b p-5">
                <h3 class="text-lg font-bold">
                    Saved Contact Links
                </h3>

                <p class="mt-1 text-sm text-muted-foreground">
                    Edit, remove, or manage the visibility
                    of your saved contacts.
                </p>
            </div>

            <!-- Empty State -->
            <div
                v-if="contactLinks.length === 0"
                class="flex flex-col items-center gap-3 p-10 text-center"
            >
                <div class="rounded-full bg-primary/10 p-4 text-primary">
                    <Link class="size-7" />
                </div>

                <h4 class="font-semibold">
                    No contact links yet
                </h4>

                <p class="text-sm text-muted-foreground">
                    Add your first contact link using the form above.
                </p>
            </div>

            <!-- Contact Links Table -->
            <div v-else class="overflow-x-auto">

                <table class="w-full min-w-[750px] text-left text-sm">

                    <thead class="bg-muted/50 text-muted-foreground">

                        <tr>
                            <th class="px-5 py-4 font-semibold">
                                Platform
                            </th>

                            <th class="px-5 py-4 font-semibold">
                                Contact Details
                            </th>

                            <th class="px-5 py-4 font-semibold">
                                Order
                            </th>

                            <th class="px-5 py-4 font-semibold">
                                Visibility
                            </th>

                            <th class="px-5 py-4 text-right font-semibold">
                                Actions
                            </th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-border">

                        <tr
                            v-for="contact in contactLinks"
                            :key="contact.id"
                            class="transition-colors hover:bg-muted/30"
                        >

                            <!-- Platform -->
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="flex size-10 shrink-0
                                        items-center justify-center
                                        rounded-lg bg-primary/10 text-primary"
                                    >
                                        <component
                                            :is="getIcon(contact.platform)"
                                            class="size-5"
                                        />
                                    </div>

                                    <span class="font-semibold">
                                        {{ getPlatformLabel(contact.platform) }}
                                    </span>

                                </div>

                            </td>

                            <!-- Details -->
                            <td class="max-w-[320px] px-5 py-4">

                                <p class="font-semibold break-words">
                                    {{ contact.label }}
                                </p>

                                <p
                                    class="mt-1 break-all text-xs
                                    text-muted-foreground"
                                >
                                    {{ contact.value }}
                                </p>

                            </td>

                            <!-- Order -->
                            <td class="px-5 py-4">
                                {{ contact.sort_order }}
                            </td>

                            <!-- Visibility -->
                            <td class="px-5 py-4">

                                <span
                                    v-if="contact.is_active"
                                    class="inline-flex items-center gap-1.5
                                    rounded-full bg-primary/10
                                    px-3 py-1 text-xs font-medium text-primary"
                                >
                                    <Eye class="size-3.5" />

                                    Visible
                                </span>

                                <span
                                    v-else
                                    class="inline-flex items-center gap-1.5
                                    rounded-full bg-muted px-3 py-1
                                    text-xs font-medium text-muted-foreground"
                                >
                                    <EyeOff class="size-3.5" />

                                    Hidden
                                </span>

                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-4">

                                <div class="flex justify-end gap-2">

                                    <button
                                        type="button"
                                        title="Edit contact"
                                        aria-label="Edit contact"
                                        :disabled="
                                            form.processing ||
                                            deletingId !== null
                                        "
                                        class="rounded-lg bg-primary/10
                                        p-2.5 text-primary
                                        transition-colors hover:bg-primary
                                        hover:text-primary-foreground
                                        disabled:opacity-50"
                                        @click="editContact(contact)"
                                    >
                                        <Pencil class="size-4" />
                                    </button>

                                    <button
                                        type="button"
                                        title="Delete contact"
                                        aria-label="Delete contact"
                                        :disabled="
                                            form.processing ||
                                            deletingId !== null
                                        "
                                        class="rounded-lg bg-destructive/10
                                        p-2.5 text-destructive
                                        transition-colors
                                        hover:bg-destructive hover:text-white
                                        disabled:opacity-50"
                                        @click="deleteContact(contact)"
                                    >
                                        <LoaderCircle
                                            v-if="deletingId === contact.id"
                                            class="size-4 animate-spin"
                                        />

                                        <Trash2
                                            v-else
                                            class="size-4"
                                        />
                                    </button>

                                </div>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </section>
</template>