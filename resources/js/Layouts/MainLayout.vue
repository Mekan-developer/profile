<script setup>
// Главный layout портфолио: шапка, навигация и футер

import { Link } from '@inertiajs/vue3'

const scrollToSection = (id) => {
    if (typeof window === 'undefined') {
        return
    }

    const element = document.getElementById(id)

    if (!element) {
        return
    }

    const headerOffset = 80
    const rect = element.getBoundingClientRect()
    const offset = rect.top + window.scrollY - headerOffset

    window.scrollTo({
        top: offset,
        behavior: 'smooth',
    })
}
</script>

<template>
    <div class="min-h-screen flex flex-col bg-slate-950 text-slate-50 scroll-smooth">
        <header
            class="sticky top-0 z-40 border-b border-slate-800 bg-slate-950/85 backdrop-blur-md"
        >
            <div
                class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8"
            >
                <Link
                    href="/"
                    class="flex items-center gap-2 text-lg font-semibold tracking-tight"
                >
                    <span
                        class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 via-sky-400 to-emerald-400 text-sm font-bold text-slate-950 shadow-lg shadow-sky-500/40"
                    >
                        P
                    </span>
                    <span class="hidden sm:inline">Partifo</span>
                </Link>

                <nav class="flex items-center gap-4 text-sm font-medium">
                    <Link
                        href="/"
                        class="rounded-full px-3 py-1 text-slate-200 transition hover:bg-slate-800/80 hover:text-white"
                    >
                        Главная
                    </Link>
                    <button
                        type="button"
                        class="hidden rounded-full px-3 py-1 text-slate-300 transition hover:bg-slate-800/80 hover:text-white sm:inline-flex"
                        @click="scrollToSection('projects')"
                    >
                        Проекты
                    </button>
                    <button
                        type="button"
                        class="hidden rounded-full px-3 py-1 text-slate-300 transition hover:bg-slate-800/80 hover:text-white sm:inline-flex"
                        @click="scrollToSection('services')"
                    >
                        Сервисы
                    </button>
                    <button
                        type="button"
                        class="hidden rounded-full px-3 py-1 text-slate-300 transition hover:bg-slate-800/80 hover:text-white sm:inline-flex"
                        @click="scrollToSection('contact')"
                    >
                        Контакты
                    </button>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <slot />
        </main>

        <footer class="border-t border-slate-800 bg-slate-950/90">
            <div
                class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 py-4 text-xs text-slate-400 sm:flex-row sm:px-6 lg:px-8"
            >
                <p class="text-center sm:text-left">
                    © {{ new Date().getFullYear() }} Partifo Portfolio.
                </p>
                <p class="text-center sm:text-right">
                    Сделано на Laravel · Inertia · Vue.
                </p>
            </div>
        </footer>
    </div>
</template>

