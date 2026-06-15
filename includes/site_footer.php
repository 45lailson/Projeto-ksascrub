<footer class="site-footer py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 text-center text-md-start">
        <a class="brand brand-footer" href="<?= e(base_url()) ?>" aria-label="<?= e(setting($pdo, 'site_name', APP_NAME)) ?>">
            <?php $siteLogoFooter = branding_image_url($pdo, 'site_logo'); ?>
            <?php if ($siteLogoFooter !== ''): ?>
                <img class="brand-logo-image brand-logo-image-footer" src="<?= e($siteLogoFooter) ?>" alt="<?= e(setting($pdo, 'site_name', APP_NAME)) ?>">
            <?php else: ?>
                <span class="brand-text"><span class="brand-main">KSA</span><span class="brand-sub">SCRUBS</span></span>
            <?php endif; ?>
        </a>
        <span class="small text-secondary">© <?= date('Y') ?> <?= e(setting($pdo, 'site_name', APP_NAME)) ?>. Catálogo digital.</span>
        <a class="small fw-bold text-decoration-none" href="<?= e(base_url('login.php')) ?>">Área administrativa</a>
    </div>
</footer>
<a class="mobile-whatsapp" href="<?= e(whatsapp_url($pdo, 'Olá! Gostaria de atendimento sobre os produtos.')) ?>" target="_blank" rel="noopener" aria-label="Falar pelo WhatsApp"><?= ui_icon('whatsapp') ?><span>WhatsApp</span></a>
<div class="modal fade gallery-modal" id="galleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <div><h2 class="modal-title h5 mb-0" id="galleryTitle">Galeria</h2><small id="galleryCounter"></small></div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body p-0 position-relative">
                <button class="gallery-arrow gallery-prev" id="galleryPrev" type="button" aria-label="Foto anterior"><?= ui_icon('chevron-left') ?></button>
                <div class="gallery-stage"><img id="galleryImage" src="" alt="Imagem ampliada"></div>
                <button class="gallery-arrow gallery-next" id="galleryNext" type="button" aria-label="Próxima foto"><?= ui_icon('chevron-right') ?></button>
                <div class="gallery-tools">
                    <button class="btn btn-light" id="zoomOut" type="button" aria-label="Reduzir zoom">−</button>
                    <button class="btn btn-light" id="zoomReset" type="button" aria-label="Redefinir zoom">↺</button>
                    <button class="btn btn-light" id="zoomIn" type="button" aria-label="Aumentar zoom">+</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?= e(asset_url('js/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(asset_url('js/site.js')) ?>"></script>
</body>
</html>
