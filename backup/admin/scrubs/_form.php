<?php
declare(strict_types=1);
$scrub = $scrub ?? [
    'name' => '', 'color_name' => '', 'material' => '', 'short_description' => '',
    'description' => '', 'active' => 1, 'featured' => 0, 'images' => [],
];
$currentPhotoCount = count($scrub['images'] ?? []);
?>
<form method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_input() ?>
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_IMAGE_SIZE ?>">
    <div class="row g-4">
        <div class="col-xl-8">
            <section class="form-section card-clean">
                <div class="form-section-title">
                    <span class="form-section-icon"><?= ui_icon('scrub') ?></span>
                    <span><h2>Informações do modelo</h2><p>Dados exibidos no catálogo público.</p></span>
                </div>
                <div class="row g-3">
                    <div class="col-md-7"><label class="form-label" for="name">Nome do modelo *</label><input class="form-control" id="name" name="name" required maxlength="150" value="<?= e($scrub['name']) ?>" placeholder="Ex.: Scrub Azul Petróleo"></div>
                    <div class="col-md-5"><label class="form-label" for="color_name">Cor *</label><input class="form-control" id="color_name" name="color_name" required maxlength="100" value="<?= e($scrub['color_name']) ?>" placeholder="Ex.: Azul petróleo"></div>
                    <div class="col-12"><label class="form-label" for="material">Material *</label><input class="form-control" id="material" name="material" required maxlength="180" value="<?= e($scrub['material']) ?>" placeholder="Ex.: Tecido premium com elastano"></div>
                </div>
            </section>
            <section class="form-section card-clean">
                <div class="form-section-title">
                    <span class="form-section-icon"><?= ui_icon('edit') ?></span>
                    <span><h2>Textos de apresentação</h2><p>Use uma descrição objetiva para facilitar a escolha do modelo.</p></span>
                </div>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label" for="short_description">Descrição curta *</label><input class="form-control" id="short_description" name="short_description" required maxlength="255" value="<?= e($scrub['short_description']) ?>" placeholder="Resumo exibido no card do catálogo"></div>
                    <div class="col-12"><label class="form-label" for="description">Descrição completa *</label><textarea class="form-control" id="description" name="description" rows="7" required placeholder="Detalhes do modelo, acabamento, bolsos e diferenciais"><?= e($scrub['description']) ?></textarea></div>
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="form-section card-clean">
                <div class="form-section-title">
                    <span class="form-section-icon"><?= ui_icon('settings') ?></span>
                    <span><h2>Visibilidade</h2><p>Controle a publicação na landing page.</p></span>
                </div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" id="active" name="active" value="1" type="checkbox" <?= (int)$scrub['active'] === 1 ? 'checked' : '' ?>><label class="form-check-label" for="active">Publicar no catálogo</label></div>
                <div class="form-check form-switch"><input class="form-check-input" id="featured" name="featured" value="1" type="checkbox" <?= (int)$scrub['featured'] === 1 ? 'checked' : '' ?>><label class="form-check-label" for="featured">Destacar modelo</label></div>
            </section>
            <section class="form-section card-clean">
                <div class="form-section-title">
                    <span class="form-section-icon"><?= ui_icon('image') ?></span>
                    <span><h2>Fotos do scrub</h2><p><?= $currentPhotoCount ?> de <?= MAX_IMAGES_PER_SCRUB ?> fotos cadastradas.</p></span>
                </div>
                <label class="upload-box" data-upload-box for="photos">
                    <?= ui_icon('upload') ?>
                    <span class="upload-title">Selecionar imagens</span>
                    <span class="upload-copy">Clique ou arraste as fotos para esta área</span>
                </label>
                <input class="upload-input" id="photos" name="photos[]" type="file" multiple accept=".jpg,.jpeg,.png,image/jpeg,image/png" data-max-size="<?= MAX_IMAGE_SIZE ?>" data-max-files="<?= MAX_IMAGES_PER_SCRUB ?>" data-current-count="<?= $currentPhotoCount ?>">
                <div class="form-text mt-2">Somente JPG, JPEG ou PNG. Máximo de 5 MB por imagem.</div>
                <div class="upload-feedback text-secondary" id="uploadFeedback" aria-live="polite"></div>
                <div class="photo-preview-grid mt-3" id="photoPreview"></div>
            </section>
            <section class="form-section card-clean">
                <div class="d-grid gap-2">
                    <button class="btn btn-admin" type="submit"><?= ui_icon('check') ?> Salvar scrub</button>
                    <a class="btn btn-outline-secondary" href="<?= e(base_url('admin/scrubs/index.php')) ?>">Cancelar</a>
                </div>
            </section>
        </div>
    </div>
</form>
