<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const menuOpen = ref(false);
</script>

<template>
    <header
        class="sticky top-0 z-50 border-b border-slate-800
               bg-slate-950"
    >
        <nav
            class="mx-auto flex max-w-7xl flex-wrap
                   items-center justify-between px-6 py-4"
        >
            <a href="#home" class="text-xl font-bold text-cyan-400">
                My Portfolio
            </a>

            <button
                class="md:hidden"
                type="button"
                :aria-expanded="menuOpen"
                aria-label="Toggle navigation"
                @click="menuOpen = !menuOpen"
            >
                ☰
            </button>

            <div
                :class="menuOpen ? 'flex' : 'hidden'"
                class="w-full flex-col gap-6 py-4
                       md:flex md:w-auto md:flex-row
                       md:items-center md:py-0"
            >
                <a href="#home" @click="menuOpen = false">
                    Home
                </a>

                <a href="#about" @click="menuOpen = false">
                    About
                </a>

                <a href="#skills" @click="menuOpen = false">
                    Skills
                </a>

                <a href="#projects" @click="menuOpen = false">
                    Projects
                </a>

                <Link
                    v-if="$page.props.auth.user"
                    href="/dashboard"
                    class="rounded-lg bg-cyan-500 px-4 py-2
                           text-slate-950"
                >
                    Dashboard
                </Link>

                <Link
                    v-else
                    href="/login"
                    class="rounded-lg bg-cyan-500 px-4 py-2
                           text-slate-950"
                >
                    Owner Login
                </Link>
            </div>
        </nav>
    </header>
</template>