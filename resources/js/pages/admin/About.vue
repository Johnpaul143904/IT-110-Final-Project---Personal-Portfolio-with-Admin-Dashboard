
<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import HobbyManager from '@/components/HobbyManager.vue';

interface Profile {
    about_me: string | null;
    goals: string | null;
    personal_background: string | null;
}

interface Hobby {
    id: number;
    name: string;
    icon: string;
}

const props = defineProps<{
    profile: Profile;
    hobbies: Hobby[];
}>();

const form = useForm({
    about_me: props.profile.about_me ?? '',
    goals: props.profile.goals ?? '',
    personal_background: props.profile.personal_background ?? '',
});

function saveChanges() {
    form.put('/admin/about', {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Manage About Me" />

    <div class="p-6">
        <h1 class="text-2xl font-bold">
            Manage About Me
        </h1>

        <p class="mb-6 text-muted-foreground">
            Update your public portfolio information.
        </p>

        <div class="max-w-4xl space-y-6">

            <!-- About Me Form -->
            <form
                @submit.prevent="saveChanges"
                class="space-y-6 rounded-xl border p-6"
            >
                <!-- Biography -->
                <div>
                    <label class="font-medium">
                        Personal Biography
                    </label>

                    <textarea
                        v-model="form.about_me"
                        rows="2"
                        class="mt-2 w-full rounded-lg border p-3"
                    />

                    <p class="text-sm text-red-500">
                        {{ form.errors.about_me }}
                    </p>
                </div>

                <!-- Goals -->
                <div>
                    <label class="font-medium">
                        Goals
                    </label>

                    <textarea
                        v-model="form.goals"
                        rows="2"
                        class="mt-2 w-full rounded-lg border p-3"
                    />

                    <p class="text-sm text-red-500">
                        {{ form.errors.goals }}
                    </p>
                </div>

                <!-- Background -->
                <div>
                    <label class="font-medium">
                        Personal Background
                    </label>

                    <textarea
                        v-model="form.personal_background"
                        rows="2"
                        class="mt-2 w-full rounded-lg border p-3"
                    />

                    <p class="text-sm text-red-500">
                        {{ form.errors.personal_background }}
                    </p>
                </div>

                <!-- Save Button -->
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-black px-5 py-3
                           text-white disabled:opacity-50"
                >
                    {{ form.processing
                        ? 'Saving...'
                        : 'Save Changes' }}
                </button>

                <p
                    v-if="form.recentlySuccessful"
                    class="text-sm text-green-600"
                >
                    Changes saved successfully.
                </p>
            </form>

            <!-- Hobbies CRUD -->
            <HobbyManager :hobbies="props.hobbies" />

        </div>
    </div>
</template>
