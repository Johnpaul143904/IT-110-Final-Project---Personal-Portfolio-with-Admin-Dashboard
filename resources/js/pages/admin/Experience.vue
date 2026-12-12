
<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Experience {
    id: number;
    year: string;
    title: string;
    institution: string;
    details: string;
}

type ExperienceForm = {
    year: string;
    title: string;
    institution: string;
    details: string;
};

defineProps<{
    experiences: Experience[];
}>();

const showForm = ref(false);
const editingId = ref<number | null>(null);
const processing = ref(false);
const errors = ref<Record<string, string[]>>({});

const form = ref<ExperienceForm>({
    year: '',
    title: '',
    institution: '',
    details: '',
});

// Open Add Experience form
function addExperience() {
    editingId.value = null;
    errors.value = {};

    form.value = {
        year: '',
        title: '',
        institution: '',
        details: '',
    };

    showForm.value = true;
}

// Open Edit Experience form
function editExperience(experience: Experience) {
    editingId.value = experience.id;
    errors.value = {};

    form.value = {
        year: experience.year,
        title: experience.title,
        institution: experience.institution,
        details: experience.details,
    };

    showForm.value = true;
}

// Close form
function closeForm() {
    showForm.value = false;
    editingId.value = null;
    errors.value = {};

    form.value = {
        year: '',
        title: '',
        institution: '',
        details: '',
    };
}

// Save or update experience
function saveExperience(data: ExperienceForm) {
    if (processing.value) {
        return;
    }

    processing.value = true;
    errors.value = {};

    const payload = {
        year: data.year,
        title: data.title,
        institution: data.institution,
        details: data.details,
    };

    const options = {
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
        router.put(
            `/admin/experience/${editingId.value}`,
            payload,
            options
        );
    } else {
        router.post(
            '/admin/experience',
            payload,
            options
        );
    }
}

// Delete experience
function deleteExperience(id: number) {
    if (processing.value) {
        return;
    }

    if (!confirm('Are you sure you want to delete this record?')) {
        return;
    }

    processing.value = true;

    router.delete(`/admin/experience/${id}`, {
        preserveScroll: true,

        onSuccess: () => {
            if (editingId.value === id) {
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
    <Head title="Manage Experience" />

    <div class="space-y-6 p-6">

        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">
                    Education & Experience
                </h1>

                <p class="text-muted-foreground">
                    Manage your education and experience records.
                </p>
            </div>

            <button
                type="button"
                :disabled="processing"
                class="rounded-lg bg-primary px-4 py-2 text-primary-foreground disabled:opacity-50"
                @click="addExperience"
            >
                + Add Experience
            </button>
        </div>

        <!-- Add / Edit Form -->
        <div
            v-if="showForm"
            class="rounded-xl border p-6"
        >
            <h2 class="mb-4 text-xl font-semibold">
                {{
                    editingId !== null
                        ? 'Edit Experience'
                        : 'Add Experience'
                }}
            </h2>

            <FormKit
                :key="editingId ?? 'new'"
                type="form"
                v-model="form"
                :actions="false"
                :input-errors="errors"
                @submit="saveExperience"
            >

                <!-- Year -->
                <FormKit
                    type="text"
                    name="year"
                    label="Year"
                    placeholder="Example: 2024 – Present"
                    validation="required|length:1,100"
                    input-class="w-full rounded-md border bg-transparent p-2"
                    outer-class="mb-4"
                />

                <!-- Title -->
                <FormKit
                    type="text"
                    name="title"
                    label="Education / Experience"
                    placeholder="Example: BS Information Technology"
                    validation="required|length:1,255"
                    input-class="w-full rounded-md border bg-transparent p-2"
                    outer-class="mb-4"
                />

                <!-- Institution -->
                <FormKit
                    type="text"
                    name="institution"
                    label="Institution"
                    placeholder="Example: Caraga State University"
                    validation="required|length:1,255"
                    input-class="w-full rounded-md border bg-transparent p-2"
                    outer-class="mb-4"
                />

                <!-- Details -->
                <FormKit
                    type="textarea"
                    name="details"
                    label="Details"
                    placeholder="Describe your education or experience."
                    validation="required|length:1,5000"
                    :rows="5"
                    input-class="w-full rounded-md border bg-transparent p-2"
                    outer-class="mb-4"
                />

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
                                    ? 'Update Experience'
                                    : 'Save Experience'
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

        <!-- Experience Table -->
        <div class="overflow-x-auto rounded-xl border">

            <table class="w-full text-left text-sm">

                <thead class="bg-muted">
                    <tr>
                        <th class="p-4">Year</th>
                        <th class="p-4">Education / Experience</th>
                        <th class="p-4">Institution</th>
                        <th class="p-4">Details</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <tr v-if="experiences.length === 0">
                        <td colspan="5" class="p-6 text-center">
                            No experience records available.
                        </td>
                    </tr>

                    <tr
                        v-for="experience in experiences"
                        :key="experience.id"
                        class="border-t"
                    >

                        <td class="whitespace-nowrap p-4">
                            {{ experience.year }}
                        </td>

                        <td class="p-4 font-medium">
                            {{ experience.title }}
                        </td>

                        <td class="p-4">
                            {{ experience.institution }}
                        </td>

                        <td class="max-w-md whitespace-pre-line break-words p-4">
                            {{ experience.details }}
                        </td>

                        <td class="p-4">
                            <div class="flex flex-wrap gap-2">

                                <button
                                    type="button"
                                    :disabled="processing"
                                    class="rounded-md bg-blue-600 px-3 py-1.5 text-white"
                                    @click="editExperience(experience)"
                                >
                                    Edit
                                </button>

                                <button
                                    type="button"
                                    :disabled="processing"
                                    class="rounded-md bg-red-600 px-3 py-1.5 text-white"
                                    @click="deleteExperience(experience.id)"
                                >
                                    Delete
                                </button>

                            </div>
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

        <!-- Total Records -->
        <p class="text-sm text-muted-foreground">
            Total Records: {{ experiences.length }}
        </p>

    </div>
</template>
