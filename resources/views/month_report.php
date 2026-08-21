<section class="mx-auto w-full max-w-[96rem]">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

        <div>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl">
                    <i class="fa-regular fa-calendar-days"></i>
                </div>

                <div>
                    <h1 class="text-4xl font-bold text-gray-800">Relatório Mensal</h1>
                    <p class="mt-1 text-gray-500">Acompanhe suas horas trabalhadas durante o mês.</p>
                </div>
            </div>
        </div>

        <div class="inline-flex items-center gap-2 rounded-xl bg-blue-50 px-4 py-3 text-sm font-medium text-blue-700">
            <i class="fa-regular fa-clock"></i>
            Jornada mensal
        </div>

    </div>

    <div class="mt-8 rounded-3xl bg-white p-6 shadow-card sm:p-8">

        <form class="grid grid-cols-1 gap-4 lg:grid-cols-[1fr_1fr_auto]" action="/month/report" method="GET">

            <label class="block">
                <span class="mb-2 block text-sm font-semibold text-gray-700">Colaborador</span>
                <span class="relative block">
                    <i class="fa-regular fa-user absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <select name="user_id" class="w-full appearance-none rounded-xl border border-gray-200 bg-gray-50 px-11 py-3.5 text-gray-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                        <option value="" <?= empty($_GET['user_id']) ? 'selected' : '' ?>>Todos os colaboradores</option>
                        <?php foreach($users ?? [] as $user): ?>
                            <option <?= isset($_GET['user_id']) && $_GET['user_id'] == $user->id ? 'selected' : '' ?> value="<?= $user->id ?>"><?= $user->name ?></option>
                        <?php endforeach; ?>
                    </select>
                    <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                </span>
            </label>

            <label class="block">
                <span class="mb-2 block text-sm font-semibold text-gray-700">Mês de referência</span>
                <span class="relative block">
                    <i class="fa-regular fa-calendar absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <select name="date" class="w-full appearance-none rounded-xl border border-gray-200 bg-gray-50 px-11 py-3.5 text-gray-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                        <?php
                            $monthNames = [
                                1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
                                5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
                                9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro',
                            ];
                        ?>
                        <?php for ($offset = 0; $offset < 12; $offset++): ?>
                            <?php $month = (new DateTime('first day of this month'))->modify("-{$offset} months"); ?>
                            <option 
                                <?= isset($_GET['date']) && $_GET['date'] == $month->format('Y-m') ? 'selected' : '' ?>
                                value="<?= $month->format('Y-m') ?>"
                            >
                                <?= $monthNames[(int) $month->format('n')] ?> de <?= $month->format('Y') ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                    <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                </span>
            </label>

            <button type="submit" class="flex h-[52px] items-center justify-center gap-2 self-end rounded-xl bg-gradient-to-r from-blue-700 to-cyan-500 px-6 font-semibold text-white shadow-lg shadow-blue-200 transition hover:-translate-y-0.5 hover:shadow-xl">
                <i class="fa-solid fa-magnifying-glass"></i>
                Consultar
            </button>

        </form>

        <div class="mt-8 overflow-hidden rounded-2xl border border-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-[850px] w-full text-left text-sm">
                    <thead class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Dia</th>
                            <th class="px-5 py-4 font-semibold">Entrada 1</th>
                            <th class="px-5 py-4 font-semibold">Saída 1</th>
                            <th class="px-5 py-4 font-semibold">Entrada 2</th>
                            <th class="px-5 py-4 font-semibold">Saída 2</th>
                            <th class="px-6 py-4 font-semibold">Saldo</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-600">
                        <?php foreach ($workingHoursReport ?? [] as $workingHour): ?>
                            <tr class="bg-gray-50/70">
                                <td class="px-6 py-4 font-semibold text-gray-700"><?= $workingHour->work_date ?></td>
                                <td class="px-5 py-4 text-gray-400"><?= $workingHour->time1 ?? '—' ?></td>
                                <td class="px-5 py-4 text-gray-400"><?= $workingHour->time2 ?? '—' ?></td>
                                <td class="px-5 py-4 text-gray-400"><?= $workingHour->time3 ?? '—' ?></td>
                                <td class="px-5 py-4 text-gray-400"><?= $workingHour->time4 ?? '—' ?></td>
                                <td class="px-6 py-4 text-gray-400"><?= $workingHour->worked_time ?? '—' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</section>
