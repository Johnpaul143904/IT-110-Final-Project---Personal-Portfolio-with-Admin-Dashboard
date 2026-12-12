<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

import {
    House,
    UserRound,
    Upload,
    Save,
    CheckCircle,
    Image,
    LoaderCircle,
} from '@lucide/vue';

interface Profile {
    id: number;
    full_name: string;
    professional_title: string;
    introduction: string;
    profile_image: string | null;
}

const props = defineProps<{
    profile: Profile;
}>();

// Profile form data
const form = ref({
    full_name: props.profile.full_name,
    professional_title: props.profile.professional_title,
    introduction: props.profile.introduction,
});

// Image upload and preview
const image = ref<File | null>(null);

const preview = ref(
    props.profile.profile_image
        ? `/storage/${props.profile.profile_image}`
        : ''
);

const fileInput = ref<HTMLInputElement | null>(null);

// Form status
const processing = ref(false);
const recentlySuccessful = ref(false);

const errors = ref<Record<string, string[]>>({});

// Select profile image
function selectImage(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];

    if (!file) return;

    image.value = file;
    recentlySuccessful.value = false;

    const reader = new FileReader();

    reader.onload = () => {
        preview.value = String(reader.result);
    };

    reader.readAsDataURL(file);
}

// Save profile information
function saveHome() {
    processing.value = true;
    recentlySuccessful.value = false;
    errors.value = {};

    router.post('/admin/home', {
        _method: 'PUT',
        ...form.value,
        profile_image: image.value,
    }, {
        forceFormData: true,
        preserveScroll: true,

        onSuccess: () => {
            image.value = null;
            recentlySuccessful.value = true;

            if (fileInput.value) {
                fileInput.value.value = '';
            }
        },

        onError: (validationErrors) => {
            errors.value = Object.fromEntries(
                Object.entries(validationErrors).map(
                    ([field, message]) => [
                        field,
                        Array.isArray(message)
                            ? message
                            : [message]
                    ]
                )
            );
        },

        onFinish: () => {
            processing.value = false;
        },
    });
}
</script>

<template>
    <Head title="Manage Home" />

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
                    <House class="size-7" />
                </div>

                <div>

                    <h1 class="text-2xl font-bold sm:text-3xl">
                        Manage Home
                    </h1>

                    <p class="mt-1 text-sm text-[#dceadf]">
                        Customize your public portfolio profile.
                    </p>

                </div>

            </div>

        </section>


        <!-- ========================================
             PROFILE MANAGEMENT
        ========================================= -->

        <div
            class="grid grid-cols-1 items-start
            gap-6 xl:grid-cols-3"
        >

            <!-- PROFILE PICTURE CARD -->

            <section
                class="rounded-xl border border-border
                bg-card text-card-foreground shadow-sm"
            >

                <!-- Card Header -->
                <div class="border-b p-5">

                    <div class="flex items-center gap-3">

                        <div
                            class="rounded-lg bg-primary/10
                            p-2.5 text-primary"
                        >
                            <Image class="size-5" />
                        </div>

                        <div>
                            <h2 class="font-bold">
                                Profile Picture
                            </h2>

                            <p class="text-xs text-muted-foreground">
                                Your public profile photo.
                            </p>
                        </div>

                    </div>

                </div>

                <!-- Image Preview -->
                <div
                    class="flex flex-col items-center
                    gap-4 p-6 text-center"
                >

                    <img
                        v-if="preview"
                        :src="preview"
                        alt="Profile picture"
                        class="size-40 rounded-full border-4
                        border-primary/20 object-cover shadow-md"
                    />

                    <div
                        v-else
                        class="flex size-40 items-center
                        justify-center rounded-full
                        border-4 border-primary/20
                        bg-primary/10 text-primary"
                    >
                        <UserRound class="size-16" />
                    </div>

                    <!-- Dynamic Profile Name -->
                    <div>
                        <p class="font-semibold">
                            {{ form.full_name }}
                        </p>

                        <p class="text-sm text-muted-foreground">
                            {{ form.professional_title }}
                        </p>
                    </div>

                    <!-- Hidden File Input -->
                    <input
                        ref="fileInput"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="hidden"
                        :disabled="processing"
                        @change="selectImage"
                    />

                    <!-- Custom Upload Button -->
                    <button
                        type="button"
                        :disabled="processing"
                        class="inline-flex w-full items-center
                        justify-center gap-2 rounded-lg
                        border border-primary/20
                        bg-primary/10 px-4 py-2.5
                        text-sm font-semibold text-primary
                        transition-colors hover:bg-primary
                        hover:text-primary-foreground
                        disabled:opacity-50"
                        @click="fileInput?.click()"
                    >
                        <Upload class="size-4" />

                        Choose Image
                    </button>

                    <!-- Selected Filename -->
                    <p
                        v-if="image"
                        class="max-w-full break-all
                        text-xs font-medium text-primary"
                    >
                        Selected: {{ image.name }}
                    </p>

                    <p class="text-xs text-muted-foreground">
                        JPG, PNG or WEBP. Maximum 5 MB.
                    </p>

                    <!-- Image Validation Errors -->
                    <p
                        v-for="error in errors.profile_image"
                        :key="error"
                        class="text-sm text-destructive"
                    >
                        {{ error }}
                    </p>

                </div>

                <!-- Upload Reminder -->
                <div
                    class="border-t bg-muted/50
                    px-5 py-4 text-xs text-muted-foreground"
                >
                    Your selected image will be uploaded when
                    you click Save Changes.
                </div>

            </section>


            <!-- PROFILE INFORMATION CARD -->

            <section
                class="min-w-0 rounded-xl border border-border
                bg-card text-card-foreground shadow-sm
                xl:col-span-2"
            >

                <!-- Card Header -->
                <div class="border-b p-5">

                    <div class="flex items-center gap-3">

                        <div
                            class="rounded-lg bg-primary/10
                            p-2.5 text-primary"
                        >
                            <UserRound class="size-5" />
                        </div>

                        <div>

                            <h2 class="text-lg font-bold">
                                Profile Information
                            </h2>

                            <p class="text-sm text-muted-foreground">
                                Update your personal details
                                and introduction.
                            </p>

                        </div>

                    </div>

                </div>


                <!-- Profile Form -->
                <div class="p-5 sm:p-6">

                    <FormKit
                        type="form"
                        v-model="form"
                        :actions="false"
                        :input-errors="errors"
                        @submit="saveHome"
                    >

                        <!-- Full Name -->
                        <FormKit
                            type="text"
                            name="full_name"
                            label="Full Name"
                            placeholder="Enter your full name"
                            validation="required|length:1,255"
                            :disabled="processing"
                            label-class="mb-2 block text-sm font-semibold"
                            input-class="w-full rounded-lg border
                            border-input bg-background px-4 py-3
                            text-sm outline-none transition
                            focus:border-primary focus:ring-2
                            focus:ring-primary/20"
                            outer-class="mb-6"
                            message-class="mt-1 text-xs text-destructive"
                        />

                        <!-- Professional Title -->
                        <FormKit
                            type="text"
                            name="professional_title"
                            label="Professional Title"
                            placeholder="Enter your professional title"
                            validation="required|length:1,255"
                            :disabled="processing"
                            label-class="mb-2 block text-sm font-semibold"
                            input-class="w-full rounded-lg border
                            border-input bg-background px-4 py-3
                            text-sm outline-none transition
                            focus:border-primary focus:ring-2
                            focus:ring-primary/20"
                            outer-class="mb-6"
                            message-class="mt-1 text-xs text-destructive"
                        />

                        <!-- Introduction -->
                        <FormKit
                            type="textarea"
                            name="introduction"
                            label="Introduction"
                            placeholder="Write a short introduction..."
                            validation="required|length:1,5000"
                            :disabled="processing"
                            :rows="6"
                            label-class="mb-2 block text-sm font-semibold"
                            input-class="w-full resize-y rounded-lg
                            border border-input bg-background
                            px-4 py-3 text-sm outline-none
                            transition focus:border-primary
                            focus:ring-2 focus:ring-primary/20"
                            outer-class="mb-2"
                            message-class="mt-1 text-xs text-destructive"
                        />

                        <!-- Character Counter -->
                        <p
                            class="mb-6 text-right
                            text-xs text-muted-foreground"
                        >
                            {{ form.introduction?.length || 0 }}
                            / 5000 characters
                        </p>


                        <!-- Form Footer -->
                        <div
                            class="flex flex-wrap items-center
                            justify-end gap-4 border-t pt-5"
                        >

                            <button
                                type="submit"
                                :disabled="processing"
                                class="inline-flex items-center
                                justify-center gap-2 rounded-lg
                                bg-primary px-5 py-3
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
                                        : 'Save Changes'
                                }}

                            </button>

                        </div>


                        <!-- Success Notification -->
                        <div
                            v-if="recentlySuccessful"
                            role="status"
                            class="mt-5 flex items-center gap-3
                            rounded-lg border border-primary/20
                            bg-primary/10 p-4 text-primary"
                        >

                            <CheckCircle class="size-5 shrink-0" />

                            <div>

                                <p class="text-sm font-semibold">
                                    Changes saved successfully.
                                </p>

                                <p class="text-xs opacity-80">
                                    Your public portfolio has been updated.
                                </p>

                            </div>

                        </div>

                    </FormKit>

                </div>

            </section>

        </div>

    </div>
</template>