<?php

return [
    /*
     * Базовая информация о владельце портфолио.
     */
    'about' => [
        'name' => 'Your Name',
        'role' => 'Full‑Stack Developer',
        'summary' => 'Я разрабатываю современные веб‑приложения на Laravel, Vue и Inertia с упором на UX и стабильность.',
        'location' => 'Your City',
        'contacts' => [
            'email' => 'mekan.developer@gmail.com',
            'telegram' => '@mekan_developer',
            'github' => 'https://github.com/mekan-developer',
            'linkedin' => 'https://www.linkedin.com/in/mekan-developer',
        ],
    ],

    /*
     * Навыки, которые будут отображаться на главной.
     */
    'skills' => [
        'PHP',
        'Laravel',
        'Vue 3',
        'Inertia.js',
        'Tailwind CSS',
        'MySQL',
        'PostgreSQL',
        'REST API',
        'Git',
    ],

    /*
     * Краткое описание основных услуг.
     */
    'services' => [
        [
            'slug' => 'web-app-development',
            'title' => 'Разработка веб‑приложений',
            'description' => 'Создаю адаптивные веб‑приложения на Laravel и Vue с продуманной архитектурой и удобным интерфейсом.',
            'accent' => true,
        ],
        [
            'slug' => 'support-and-refactoring',
            'title' => 'Поддержка и доработка',
            'description' => 'Оптимизация существующих проектов, рефакторинг кода, повышение производительности и надёжности.',
            'accent' => false,
        ],
        [
            'slug' => 'consulting',
            'title' => 'Консультации и аудит',
            'description' => 'Помогаю с выбором архитектуры, стеком технологий и подходами к разработке.',
            'accent' => false,
        ],
    ],

    /*
     * Набор проектов для блока "Избранные работы" на главной.
     */
    'featured_projects' => [
        [
            'slug' => 'project-one',
            'title' => 'Project One',
            'short' => 'Панель управления для малого бизнеса на Laravel + Inertia.',
            'stack' => ['Laravel', 'Inertia', 'Vue 3', 'Tailwind'],
        ],
        [
            'slug' => 'project-two',
            'title' => 'Project Two',
            'short' => 'Маркетинговый лендинг с анимациями и адаптивной вёрсткой.',
            'stack' => ['Vue 3', 'Tailwind', 'Vite'],
        ],
        [
            'slug' => 'project-three',
            'title' => 'Project Three',
            'short' => 'Сервис бронирований с личным кабинетом и ролями.',
            'stack' => ['Laravel', 'Blade', 'Alpine.js'],
        ],
    ],
];

