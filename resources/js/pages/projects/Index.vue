<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Project {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
}

type ProjectForm = {
    title: string;
    description: string;
    category: string;
    project_url: string;
}

defineProps<{
    projects: Project[];
}>();

const showForm = ref(false);
const editingId = ref<number | null>(null);
const processing = ref(false);
const errors = ref<Record<string, string[]>>({});

const form = ref<ProjectForm>({
    title: '',
    description: '',
    category: '',
    project_url: '',
});

// Open Add Project form
function addProject() {
    editingId.value = null;
    errors.value = {};

    form.value = {
        title: '',
        description: '',
        category: '',
        project_url: '',
    };

    showForm.value = true;
}

// Open Edit Project form
function editProject(project: Project) {
    editingId.value = project.id;
    errors.value = {};

    form.value = {
        title: project.title,
        description: project.description,
        category: project.category,
        project_url: project.project_url ?? '',
    };

    showForm.value = true;
}

// Save or update project
function saveProject(data: ProjectForm) {
    processing.value = true;
    errors.value = {};

    const options = {
        preserveScroll: true,

        onSuccess: () => {
            showForm.value = false;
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
        router.put(
            `/projects/${editingId.value}`,
            data,
            options
        );
    } else {
        router.post('/projects', data, options);
    }
}

// Delete project
function deleteProject(id: number) {
    if (!confirm('Are you sure you want to delete this project?')) {
        return;
    }

    router.delete(`/projects/${id}`, {
        preserveScroll: true,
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
                class="rounded-lg bg-primary px-4 py-2 text-primary-foreground"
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
                type="form"
                v-model="form"
                :actions="false"
                :input-errors="errors"
                @submit="saveProject"
            >
                <FormKit
                    type="text"
                    name="title"
                    label="Project Title"
                    validation="required|length:1,255"
                    input-class="w-full rounded-md border bg-transparent p-2"
                    outer-class="mb-4"
                />

                <FormKit
                    type="textarea"
                    name="description"
                    label="Description"
                    validation="required|length:1,5000"
                    input-class="w-full rounded-md border bg-transparent p-2"
                    outer-class="mb-4"
                />

                <FormKit
                    type="text"
                    name="category"
                    label="Category"
                    validation="required|length:1,255"
                    input-class="w-full rounded-md border bg-transparent p-2"
                    outer-class="mb-4"
                />

                <FormKit
                    type="url"
                    name="project_url"
                    label="Project URL (Optional)"
                    validation="url"
                    input-class="w-full rounded-md border bg-transparent p-2"
                    outer-class="mb-4"
                />

                <div class="flex gap-3">
                    <button
                        type="submit"
                        :disabled="processing"
                        class="rounded-lg bg-primary px-4 py-2 text-primary-foreground disabled:opacity-50"
                    >
                        {{ processing ? 'Saving...' : 'Save Project' }}
                    </button>

                    <button
                        type="button"
                        class="rounded-lg border px-4 py-2"
                        @click="showForm = false"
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
                        <th class="p-4">Title</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Description</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr v-if="projects.length === 0">
                        <td colspan="4" class="p-6 text-center">
                            No projects available.
                        </td>
                    </tr>

                    <tr
                        v-for="project in projects"
                        :key="project.id"
                        class="border-t"
                    >
                        <td class="p-4">
                            {{ project.title }}
                        </td>

                        <td class="p-4">
                            {{ project.category }}
                        </td>

                        <td class="p-4">
                            {{ project.description }}
                        </td>

                        <td class="p-4">
                            <div class="flex gap-2">
                                <button
                                    class="rounded-md border px-3 py-1"
                                    @click="editProject(project)"
                                >
                                    Edit
                                </button>

                                <button
                                    class="rounded-md bg-red-600 px-3 py-1 text-white"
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
    </div>
</template>