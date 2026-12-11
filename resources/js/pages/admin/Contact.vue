<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';

interface Profile {
    address: string | null;
    phone: string | null;
    email: string | null;
    facebook: string | null;
}

const props = defineProps<{
    profile: Profile;
}>();

const form = useForm({
    address: props.profile.address ?? '',
    phone: props.profile.phone ?? '',
    email: props.profile.email ?? '',
    facebook: props.profile.facebook ?? '',
});

function saveChanges() {
    form.put('/admin/contact', {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Manage Contact" />

    <div class="p-6">

        <h1 class="text-2xl font-bold">
            Manage Contact
        </h1>

        <p class="mb-6 text-muted-foreground">
            Update your public portfolio contact information.
        </p>

        <form
            @submit.prevent="saveChanges"
            class="max-w-4xl space-y-6 rounded-xl border p-6"
        >

            <!-- Address -->
            <div>
                <label class="block font-medium">
                    Address
                </label>

                <textarea
                    v-model="form.address"
                    rows="2"
                    class="mt-2 w-full rounded-lg border bg-background p-3"
                    placeholder="Enter your address"
                />

                <p class="text-sm text-red-500">
                    {{ form.errors.address }}
                </p>
            </div>

            <!-- Phone Number -->
            <div>
                <label class="block font-medium">
                    Phone Number
                </label>

                <input
                    v-model="form.phone"
                    type="tel"
                    class="mt-2 w-full rounded-lg border bg-background p-3"
                    placeholder="Enter your phone number"
                />

                <p class="text-sm text-red-500">
                    {{ form.errors.phone }}
                </p>
            </div>

            <!-- Email -->
            <div>
                <label class="block font-medium">
                    Email Address
                </label>

                <input
                    v-model="form.email"
                    type="email"
                    class="mt-2 w-full rounded-lg border bg-background p-3"
                    placeholder="Enter your email address"
                />

                <p class="text-sm text-red-500">
                    {{ form.errors.email }}
                </p>
            </div>

            <!-- Facebook -->
            <div>
                <label class="block font-medium">
                    Facebook Username
                </label>

                <input
                    v-model="form.facebook"
                    type="text"
                    class="mt-2 w-full rounded-lg border bg-background p-3"
                    placeholder="Enter your Facebook username"
                />

                <p class="text-sm text-red-500">
                    {{ form.errors.facebook }}
                </p>
            </div>

            <!-- Save Button -->
            <button
                type="submit"
                :disabled="form.processing"
                class="rounded-lg bg-primary px-5 py-3 text-primary-foreground disabled:opacity-50"
            >
                {{ form.processing
                    ? 'Saving...'
                    : 'Save Changes' }}
            </button>

            <p
                v-if="form.recentlySuccessful"
                class="text-sm text-green-600"
            >
                Contact information updated successfully!
            </p>

        </form>
    </div>
</template>