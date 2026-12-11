
<script setup lang="ts">
import { ref, onBeforeUnmount } from 'vue';
import { useForm, router } from '@inertiajs/vue3';

interface Hobby {
    id: number;
    name: string;
    icon: string;
}

defineProps<{
    hobbies: Hobby[];
}>();

const showForm = ref(false);
const editingId = ref<number | null>(null);
const preview = ref('');
let objectUrl: string | null = null;

const form = useForm({
    name: '',
    icon: null as File | null,
    _method: 'POST',
});

function clearPreview() {
    if (objectUrl) {
        URL.revokeObjectURL(objectUrl);
        objectUrl = null;
    }

    preview.value = '';
}

function resetForm() {
    form.reset();
    form.clearErrors();
    editingId.value = null;
    clearPreview();
}

function openAddForm() {
    resetForm();
    showForm.value = true;
}

function openEditForm(hobby: Hobby) {
    resetForm();

    editingId.value = hobby.id;
    form.name = hobby.name;
    form._method = 'PUT';
    preview.value = hobby.icon;

    showForm.value = true;
}

function handleIconChange(event: Event) {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];

    if (!file) return;

    clearPreview();

    form.icon = file;
    objectUrl = URL.createObjectURL(file);
    preview.value = objectUrl;
}

function closeForm() {
    showForm.value = false;
    resetForm();
}

function submitForm() {
    if (editingId.value !== null) {
        form._method = 'PUT';

        form.post(`/admin/hobbies/${editingId.value}`, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => closeForm(),
        });
    } else {
        form._method = 'POST';

        form.post('/admin/hobbies', {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => closeForm(),
        });
    }
}

function deleteHobby(hobby: Hobby) {
    if (!confirm(`Delete "${hobby.name}"?`)) return;

    router.delete(`/admin/hobbies/${hobby.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (editingId.value === hobby.id) {
                closeForm();
            }
        },
    });
}

onBeforeUnmount(clearPreview);
</script>

<template>
    <section class="rounded-xl border p-6">

        <!-- Header -->
        <div class="mb-5 flex flex-wrap items-center
                    justify-between gap-3">

            <h2 class="text-xl font-semibold">
                Hobbies and Interests
            </h2>

            <button
                type="button"
                @click="openAddForm"
                class="rounded-lg bg-blue-600 px-4 py-2
                       text-sm font-medium text-white
                       hover:bg-blue-700"
            >
                + Add Hobby
            </button>
        </div>

        <!-- Add and Edit Form -->
        <form
            v-if="showForm"
            :key="editingId ?? 'new'"
            @submit.prevent="submitForm"
            class="mb-6 space-y-4 rounded-lg border p-4"
        >
            <h3 class="text-lg font-semibold">
                {{ editingId !== null
                    ? 'Edit Hobby'
                    : 'Add New Hobby' }}
            </h3>

            <!-- Hobby Name -->
            <div>
                <label class="mb-1 block text-sm font-medium">
                    Hobby Name
                </label>

                <input
                    v-model="form.name"
                    type="text"
                    maxlength="100"
                    placeholder="Enter hobby name"
                    class="w-full rounded-lg border
                           bg-transparent px-3 py-2"
                />

                <p
                    v-if="form.errors.name"
                    class="mt-1 text-sm text-red-500"
                >
                    {{ form.errors.name }}
                </p>
            </div>

            <!-- Icon Upload -->
            <div>
                <label class="mb-1 block text-sm font-medium">
                    Hobby Icon
                </label>

                <input
                    type="file"
                    accept="image/png,image/jpeg,image/webp"
                    @change="handleIconChange"
                    class="w-full rounded-lg border p-2"
                />

                <p class="mt-1 text-xs text-gray-500">
                    JPG, PNG or WebP. Maximum 2 MB.
                </p>

                <p
                    v-if="form.errors.icon"
                    class="mt-1 text-sm text-red-500"
                >
                    {{ form.errors.icon }}
                </p>
            </div>

            <!-- Image Preview -->
            <div v-if="preview">
                <p class="mb-2 text-sm font-medium">
                    Icon Preview
                </p>

                <img
                    :src="preview"
                    alt="Hobby icon preview"
                    class="h-20 w-20 rounded-lg
                           border object-contain p-2"
                />
            </div>

            <!-- Buttons -->
            <div class="flex gap-2">
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-blue-600 px-4 py-2
                           text-white hover:bg-blue-700
                           disabled:opacity-50"
                >
                    {{ form.processing
                        ? 'Saving...'
                        : editingId !== null
                            ? 'Update Hobby'
                            : 'Save Hobby' }}
                </button>

                <button
                    type="button"
                    @click="closeForm"
                    class="rounded-lg border px-4 py-2"
                >
                    Cancel
                </button>
            </div>
        </form>

        <!-- Hobbies Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="p-3">Icon</th>
                        <th class="p-3">Hobby Name</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr
                        v-for="hobby in hobbies"
                        :key="hobby.id"
                        class="border-b"
                    >
                        <td class="p-3">
                            <img
                                :src="hobby.icon"
                                :alt="hobby.name"
                                class="h-10 w-10 object-contain"
                            />
                        </td>

                        <td class="p-3">
                            {{ hobby.name }}
                        </td>

                        <td class="p-3">
                            <div class="flex gap-2">
                                <button
                                    type="button"
                                    @click="openEditForm(hobby)"
                                    class="rounded-md bg-blue-600
                                           px-3 py-1 text-white"
                                >
                                    Edit
                                </button>

                                <button
                                    type="button"
                                    @click="deleteHobby(hobby)"
                                    class="rounded-md bg-red-600
                                           px-3 py-1 text-white"
                                >
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr v-if="hobbies.length === 0">
                        <td
                            colspan="3"
                            class="p-6 text-center text-gray-500"
                        >
                            No hobbies added yet.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</template>
