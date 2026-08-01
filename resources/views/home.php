<?php require partial('head'); ?>

<link rel="stylesheet" href="/assets/css/home.css">

<h1
    class="text-5xl font-bold text-gray-800">

    Registrar Ponto

</h1>

<p
    class="text-gray-500 text-2xl mt-2">

    Mantenha seu ponto consistente!

</p>

<div
    class="bg-white rounded-3xl shadow-card mt-10 overflow-hidden">

    <div class="px-10 py-8 border-b">

        <h2 class="text-4xl font-bold text-gray-800">
            <?= date('d/m/Y h:i') ?>
        </h2>

        <p class="text-xl text-gray-500 mt-2">
            De Sexta-feira - 07:42 até o momento
        </p>

    </div>

    <div class="grid grid-cols-2 gap-20 px-20 py-16">

        <div class="space-y-10">

            <div class="flex items-center justify-between">

                <span class="text-2xl font-semibold text-gray-800">
                    Entrada 1:
                </span>

                <span class="text-2xl text-gray-500">
                    <?= $workingHourToday?->time1 ?? '--:--' ?>
                </span>

            </div>

            <div class="flex items-center justify-between">

                <span class="text-2xl font-semibold text-gray-800">
                    Entrada 2:
                </span>

                <span class="text-2xl text-gray-500">
                    <?= $workingHourToday?->time3 ?? '--:--' ?>
                </span>

            </div>

        </div>

        <div class="space-y-10">

            <div class="flex items-center justify-between">

                <span class="text-2xl font-semibold text-gray-800">
                    Saída 1:
                </span>

                <span class="text-2xl text-gray-500">
                    <?= $workingHourToday?->time2 ?? '--:--' ?>
                </span>

            </div>

            <div class="flex items-center justify-between">

                <span class="text-2xl font-semibold text-gray-800">
                    Saída 2:
                </span>

                <span class="text-2xl text-gray-500">
                    <?= $workingHourToday?->time4 ?? '--:--' ?>
                </span>

            </div>

        </div>

    </div>

    <form method="POST" action="/clockin" class="border-t py-8 flex justify-center">

        <button
            class="flex items-center gap-4 px-10 py-4 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-xl font-semibold shadow-lg hover:scale-105 duration-300"
            type="submit">

            <i class="fa-regular fa-clock"></i>

            Bater o Ponto

        </button>

    </form>

</div>

<?php require partial('footer'); ?>