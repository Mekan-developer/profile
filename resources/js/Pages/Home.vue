<script setup>
// Главная страница портфолио: hero, навыки, проекты и сервисы

import MainLayout from '../Layouts/MainLayout.vue'

defineProps({
    about: {
        type: Object,
        required: true,
    },
    skills: {
        type: Array,
        required: true,
    },
    services: {
        type: Array,
        required: true,
    },
    featuredProjects: {
        type: Array,
        required: true,
    },
})
</script>

<template>
    <MainLayout>
        <section
            class="mx-auto flex max-w-6xl flex-col gap-10 px-4 py-10 sm:px-6 sm:py-16 lg:flex-row lg:items-center lg:gap-16 lg:px-8 lg:py-20"
        >
            <div
                class="space-y-6 lg:w-1/2"
            >
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-slate-700 bg-slate-900/60 px-3 py-1 text-xs font-medium text-slate-300 shadow-sm shadow-sky-500/20 backdrop-blur"
                >
                    <span
                        class="h-1.5 w-1.5 rounded-full bg-emerald-400 shadow-[0_0_12px_theme(colors.emerald.400)]"
                    />
                    Открыт к новым проектам
                </p>

                <div class="space-y-3">
                    <h1
                        class="text-balance text-3xl font-semibold tracking-tight text-slate-50 sm:text-4xl lg:text-5xl"
                    >
                        {{ about.name ?? 'Ваше имя' }}
                    </h1>
                    <p
                        class="text-lg font-medium text-sky-300 sm:text-xl"
                    >
                        {{ about.role ?? 'Разработчик' }}
                    </p>
                    <p class="max-w-xl text-sm text-slate-300 sm:text-base">
                        {{ about.summary }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3 text-xs sm:text-sm">
                    <a
                        v-if="about.contacts?.email"
                        :href="`mailto:${about.contacts.email}`"
                        class="inline-flex items-center gap-2 rounded-full bg-sky-500 px-4 py-2 font-semibold text-slate-950 shadow-lg shadow-sky-500/40 transition hover:-translate-y-0.5 hover:bg-sky-400 hover:shadow-sky-400/50"
                    >
                        Написать на email
                    </a>
                    <a
                        v-if="about.contacts?.telegram"
                        :href="`https://t.me/${about.contacts.telegram.replace('@', '')}`"
                        target="_blank"
                        rel="noreferrer"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-700 bg-slate-900/80 px-4 py-2 font-semibold text-slate-100 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-400 hover:bg-slate-900 hover:text-white"
                    >
                        Telegram
                    </a>
                    <a
                        v-if="about.contacts?.github"
                        :href="about.contacts.github"
                        target="_blank"
                        rel="noreferrer"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-700 bg-slate-900/80 px-4 py-2 font-semibold text-slate-100 shadow-sm transition hover:-translate-y-0.5 hover:border-sky-400 hover:bg-slate-900 hover:text-white"
                    >
                        GitHub
                    </a>
                </div>
            </div>

            <div
                class="lg:w-1/2"
            >
                <div
                    class="relative mx-auto max-w-md rounded-3xl border border-slate-800 bg-gradient-to-b from-slate-900/80 via-slate-900/60 to-slate-950/90 p-6 shadow-2xl shadow-sky-900/40"
                >
                    <div
                        class="pointer-events-none absolute -left-12 -top-10 h-32 w-32 rounded-full bg-sky-500/20 blur-3xl"
                    />
                    <div
                        class="pointer-events-none absolute -right-6 bottom-0 h-24 w-24 rounded-full bg-emerald-400/20 blur-3xl"
                    />

                    <h2 class="mb-4 text-sm font-semibold uppercase tracking-[0.18em] text-slate-400">
                        Навыки
                    </h2>

                    <div class="flex flex-wrap gap-2">
                        <span
                            v-for="skill in skills"
                            :key="skill"
                            class="inline-flex items-center rounded-full border border-slate-700/90 bg-slate-900/80 px-3 py-1 text-xs font-medium text-slate-100 shadow-sm shadow-slate-900/60 transition hover:border-sky-400 hover:text-sky-100"
                        >
                            {{ skill }}
                        </span>
                    </div>

                    <div class="mt-6 border-t border-slate-800 pt-4 text-xs text-slate-400">
                        <p>
                            Сейчас фокус на продуктах с хорошим UX, понятной архитектурой и чистым кодом.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section
            id="projects"
            class="bg-slate-900/40"
        >
            <div
                class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16"
            >
                <div class="mb-6 flex items-end justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-50 sm:text-2xl">
                            Избранные проекты
                        </h2>
                        <p class="text-xs text-slate-400 sm:text-sm">
                            Несколько недавних работ, которые отражают мой подход к разработке.
                        </p>
                    </div>
                </div>

                <div
                    class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <article
                        v-for="project in featuredProjects"
                        :key="project.slug"
                        class="group relative overflow-hidden rounded-2xl border border-slate-800 bg-slate-950/80 p-4 shadow-lg shadow-slate-950/60 transition hover:-translate-y-1 hover:border-sky-400/80 hover:shadow-sky-900/60"
                    >
                        <div
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-sky-500 via-emerald-400 to-violet-500 opacity-0 transition group-hover:opacity-100"
                        />

                        <h3 class="mb-2 text-sm font-semibold text-slate-50 sm:text-base">
                            {{ project.title }}
                        </h3>

                        <p class="mb-3 line-clamp-3 text-xs text-slate-300 sm:text-sm">
                            {{ project.short }}
                        </p>

                        <div class="mb-4 flex flex-wrap gap-1.5">
                            <span
                                v-for="tech in project.stack"
                                :key="tech"
                                class="inline-flex rounded-full bg-slate-900/80 px-2 py-0.5 text-[10px] font-medium uppercase tracking-wide text-slate-300"
                            >
                                {{ tech }}
                            </span>
                        </div>

                        <button
                            type="button"
                            class="inline-flex items-center gap-1 text-xs font-semibold text-sky-300 transition group-hover:text-sky-200"
                        >
                            Смотреть подробнее
                            <span
                                class="transition-transform group-hover:translate-x-0.5"
                            >
                                →
                            </span>
                        </button>
                    </article>
                </div>
            </div>
        </section>

        <section id="services">
            <div
                class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16"
            >
                <div class="mb-6 flex items-end justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-50 sm:text-2xl">
                            Сервисы
                        </h2>
                        <p class="text-xs text-slate-400 sm:text-sm">
                            Чем я могу помочь вашему продукту или бизнесу.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                    <article
                        v-for="service in services"
                        :key="service.slug"
                        class="group flex flex-col justify-between rounded-2xl border border-slate-800 bg-slate-950/80 p-5 shadow-lg shadow-slate-950/60 transition hover:-translate-y-1 hover:border-emerald-400/80 hover:shadow-emerald-900/60"
                    >
                        <div>
                            <h3 class="mb-2 text-sm font-semibold text-slate-50 sm:text-base">
                                {{ service.title }}
                            </h3>
                            <p class="text-xs text-slate-300 sm:text-sm">
                                {{ service.description }}
                            </p>
                        </div>

                        <div class="mt-4 flex items-center justify-between text-[11px] text-slate-400">
                            <span v-if="service.accent" class="text-emerald-300">
                                Рекомендовано
                            </span>
                            <span class="ml-auto">
                                Обсудим детали на созвоне
                            </span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section id="contact" class="bg-slate-900/60">
            <div
                class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16"
            >
                <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-50 sm:text-2xl">
                            Контакты
                        </h2>
                        <p class="text-xs text-slate-400 sm:text-sm">
                            Выберите удобный способ связи или оставьте сообщение.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                    <div class="space-y-4 text-sm text-slate-300">
                        <p>
                            Лучше всего я отвечаю в Telegram и по email. Также можно
                            написать по любому контакту из блока выше.
                        </p>
                        <ul class="space-y-2 text-sm">
                            <li v-if="about.contacts?.email">
                                <span class="text-slate-400">Email:</span>
                                <a
                                    :href="`mailto:${about.contacts.email}`"
                                    class="ml-1 text-sky-300 hover:text-sky-200"
                                >
                                    {{ about.contacts.email }}
                                </a>
                            </li>
                            <li v-if="about.contacts?.telegram">
                                <span class="text-slate-400">Telegram:</span>
                                <a
                                    :href="`https://t.me/${about.contacts.telegram.replace('@', '')}`"
                                    target="_blank"
                                    rel="noreferrer"
                                    class="ml-1 text-sky-300 hover:text-sky-200"
                                >
                                    {{ about.contacts.telegram }}
                                </a>
                            </li>
                            <li v-if="about.contacts?.github">
                                <span class="text-slate-400">GitHub:</span>
                                <a
                                    :href="about.contacts.github"
                                    target="_blank"
                                    rel="noreferrer"
                                    class="ml-1 text-sky-300 hover:text-sky-200"
                                >
                                    Открыть профиль
                                </a>
                            </li>
                        </ul>
                    </div>

                    <form
                        class="space-y-4 rounded-2xl border border-slate-800 bg-slate-950/80 p-5 shadow-lg shadow-slate-950/60"
                    >
                        <div class="flex flex-col gap-1 text-xs">
                            <label for="name" class="text-slate-300">Имя</label>
                            <input
                                id="name"
                                type="text"
                                class="rounded-lg border border-slate-800 bg-slate-900/80 px-3 py-2 text-sm text-slate-50 outline-none ring-0 transition focus:border-sky-400 focus:ring-1 focus:ring-sky-500 placeholder:text-slate-500"
                                placeholder="Как к вам обращаться"
                            />
                        </div>
                        <div class="flex flex-col gap-1 text-xs">
                            <label for="contact" class="text-slate-300">Контакт</label>
                            <input
                                id="contact"
                                type="text"
                                class="rounded-lg border border-slate-800 bg-slate-900/80 px-3 py-2 text-sm text-slate-50 outline-none ring-0 transition focus:border-sky-400 focus:ring-1 focus:ring-sky-500 placeholder:text-slate-500"
                                placeholder="Email или Telegram"
                            />
                        </div>
                            <div class="flex flex-col gap-1 text-xs">
                            <label for="message" class="text-slate-300">Сообщение</label>
                            <textarea
                                id="message"
                                rows="3"
                                class="resize-none rounded-lg border border-slate-800 bg-slate-900/80 px-3 py-2 text-sm text-slate-50 outline-none ring-0 transition focus:border-sky-400 focus:ring-1 focus:ring-sky-500 placeholder:text-slate-500"
                                placeholder="Кратко опишите задачу или идею проекта"
                            />
                        </div>
                        <button
                            type="button"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-slate-950 shadow-lg shadow-sky-500/40 transition hover:-translate-y-0.5 hover:bg-sky-400 hover:shadow-sky-400/50"
                        >
                            Отправить (демо)
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </MainLayout>
</template>

