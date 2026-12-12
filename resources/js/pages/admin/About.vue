<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';

import {
    UserRound,
    BookOpen,
    Target,
    GraduationCap,
    Save,
    LoaderCircle,
    CheckCircle,
} from '@lucide/vue';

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

// Save personal information
function saveChanges() {
    form.put('/admin/about', {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Manage About Me" />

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
                    <UserRound class="size-7" />
                </div>

                <div>
                    <h1 class="text-2xl font-bold sm:text-3xl">
                        Manage About Me
                    </h1>

                    <p class="mt-1 text-sm text-[#dceadf]">
                        Manage your background, goals,
                        and personal interests.
                    </p>
                </div>

            </div>

        </section>


        <!-- ========================================
             PERSONAL INFORMATION CARD
        ========================================= -->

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
                        <BookOpen class="size-5" />
                    </div>

                    <div>
                        <h2 class="text-lg font-bold">
                            Personal Information
                        </h2>

                        <p class="text-sm text-muted-foreground">
                            Update the information displayed
                            in your About Me section.
                        </p>
                    </div>

                </div>

            </div>


            <!-- About Me Form -->
            <form
                class="space-y-6 p-5 sm:p-6"
                @submit.prevent="saveChanges"
            >

                <!-- Personal Biography -->
                <div>

                    <label
                        for="about_me"
                        class="mb-2 flex items-center gap-2
                        text-sm font-semibold"
                    >
                        <UserRound class="size-4 text-primary" />

                        Personal Biography
                    </label>

                    <p class="mb-3 text-xs text-muted-foreground">
                        Introduce yourself to your portfolio visitors.
                    </p>

                    <textarea
                        id="about_me"
                        v-model="form.about_me"
                        rows="4"
                        maxlength="5000"
                        placeholder="Tell visitors about yourself..."
                        :disabled="form.processing"
                        class="w-full resize-y rounded-lg
                        border border-input bg-background
                        px-4 py-3 text-sm outline-none
                        transition focus:border-primary
                        focus:ring-2 focus:ring-primary/20"
                    />

                    <div class="mt-1 flex justify-between gap-3">

                        <p class="text-sm text-destructive">
                            {{ form.errors.about_me }}
                        </p>

                        <p class="text-xs text-muted-foreground">
                            {{ form.about_me.length }} / 5000
                        </p>

                    </div>

                </div>


                <!-- Personal Background -->
                <div>

                    <label
                        for="personal_background"
                        class="mb-2 flex items-center gap-2
                        text-sm font-semibold"
                    >
                        <GraduationCap class="size-4 text-primary" />

                        Personal Background
                    </label>

                    <p class="mb-3 text-xs text-muted-foreground">
                        Describe your education, background,
                        and personal journey.
                    </p>

                    <textarea
                        id="personal_background"
                        v-model="form.personal_background"
                        rows="4"
                        maxlength="5000"
                        placeholder="Describe your personal background..."
                        :disabled="form.processing"
                        class="w-full resize-y rounded-lg
                        border border-input bg-background
                        px-4 py-3 text-sm outline-none
                        transition focus:border-primary
                        focus:ring-2 focus:ring-primary/20"
                    />

                    <div class="mt-1 flex justify-between gap-3">

                        <p class="text-sm text-destructive">
                            {{ form.errors.personal_background }}
                        </p>

                        <p class="text-xs text-muted-foreground">
                            {{ form.personal_background.length }} / 5000
                        </p>

                    </div>

                </div>


                <!-- Goals -->
                <div>

                    <label
                        for="goals"
                        class="mb-2 flex items-center gap-2
                        text-sm font-semibold"
                    >
                        <Target class="size-4 text-primary" />

                        Goals
                    </label>

                    <p class="mb-3 text-xs text-muted-foreground">
                        Share your future plans and career aspirations.
                    </p>

                    <textarea
                        id="goals"
                        v-model="form.goals"
                        rows="4"
                        maxlength="5000"
                        placeholder="Describe your personal and career goals..."
                        :disabled="form.processing"
                        class="w-full resize-y rounded-lg
                        border border-input bg-background
                        px-4 py-3 text-sm outline-none
                        transition focus:border-primary
                        focus:ring-2 focus:ring-primary/20"
                    />

                    <div class="mt-1 flex justify-between gap-3">

                        <p class="text-sm text-destructive">
                            {{ form.errors.goals }}
                        </p>

                        <p class="text-xs text-muted-foreground">
                            {{ form.goals.length }} / 5000
                        </p>

                    </div>

                </div>


                <!-- Form Footer -->
                <div
                    class="flex flex-wrap items-center
                    justify-end gap-4 border-t pt-5"
                >

                    <button
                        type="submit"
                        :disabled="form.processing"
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
                            v-if="form.processing"
                            class="size-4 animate-spin"
                        />

                        <Save
                            v-else
                            class="size-4"
                        />

                        {{
                            form.processing
                                ? 'Saving...'
                                : 'Save Changes'
                        }}

                    </button>

                </div>


                <!-- Success Notification -->
                <div
                    v-if="form.recentlySuccessful"
                    role="status"
                    class="flex items-center gap-3
                    rounded-lg border border-primary/20
                    bg-primary/10 p-4 text-primary"
                >

                    <CheckCircle class="size-5 shrink-0" />

                    <div>

                        <p class="text-sm font-semibold">
                            Changes saved successfully.
                        </p>

                        <p class="text-xs opacity-80">
                            Your About Me section has been updated.
                        </p>

                    </div>

                </div>

            </form>

        </section>


        <!-- ========================================
             HOBBIES MANAGEMENT
        ========================================= -->

        <HobbyManager :hobbies="props.hobbies" />

    </div>
</template>