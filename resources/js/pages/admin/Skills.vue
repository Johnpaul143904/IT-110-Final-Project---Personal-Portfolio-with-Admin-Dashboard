<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, onBeforeUnmount } from 'vue';

import {
    Code,
    Plus,
    Pencil,
    Trash2,
    Upload,
    Image,
    Save,
    X,
    LoaderCircle,
} from '@lucide/vue';

interface Skill {
    id: number;
    name: string;
    icon: string;
    description: string | null;
}

const props = defineProps<{
    skills: Skill[];
}>();

// Form state
const showForm = ref(false);
const editingId = ref<number | null>(null);
const preview = ref<string | null>(null);
const fileInput = ref<HTMLInputElement | null>(null);

let objectUrl: string | null = null;

// Skill form
const form = useForm({
    name: '',
    description: '',
    icon: null as File | null,
    _method: 'POST',
});

// Remove temporary image preview
function clearPreview() {
    if (objectUrl) {
        URL.revokeObjectURL(objectUrl);
        objectUrl = null;
    }

    preview.value = null;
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

// Open Add Skill form
function openAddForm() {
    resetForm();
    showForm.value = true;
}

// Open Edit Skill form
function openEditForm(skill: Skill) {
    resetForm();

    editingId.value = skill.id;
    form.name = skill.name;
    form.description = skill.description ?? '';
    form._method = 'PUT';

    preview.value = skill.icon;

    showForm.value = true;
}

// Select and preview image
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

// Add or update skill
function submit() {
    if (form.processing) return;

    const url = editingId.value !== null
        ? `/admin/skills/${editingId.value}`
        : '/admin/skills';

    form.post(url, {
        forceFormData: true,
        preserveScroll: true,

        onSuccess: () => {
            closeForm();
        },
    });
}

// Delete skill
function deleteSkill(skill: Skill) {
    if (!confirm(`Delete "${skill.name}"?`)) {
        return;
    }

    router.delete(`/admin/skills/${skill.id}`, {
        preserveScroll: true,

        onSuccess: () => {
            if (editingId.value === skill.id) {
                closeForm();
            }
        },
    });
}

// Release temporary image URL
onBeforeUnmount(clearPreview);
</script>

<template>
    <Head title="Manage Skills" />

    <div class="flex flex-col gap-6 p-4 sm:p-6">

        <!-- ========================================
             PAGE HEADER
        ========================================= -->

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
                    <Code class="size-7" />
                </div>

                <div>

                    <h1 class="text-2xl font-bold sm:text-3xl">
                        Manage Skills
                    </h1>

                    <p class="mt-1 text-sm text-[#dceadf]">
                        Manage your technical skills and expertise.
                    </p>

                </div>

            </div>

        </section>


        <!-- ========================================
             SKILLS MANAGEMENT CARD
        ========================================= -->

        <section
            class="min-w-0 overflow-hidden rounded-xl
            border border-border bg-card
            text-card-foreground shadow-sm"
        >

            <!-- Card Header -->
            <div
                class="flex flex-wrap items-center
                justify-between gap-4 border-b p-5"
            >

                <div class="flex items-center gap-3">

                    <div
                        class="rounded-lg bg-primary/10
                        p-2.5 text-primary"
                    >
                        <Code class="size-5" />
                    </div>

                    <div>

                        <h2 class="text-lg font-bold">
                            Technical Skills
                        </h2>

                        <p class="text-sm text-muted-foreground">
                            Manage the skills displayed on
                            your public portfolio.
                        </p>

                    </div>

                </div>

                <!-- Add Skill Button -->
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

                    Add Skill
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
                    @submit.prevent="submit"
                >

                    <!-- Form Header -->
                    <div
                        class="mb-6 flex items-center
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
                                            ? 'Edit Skill'
                                            : 'Add New Skill'
                                    }}
                                </h3>

                                <p class="text-xs text-muted-foreground">
                                    Enter the skill details below.
                                </p>

                            </div>

                        </div>

                        <!-- Close Button -->
                        <button
                            type="button"
                            aria-label="Close skill form"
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
                        class="grid grid-cols-1
                        items-start gap-6 lg:grid-cols-3"
                    >

                        <!-- ========================================
                             SKILL ICON UPLOAD
                        ========================================= -->

                        <div
                            class="flex flex-col items-center
                            gap-3 rounded-xl border
                            border-dashed border-input
                            bg-muted/30 p-5 text-center"
                        >

                            <!-- Icon Preview -->
                            <img
                                v-if="preview"
                                :src="preview"
                                alt="Skill icon preview"
                                class="size-28 rounded-xl
                                border border-border bg-white
                                object-contain p-3"
                            />

                            <!-- Default Placeholder -->
                            <div
                                v-else
                                class="flex size-28 items-center
                                justify-center rounded-xl
                                bg-primary/10 text-primary"
                            >
                                <Image class="size-10" />
                            </div>

                            <p class="text-sm font-semibold">
                                Skill Icon
                            </p>

                            <!-- Hidden File Input -->
                            <input
                                ref="fileInput"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="hidden"
                                :disabled="form.processing"
                                @change="handleIconChange"
                            />

                            <!-- Custom Upload Button -->
                            <button
                                type="button"
                                :disabled="form.processing"
                                class="inline-flex w-full
                                items-center justify-center
                                gap-2 rounded-lg bg-primary/10
                                px-3 py-2.5 text-sm font-semibold
                                text-primary transition-colors
                                hover:bg-primary
                                hover:text-primary-foreground
                                disabled:opacity-50"
                                @click="fileInput?.click()"
                            >
                                <Upload class="size-4" />

                                Choose Icon
                            </button>

                            <!-- Selected Filename -->
                            <p
                                v-if="form.icon"
                                class="max-w-full break-all
                                text-xs font-medium text-primary"
                            >
                                {{ form.icon.name }}
                            </p>

                            <p class="text-xs text-muted-foreground">
                                JPG, JPEG, PNG or WEBP.
                                Maximum 2 MB.
                            </p>

                            <!-- Edit Mode Reminder -->
                            <p
                                v-if="editingId !== null"
                                class="text-xs text-muted-foreground"
                            >
                                Leave unchanged to keep
                                the current icon.
                            </p>

                            <!-- Icon Validation Error -->
                            <p
                                v-if="form.errors.icon"
                                class="text-sm text-destructive"
                            >
                                {{ form.errors.icon }}
                            </p>

                        </div>


                        <!-- ========================================
                             SKILL INFORMATION
                        ========================================= -->

                        <div class="space-y-6 lg:col-span-2">

                            <!-- Skill Name -->
                            <div>

                                <label
                                    for="skill-name"
                                    class="mb-2 block
                                    text-sm font-semibold"
                                >
                                    Skill Name
                                </label>

                                <input
                                    id="skill-name"
                                    v-model="form.name"
                                    type="text"
                                    maxlength="100"
                                    placeholder="Enter skill name"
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


                            <!-- Skill Description -->
                            <div>

                                <label
                                    for="skill-description"
                                    class="mb-2 block
                                    text-sm font-semibold"
                                >
                                    Description
                                </label>

                                <p class="mb-3 text-xs text-muted-foreground">
                                    Describe your knowledge or
                                    experience with this skill.
                                </p>

                                <textarea
                                    id="skill-description"
                                    v-model="form.description"
                                    rows="5"
                                    maxlength="1000"
                                    placeholder="Describe your skill..."
                                    :disabled="form.processing"
                                    class="w-full resize-y rounded-lg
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
                                        {{ form.errors.description }}
                                    </p>

                                    <p class="text-xs text-muted-foreground">
                                        {{ form.description.length }}
                                        / 1000
                                    </p>

                                </div>

                            </div>


                            <!-- Information Note -->
                            <div
                                class="rounded-lg bg-primary/5
                                p-4 text-sm text-muted-foreground"
                            >
                                Saved skills, icons, and descriptions
                                will appear in the Skills section
                                of your public portfolio.
                            </div>

                        </div>

                    </div>


                    <!-- ========================================
                         FORM BUTTONS
                    ========================================= -->

                    <div
                        class="mt-6 flex flex-wrap items-center
                        justify-end gap-3 border-t pt-5"
                    >

                        <!-- Cancel Button -->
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


                        <!-- Save Button -->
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
                                        ? 'Update Skill'
                                        : 'Save Skill'
                            }}

                        </button>

                    </div>

                </form>

            </div>


            <!-- ========================================
                 SKILLS TABLE
            ========================================= -->

            <div class="overflow-x-auto">

                <table
                    class="w-full min-w-[650px]
                    text-left text-sm"
                >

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
                                class="px-5 py-4
                                font-semibold text-muted-foreground"
                            >
                                Skill Name
                            </th>

                            <th
                                class="px-5 py-4
                                font-semibold text-muted-foreground"
                            >
                                Description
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
                            v-for="skill in props.skills"
                            :key="skill.id"
                            class="border-b transition-colors
                            last:border-b-0 hover:bg-muted/30"
                        >

                            <!-- Skill Icon -->
                            <td class="px-5 py-4">

                                <div
                                    class="flex size-14 items-center
                                    justify-center rounded-lg
                                    border border-border
                                    bg-white p-2"
                                >

                                    <img
                                        :src="skill.icon"
                                        :alt="skill.name"
                                        class="size-full object-contain"
                                    />

                                </div>

                            </td>


                            <!-- Skill Name -->
                            <td
                                class="px-5 py-4
                                font-semibold"
                            >
                                {{ skill.name }}
                            </td>


                            <!-- Skill Description -->
                            <td
                                class="max-w-md whitespace-pre-line
                                break-words px-5 py-4
                                leading-relaxed text-muted-foreground"
                            >

                                {{
                                    skill.description ||
                                    'No description yet.'
                                }}

                            </td>


                            <!-- Actions -->
                            <td class="px-5 py-4">

                                <div
                                    class="flex flex-wrap items-center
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
                                        @click="openEditForm(skill)"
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
                                        hover:bg-destructive
                                        hover:text-white
                                        disabled:opacity-50"
                                        @click="deleteSkill(skill)"
                                    >
                                        <Trash2 class="size-4" />

                                        Delete
                                    </button>

                                </div>

                            </td>

                        </tr>


                        <!-- ========================================
                             EMPTY STATE
                        ========================================= -->

                        <tr v-if="props.skills.length === 0">

                            <td colspan="4">

                                <div
                                    class="flex flex-col items-center
                                    gap-3 px-5 py-12 text-center"
                                >

                                    <div
                                        class="flex size-16 items-center
                                        justify-center rounded-full
                                        bg-primary/10 text-primary"
                                    >
                                        <Code class="size-8" />
                                    </div>

                                    <h3 class="font-semibold">
                                        No skills added yet
                                    </h3>

                                    <p
                                        class="max-w-xs text-sm
                                        text-muted-foreground"
                                    >
                                        Add your technical skills
                                        to showcase your expertise
                                        to portfolio visitors.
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

                                        Add First Skill
                                    </button>

                                </div>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>


            <!-- ========================================
                 TABLE FOOTER
            ========================================= -->

            <div
                class="border-t bg-muted/30
                px-5 py-4 text-sm text-muted-foreground"
            >

                Total skills:

                <span class="font-semibold text-primary">
                    {{ props.skills.length }}
                </span>

            </div>

        </section>

    </div>
</template>