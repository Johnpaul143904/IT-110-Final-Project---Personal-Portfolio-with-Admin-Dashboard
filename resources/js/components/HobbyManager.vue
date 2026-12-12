<script setup lang="ts">
import { ref, onBeforeUnmount } from 'vue';
import { useForm, router } from '@inertiajs/vue3';

import {
    Heart,
    Plus,
    Pencil,
    Trash2,
    Upload,
    Image,
    Save,
    X,
    LoaderCircle,
} from '@lucide/vue';

interface Hobby {
    id: number;
    name: string;
    icon: string;
}

defineProps<{
    hobbies: Hobby[];
}>();

// Form state
const showForm = ref(false);
const editingId = ref<number | null>(null);
const preview = ref('');

const fileInput = ref<HTMLInputElement | null>(null);

let objectUrl: string | null = null;

// Hobby form
const form = useForm({
    name: '',
    icon: null as File | null,
    _method: 'POST',
});

// Clear image preview
function clearPreview() {
    if (objectUrl) {
        URL.revokeObjectURL(objectUrl);
        objectUrl = null;
    }

    preview.value = '';
}

// Reset form
function resetForm() {
    form.reset();
    form.clearErrors();

    editingId.value = null;

    clearPreview();

    if (fileInput.value) {
        fileInput.value.value = '';
    }
}

// Open add form
function openAddForm() {
    resetForm();
    showForm.value = true;
}

// Open edit form
function openEditForm(hobby: Hobby) {
    resetForm();

    editingId.value = hobby.id;
    form.name = hobby.name;
    form._method = 'PUT';

    preview.value = hobby.icon;

    showForm.value = true;
}

// Select hobby icon
function handleIconChange(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];

    if (!file) return;

    clearPreview();

    form.icon = file;

    objectUrl = URL.createObjectURL(file);
    preview.value = objectUrl;
}

// Close form
function closeForm() {
    showForm.value = false;
    resetForm();
}

// Add or update hobby
function submitForm() {
    if (form.processing) return;

    if (editingId.value !== null) {
        form._method = 'PUT';

        form.post(`/admin/hobbies/${editingId.value}`, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => closeForm(),
        });

    } else {
        form._method = 'POST';

        form.post('/admin/hobbies', {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => closeForm(),
        });
    }
}

// Delete hobby
function deleteHobby(hobby: Hobby) {
    if (!confirm(`Delete "${hobby.name}"?`)) return;

    router.delete(`/admin/hobbies/${hobby.id}`, {
        preserveScroll: true,

        onSuccess: () => {
            if (editingId.value === hobby.id) {
                closeForm();
            }
        },
    });
}

// Release temporary image URL
onBeforeUnmount(clearPreview);
</script>

<template>

    <section
        class="min-w-0 overflow-hidden rounded-xl
        border border-border bg-card
        text-card-foreground shadow-sm"
    >

        <!-- ========================================
             CARD HEADER
        ========================================= -->

        <div
            class="flex flex-wrap items-center
            justify-between gap-4 border-b p-5"
        >

            <div class="flex items-center gap-3">

                <div
                    class="rounded-lg bg-primary/10
                    p-2.5 text-primary"
                >
                    <Heart class="size-5" />
                </div>

                <div>

                    <h2 class="text-lg font-bold">
                        Hobbies and Interests
                    </h2>

                    <p class="text-sm text-muted-foreground">
                        Manage your personal interests and activities.
                    </p>

                </div>

            </div>

            <button
                type="button"
                :disabled="form.processing"
                class="inline-flex items-center gap-2
                rounded-lg bg-primary px-4 py-2.5
                text-sm font-semibold text-primary-foreground
                transition-colors hover:bg-primary/90
                disabled:opacity-50"
                @click="openAddForm"
            >
                <Plus class="size-4" />

                Add Hobby
            </button>

        </div>


        <!-- ========================================
             ADD AND EDIT FORM
        ========================================= -->

        <div
            v-if="showForm"
            class="border-b bg-muted/30 p-5 sm:p-6"
        >

            <form
                :key="editingId ?? 'new'"
                class="rounded-xl border border-border
                bg-card p-5 shadow-sm"
                @submit.prevent="submitForm"
            >

                <!-- Form Header -->
                <div
                    class="mb-5 flex items-center
                    justify-between gap-3"
                >

                    <div class="flex items-center gap-3">

                        <div
                            class="rounded-lg bg-primary/10
                            p-2.5 text-primary"
                        >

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

                            <h3 class="font-bold">
                                {{
                                    editingId !== null
                                        ? 'Edit Hobby'
                                        : 'Add New Hobby'
                                }}
                            </h3>

                            <p class="text-xs text-muted-foreground">
                                Enter the hobby details below.
                            </p>

                        </div>

                    </div>

                    <button
                        type="button"
                        aria-label="Close hobby form"
                        :disabled="form.processing"
                        class="rounded-lg p-2
                        text-muted-foreground
                        transition-colors hover:bg-muted
                        disabled:opacity-50"
                        @click="closeForm"
                    >
                        <X class="size-5" />
                    </button>

                </div>


                <!-- Form Content -->
                <div
                    class="grid grid-cols-1 gap-6
                    lg:grid-cols-3"
                >

                    <!-- Icon Preview and Upload -->
                    <div
                        class="flex flex-col items-center
                        gap-3 rounded-xl border
                        border-dashed border-input
                        bg-muted/30 p-5 text-center"
                    >

                        <img
                            v-if="preview"
                            :src="preview"
                            alt="Hobby icon preview"
                            class="size-24 rounded-xl
                            border border-border
                            bg-white object-contain p-3"
                        />

                        <div
                            v-else
                            class="flex size-24 items-center
                            justify-center rounded-xl
                            bg-primary/10 text-primary"
                        >
                            <Image class="size-10" />
                        </div>

                        <p class="text-sm font-semibold">
                            Hobby Icon
                        </p>

                        <input
                            ref="fileInput"
                            type="file"
                            accept="image/png,image/jpeg,image/webp"
                            class="hidden"
                            :disabled="form.processing"
                            @change="handleIconChange"
                        />

                        <button
                            type="button"
                            :disabled="form.processing"
                            class="inline-flex w-full
                            items-center justify-center
                            gap-2 rounded-lg bg-primary/10
                            px-3 py-2 text-sm font-semibold
                            text-primary transition-colors
                            hover:bg-primary
                            hover:text-primary-foreground
                            disabled:opacity-50"
                            @click="fileInput?.click()"
                        >
                            <Upload class="size-4" />

                            Choose Icon
                        </button>

                        <p
                            v-if="form.icon"
                            class="max-w-full break-all
                            text-xs text-primary"
                        >
                            {{ form.icon.name }}
                        </p>

                        <p class="text-xs text-muted-foreground">
                            JPG, PNG or WEBP. Maximum 2 MB.
                        </p>

                        <p
                            v-if="editingId !== null"
                            class="text-xs text-muted-foreground"
                        >
                            Leave unchanged to keep the current icon.
                        </p>

                        <p
                            v-if="form.errors.icon"
                            class="text-sm text-destructive"
                        >
                            {{ form.errors.icon }}
                        </p>

                    </div>


                    <!-- Hobby Information -->
                    <div class="space-y-5 lg:col-span-2">

                        <div>

                            <label
                                for="hobby_name"
                                class="mb-2 block
                                text-sm font-semibold"
                            >
                                Hobby Name
                            </label>

                            <input
                                id="hobby_name"
                                v-model="form.name"
                                type="text"
                                maxlength="100"
                                placeholder="Enter hobby name"
                                :disabled="form.processing"
                                class="w-full rounded-lg
                                border border-input bg-background
                                px-4 py-3 text-sm outline-none
                                transition focus:border-primary
                                focus:ring-2 focus:ring-primary/20"
                            />

                            <div
                                class="mt-1 flex
                                justify-between gap-3"
                            >

                                <p class="text-sm text-destructive">
                                    {{ form.errors.name }}
                                </p>

                                <p class="text-xs text-muted-foreground">
                                    {{ form.name.length }} / 100
                                </p>

                            </div>

                        </div>

                        <!-- Information Note -->
                        <div
                            class="rounded-lg bg-primary/5
                            p-4 text-sm text-muted-foreground"
                        >
                            Saved hobbies and icons will appear
                            in the About Me section of your
                            public portfolio.
                        </div>

                    </div>

                </div>


                <!-- Form Buttons -->
                <div
                    class="mt-6 flex flex-wrap items-center
                    justify-end gap-3 border-t pt-5"
                >

                    <button
                        type="button"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-2
                        rounded-lg border border-border
                        px-4 py-2.5 text-sm font-medium
                        transition-colors hover:bg-muted
                        disabled:opacity-50"
                        @click="closeForm"
                    >
                        <X class="size-4" />

                        Cancel
                    </button>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="inline-flex items-center gap-2
                        rounded-lg bg-primary px-4 py-2.5
                        text-sm font-semibold
                        text-primary-foreground
                        transition-colors hover:bg-primary/90
                        disabled:cursor-not-allowed
                        disabled:opacity-50"
                    >

                        <LoaderCircle
                            v-if="form.processing"
                            class="size-4 animate-spin"
                        />

                        <Save
                            v-else
                            class="size-4"
                        />

                        {{
                            form.processing
                                ? 'Saving...'
                                : editingId !== null
                                    ? 'Update Hobby'
                                    : 'Save Hobby'
                        }}

                    </button>

                </div>

            </form>

        </div>


        <!-- ========================================
             HOBBIES TABLE
        ========================================= -->

        <div class="overflow-x-auto">

            <table class="w-full min-w-[400px] text-left text-sm">

                <!-- Table Header -->
                <thead class="border-b bg-muted/50">

                    <tr>

                        <th
                            class="w-24 px-5 py-4
                            font-semibold text-muted-foreground"
                        >
                            Icon
                        </th>

                        <th
                            class="px-5 py-4 font-semibold
                            text-muted-foreground"
                        >
                            Hobby Name
                        </th>

                        <th
                            class="px-5 py-4 text-right
                            font-semibold text-muted-foreground"
                        >
                            Actions
                        </th>

                    </tr>

                </thead>


                <!-- Table Body -->
                <tbody>

                    <tr
                        v-for="hobby in hobbies"
                        :key="hobby.id"
                        class="border-b transition-colors
                        last:border-b-0 hover:bg-muted/30"
                    >

                        <!-- Hobby Icon -->
                        <td class="px-5 py-4">

                            <div
                                class="flex size-12 items-center
                                justify-center rounded-lg
                                border border-border bg-white p-2"
                            >

                                <img
                                    :src="hobby.icon"
                                    :alt="hobby.name"
                                    class="size-full object-contain"
                                />

                            </div>

                        </td>

                        <!-- Hobby Name -->
                        <td class="px-5 py-4 font-medium">

                            {{ hobby.name }}

                        </td>

                        <!-- Actions -->
                        <td class="px-5 py-4">

                            <div
                                class="flex items-center
                                justify-end gap-2"
                            >

                                <!-- Edit Button -->
                                <button
                                    type="button"
                                    :disabled="form.processing"
                                    class="inline-flex items-center
                                    gap-2 rounded-lg bg-primary/10
                                    px-3 py-2 text-xs font-semibold
                                    text-primary transition-colors
                                    hover:bg-primary
                                    hover:text-primary-foreground
                                    disabled:opacity-50"
                                    @click="openEditForm(hobby)"
                                >
                                    <Pencil class="size-4" />

                                    Edit
                                </button>

                                <!-- Delete Button -->
                                <button
                                    type="button"
                                    :disabled="form.processing"
                                    class="inline-flex items-center
                                    gap-2 rounded-lg bg-destructive/10
                                    px-3 py-2 text-xs font-semibold
                                    text-destructive transition-colors
                                    hover:bg-destructive hover:text-white
                                    disabled:opacity-50"
                                    @click="deleteHobby(hobby)"
                                >
                                    <Trash2 class="size-4" />

                                    Delete
                                </button>

                            </div>

                        </td>

                    </tr>


                    <!-- Empty State -->
                    <tr v-if="hobbies.length === 0">

                        <td colspan="3">

                            <div
                                class="flex flex-col items-center
                                gap-3 px-5 py-12 text-center"
                            >

                                <div
                                    class="flex size-16 items-center
                                    justify-center rounded-full
                                    bg-primary/10 text-primary"
                                >
                                    <Heart class="size-8" />
                                </div>

                                <h3 class="font-semibold">
                                    No hobbies added yet
                                </h3>

                                <p
                                    class="max-w-xs text-sm
                                    text-muted-foreground"
                                >
                                    Add your hobbies to share your
                                    personal interests with visitors.
                                </p>

                                <button
                                    type="button"
                                    class="inline-flex items-center
                                    gap-2 rounded-lg bg-primary
                                    px-4 py-2 text-sm font-semibold
                                    text-primary-foreground
                                    hover:bg-primary/90"
                                    @click="openAddForm"
                                >
                                    <Plus class="size-4" />

                                    Add First Hobby
                                </button>

                            </div>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>


        <!-- Table Footer -->
        <div
            class="border-t bg-muted/30
            px-5 py-4 text-sm text-muted-foreground"
        >
            Total hobbies:

            <span class="font-semibold text-primary">
                {{ hobbies.length }}
            </span>
        </div>

    </section>

</template>