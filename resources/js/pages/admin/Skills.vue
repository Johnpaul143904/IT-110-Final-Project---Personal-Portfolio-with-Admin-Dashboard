
<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, onBeforeUnmount } from 'vue';

interface Skill {
    id: number;
    name: string;
    icon: string;
    description: string | null;
}

const props = defineProps<{
    skills: Skill[];
}>();

const showForm = ref(false);
const editingId = ref<number | null>(null);
const preview = ref<string | null>(null);

let objectUrl: string | null = null;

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

// Open Add Skill form
function openAddForm() {
    form.reset();
    form.clearErrors();

    editingId.value = null;
    form._method = 'POST';

    clearPreview();
    showForm.value = true;
}

// Open Edit Skill form
function openEditForm(skill: Skill) {
    form.reset();
    form.clearErrors();

    editingId.value = skill.id;
    form.name = skill.name;
    form.description = skill.description ?? '';
    form.icon = null;
    form._method = 'PUT';

    clearPreview();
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
    editingId.value = null;

    form.reset();
    form.clearErrors();
    clearPreview();
}

// Add or update skill
function submit() {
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

onBeforeUnmount(clearPreview);
</script>

<template>
    <Head title="Manage Skills" />

    <div class="space-y-6 p-6">

        <!-- PAGE HEADER -->
        <div class="flex flex-wrap items-center
                    justify-between gap-4">

            <div>
                <h1 class="text-2xl font-bold">
                    Manage Skills
                </h1>

                <p class="text-sm text-muted-foreground">
                    Add, edit, and delete your portfolio skills.
                </p>
            </div>

            <button
                type="button"
                @click="openAddForm"
                class="rounded-lg bg-green-700 px-4 py-2
                       text-white hover:bg-green-800"
            >
                + Add Skill
            </button>

        </div>

        <!-- ADD AND EDIT FORM -->
        <div
            v-if="showForm"
            class="rounded-xl border p-6"
        >
            <h2 class="mb-4 text-lg font-semibold">
                {{ editingId !== null
                    ? 'Edit Skill'
                    : 'Add New Skill' }}
            </h2>

            <form
                @submit.prevent="submit"
                class="space-y-4"
            >

                <!-- SKILL NAME -->
                <div>
                    <label
                        for="skill-name"
                        class="mb-2 block text-sm font-medium"
                    >
                        Skill Name
                    </label>

                    <input
                        id="skill-name"
                        v-model="form.name"
                        type="text"
                        placeholder="Enter skill name"
                        class="w-full rounded-lg border
                               bg-background px-3 py-2"
                    />

                    <p
                        v-if="form.errors.name"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.name }}
                    </p>
                </div>

                <!-- SKILL DESCRIPTION -->
                <div>
                    <label
                        for="skill-description"
                        class="mb-2 block text-sm font-medium"
                    >
                        Description
                    </label>

                    <textarea
                        id="skill-description"
                        v-model="form.description"
                        rows="4"
                        maxlength="1000"
                        placeholder="Describe your knowledge or experience with this skill"
                        class="w-full rounded-lg border
                            bg-background px-3 py-2"
                    ></textarea>

                    <p class="mt-1 text-xs text-muted-foreground">
                        {{ form.description.length }}/1000 characters
                    </p>

                    <p
                        v-if="form.errors.description"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.description }}
                    </p>
                </div>

                <!-- SKILL ICON -->
                <div>
                    <label
                        for="skill-icon"
                        class="mb-2 block text-sm font-medium"
                    >
                        Skill Icon
                    </label>

                    <input
                        id="skill-icon"
                        :key="editingId ?? 'new'"
                        type="file"
                        accept=".jpg,.jpeg,.png,.webp"
                        @change="handleIconChange"
                        class="block w-full rounded-lg
                               border p-2 text-sm"
                    />

                    <p class="mt-1 text-xs text-muted-foreground">
                        JPG, JPEG, PNG, WEBP — Maximum 2 MB.
                    </p>

                    <p
                        v-if="form.errors.icon"
                        class="mt-1 text-sm text-red-500"
                    >
                        {{ form.errors.icon }}
                    </p>
                </div>

                <!-- IMAGE PREVIEW -->
                <div v-if="preview">
                    <p class="mb-2 text-sm font-medium">
                        Icon Preview
                    </p>

                    <img
                        :src="preview"
                        alt="Skill icon preview"
                        class="h-24 w-24 rounded-lg border
                               bg-white p-2 object-contain"
                    />
                </div>

                <!-- FORM BUTTONS -->
                <div class="flex gap-3">

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-green-700
                               px-4 py-2 text-white
                               hover:bg-green-800
                               disabled:opacity-50"
                    >
                        {{ form.processing
                            ? 'Saving...'
                            : editingId !== null
                                ? 'Update Skill'
                                : 'Save Skill' }}
                    </button>

                    <button
                        type="button"
                        @click="closeForm"
                        :disabled="form.processing"
                        class="rounded-lg border px-4 py-2"
                    >
                        Cancel
                    </button>

                </div>

            </form>
        </div>

        <!-- SKILLS TABLE -->
        <div class="overflow-x-auto rounded-xl border">

            <table class="w-full text-left text-sm">

                <thead class="bg-muted">
                    <tr>
                        <th class="p-4">Icon</th>
                        <th class="p-4">Skill Name</th>
                        <th class="p-4">Description</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <tr
                        v-for="skill in props.skills"
                        :key="skill.id"
                        class="border-t"
                    >
                        <!-- ICON -->
                        <td class="p-4">
                            <img
                                :src="skill.icon"
                                :alt="skill.name"
                                class="h-12 w-12 rounded-md
                                    bg-white p-1 object-contain"
                            />
                        </td>

                        <!-- SKILL NAME -->
                        <td class="p-4 font-medium">
                            {{ skill.name }}
                        </td>

                        <!-- DESCRIPTION -->
                        <td class="max-w-md whitespace-pre-line break-words p-4">
                            {{ skill.description || 'No description yet.' }}
                        </td>

                        <!-- ACTIONS -->
                        <td class="p-4">
                            <div class="flex flex-wrap gap-2">
                                <button
                                    type="button"
                                    @click="openEditForm(skill)"
                                    class="rounded-md bg-blue-600
                                        px-3 py-1.5 text-white
                                        hover:bg-blue-700"
                                >
                                    Edit
                                </button>

                                <button
                                    type="button"
                                    @click="deleteSkill(skill)"
                                    class="rounded-md bg-red-600
                                        px-3 py-1.5 text-white
                                        hover:bg-red-700"
                                >
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- EMPTY STATE -->
                    <tr v-if="props.skills.length === 0">
                        <td
                            colspan="4"
                            class="p-8 text-center
                                   text-muted-foreground"
                        >
                            No skills found. Add your first skill.
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <p class="text-sm text-muted-foreground">
            Total Skills: {{ props.skills.length }}
        </p>

    </div>
</template>
