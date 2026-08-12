<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TimeLog</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="/assets/javascript/home.js"></script>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/head.css">
    <link rel="icon" type="image/png" href="/assets/images/logo.png">
</head>

<body>

    <div class="flex h-screen overflow-hidden">

        <aside id="sidebar"
            class="w-72 bg-white border-r border-gray-200 flex flex-col">

            <div
                class="h-20 bg-gradient-to-r from-blue-700 to-cyan-500 flex items-center px-6">

                <div
                    class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-white text-2xl">

                    <i class="fa-regular fa-clock"></i>

                </div>

                <h1 class="ml-4 text-4xl font-bold text-white">
                    Time<span class="text-cyan-300">Log</span>
                </h1>

            </div>

            <nav class="mt-6 px-5 space-y-2">
                <?php if (!is_admin()): ?>
                    <a href="/"
                        class="
                            flex items-center gap-4 px-4 py-4 rounded-xl
                            <?= is_router('/') ? 'text-blue-600 bg-blue-50 font-semibold' : '' ?>
                    ">

                        <i class="fa-regular fa-clock text-lg"></i>

                        Registrar Ponto

                    </a>
                <?php endif; ?>

                <?php if (is_admin()): ?>
                    <a href="/month/report"
                        class="
                            flex items-center gap-4 px-4 py-4 rounded-xl
                            <?= is_router('/month/report') ? 'text-blue-600 bg-blue-50 font-semibold' : '' ?>
                    ">

                        <i class="fa-regular fa-calendar"></i>

                        Relatório Mensal

                    </a>
                <?php endif; ?>

                <?php if (is_admin()): ?>
                    <a href="/manage/report"
                        class="
                            flex items-center gap-4 px-4 py-4 rounded-xl
                            <?= is_router('/manage/report') ? 'text-blue-600 bg-blue-50 font-semibold' : '' ?>
                    ">

                        <i class="fa-solid fa-chart-column"></i>

                        Relatório Gerencial

                    </a>
                <?php endif; ?>

                <?php if (is_admin()): ?>
                    <a href="#"
                        class="flex items-center gap-4 px-4 py-4 rounded-xl hover:bg-gray-100">

                        <i class="fa-solid fa-users"></i>

                        Usuários

                    </a>
                <?php endif; ?>

            </nav>

            <div class="flex-1"></div>

            <div class="p-5 space-y-5">

                <?php if (isset($workingHourToday)): ?>

                    <div class="bg-gray-50 rounded-2xl p-5 flex items-center gap-4">

                        <div
                            class="w-16 h-16 rounded-xl bg-blue-100 flex items-center justify-center">

                            <i class="fa-regular fa-hourglass-half text-3xl text-blue-600"></i>

                        </div>

                        <div>

                            <?php
                                /** @var \App\Models\WorkingHour|null $workingHourToday */
                            ?>
                            <h2 class="text-4xl font-bold text-blue-600 <?= 
                                (($workingHourToday?->time1 && !$workingHourToday?->time2) ||
                                ($workingHourToday?->time3 && !$workingHourToday?->time4))
                                ? 'active-clock'
                                : '' 
                            ?>">
                                <?= $workingHourToday->getWorkedTime() ?? '00:00' ?>
                            </h2>

                            <p class="text-gray-500">
                                Horas Trabalhadas
                            </p>

                        </div>

                    </div>

                    <div class="bg-gray-50 rounded-2xl p-5 flex items-center gap-4">

                        <div
                            class="w-16 h-16 rounded-xl bg-red-100 flex items-center justify-center">

                            <i class="fa-regular fa-clock text-3xl text-red-500"></i>

                        </div>

                        <div>

                            <h2 class="text-4xl font-bold text-red-500">
                                <?= $workingHourToday->getExitTime() ?? '00:00' ?>
                            </h2>

                            <p class="text-gray-500">
                                Hora de Saída
                            </p>

                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">

            <header
                class="h-20 bg-gradient-to-r from-blue-700 to-cyan-500 flex items-center justify-between px-8 shadow">

                <button
                    class="text-white text-3xl hover:opacity-80">

                    <i class="fa-solid fa-bars"></i>

                </button>

                <div class="relative">

                    <button id="userButton"
                        class="flex items-center gap-4 text-white hover:bg-white/10 px-4 py-2 rounded-xl">

                        <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center">
                            <i class="fa-solid fa-user text-xl"></i>
                        </div>

                        <span class="font-semibold text-lg">
                            <?= user()->name ?>
                        </span>

                        <i class="fa-solid fa-chevron-down"></i>

                    </button>

                    <div id="userMenu"
                        class="hidden absolute right-0 top-16 w-60 bg-white rounded-xl shadow-xl overflow-hidden">

                        <div class="px-5 py-4 border-b">
                            <p class="font-semibold text-gray-800"><?= user()->name ?></p>
                            <p class="text-sm text-gray-500"><?= user()->is_admin ? 'Administrador' : 'Colaborador' ?></p>
                        </div>

                        <a href="/perfil"
                            class="block px-5 py-3 hover:bg-gray-100">
                            Meu Perfil
                        </a>

                        <a href="/logout"
                            class="block px-5 py-3 text-red-600 hover:bg-red-50">
                            <i class="fa-solid fa-right-from-bracket mr-2"></i>
                            Sair
                        </a>

                    </div>

                </div>

            </header>

            <main class="flex-1 overflow-auto p-10">

                <div id="notifications"
                    class="fixed top-5 right-5 z-50 flex flex-col gap-3">

                    <?php if (!empty(flash('success'))): ?>

                        <div class="notification bg-green-500 text-white rounded-xl shadow-xl px-6 py-4 flex items-center gap-4">
                            <i class="fa-solid fa-circle-check text-2xl"></i>

                            <span class="flex-1">
                                <?= flash('success') ?>
                            </span>
                        </div>

                    <?php endif; ?>

                    <?php if (!empty(flash('error'))): ?>

                        <div class="notification bg-red-500 text-white rounded-xl shadow-xl px-6 py-4 flex items-center gap-4">
                            <i class="fa-solid fa-circle-xmark text-2xl"></i>

                            <span class="flex-1">
                                <?= flash('error') ?>
                            </span>
                        </div>

                    <?php endif; ?>

                    <?php if (!empty(flash('info'))): ?>

                        <div class="notification bg-blue-500 text-white rounded-xl shadow-xl px-6 py-4 flex items-center gap-4">
                            <i class="fa-solid fa-circle-info text-2xl"></i>

                            <span class="flex-1">
                                <?= flash('info') ?>
                            </span>
                        </div>

                    <?php endif; ?>

                </div>
