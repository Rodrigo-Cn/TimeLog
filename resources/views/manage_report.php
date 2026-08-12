<?php require partial('head'); ?>

<link rel="stylesheet" href="/assets/css/home.css">

<?php
    $employeeCount = count($employees ?? []);
    $absentCount = count($absentEmployees ?? []);
    $workedSeconds = $monthWorkedSeconds ?? 0;
    $workedHours = intdiv($workedSeconds, 3600);
    $workedMinutes = intdiv($workedSeconds % 3600, 60);
?>

<section class="mx-auto w-full max-w-[96rem]">

    <div class="flex flex-col gap-4 border-b border-gray-200 pb-6 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-2xl text-blue-600">
                <i class="fa-solid fa-chart-column"></i>
            </div>

            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-800 sm:text-4xl">Relatório Gerencial</h1>
                <p class="mt-1 text-gray-500">Resumo das horas trabalhadas pelos colaboradores.</p>
            </div>
        </div>

        <div class="inline-flex items-center gap-2 self-start rounded-xl bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-700 sm:self-auto">
            <i class="fa-regular fa-calendar-days"></i>
            <?= date('m/Y') ?>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-3">
        <article class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 p-6 text-white shadow-lg shadow-blue-200">
            <i class="fa-solid fa-users absolute -right-3 -top-3 text-8xl text-white/10"></i>
            <div class="relative flex items-start justify-between">
                <span class="text-sm font-semibold uppercase tracking-wider text-white/80">Colaboradores</span>
                <i class="fa-solid fa-users text-2xl"></i>
            </div>
            <p class="relative mt-8 text-5xl font-bold"><?= $employeeCount ?></p>
            <p class="relative mt-1 text-sm text-white/80">funcionários cadastrados</p>
        </article>

        <article class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-red-500 to-rose-600 p-6 text-white shadow-lg shadow-red-200">
            <i class="fa-solid fa-user-xmark absolute -right-3 -top-3 text-8xl text-white/10"></i>
            <div class="relative flex items-start justify-between">
                <span class="text-sm font-semibold uppercase tracking-wider text-white/80">Faltas hoje</span>
                <i class="fa-solid fa-user-xmark text-2xl"></i>
            </div>
            <p class="relative mt-8 text-5xl font-bold"><?= $absentCount ?></p>
            <p class="relative mt-1 text-sm text-white/80">sem registro de ponto</p>
        </article>

        <article class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 p-6 text-white shadow-lg shadow-emerald-200">
            <i class="fa-regular fa-hourglass-half absolute -right-3 -top-3 text-8xl text-white/10"></i>
            <div class="relative flex items-start justify-between">
                <span class="text-sm font-semibold uppercase tracking-wider text-white/80">Horas no mês</span>
                <i class="fa-regular fa-hourglass-half text-2xl"></i>
            </div>
            <p class="relative mt-8 text-5xl font-bold"><?= $workedHours ?><span class="ml-1 text-2xl font-semibold">h</span></p>
            <p class="relative mt-1 text-sm text-white/80"><?= $workedMinutes ?> min acumulados no período</p>
        </article>
    </div>

    <section class="mt-8 overflow-hidden rounded-3xl bg-white shadow-card">
        <div class="flex flex-col gap-3 border-b border-gray-100 px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Faltosos do dia</h2>
                <p class="mt-1 text-sm text-gray-500">Colaboradores que ainda não registraram o ponto hoje.</p>
            </div>
            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-sm font-semibold text-red-600">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= $absentCount ?> pendente<?= $absentCount === 1 ? '' : 's' ?>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold sm:px-8">Colaborador</th>
                        <th class="px-6 py-4 text-right font-semibold sm:px-8">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($absentEmployees ?? [] as $employee): ?>
                        <tr class="transition hover:bg-gray-50/80">
                            <td class="px-6 py-4 font-semibold text-gray-700 sm:px-8">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-600">
                                        <?= strtoupper(substr($employee->name, 0, 1)) ?>
                                    </span>
                                    <?= $employee->name ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right sm:px-8">
                                <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 font-semibold text-red-600">
                                    <i class="fa-solid fa-circle-xmark"></i>
                                    Sem registro
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($absentEmployees)): ?>
                        <tr>
                            <td colspan="2" class="px-6 py-14 text-center sm:px-8">
                                <i class="fa-solid fa-circle-check text-4xl text-emerald-500"></i>
                                <p class="mt-3 font-semibold text-gray-700">Nenhum colaborador pendente.</p>
                                <p class="mt-1 text-gray-500">Todos os colaboradores já registraram o ponto hoje.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</section>


<?php require partial('footer'); ?>
