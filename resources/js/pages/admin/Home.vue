<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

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

const form = ref({
    full_name: props.profile.full_name,
    professional_title: props.profile.professional_title,
    introduction: props.profile.introduction,
});

const image = ref<File | null>(null);

const preview = ref(
    props.profile.profile_image
        ? `/storage/${props.profile.profile_image}`
        : ''
);

const processing = ref(false);
const recentlySuccessful = ref(false);

const errors = ref<Record<string, string[]>>({});

function selectImage(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];

    if (!file) return;

    image.value = file;

    const reader = new FileReader();

    reader.onload = () => {
        preview.value = String(reader.result);
    };

    reader.readAsDataURL(file);
}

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

    <div class="space-y-6 p-6">

        <div>
            <h1 class="text-2xl font-bold">
                Manage Home
            </h1>

            <p class="text-muted-foreground">
                Update your public portfolio profile.
            </p>
        </div>

        <div class="max-w-3xl rounded-xl border p-6">

            <!-- Profile Picture -->
            <div class="mb-6 space-y-3">

                <h2 class="font-semibold">
                    Profile Picture
                </h2>

                <img
                    v-if="preview"
                    :src="preview"
                    alt="Profile picture"
                    class="h-32 w-32 rounded-full object-cover"
                />

                <div
                    v-else
                    class="flex h-32 w-32 items-center
                           justify-center rounded-full bg-muted"
                >
                    No Image
                </div>

                <input
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="block w-full rounded-md border p-2"
                    @change="selectImage"
                />

                <p class="text-sm text-muted-foreground">
                    JPG, PNG or WEBP. Maximum 5 MB.
                </p>

                <p
                    v-for="error in errors.profile_image"
                    :key="error"
                    class="text-sm text-red-500"
                >
                    {{ error }}
                </p>
            </div>

            <!-- Profile Form -->
            <FormKit
                type="form"
                v-model="form"
                :actions="false"
                :input-errors="errors"
                @submit="saveHome"
            >
                <FormKit
                    type="text"
                    name="full_name"
                    label="Full Name"
                    validation="required|length:1,255"
                    input-class="w-full rounded-md border
                                 bg-transparent p-2"
                    outer-class="mb-4"
                />

                <FormKit
                    type="text"
                    name="professional_title"
                    label="Professional Title"
                    validation="required|length:1,255"
                    input-class="w-full rounded-md border
                                 bg-transparent p-2"
                    outer-class="mb-4"
                />

                <FormKit
                    type="textarea"
                    name="introduction"
                    label="Introduction"
                    validation="required|length:1,5000"
                    input-class="w-full rounded-md border
                                 bg-transparent p-2"
                    outer-class="mb-4"
                />

                <button
                    type="submit"
                    :disabled="processing"
                    class="rounded-lg bg-primary px-4 py-2
                           text-primary-foreground
                           disabled:opacity-50"
                >
                    {{ processing ? 'Saving...' : 'Save Changes' }}
                </button>

                <p
                    v-if="recentlySuccessful"
                    class="text-sm text-green-600"
                >
                    Changes saved successfully.
                </p>

            </FormKit>
        </div>
    </div>
</template>