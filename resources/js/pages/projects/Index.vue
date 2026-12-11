<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref, computed, watch, onBeforeUnmount } from 'vue';

interface Project {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
    image: string | null;
}

type ProjectForm = {
    title: string;
    description: string;
    category: string;
    project_url: string;
    image: {
        name: string;
        file?: File;
    }[];
};

defineProps<{
    projects: Project[];
}>();

const showForm = ref(false);
const editingId = ref<number | null>(null);
const processing = ref(false);
const errors = ref<Record<string, string[]>>({});

const existingImage = ref<string | null>(null);
const newImagePreview = ref<string | null>(null);

const form = ref<ProjectForm>({
    title: '',
    description: '',
    category: '',
    project_url: '',
    image: [],
});

// Display new image or existing image
const imagePreview = computed(() => {
    return newImagePreview.value || existingImage.value;
});

// Remove temporary preview URL
function clearPreview() {
    if (newImagePreview.value) {
        URL.revokeObjectURL(newImagePreview.value);
        newImagePreview.value = null;
    }
}

// Watch selected image
watch(
    () => form.value.image?.[0]?.file,
    (file) => {
        clearPreview();

        if (file) {
            newImagePreview.value = URL.createObjectURL(file);
        }
    }
);

onBeforeUnmount(clearPreview);

// Open Add Project form
function addProject() {
    editingId.value = null;
    errors.value = {};
    existingImage.value = null;

    clearPreview();

    form.value = {
        title: '',
        description: '',
        category: '',
        project_url: '',
        image: [],
    };

    showForm.value = true;
}

// Open Edit Project form
function editProject(project: Project) {
    editingId.value = project.id;
    errors.value = {};

    clearPreview();

    existingImage.value = project.image;

    form.value = {
        title: project.title,
        description: project.description,
        category: project.category,
        project_url: project.project_url ?? '',
        image: [],
    };

    showForm.value = true;
}

// Close form
function closeForm() {
    showForm.value = false;
    editingId.value = null;
    existingImage.value = null;
    errors.value = {};

    clearPreview();

    form.value = {
        title: '',
        description: '',
        category: '',
        project_url: '',
        image: [],
    };
}

// Save or update project
function saveProject(data: ProjectForm) {
    if (processing.value) {
        return;
    }

    processing.value = true;
    errors.value = {};

    const payload = {
        title: data.title,
        description: data.description,
        category: data.category,
        project_url: data.project_url,
        image: data.image?.[0]?.file ?? null,
    };

    const options = {
        forceFormData: true,
        preserveScroll: true,

        onSuccess: () => {
            closeForm();
        },

        onError: (validationErrors: Record<string, string>) => {
            errors.value = Object.fromEntries(
                Object.entries(validationErrors).map(
                    ([field, message]) => [field, [message]]
                )
            );
        },

        onFinish: () => {
            processing.value = false;
        },
    };

    if (editingId.value !== null) {
        router.post(
            `/projects/${editingId.value}`,
            {
                ...payload,
                _method: 'PUT',
            },
            options
        );
    } else {
        router.post('/projects', payload, options);
    }
}

// Delete project
function deleteProject(id: number) {
    if (!confirm('Are you sure you want to delete this project?')) {
        return;
    }

    router.delete(`/projects/${id}`, {
        preserveScroll: true,

        onSuccess: () => {
            if (editingId.value === id) {
                closeForm();
            }
        },
    });
}
</script>

<template>
    <Head title="Manage Projects" />

    <div class="space-y-6 p-6">

        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">
                    Manage Projects
                </h1>

                <p class="text-muted-foreground">
                    Manage projects displayed on your public portfolio.
                </p>
            </div>

            <button
                type="button"
                :disabled="processing"
                class="rounded-lg bg-primary px-4 py-2 text-primary-foreground disabled:opacity-50"
                @click="addProject"
            >
                + Add Project
            </button>
        </div>

        <!-- Add / Edit Form -->
        <div
            v-if="showForm"
            class="rounded-xl border p-6"
        >
            <h2 class="mb-4 text-xl font-semibold">
                {{ editingId !== null ? 'Edit Project' : 'Add Project' }}
            </h2>

            <FormKit
                :key="editingId ?? 'new'"
                type="form"
                v-model="form"
                :actions="false"
                :input-errors="errors"
                @submit="saveProject"
            >
                <!-- Project Title -->
                <FormKit
                    type="text"
                    name="title"
                    label="Project Title"
                    validation="required|length:1,255"
                    input-class="w-full rounded-md border bg-transparent p-2"
                    outer-class="mb-4"
                />

                <!-- Description -->
                <FormKit
                    type="textarea"
                    name="description"
                    label="Description"
                    validation="required|length:1,5000"
                    :rows="5"
                    input-class="w-full rounded-md border bg-transparent p-2"
                    outer-class="mb-4"
                />

                <!-- Category -->
                <FormKit
                    type="text"
                    name="category"
                    label="Category"
                    validation="required|length:1,255"
                    input-class="w-full rounded-md border bg-transparent p-2"
                    outer-class="mb-4"
                />

                <!-- Project URL -->
                <FormKit
                    type="url"
                    name="project_url"
                    label="Project URL (Optional)"
                    validation="url"
                    input-class="w-full rounded-md border bg-transparent p-2"
                    outer-class="mb-4"
                />

                <!-- Project Image -->
                <FormKit
                    type="file"
                    name="image"
                    :label="editingId !== null
                        ? 'Replace Project Image (Optional)'
                        : 'Project Image'"
                    accept=".jpg,.jpeg,.png,.webp"
                    :multiple="false"
                    :validation="editingId === null ? 'required' : ''"
                    help="Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 2 MB."
                    input-class="w-full rounded-md border p-2"
                    outer-class="mb-4"
                />

                <!-- Image Preview -->
                <div
                    v-if="imagePreview"
                    class="mb-4"
                >
                    <p class="mb-2 text-sm font-medium">
                        {{ newImagePreview ? 'New Image Preview' : 'Current Image' }}
                    </p>

                    <img
                        :src="imagePreview"
                        alt="Project image preview"
                        class="h-48 w-full max-w-sm rounded-lg border object-contain"
                    />
                </div>

                <!-- Form Buttons -->
                <div class="flex gap-3">
                    <button
                        type="submit"
                        :disabled="processing"
                        class="rounded-lg bg-primary px-4 py-2 text-primary-foreground disabled:opacity-50"
                    >
                        {{
                            processing
                                ? 'Saving...'
                                : editingId !== null
                                    ? 'Update Project'
                                    : 'Save Project'
                        }}
                    </button>

                    <button
                        type="button"
                        :disabled="processing"
                        class="rounded-lg border px-4 py-2"
                        @click="closeForm"
                    >
                        Cancel
                    </button>
                </div>
            </FormKit>
        </div>

        <!-- Project Table -->
        <div class="overflow-x-auto rounded-xl border">
            <table class="w-full text-left text-sm">
                <thead class="bg-muted">
                    <tr>
                        <th class="p-4">Image</th>
                        <th class="p-4">Title</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Description</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr v-if="projects.length === 0">
                        <td colspan="5" class="p-6 text-center">
                            No projects available.
                        </td>
                    </tr>

                    <tr
                        v-for="project in projects"
                        :key="project.id"
                        class="border-t"
                    >
                        <!-- Image -->
                        <td class="p-4">
                            <img
                                v-if="project.image"
                                :src="project.image"
                                :alt="project.title"
                                class="h-20 w-28 rounded-md border object-cover"
                            />

                            <div
                                v-else
                                class="flex h-20 w-28 items-center justify-center rounded-md border bg-muted text-xs"
                            >
                                No Image
                            </div>
                        </td>

                        <!-- Title -->
                        <td class="p-4 font-medium">
                            {{ project.title }}
                        </td>

                        <!-- Category -->
                        <td class="p-4">
                            {{ project.category }}
                        </td>

                        <!-- Description -->
                        <td class="max-w-md whitespace-pre-line break-words p-4">
                            {{ project.description }}
                        </td>

                        <!-- Actions -->
                        <td class="p-4">
                            <div class="flex flex-wrap gap-2">
                                <button
                                    type="button"
                                    :disabled="processing"
                                    class="rounded-md bg-blue-600 px-3 py-1.5 text-white"
                                    @click="editProject(project)"
                                >
                                    Edit
                                </button>

                                <button
                                    type="button"
                                    :disabled="processing"
                                    class="rounded-md bg-red-600 px-3 py-1.5 text-white"
                                    @click="deleteProject(project.id)"
                                >
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Total Projects -->
        <p class="text-sm text-muted-foreground">
            Total Projects: {{ projects.length }}
        </p>

    </div>
</template>
