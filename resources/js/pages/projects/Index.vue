<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref, computed, watch, onBeforeUnmount } from 'vue';

import {
    FolderKanban,
    Plus,
    Pencil,
    Trash2,
    Image,
    ExternalLink,
    Save,
    X,
    LoaderCircle,
    Tag,
} from '@lucide/vue';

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

// Form state
const showForm = ref(false);
const editingId = ref<number | null>(null);
const processing = ref(false);
const errors = ref<Record<string, string[]>>({});

// Image preview state
const existingImage = ref<string | null>(null);
const newImagePreview = ref<string | null>(null);

// Project form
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

// Reset form
function resetForm() {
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
}

// Open Add Project form
function addProject() {
    resetForm();
    showForm.value = true;
}

// Open Edit Project form
function editProject(project: Project) {
    resetForm();

    editingId.value = project.id;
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
    resetForm();
}

// Allow only HTTP and HTTPS project links
function safeProjectUrl(value: string | null) {
    if (!value) return null;

    try {
        const url = new URL(value);

        return ['http:', 'https:'].includes(url.protocol)
            ? url.href
            : null;
    } catch {
        return null;
    }
}

// Save or update project
function saveProject(data: ProjectForm) {
    if (processing.value) return;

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
function deleteProject(project: Project) {
    if (processing.value) return;

    if (!confirm(`Delete "${project.title}"?`)) {
        return;
    }

    processing.value = true;

    router.delete(`/projects/${project.id}`, {
        preserveScroll: true,

        onSuccess: () => {
            if (editingId.value === project.id) {
                closeForm();
            }
        },

        onFinish: () => {
            processing.value = false;
        },
    });
}
</script>

<template>
    <Head title="Manage Projects" />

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
                    <FolderKanban class="size-7" />
                </div>

                <div>

                    <h1 class="text-2xl font-bold sm:text-3xl">
                        Manage Projects
                    </h1>

                    <p class="mt-1 text-sm text-[#dceadf]">
                        Manage and showcase your portfolio projects.
                    </p>

                </div>

            </div>

        </section>


        <!-- ========================================
             PROJECTS MANAGEMENT CARD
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
                        <FolderKanban class="size-5" />
                    </div>

                    <div>

                        <h2 class="text-lg font-bold">
                            Portfolio Projects
                        </h2>

                        <p class="text-sm text-muted-foreground">
                            Add, edit, and manage your projects.
                        </p>

                    </div>

                </div>

                <!-- Add Project Button -->
                <button
                    type="button"
                    :disabled="processing"
                    class="inline-flex items-center gap-2
                    rounded-lg bg-primary px-4 py-2.5
                    text-sm font-semibold
                    text-primary-foreground
                    transition-colors hover:bg-primary/90
                    disabled:opacity-50"
                    @click="addProject"
                >
                    <Plus class="size-4" />

                    Add Project
                </button>

            </div>


            <!-- ========================================
                 ADD AND EDIT PROJECT FORM
            ========================================= -->

            <div
                v-if="showForm"
                class="border-b bg-muted/30 p-4 sm:p-6"
            >

                <div
                    class="rounded-xl border border-border
                    bg-card p-5 shadow-sm"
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

                                <h3 class="text-lg font-bold">
                                    {{
                                        editingId !== null
                                            ? 'Edit Project'
                                            : 'Add New Project'
                                    }}
                                </h3>

                                <p class="text-xs text-muted-foreground">
                                    Enter your project details below.
                                </p>

                            </div>

                        </div>

                        <!-- Close Form Button -->
                        <button
                            type="button"
                            aria-label="Close project form"
                            :disabled="processing"
                            class="rounded-lg p-2
                            text-muted-foreground
                            transition-colors hover:bg-muted
                            disabled:opacity-50"
                            @click="closeForm"
                        >
                            <X class="size-5" />
                        </button>

                    </div>


                    <!-- FormKit Project Form -->
                    <FormKit
                        :key="editingId ?? 'new'"
                        type="form"
                        v-model="form"
                        :actions="false"
                        :input-errors="errors"
                        @submit="saveProject"
                    >

                        <div
                            class="grid grid-cols-1
                            items-start gap-6 xl:grid-cols-3"
                        >

                            <!-- ========================================
                                 PROJECT IMAGE
                            ========================================= -->

                            <div
                                class="min-w-0 rounded-xl
                                border border-dashed border-input
                                bg-muted/30 p-4"
                            >

                                <!-- Image Preview -->
                                <div
                                    class="mb-4 flex aspect-video
                                    items-center justify-center
                                    overflow-hidden rounded-lg
                                    border border-border
                                    bg-primary/5"
                                >

                                    <img
                                        v-if="imagePreview"
                                        :src="imagePreview"
                                        alt="Project image preview"
                                        class="size-full object-contain"
                                    />

                                    <div
                                        v-else
                                        class="flex flex-col
                                        items-center gap-2
                                        text-muted-foreground"
                                    >
                                        <Image
                                            class="size-12 text-primary"
                                        />

                                        <span class="text-xs">
                                            No image selected
                                        </span>
                                    </div>

                                </div>

                                <p
                                    v-if="imagePreview"
                                    class="mb-4 text-center
                                    text-xs font-medium text-primary"
                                >
                                    {{
                                        newImagePreview
                                            ? 'New Image Preview'
                                            : 'Current Project Image'
                                    }}
                                </p>

                                <!-- FormKit Image Upload -->
                                <FormKit
                                    type="file"
                                    name="image"
                                    :label="editingId !== null
                                        ? 'Replace Image (Optional)'
                                        : 'Project Image'"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    :multiple="false"
                                    :disabled="processing"
                                    :validation="editingId === null
                                        ? 'required'
                                        : ''"
                                    help="JPG, JPEG, PNG or WEBP. Maximum 2 MB."
                                    label-class="mb-2 block text-sm font-semibold"
                                    input-class="block w-full rounded-lg
                                    border border-input bg-background
                                    p-2 text-xs file:mr-2
                                    file:rounded-md file:border-0
                                    file:bg-primary/10 file:px-3
                                    file:py-2 file:font-semibold
                                    file:text-primary"
                                    help-class="mt-2 text-xs text-muted-foreground"
                                    message-class="mt-1 text-xs text-destructive"
                                    outer-class="mb-3"
                                />

                                <p
                                    v-if="editingId !== null"
                                    class="mt-3 text-xs
                                    text-muted-foreground"
                                >
                                    Leave unchanged to keep
                                    the current project image.
                                </p>

                            </div>


                            <!-- ========================================
                                 PROJECT INFORMATION
                            ========================================= -->

                            <div
                                class="min-w-0 space-y-5
                                xl:col-span-2"
                            >

                                <!-- Project Title -->
                                <FormKit
                                    type="text"
                                    name="title"
                                    label="Project Title"
                                    placeholder="Enter project title"
                                    validation="required|length:1,255"
                                    :disabled="processing"
                                    label-class="mb-2 block text-sm font-semibold"
                                    input-class="w-full rounded-lg
                                    border border-input bg-background
                                    px-4 py-3 text-sm outline-none
                                    transition focus:border-primary
                                    focus:ring-2 focus:ring-primary/20"
                                    message-class="mt-1 text-xs text-destructive"
                                />

                                <!-- Project Category -->
                                <FormKit
                                    type="text"
                                    name="category"
                                    label="Category"
                                    placeholder="e.g. Web Development"
                                    validation="required|length:1,255"
                                    :disabled="processing"
                                    label-class="mb-2 block text-sm font-semibold"
                                    input-class="w-full rounded-lg
                                    border border-input bg-background
                                    px-4 py-3 text-sm outline-none
                                    transition focus:border-primary
                                    focus:ring-2 focus:ring-primary/20"
                                    message-class="mt-1 text-xs text-destructive"
                                />

                                <!-- Project Description -->
                                <div>

                                    <FormKit
                                        type="textarea"
                                        name="description"
                                        label="Description"
                                        placeholder="Describe your project..."
                                        validation="required|length:1,5000"
                                        :rows="5"
                                        :disabled="processing"
                                        label-class="mb-2 block text-sm font-semibold"
                                        input-class="w-full resize-y
                                        rounded-lg border border-input
                                        bg-background px-4 py-3
                                        text-sm outline-none transition
                                        focus:border-primary
                                        focus:ring-2 focus:ring-primary/20"
                                        message-class="mt-1 text-xs text-destructive"
                                    />

                                    <p
                                        class="mt-1 text-right
                                        text-xs text-muted-foreground"
                                    >
                                        {{ form.description?.length || 0 }}
                                        / 5000 characters
                                    </p>

                                </div>

                                <!-- Project URL -->
                                <FormKit
                                    type="url"
                                    name="project_url"
                                    label="Project URL (Optional)"
                                    placeholder="https://example.com"
                                    validation="url|length:0,2048"
                                    :disabled="processing"
                                    label-class="mb-2 block text-sm font-semibold"
                                    input-class="w-full rounded-lg
                                    border border-input bg-background
                                    px-4 py-3 text-sm outline-none
                                    transition focus:border-primary
                                    focus:ring-2 focus:ring-primary/20"
                                    message-class="mt-1 text-xs text-destructive"
                                />

                                <!-- Information Note -->
                                <div
                                    class="rounded-lg bg-primary/5
                                    p-4 text-sm text-muted-foreground"
                                >
                                    Saved projects will appear
                                    in the Projects section of
                                    your public portfolio.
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
                                :disabled="processing"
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
                                :disabled="processing"
                                class="inline-flex items-center gap-2
                                rounded-lg bg-primary px-4 py-2.5
                                text-sm font-semibold
                                text-primary-foreground
                                transition-colors hover:bg-primary/90
                                disabled:cursor-not-allowed
                                disabled:opacity-50"
                            >

                                <LoaderCircle
                                    v-if="processing"
                                    class="size-4 animate-spin"
                                />

                                <Save
                                    v-else
                                    class="size-4"
                                />

                                {{
                                    processing
                                        ? 'Saving...'
                                        : editingId !== null
                                            ? 'Update Project'
                                            : 'Save Project'
                                }}

                            </button>

                        </div>

                    </FormKit>

                </div>

            </div>


            <!-- ========================================
                 PROJECT CARDS
            ========================================= -->

            <div
                v-if="projects.length > 0"
                class="grid grid-cols-1 gap-5 p-5
                md:grid-cols-2 2xl:grid-cols-3"
            >

                <article
                    v-for="project in projects"
                    :key="project.id"
                    class="group flex min-w-0 flex-col
                    overflow-hidden rounded-xl
                    border border-border bg-card
                    shadow-sm transition-all duration-200
                    hover:-translate-y-1 hover:shadow-md"
                >

                    <!-- Project Image -->
                    <div
                        class="relative aspect-video
                        overflow-hidden bg-muted"
                    >

                        <img
                            v-if="project.image"
                            :src="project.image"
                            :alt="project.title"
                            loading="lazy"
                            class="size-full object-cover
                            transition-transform duration-300
                            group-hover:scale-105"
                        />

                        <!-- Image Placeholder -->
                        <div
                            v-else
                            class="flex size-full flex-col
                            items-center justify-center
                            gap-2 bg-primary/5
                            text-muted-foreground"
                        >

                            <Image class="size-12 text-primary" />

                            <span class="text-xs">
                                No project image
                            </span>

                        </div>

                    </div>


                    <!-- Project Information -->
                    <div class="flex flex-1 flex-col gap-3 p-5">

                        <!-- Category -->
                        <div>
                            <span
                                class="inline-flex max-w-full
                                items-center gap-1.5 rounded-full
                                bg-primary/10 px-3 py-1
                                text-xs font-medium text-primary"
                            >
                                <Tag class="size-3 shrink-0" />

                                <span class="break-all">
                                    {{ project.category }}
                                </span>
                            </span>
                        </div>

                        <!-- Project Title -->
                        <h3
                            class="break-words text-lg
                            font-bold leading-tight"
                        >
                            {{ project.title }}
                        </h3>

                        <!-- Project Description -->
                        <p
                            class="flex-1 whitespace-pre-line
                            break-words text-sm leading-relaxed
                            text-muted-foreground"
                        >
                            {{ project.description }}
                        </p>

                        <!-- Project Link -->
                        <a
                            v-if="safeProjectUrl(project.project_url)"
                            :href="safeProjectUrl(project.project_url) ?? undefined"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex w-fit items-center
                            gap-2 text-sm font-semibold text-primary
                            hover:underline"
                        >
                            <ExternalLink class="size-4" />

                            View Project
                        </a>

                        <p
                            v-else
                            class="text-xs text-muted-foreground"
                        >
                            No project link available.
                        </p>

                    </div>


                    <!-- ========================================
                         PROJECT ACTIONS
                    ========================================= -->

                    <div
                        class="grid grid-cols-2 gap-3
                        border-t bg-muted/20 p-4"
                    >

                        <!-- Edit Button -->
                        <button
                            type="button"
                            :disabled="processing"
                            class="inline-flex items-center
                            justify-center gap-2 rounded-lg
                            bg-primary/10 px-3 py-2.5
                            text-sm font-semibold text-primary
                            transition-colors hover:bg-primary
                            hover:text-primary-foreground
                            disabled:opacity-50"
                            @click="editProject(project)"
                        >
                            <Pencil class="size-4" />

                            Edit
                        </button>

                        <!-- Delete Button -->
                        <button
                            type="button"
                            :disabled="processing"
                            class="inline-flex items-center
                            justify-center gap-2 rounded-lg
                            bg-destructive/10 px-3 py-2.5
                            text-sm font-semibold text-destructive
                            transition-colors hover:bg-destructive
                            hover:text-white disabled:opacity-50"
                            @click="deleteProject(project)"
                        >
                            <Trash2 class="size-4" />

                            Delete
                        </button>

                    </div>

                </article>

            </div>


            <!-- ========================================
                 EMPTY STATE
            ========================================= -->

            <div
                v-else
                class="flex flex-col items-center
                gap-4 px-5 py-16 text-center"
            >

                <div
                    class="flex size-20 items-center
                    justify-center rounded-full
                    bg-primary/10 text-primary"
                >
                    <FolderKanban class="size-10" />
                </div>

                <div>

                    <h3 class="text-lg font-bold">
                        No projects added yet
                    </h3>

                    <p
                        class="mt-1 max-w-sm text-sm
                        text-muted-foreground"
                    >
                        Add your first project to showcase
                        your skills, experience, and achievements.
                    </p>

                </div>

                <button
                    type="button"
                    :disabled="processing"
                    class="inline-flex items-center gap-2
                    rounded-lg bg-primary px-4 py-2.5
                    text-sm font-semibold text-primary-foreground
                    transition-colors hover:bg-primary/90
                    disabled:opacity-50"
                    @click="addProject"
                >
                    <Plus class="size-4" />

                    Add First Project
                </button>

            </div>


            <!-- ========================================
                 PROJECTS FOOTER
            ========================================= -->

            <div
                class="border-t bg-muted/30
                px-5 py-4 text-sm text-muted-foreground"
            >

                Total projects:

                <span class="font-semibold text-primary">
                    {{ projects.length }}
                </span>

            </div>

        </section>

    </div>
</template>