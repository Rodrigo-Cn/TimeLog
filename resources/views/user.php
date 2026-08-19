<?php require partial('head'); ?>

<link rel="stylesheet" href="/assets/css/user.css">
<script src="/assets/javascript/user.js" defer></script>

<?php
$modalWithError = flash('user_modal') ?? '';
$fieldError = static fn(string $field): ?string => $errors[$field][0] ?? null;
?>

<span id="user-validation" data-modal="<?= htmlspecialchars($modalWithError, ENT_QUOTES, 'UTF-8') ?>"></span>

<section class="mx-auto w-full max-w-[96rem]">
    <div class="flex flex-col gap-5 border-b border-gray-200 pb-6 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-2xl text-blue-600">
                <i class="fa-solid fa-users"></i>
            </div>

            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-800 sm:text-4xl">Usuários</h1>
                <p class="mt-1 text-gray-500">Gerencie os acessos dos colaboradores ao TimeLog.</p>
            </div>
        </div>

        <button type="button" data-modal-open="new-user-modal" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-700 to-cyan-500 px-5 py-3 font-semibold text-white shadow-lg shadow-blue-200 transition hover:-translate-y-0.5 hover:shadow-xl">
            <i class="fa-solid fa-user-plus"></i>
            Novo usuário
        </button>
    </div>

    <section class="mt-8 overflow-hidden rounded-3xl bg-white shadow-card">
        <div class="flex flex-col gap-3 border-b border-gray-100 px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Usuários cadastrados</h2>
                <p class="mt-1 text-sm text-gray-500">Consulte e gerencie os dados de cada usuário.</p>
            </div>

            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-blue-50 px-3 py-1.5 text-sm font-semibold text-blue-700">
                <i class="fa-solid fa-users"></i>
                <?= count($users ?? []) ?> usuário<?= count($users ?? []) === 1 ? '' : 's' ?>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-[850px] w-full text-left text-sm">
                <thead class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold sm:px-8">Usuário</th>
                        <th class="px-5 py-4 font-semibold">E-mail</th>
                        <th class="px-5 py-4 font-semibold">Perfil</th>
                        <th class="px-5 py-4 font-semibold">Admissão</th>
                        <th class="px-6 py-4 text-right font-semibold sm:px-8">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-600">
                    <?php foreach ($users ?? [] as $user): ?>
                        <?php
                        $name = htmlspecialchars($user->name ?? '', ENT_QUOTES, 'UTF-8');
                        $email = htmlspecialchars($user->email ?? '', ENT_QUOTES, 'UTF-8');
                        $startDate = $user->start_date ?? '';
                        $initial = strtoupper(substr($user->name ?? '?', 0, 1));
                        ?>
                        <tr class="transition hover:bg-gray-50/80">
                            <td class="px-6 py-4 sm:px-8">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-600">
                                        <?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <span class="font-semibold text-gray-700"><?= $name ?></span>
                                </div>
                            </td>
                            <td class="px-5 py-4"><?= $email ?: '—' ?></td>
                            <td class="px-5 py-4">
                                <?php if ((int) ($user->is_admin ?? 0) === 1): ?>
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-violet-50 px-3 py-1.5 font-semibold text-violet-700"><i class="fa-solid fa-shield-halved"></i> Administrador</span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 font-semibold text-emerald-700"><i class="fa-solid fa-user"></i> Colaborador</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-4 text-gray-500"><?= $startDate ? htmlspecialchars(date('d/m/Y', strtotime($startDate)), ENT_QUOTES, 'UTF-8') : '—' ?></td>
                            <td class="px-6 py-4 sm:px-8">
                                <div class="flex justify-end gap-2">
                                    <button type="button" data-modal-open="edit-user-modal" data-user-id="<?= htmlspecialchars((string) ($user->id ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-user-name="<?= $name ?>" data-user-email="<?= $email ?>" data-user-start-date="<?= htmlspecialchars($startDate, ENT_QUOTES, 'UTF-8') ?>" data-user-salary="<?= htmlspecialchars((string) ($user->hourly_salary ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-user-admin="<?= (string) ((int) ($user->is_admin ?? 0)) ?>" class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition hover:bg-blue-600 hover:text-white" aria-label="Editar <?= $name ?>" title="Editar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button type="button" data-modal-open="delete-user-modal" data-user-id="<?= htmlspecialchars((string) ($user->id ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-user-name="<?= $name ?>" class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-600 transition hover:bg-red-600 hover:text-white" aria-label="Excluir <?= $name ?>" title="Excluir">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center sm:px-8">
                                <i class="fa-solid fa-users-viewfinder text-4xl text-blue-500"></i>
                                <p class="mt-3 font-semibold text-gray-700">Nenhum usuário cadastrado.</p>
                                <p class="mt-1 text-gray-500">Clique em “Novo usuário” para começar.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</section>

<div id="new-user-modal" class="user-modal hidden" role="dialog" aria-modal="true" aria-labelledby="new-user-title">
    <div class="user-modal-backdrop" data-modal-close></div>
    <div class="user-modal-panel">
        <div class="flex items-start justify-between border-b border-gray-100 px-6 py-5">
            <div>
                <h2 id="new-user-title" class="text-xl font-bold text-gray-800">Novo usuário</h2>
                <p class="mt-1 text-sm text-gray-500">Preencha os dados do novo acesso.</p>
            </div>
            <button type="button" data-modal-close class="modal-close" aria-label="Fechar"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form class="space-y-5 px-6 py-6" method="POST" action="/users/store">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <label class="block sm:col-span-2"><span class="form-label">Nome completo</span><input name="name" value="<?= htmlspecialchars((string) old('name'), ENT_QUOTES, 'UTF-8') ?>" type="text" minlength="3" maxlength="150" required placeholder="Nome do usuário" class="form-input <?= $fieldError('name') ? 'form-input-error' : '' ?>"><?php if ($fieldError('name')): ?><small class="form-error"><?= htmlspecialchars($fieldError('name'), ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></label>
                <label class="block sm:col-span-2"><span class="form-label">E-mail</span><input name="email" value="<?= htmlspecialchars((string) old('email'), ENT_QUOTES, 'UTF-8') ?>" type="email" minlength="5" maxlength="300" required placeholder="usuario@empresa.com" class="form-input <?= $fieldError('email') ? 'form-input-error' : '' ?>"><?php if ($fieldError('email')): ?><small class="form-error"><?= htmlspecialchars($fieldError('email'), ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></label>
                <label class="block"><span class="form-label">Data de admissão</span><input name="start_date" value="<?= htmlspecialchars((string) old('start_date'), ENT_QUOTES, 'UTF-8') ?>" type="date" required class="form-input <?= $fieldError('start_date') ? 'form-input-error' : '' ?>"><?php if ($fieldError('start_date')): ?><small class="form-error"><?= htmlspecialchars($fieldError('start_date'), ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></label>
                <label class="block"><span class="form-label">Perfil</span><select name="is_admin" required class="form-input <?= $fieldError('is_admin') ? 'form-input-error' : '' ?>">
                        <option value="0" <?= (string) old('is_admin', '0') === '0' ? 'selected' : '' ?>>Colaborador</option>
                        <option value="1" <?= (string) old('is_admin') === '1' ? 'selected' : '' ?>>Administrador</option>
                    </select><?php if ($fieldError('is_admin')): ?><small class="form-error"><?= htmlspecialchars($fieldError('is_admin'), ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></label>
                <label class="block"><span class="form-label">Valor hora</span><input name="hourly_salary" value="<?= htmlspecialchars((string) old('hourly_salary'), ENT_QUOTES, 'UTF-8') ?>" type="number" min="0" step="0.01" required placeholder="0,00" class="form-input <?= $fieldError('hourly_salary') ? 'form-input-error' : '' ?>"><?php if ($fieldError('hourly_salary')): ?><small class="form-error"><?= htmlspecialchars($fieldError('hourly_salary'), ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></label>
                <label class="block sm:col-span-2"><span class="form-label">Senha</span><input name="password" type="password" minlength="6" maxlength="255" required placeholder="Defina uma senha" class="form-input <?= $fieldError('password') ? 'form-input-error' : '' ?>"><?php if ($fieldError('password')): ?><small class="form-error"><?= htmlspecialchars($fieldError('password'), ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></label>
            </div>
            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end"><button type="button" data-modal-close class="modal-secondary">Cancelar</button><button type="submit" class="modal-primary"><i class="fa-solid fa-user-plus"></i> Criar usuário</button></div>
        </form>
    </div>
</div>

<div id="edit-user-modal" class="user-modal hidden" role="dialog" aria-modal="true" aria-labelledby="edit-user-title">
    <div class="user-modal-backdrop" data-modal-close></div>
    <div class="user-modal-panel">
        <div class="flex items-start justify-between border-b border-gray-100 px-6 py-5">
            <div>
                <h2 id="edit-user-title" class="text-xl font-bold text-gray-800">Editar usuário</h2>
                <p class="mt-1 text-sm text-gray-500">Atualize os dados do usuário selecionado.</p>
            </div><button type="button" data-modal-close class="modal-close" aria-label="Fechar"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form class="space-y-5 px-6 py-6" method="POST" action="/users/update">
            <input id="edit-user-id" name="id" value="<?= htmlspecialchars((string) old('id'), ENT_QUOTES, 'UTF-8') ?>" type="hidden">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <label class="block sm:col-span-2"><span class="form-label">Nome completo</span><input id="edit-user-name" name="name" value="<?= htmlspecialchars((string) old('name'), ENT_QUOTES, 'UTF-8') ?>" type="text" minlength="3" maxlength="150" required class="form-input <?= $fieldError('name') ? 'form-input-error' : '' ?>"><?php if ($fieldError('name')): ?><small class="form-error"><?= htmlspecialchars($fieldError('name'), ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></label>
                <label class="block sm:col-span-2"><span class="form-label">E-mail</span><input id="edit-user-email" name="email" value="<?= htmlspecialchars((string) old('email'), ENT_QUOTES, 'UTF-8') ?>" type="email" minlength="5" maxlength="300" required class="form-input <?= $fieldError('email') ? 'form-input-error' : '' ?>"><?php if ($fieldError('email')): ?><small class="form-error"><?= htmlspecialchars($fieldError('email'), ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></label>
                <label class="block"><span class="form-label">Data de admissão</span><input id="edit-user-start-date" name="start_date" value="<?= htmlspecialchars((string) old('start_date'), ENT_QUOTES, 'UTF-8') ?>" type="date" required class="form-input <?= $fieldError('start_date') ? 'form-input-error' : '' ?>"><?php if ($fieldError('start_date')): ?><small class="form-error"><?= htmlspecialchars($fieldError('start_date'), ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></label>
                <label class="block"><span class="form-label">Perfil</span><select id="edit-user-admin" name="is_admin" required class="form-input <?= $fieldError('is_admin') ? 'form-input-error' : '' ?>">
                        <option value="0" <?= (string) old('is_admin') === '0' ? 'selected' : '' ?>>Colaborador</option>
                        <option value="1" <?= (string) old('is_admin') === '1' ? 'selected' : '' ?>>Administrador</option>
                    </select><?php if ($fieldError('is_admin')): ?><small class="form-error"><?= htmlspecialchars($fieldError('is_admin'), ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></label>
                <label class="block sm:col-span-2"><span class="form-label">Valor hora</span><input id="edit-user-salary" name="hourly_salary" value="<?= htmlspecialchars((string) old('hourly_salary'), ENT_QUOTES, 'UTF-8') ?>" type="number" min="0" step="0.01" required class="form-input <?= $fieldError('hourly_salary') ? 'form-input-error' : '' ?>"><?php if ($fieldError('hourly_salary')): ?><small class="form-error"><?= htmlspecialchars($fieldError('hourly_salary'), ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?></label>
            </div>
            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                <button type="button" data-modal-close class="modal-secondary">Cancelar</button>
                <button type="submit" class="modal-primary"><i class="fa-solid fa-floppy-disk"></i> Salvar alterações</button>
            </div>
        </form>
    </div>
</div>

<div id="delete-user-modal" class="user-modal hidden" role="dialog" aria-modal="true" aria-labelledby="delete-user-title">
    <div class="user-modal-backdrop" data-modal-close></div>
    <div class="user-modal-panel max-w-md">
        <div class="px-6 py-7 text-center"><span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-2xl text-red-600"><i class="fa-solid fa-trash-can"></i></span>
            <h2 id="delete-user-title" class="mt-4 text-xl font-bold text-gray-800">Excluir usuário?</h2>
            <p class="mt-2 text-sm leading-6 text-gray-500">Você está prestes a excluir <strong id="delete-user-name" class="text-gray-700"></strong>. Esta ação não poderá ser desfeita.</p>
        </div>
        <form method="POST" action="/users/delete" class="flex flex-col-reverse gap-3 border-t border-gray-100 px-6 py-5 sm:flex-row sm:justify-end"><input id="delete-user-id" name="id" type="hidden"><button type="button" data-modal-close class="modal-secondary">Cancelar</button><button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-5 py-3 font-semibold text-white transition hover:bg-red-700"><i class="fa-solid fa-trash-can"></i> Excluir usuário</button></form>
    </div>
</div>

<?php require partial('footer'); ?>
