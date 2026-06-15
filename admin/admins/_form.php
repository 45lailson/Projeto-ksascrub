<?php
declare(strict_types=1);
$record = $record ?? ['name' => '', 'email' => '', 'active' => 1];
$isEdit = $isEdit ?? false;
?>
<form method="post" novalidate>
    <?= csrf_input() ?>
    <div class="row g-4">
        <div class="col-xl-8">
            <section class="form-section card-clean">
                <div class="form-section-title"><span class="form-section-icon"><?= ui_icon('users') ?></span><span><h2>Dados do administrador</h2><p>Informações usadas para acesso ao painel.</p></span></div>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label" for="name">Nome *</label><input class="form-control" id="name" name="name" required maxlength="120" value="<?= e($record['name']) ?>" placeholder="Nome completo"></div>
                    <div class="col-md-6"><label class="form-label" for="email">E-mail *</label><input class="form-control" id="email" name="email" type="email" required maxlength="180" value="<?= e($record['email']) ?>" placeholder="email@exemplo.com"></div>
                </div>
            </section>
            <section class="form-section card-clean">
                <div class="form-section-title"><span class="form-section-icon"><?= ui_icon('lock') ?></span><span><h2>Senha de acesso</h2><p><?= $isEdit ? 'Deixe os campos vazios para manter a senha atual.' : 'Use pelo menos 10 caracteres.' ?></p></span></div>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label" for="password">Senha <?= $isEdit ? '' : '*' ?></label><input class="form-control" id="password" name="password" type="password" <?= $isEdit ? '' : 'required' ?> minlength="10" autocomplete="new-password"></div>
                    <div class="col-md-6"><label class="form-label" for="password_confirmation">Confirmar senha <?= $isEdit ? '' : '*' ?></label><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" <?= $isEdit ? '' : 'required' ?> minlength="10" autocomplete="new-password"></div>
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="form-section card-clean">
                <div class="form-section-title"><span class="form-section-icon"><?= ui_icon('settings') ?></span><span><h2>Status do acesso</h2><p>Defina se esta conta pode entrar no painel.</p></span></div>
                <div class="form-check form-switch"><input class="form-check-input" id="active" name="active" value="1" type="checkbox" <?= (int) $record['active'] === 1 ? 'checked' : '' ?>><label class="form-check-label" for="active">Permitir acesso ao painel</label></div>
            </section>
            <section class="form-section card-clean">
                <div class="d-grid gap-2">
                    <button class="btn btn-admin" type="submit"><?= ui_icon('check') ?> Salvar administrador</button>
                    <a class="btn btn-outline-secondary" href="<?= e(base_url('admin/admins/index.php')) ?>">Cancelar</a>
                </div>
            </section>
        </div>
    </div>
</form>
