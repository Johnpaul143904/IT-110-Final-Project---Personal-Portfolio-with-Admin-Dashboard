<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

import {
    GraduationCap,
    CalendarDays,
    Building2,
    Plus,
    Pencil,
    Trash2,
    Save,
    X,
    LoaderCircle,
} from '@lucide/vue';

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

// Form state
const showForm = ref(false);
const editingId = ref<number | null>(null);
const processing = ref(false);
const errors = ref<Record<string, string[]>>({});

// Experience form
const form = ref<ExperienceForm>({
    year: '',
    title: '',
    institution: '',
    details: '',
});

// Reusable FormKit styles
const inputClass =
    'w-full rounded-lg border border-input bg-background ' +
    'px-4 py-3 text-sm outline-none transition ' +
    'focus:border-primary focus:ring-2 focus:ring-primary/20';

const labelClass =
    'mb-2 block text-sm font-semibold';

const messageClass =
    'mt-1 text-xs text-destructive';

// Reset form
function resetForm() {
    editingId.value = null;
    errors.value = {};

    form.value = {
        year: '',
        title: '',
        institution: '',
        details: '',
    };
}

// Open Add Experience form
function addExperience() {
    resetForm();
    showForm.value = true;
}

// Open Edit Experience form
function editExperience(experience: Experience) {
    resetForm();

    editingId.value = experience.id;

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
    resetForm();
}

// Save or update experience
function saveExperience(data: ExperienceForm) {
    if (processing.value) return;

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
function deleteExperience(experience: Experience) {
    if (processing.value) return;

    if (!confirm(`Delete "${experience.title}"?`)) {
        return;
    }

    processing.value = true;

    router.delete(`/admin/experience/${experience.id}`, {
        preserveScroll: true,

        onSuccess: () => {
            if (editingId.value === experience.id) {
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
                    <GraduationCap class="size-7" />
                </div>

                <div>

                    <h1 class="text-2xl font-bold sm:text-3xl">
                        Education & Experience
                    </h1>

                    <p class="mt-1 text-sm text-[#dceadf]">
                        Manage your academic journey and
                        professional experience.
                    </p>

                </div>

            </div>

        </section>


        <!-- ========================================
             EXPERIENCE MANAGEMENT CARD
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
                        <GraduationCap class="size-5" />
                    </div>

                    <div>

                        <h2 class="text-lg font-bold">
                            Experience Records
                        </h2>

                        <p class="text-sm text-muted-foreground">
                            Manage your education and experience.
                        </p>

                    </div>

                </div>

                <!-- Add Experience Button -->
                <button
                    type="button"
                    :disabled="processing"
                    class="inline-flex items-center gap-2
                    rounded-lg bg-primary px-4 py-2.5
                    text-sm font-semibold
                    text-primary-foreground
                    transition-colors hover:bg-primary/90
                    disabled:opacity-50"
                    @click="addExperience"
                >
                    <Plus class="size-4" />

                    Add Experience
                </button>

            </div>


            <!-- ========================================
                 ADD AND EDIT EXPERIENCE FORM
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
                                            ? 'Edit Experience'
                                            : 'Add New Experience'
                                    }}
                                </h3>

                                <p class="text-xs text-muted-foreground">
                                    Enter your experience details below.
                                </p>

                            </div>

                        </div>

                        <!-- Close Form Button -->
                        <button
                            type="button"
                            aria-label="Close experience form"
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


                    <!-- FormKit Experience Form -->
                    <FormKit
                        :key="editingId ?? 'new'"
                        type="form"
                        v-model="form"
                        :actions="false"
                        :input-errors="errors"
                        @submit="saveExperience"
                    >

                        <div class="space-y-6">

                            <!-- Year and Institution -->
                            <div
                                class="grid grid-cols-1
                                gap-5 md:grid-cols-2"
                            >

                                <!-- Year -->
                                <FormKit
                                    type="text"
                                    name="year"
                                    label="Year / Period"
                                    placeholder="e.g. 2024 – Present"
                                    validation="required|length:1,100"
                                    :disabled="processing"
                                    :label-class="labelClass"
                                    :input-class="inputClass"
                                    :message-class="messageClass"
                                />

                                <!-- Institution -->
                                <FormKit
                                    type="text"
                                    name="institution"
                                    label="Institution"
                                    placeholder="e.g. Caraga State University"
                                    validation="required|length:1,255"
                                    :disabled="processing"
                                    :label-class="labelClass"
                                    :input-class="inputClass"
                                    :message-class="messageClass"
                                />

                            </div>


                            <!-- Education / Experience Title -->
                            <FormKit
                                type="text"
                                name="title"
                                label="Education / Experience"
                                placeholder="e.g. BS Information Technology"
                                validation="required|length:1,255"
                                :disabled="processing"
                                :label-class="labelClass"
                                :input-class="inputClass"
                                :message-class="messageClass"
                            />


                            <!-- Experience Details -->
                            <div>

                                <FormKit
                                    type="textarea"
                                    name="details"
                                    label="Details"
                                    placeholder="Describe your education, achievements, or experience..."
                                    validation="required|length:1,5000"
                                    :rows="5"
                                    :disabled="processing"
                                    :label-class="labelClass"
                                    :input-class="`${inputClass} resize-y`"
                                    :message-class="messageClass"
                                />

                                <!-- Character Counter -->
                                <p
                                    class="mt-1 text-right
                                    text-xs text-muted-foreground"
                                >
                                    {{ form.details?.length || 0 }}
                                    / 5000 characters
                                </p>

                            </div>


                            <!-- Information Note -->
                            <div
                                class="rounded-lg bg-primary/5
                                p-4 text-sm text-muted-foreground"
                            >
                                Saved records will appear in the
                                Education & Experience section
                                of your public portfolio.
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
                                            ? 'Update Experience'
                                            : 'Save Experience'
                                }}

                            </button>

                        </div>

                    </FormKit>

                </div>

            </div>


            <!-- ========================================
                 EXPERIENCE TIMELINE
            ========================================= -->

            <div
                v-if="experiences.length > 0"
                class="p-4 sm:p-6"
            >

                <div
                    class="relative space-y-6
                    before:absolute before:bottom-5
                    before:left-5 before:top-5
                    before:w-0.5 before:bg-primary/20"
                >

                    <!-- Timeline Record -->
                    <div
                        v-for="experience in experiences"
                        :key="experience.id"
                        class="relative flex items-start
                        gap-3 sm:gap-5"
                    >

                        <!-- Timeline Icon -->
                        <div
                            class="relative z-10 flex size-10
                            shrink-0 items-center justify-center
                            rounded-full border-4 border-card
                            bg-primary text-primary-foreground"
                        >
                            <GraduationCap class="size-4" />
                        </div>


                        <!-- Experience Card -->
                        <article
                            class="min-w-0 flex-1 rounded-xl
                            border border-border bg-card
                            shadow-sm transition-shadow
                            hover:shadow-md"
                        >

                            <!-- Record Information -->
                            <div class="space-y-3 p-4 sm:p-5">

                                <!-- Year Label -->
                                <div>

                                    <span
                                        class="inline-flex max-w-full
                                        items-center gap-2 rounded-full
                                        bg-primary/10 px-3 py-1.5
                                        text-xs font-semibold text-primary"
                                    >

                                        <CalendarDays
                                            class="size-3.5 shrink-0"
                                        />

                                        <span class="break-words">
                                            {{ experience.year }}
                                        </span>

                                    </span>

                                </div>


                                <!-- Experience Title -->
                                <h3
                                    class="break-words text-lg
                                    font-bold leading-tight"
                                >
                                    {{ experience.title }}
                                </h3>


                                <!-- Institution -->
                                <div
                                    class="flex items-start gap-2
                                    text-sm font-medium
                                    text-muted-foreground"
                                >

                                    <Building2
                                        class="mt-0.5 size-4
                                        shrink-0 text-primary"
                                    />

                                    <span class="break-words">
                                        {{ experience.institution }}
                                    </span>

                                </div>


                                <!-- Experience Details -->
                                <p
                                    class="whitespace-pre-line
                                    break-words text-sm
                                    leading-relaxed
                                    text-muted-foreground"
                                >
                                    {{ experience.details }}
                                </p>

                            </div>


                            <!-- Record Actions -->
                            <div
                                class="flex flex-wrap items-center
                                justify-end gap-2 border-t
                                bg-muted/20 px-4 py-3 sm:px-5"
                            >

                                <!-- Edit Button -->
                                <button
                                    type="button"
                                    :disabled="processing"
                                    class="inline-flex items-center
                                    gap-2 rounded-lg bg-primary/10
                                    px-3 py-2 text-xs font-semibold
                                    text-primary transition-colors
                                    hover:bg-primary
                                    hover:text-primary-foreground
                                    disabled:opacity-50"
                                    @click="editExperience(experience)"
                                >
                                    <Pencil class="size-4" />

                                    Edit
                                </button>


                                <!-- Delete Button -->
                                <button
                                    type="button"
                                    :disabled="processing"
                                    class="inline-flex items-center
                                    gap-2 rounded-lg bg-destructive/10
                                    px-3 py-2 text-xs font-semibold
                                    text-destructive transition-colors
                                    hover:bg-destructive
                                    hover:text-white
                                    disabled:opacity-50"
                                    @click="deleteExperience(experience)"
                                >
                                    <Trash2 class="size-4" />

                                    Delete
                                </button>

                            </div>

                        </article>

                    </div>

                </div>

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
                    <GraduationCap class="size-10" />
                </div>

                <div>

                    <h3 class="text-lg font-bold">
                        No experience records yet
                    </h3>

                    <p
                        class="mt-1 max-w-sm text-sm
                        text-muted-foreground"
                    >
                        Add your education, achievements,
                        and professional experiences
                        to showcase your journey.
                    </p>

                </div>

                <button
                    type="button"
                    :disabled="processing"
                    class="inline-flex items-center gap-2
                    rounded-lg bg-primary px-4 py-2.5
                    text-sm font-semibold
                    text-primary-foreground
                    transition-colors hover:bg-primary/90
                    disabled:opacity-50"
                    @click="addExperience"
                >
                    <Plus class="size-4" />

                    Add First Experience
                </button>

            </div>


            <!-- ========================================
                 EXPERIENCE FOOTER
            ========================================= -->

            <div
                class="border-t bg-muted/30
                px-5 py-4 text-sm text-muted-foreground"
            >

                Total records:

                <span class="font-semibold text-primary">
                    {{ experiences.length }}
                </span>

            </div>

        </section>

    </div>
</template>