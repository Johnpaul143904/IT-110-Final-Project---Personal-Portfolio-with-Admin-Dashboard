<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import ContactLinkManager from '@/components/ContactLinkManager.vue';

import {
    Contact,
    MapPin,
    Phone,
    Mail,
    Globe,
    Save,
    LoaderCircle,
    CheckCircle,
    Eye,
    Info,
} from '@lucide/vue';

interface Profile {
    address: string | null;
    phone: string | null;
    email: string | null;
    facebook: string | null;
}

interface ContactLink {
    id: number;
    platform: string;
    label: string;
    value: string;
    icon: string | null;
    is_active: boolean;
    sort_order: number;
}

const props = defineProps<{
    profile: Profile;
    contactLinks: ContactLink[];
}>();

// Contact information form
const form = useForm({
    address: props.profile.address ?? '',
    phone: props.profile.phone ?? '',
    email: props.profile.email ?? '',
    facebook: props.profile.facebook ?? '',
});

// Reusable input styles
const inputClass =
    'w-full rounded-lg border border-input bg-background ' +
    'px-4 py-3 text-sm outline-none transition ' +
    'focus:border-primary focus:ring-2 focus:ring-primary/20';

// Save contact information
function saveChanges() {
    if (form.processing) return;

    form.put('/admin/contact', {
        preserveScroll: true,
    });
}


</script>

<template>
    <Head title="Manage Contact" />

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
                    <Contact class="size-7" />
                </div>

                <div>

                    <h1 class="text-2xl font-bold sm:text-3xl">
                        Manage Contact
                    </h1>

                    <p class="mt-1 text-sm text-[#dceadf]">
                        Manage how visitors can connect with you.
                    </p>

                </div>

            </div>

        </section>


        <!-- ========================================
             CONTACT MANAGEMENT LAYOUT
        ========================================= -->

        <div
            class="grid grid-cols-1 items-start
            gap-6 xl:grid-cols-3"
        >

            <!-- ========================================
                 CONTACT INFORMATION FORM
            ========================================= -->

            <section
                class="min-w-0 rounded-xl
                border border-border bg-card
                text-card-foreground shadow-sm
                xl:col-span-2"
            >

                <!-- Card Header -->
                <div class="border-b p-5">

                    <div class="flex items-center gap-3">

                        <div
                            class="rounded-lg bg-primary/10
                            p-2.5 text-primary"
                        >
                            <Contact class="size-5" />
                        </div>

                        <div>

                            <h2 class="text-lg font-bold">
                                Contact Information
                            </h2>

                            <p class="text-sm text-muted-foreground">
                                Update your public contact details.
                            </p>

                        </div>

                    </div>

                </div>


                <!-- Contact Form -->
                <form
                    class="space-y-6 p-5 sm:p-6"
                    @submit.prevent="saveChanges"
                >

                    <!-- ========================================
                         ADDRESS
                    ========================================= -->

                    <div>

                        <label
                            for="address"
                            class="mb-2 flex items-center gap-2
                            text-sm font-semibold"
                        >
                            <MapPin class="size-4 text-primary" />

                            Address
                        </label>

                        <p class="mb-3 text-xs text-muted-foreground">
                            Enter the location you want to display
                            on your public portfolio.
                        </p>

                        <textarea
                            id="address"
                            v-model="form.address"
                            rows="3"
                            maxlength="500"
                            placeholder="Enter your address"
                            :disabled="form.processing"
                            :class="`${inputClass} resize-y`"
                        />

                        <div class="mt-1 flex justify-between gap-3">

                            <p class="text-sm text-destructive">
                                {{ form.errors.address }}
                            </p>

                            <p class="text-xs text-muted-foreground">
                                {{ form.address.length }} / 500
                            </p>

                        </div>

                    </div>


                    <!-- ========================================
                         PHONE NUMBER
                    ========================================= -->

                    <div>

                        <label
                            for="phone"
                            class="mb-2 flex items-center gap-2
                            text-sm font-semibold"
                        >
                            <Phone class="size-4 text-primary" />

                            Phone Number
                        </label>

                        <p class="mb-3 text-xs text-muted-foreground">
                            Enter your preferred contact number.
                        </p>

                        <input
                            id="phone"
                            v-model="form.phone"
                            type="tel"
                            maxlength="30"
                            placeholder="Enter your phone number"
                            autocomplete="tel"
                            :disabled="form.processing"
                            :class="inputClass"
                        />

                        <p
                            v-if="form.errors.phone"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.phone }}
                        </p>

                    </div>


                    <!-- ========================================
                         EMAIL ADDRESS
                    ========================================= -->

                    <div>

                        <label
                            for="email"
                            class="mb-2 flex items-center gap-2
                            text-sm font-semibold"
                        >
                            <Mail class="size-4 text-primary" />

                            Email Address
                        </label>

                        <p class="mb-3 text-xs text-muted-foreground">
                            Enter the email address visitors can use
                            to contact you.
                        </p>

                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            maxlength="255"
                            placeholder="you@example.com"
                            autocomplete="email"
                            :disabled="form.processing"
                            :class="inputClass"
                        />

                        <p
                            v-if="form.errors.email"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.email }}
                        </p>

                    </div>


                    <!-- ========================================
                         FACEBOOK USERNAME
                    ========================================= -->

                    <div>

                        <label
                            for="facebook"
                            class="mb-2 flex items-center gap-2
                            text-sm font-semibold"
                        >
                            <Globe class="size-4 text-primary" />

                            Facebook Username
                        </label>

                        <p class="mb-3 text-xs text-muted-foreground">
                            Enter the Facebook username you want
                            to display on your portfolio.
                        </p>

                        <input
                            id="facebook"
                            v-model="form.facebook"
                            type="text"
                            maxlength="255"
                            placeholder="Enter your Facebook username"
                            :disabled="form.processing"
                            :class="inputClass"
                        />

                        <p
                            v-if="form.errors.facebook"
                            class="mt-1 text-sm text-destructive"
                        >
                            {{ form.errors.facebook }}
                        </p>

                    </div>


                    <!-- Public Information Notice -->
                    <div
                        class="flex items-start gap-3
                        rounded-lg border border-primary/10
                        bg-primary/5 p-4"
                    >

                        <Info
                            class="mt-0.5 size-5 shrink-0
                            text-primary"
                        />

                        <div>

                            <p class="text-sm font-semibold text-primary">
                                Public Contact Information
                            </p>

                            <p
                                class="mt-1 text-xs leading-relaxed
                                text-muted-foreground"
                            >
                                These details will be visible to
                                portfolio visitors after saving.
                                Only include information you are
                                comfortable sharing publicly.
                            </p>

                        </div>

                    </div>


                    <!-- ========================================
                         SAVE BUTTON
                    ========================================= -->

                    <div
                        class="flex flex-wrap items-center
                        justify-end gap-3 border-t pt-5"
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
                                Contact information updated successfully!
                            </p>

                            <p class="text-xs opacity-80">
                                Your public portfolio has been updated.
                            </p>

                        </div>

                    </div>

                </form>

            </section>


            <!-- ========================================
                 LIVE CONTACT PREVIEW
            ========================================= -->

            <section
                class="min-w-0 overflow-hidden
                rounded-xl border border-border
                bg-card text-card-foreground shadow-sm"
            >

                <!-- Preview Header -->
                <div
                    class="flex flex-col items-center
                    gap-3 border-b bg-primary/5
                    p-6 text-center"
                >

                    <div
                        class="flex size-16 items-center
                        justify-center rounded-full
                        bg-primary/10 text-primary"
                    >
                        <Contact class="size-8" />
                    </div>

                    <div>

                        <h2 class="text-lg font-bold">
                            Contact Preview
                        </h2>

                        <p class="mt-1 text-xs text-muted-foreground">
                            Live preview of your contact details.
                        </p>

                    </div>

                    <div
                        class="inline-flex items-center gap-1.5
                        rounded-full bg-primary/10
                        px-3 py-1 text-xs font-medium text-primary"
                    >
                        <Eye class="size-3.5" />

                        Live Preview
                    </div>

                </div>


                <!-- Preview Content -->
                <div class="space-y-5 p-5">

                    <!-- Address Preview -->
                    <div class="flex items-start gap-3">

                        <div
                            class="flex size-10 shrink-0
                            items-center justify-center
                            rounded-lg bg-primary/10 text-primary"
                        >
                            <MapPin class="size-5" />
                        </div>

                        <div class="min-w-0 flex-1">

                            <p class="text-xs font-semibold">
                                Address
                            </p>

                            <p
                                class="mt-1 whitespace-pre-line
                                break-words text-sm
                                text-muted-foreground"
                            >
                                {{ form.address || 'No address provided' }}
                            </p>

                        </div>

                    </div>


                    <!-- Phone Preview -->
                    <div class="flex items-start gap-3">

                        <div
                            class="flex size-10 shrink-0
                            items-center justify-center
                            rounded-lg bg-primary/10 text-primary"
                        >
                            <Phone class="size-5" />
                        </div>

                        <div class="min-w-0 flex-1">

                            <p class="text-xs font-semibold">
                                Phone Number
                            </p>

                            <p
                                class="mt-1 break-words text-sm
                                text-muted-foreground"
                            >
                                {{ form.phone || 'No phone number provided' }}
                            </p>

                        </div>

                    </div>


                    <!-- Email Preview -->
                    <div class="flex items-start gap-3">

                        <div
                            class="flex size-10 shrink-0
                            items-center justify-center
                            rounded-lg bg-primary/10 text-primary"
                        >
                            <Mail class="size-5" />
                        </div>

                        <div class="min-w-0 flex-1">

                            <p class="text-xs font-semibold">
                                Email Address
                            </p>

                            <p
                                class="mt-1 break-all text-sm
                                text-muted-foreground"
                            >
                                {{ form.email || 'No email provided' }}
                            </p>

                        </div>

                    </div>


                    <!-- Facebook Preview -->
                    <div class="flex items-start gap-3">

                        <div
                            class="flex size-10 shrink-0
                            items-center justify-center
                            rounded-lg bg-primary/10 text-primary"
                        >
                            <Globe class="size-5" />
                        </div>

                        <div class="min-w-0 flex-1">

                            <p class="text-xs font-semibold">
                                Facebook
                            </p>

                            <p
                                class="mt-1 break-all text-sm
                                text-muted-foreground"
                            >
                                {{ form.facebook || 'No Facebook username provided' }}
                            </p>

                        </div>

                    </div>

                </div>


                <!-- Preview Footer -->
                <div class="border-t bg-muted/30 p-5">

                    <div
                        v-if="form.isDirty"
                        class="mb-3 flex items-start gap-2
                        text-xs text-muted-foreground"
                    >

                        <Info class="size-4 shrink-0 text-primary" />

                        You have unsaved changes.
                        Click Save Changes to publish them.

                    </div>

                    <a
                        href="/#contact"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex w-full items-center
                        justify-center gap-2 rounded-lg
                        bg-primary/10 px-4 py-2.5
                        text-sm font-semibold text-primary
                        transition-colors hover:bg-primary
                        hover:text-primary-foreground"
                    >
                        <Eye class="size-4" />

                        View Public Contact
                    </a>

                </div>

            </section>

        </div>

        <!-- CONTACT AND SOCIAL LINKS MANAGEMENT -->

        <ContactLinkManager
            :contact-links="props.contactLinks"
        />

    </div>
</template>