<?php
declare(strict_types=1);
$scrub = $scrub ?? [
    'name' => '', 'material' => '', 'short_description' => '',
    'description' => '', 'active' => 1, 'featured' => 0, 'images' => [],
    'color_ids' => [], 'size_ids' => [], 'product_category' => 'scrub',
];
$catalogCategory = normalize_product_category((string) ($scrub['product_category'] ?? ($catalogCategory ?? 'scrub')));
$categoryInfo = product_category_info($catalogCategory);
$currentPhotoCount = count($scrub['images'] ?? []);
$availableColors = catalog_colors($pdo, false);
$availableSizes = catalog_sizes($pdo, false);
$selectedColorIds = array_values(array_unique(array_map('intval', $scrub['color_ids'] ?? [])));
$selectedSizeIds = array_values(array_unique(array_map('intval', $scrub['size_ids'] ?? [])));

$selectedColorLabels = [];
foreach ($availableColors as $colorOption) {
    if (in_array((int) $colorOption['id'], $selectedColorIds, true)) {
        $selectedColorLabels[] = (string) $colorOption['name'];
    }
}
$selectedSizeLabels = [];
foreach ($availableSizes as $sizeOption) {
    if (in_array((int) $sizeOption['id'], $selectedSizeIds, true)) {
        $selectedSizeLabels[] = (string) $sizeOption['name'];
    }
}
?>
<form method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_input() ?>
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_IMAGE_SIZE ?>">
    <input type="hidden" name="product_category" value="<?= e($catalogCategory) ?>">
    <div class="row g-4">
        <div class="col-xl-8">
            <section class="form-section card-clean">
                <div class="form-section-title">
                    <span class="form-section-icon"><?= ui_icon($categoryInfo['icon']) ?></span>
                    <span><h2>Informações do <?= e(text_lower($categoryInfo['singular'])) ?></h2><p>Dados exibidos no catálogo público.</p></span>
                </div>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label" for="name">Nome do modelo *</label><input class="form-control" id="name" name="name" required maxlength="150" value="<?= e($scrub['name']) ?>" placeholder="<?= e($catalogCategory === 'crocs' ? 'Ex.: Crocs Confort Rosa' : ($catalogCategory === 'jaleco' ? 'Ex.: Jaleco Premium Branco' : 'Ex.: Scrub Azul Petróleo')) ?>"></div>
                    <div class="col-12"><label class="form-label" for="material">Material *</label><input class="form-control" id="material" name="material" required maxlength="180" value="<?= e($scrub['material']) ?>" placeholder="Ex.: Tecido premium com elastano"></div>
                </div>
            </section>

            <section class="form-section card-clean">
                <div class="form-section-title">
                    <span class="form-section-icon"><?= ui_icon('palette') ?></span>
                    <span><h2>Cores e tamanhos</h2><p>Selecione uma ou várias opções previamente cadastradas.</p></span>
                </div>
                <?php if ($availableColors === [] || $availableSizes === []): ?>
                    <div class="alert alert-warning">Cadastre ao menos uma cor e um tamanho antes de salvar o produto. <a class="fw-bold" href="<?= e(base_url('admin/catalog-options/index.php')) ?>">Abrir cadastros auxiliares</a>.</div>
                <?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Cores disponíveis *</label>
                        <div class="dropdown option-multiselect" data-option-multiselect>
                            <button class="btn option-multiselect-toggle dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"><span data-option-summary><?= e($selectedColorLabels !== [] ? implode(', ', $selectedColorLabels) : 'Selecione as cores') ?></span></button>
                            <div class="dropdown-menu option-multiselect-menu p-2">
                                <?php foreach ($availableColors as $colorOption): ?>
                                    <?php $colorId = (int) $colorOption['id']; $isSelected = in_array($colorId, $selectedColorIds, true); $isInactive = (int) $colorOption['active'] !== 1; ?>
                                    <label class="option-check-row <?= $isInactive ? 'is-inactive' : '' ?>"><input class="form-check-input" type="checkbox" name="color_ids[]" value="<?= $colorId ?>" data-option-checkbox data-option-label="<?= e($colorOption['name']) ?>" <?= $isSelected ? 'checked' : '' ?> <?= $isInactive && !$isSelected ? 'disabled' : '' ?>><span><?= e($colorOption['name']) ?></span><?php if ($isInactive): ?><small>Inativa</small><?php endif; ?></label>
                                <?php endforeach; ?>
                                <?php if ($availableColors === []): ?><div class="small text-secondary p-2">Nenhuma cor cadastrada.</div><?php endif; ?>
                                <a class="option-manage-link" href="<?= e(base_url('admin/catalog-options/index.php?type=color')) ?>"><?= ui_icon('plus') ?> Gerenciar cores</a>
                            </div>
                        </div>
                        <div class="selected-option-chips" data-option-chips></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tamanhos disponíveis *</label>
                        <div class="dropdown option-multiselect" data-option-multiselect>
                            <button class="btn option-multiselect-toggle dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"><span data-option-summary><?= e($selectedSizeLabels !== [] ? implode(', ', $selectedSizeLabels) : 'Selecione os tamanhos') ?></span></button>
                            <div class="dropdown-menu option-multiselect-menu p-2">
                                <?php foreach ($availableSizes as $sizeOption): ?>
                                    <?php $sizeId = (int) $sizeOption['id']; $isSelected = in_array($sizeId, $selectedSizeIds, true); $isInactive = (int) $sizeOption['active'] !== 1; ?>
                                    <label class="option-check-row <?= $isInactive ? 'is-inactive' : '' ?>"><input class="form-check-input" type="checkbox" name="size_ids[]" value="<?= $sizeId ?>" data-option-checkbox data-option-label="<?= e($sizeOption['name']) ?>" <?= $isSelected ? 'checked' : '' ?> <?= $isInactive && !$isSelected ? 'disabled' : '' ?>><span><?= e($sizeOption['name']) ?></span><?php if ($isInactive): ?><small>Inativo</small><?php endif; ?></label>
                                <?php endforeach; ?>
                                <?php if ($availableSizes === []): ?><div class="small text-secondary p-2">Nenhum tamanho cadastrado.</div><?php endif; ?>
                                <a class="option-manage-link" href="<?= e(base_url('admin/catalog-options/index.php?type=size')) ?>"><?= ui_icon('plus') ?> Gerenciar tamanhos</a>
                            </div>
                        </div>
                        <div class="selected-option-chips" data-option-chips></div>
                    </div>
                </div>
            </section>

            <section class="form-section card-clean">
                <div class="form-section-title"><span class="form-section-icon"><?= ui_icon('edit') ?></span><span><h2>Textos de apresentação</h2><p>Use uma descrição objetiva para facilitar a escolha do modelo.</p></span></div>
                <div class="row g-3">
                    <div class="col-12"><label class="form-label" for="short_description">Descrição curta *</label><input class="form-control" id="short_description" name="short_description" required maxlength="255" value="<?= e($scrub['short_description']) ?>" placeholder="Resumo exibido no card do catálogo"></div>
                    <div class="col-12"><label class="form-label" for="description">Descrição completa *</label><textarea class="form-control" id="description" name="description" rows="7" required placeholder="Detalhes do modelo, acabamento e diferenciais"><?= e($scrub['description']) ?></textarea></div>
                </div>
            </section>
        </div>
        <div class="col-xl-4">
            <section class="form-section card-clean">
                <div class="form-section-title"><span class="form-section-icon"><?= ui_icon('settings') ?></span><span><h2>Visibilidade</h2><p>Controle a publicação na landing page.</p></span></div>
                <div class="form-check form-switch mb-3"><input class="form-check-input" id="active" name="active" value="1" type="checkbox" <?= (int)$scrub['active'] === 1 ? 'checked' : '' ?>><label class="form-check-label" for="active">Publicar no catálogo</label></div>
                <div class="form-check form-switch"><input class="form-check-input" id="featured" name="featured" value="1" type="checkbox" <?= (int)$scrub['featured'] === 1 ? 'checked' : '' ?>><label class="form-check-label" for="featured">Destacar modelo</label></div>
            </section>
            <section class="form-section card-clean">
                <div class="form-section-title"><span class="form-section-icon"><?= ui_icon('image') ?></span><span><h2>Fotos do modelo</h2><p><?= $currentPhotoCount ?> de <?= MAX_IMAGES_PER_SCRUB ?> fotos cadastradas.</p></span></div>
                <label class="upload-box" data-upload-box for="photos"><?= ui_icon('upload') ?><span class="upload-title">Selecionar imagens</span><span class="upload-copy">Clique ou arraste as fotos para esta área</span></label>
                <input class="upload-input" id="photos" name="photos[]" type="file" multiple accept=".jpg,.jpeg,.png,image/jpeg,image/png" data-max-size="<?= MAX_IMAGE_SIZE ?>" data-max-files="<?= MAX_IMAGES_PER_SCRUB ?>" data-current-count="<?= $currentPhotoCount ?>">
                <div class="form-text mt-2">Somente JPG, JPEG ou PNG. Máximo de 5 MB por imagem.</div>
                <div class="upload-feedback text-secondary" id="uploadFeedback" aria-live="polite"></div>
                <div class="photo-preview-grid mt-3" id="photoPreview"></div>
            </section>
            <section class="form-section card-clean"><div class="d-grid gap-2"><button class="btn btn-admin" type="submit"><?= ui_icon('check') ?> Salvar <?= e(text_lower($categoryInfo['singular'])) ?></button><a class="btn btn-outline-secondary" href="<?= e(base_url('admin/scrubs/index.php?type=' . $catalogCategory)) ?>">Cancelar</a></div></section>
        </div>
    </div>
</form>
