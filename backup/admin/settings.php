<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin($pdo);

if (is_post()) {
    try {
        csrf_validate();
        $siteName = post_string('site_name');
        $whatsapp = preg_replace('/\D+/', '', post_string('whatsapp')) ?? '';
        $instagram = post_string('instagram');
        $heroTitle = post_string('hero_title');
        $heroText = post_string('hero_text');
        $removeSiteLogo = isset($_POST['remove_site_logo']);
        $removeAdminLogo = isset($_POST['remove_admin_logo']);

        if ($siteName === '' || $whatsapp === '' || $heroTitle === '' || $heroText === '') {
            throw new RuntimeException('Preencha os campos obrigatórios.');
        }
        if ($instagram !== '' && !filter_var($instagram, FILTER_VALIDATE_URL)) {
            throw new RuntimeException('Informe uma URL válida para o Instagram.');
        }

        save_setting($pdo, 'site_name', $siteName);
        save_setting($pdo, 'whatsapp', $whatsapp);
        save_setting($pdo, 'instagram', $instagram);
        save_setting($pdo, 'hero_title', $heroTitle);
        save_setting($pdo, 'hero_text', $heroText);

        replace_branding_setting($pdo, 'site_logo', 'site_logo', $removeSiteLogo);
        replace_branding_setting($pdo, 'admin_logo', 'admin_logo', $removeAdminLogo);

        log_activity($pdo, 'Configurações da landing page atualizadas');
        flash('success', 'Configurações salvas com sucesso.');
        redirect(base_url('admin/settings.php'));
    } catch (Throwable $exception) {
        flash('danger', exception_message($exception, 'Não foi possível salvar as configurações.'));
    }
}

$pageTitle = 'Configurações';
$siteLogo = branding_image_url($pdo, 'site_logo');
$adminLogo = branding_image_url($pdo, 'admin_logo');
require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4 page-header-actions">
    <div><span class="page-kicker"><?= ui_icon('settings') ?> Personalização</span><h1 class="page-title">Configurações</h1><p class="page-subtitle">Atualize os textos, os contatos, a identidade visual e as logos exibidas na landing page e no painel administrativo.</p></div>
    <a class="btn btn-outline-secondary align-self-lg-center" href="<?= e(base_url()) ?>" target="_blank" rel="noopener"><?= ui_icon('external') ?> Visualizar landing page</a>
</div>
<form method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_input() ?>
    <div class="row g-4">
        <div class="col-xl-8">
            <section class="form-section card-clean">
                <div class="form-section-title"><span class="form-section-icon"><?= ui_icon('palette') ?></span><span><h2>Identidade do catálogo</h2><p>Nome exibido no título da página e no rodapé.</p></span></div>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label" for="site_name">Nome do site *</label><input class="form-control" id="site_name" name="site_name" required maxlength="120" value="<?= e(setting($pdo, 'site_name', APP_NAME)) ?>"></div>
                </div>
            </section>
            <section class="form-section card-clean mt-4">
                <div class="form-section-title"><span class="form-section-icon"><?= ui_icon('sparkles') ?></span><span><h2>Apresentação da landing page</h2><p>Textos exibidos na primeira seção do site.</p></span></div>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label" for="hero_title">Título principal *</label><input class="form-control" id="hero_title" name="hero_title" required maxlength="180" value="<?= e(setting($pdo, 'hero_title', 'Scrubs que vestem confiança em cada detalhe.')) ?>"></div>
                    <div class="col-12"><label class="form-label" for="hero_text">Texto principal *</label><textarea class="form-control" id="hero_text" name="hero_text" rows="5" required><?= e(setting($pdo, 'hero_text', 'Conheça modelos pensados para unir mobilidade, acabamento elegante e praticidade durante todo o dia.')) ?></textarea></div>
                </div>
            </section>
            <section class="form-section card-clean mt-4">
                <div class="form-section-title"><span class="form-section-icon"><?= ui_icon('image') ?></span><span><h2>Logos da aplicação</h2><p>Envie logos em PNG, JPG ou JPEG. Recomendamos imagem com fundo transparente e boa resolução.</p></span></div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label" for="site_logo">Logo da landing page</label>
                        <div class="logo-setting-card">
                            <div class="logo-setting-preview" id="siteLogoPreview">
                                <?php if ($siteLogo !== ''): ?>
                                    <img src="<?= e($siteLogo) ?>" alt="Logo atual da landing page">
                                <?php else: ?>
                                    <span>Sem logo cadastrada</span>
                                <?php endif; ?>
                            </div>
                            <input class="form-control" id="site_logo" name="site_logo" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" data-image-preview-input data-preview-target="#siteLogoPreview">
                            <div class="form-text">Se enviar uma nova imagem, a atual será substituída automaticamente.</div>
                            <?php if ($siteLogo !== ''): ?><div class="form-check mt-2"><input class="form-check-input" id="remove_site_logo" name="remove_site_logo" type="checkbox" value="1"><label class="form-check-label" for="remove_site_logo">Remover logo da landing page</label></div><?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="admin_logo">Logo do painel e da tela de login</label>
                        <div class="logo-setting-card">
                            <div class="logo-setting-preview" id="adminLogoPreview">
                                <?php if ($adminLogo !== ''): ?>
                                    <img src="<?= e($adminLogo) ?>" alt="Logo atual do painel e do login administrativo">
                                <?php else: ?>
                                    <span>Sem logo cadastrada</span>
                                <?php endif; ?>
                            </div>
                            <input class="form-control" id="admin_logo" name="admin_logo" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" data-image-preview-input data-preview-target="#adminLogoPreview">
                            <div class="form-text">Esta imagem aparece na barra lateral, no menu mobile e na tela de login. Se ficar vazio, o sistema utiliza a logo da landing page como alternativa.</div>
                            <?php if ($adminLogo !== ''): ?><div class="form-check mt-2"><input class="form-check-input" id="remove_admin_logo" name="remove_admin_logo" type="checkbox" value="1"><label class="form-check-label" for="remove_admin_logo">Remover logo do painel e login</label></div><?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="form-section card-clean">
                <div class="form-section-title"><span class="form-section-icon"><?= ui_icon('whatsapp') ?></span><span><h2>Canais de atendimento</h2><p>Links utilizados pelos botões da landing page.</p></span></div>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label" for="whatsapp">WhatsApp com DDD *</label><input class="form-control" id="whatsapp" name="whatsapp" inputmode="numeric" required value="<?= e(setting($pdo, 'whatsapp', '5583999999999')) ?>" placeholder="5583999999999"><div class="form-text">Informe somente números, incluindo o código do país.</div></div>
                    <div class="col-12"><label class="form-label" for="instagram">URL do Instagram</label><input class="form-control" id="instagram" name="instagram" type="url" value="<?= e(setting($pdo, 'instagram', '')) ?>" placeholder="https://www.instagram.com/ksascrubs/"></div>
                </div>
            </section>
            <section class="form-section card-clean mt-4">
                <div class="d-grid gap-2"><button class="btn btn-admin" type="submit"><?= ui_icon('check') ?> Salvar configurações</button></div>
            </section>
        </div>
    </div>
</form>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
