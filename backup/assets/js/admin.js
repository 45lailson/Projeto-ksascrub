(() => {

    document.querySelectorAll('[data-password-toggle]').forEach(button => {
        button.addEventListener('click', () => {
            const field = document.querySelector(button.dataset.passwordToggle || '');
            if (!field) return;
            const show = field.type === 'password';
            field.type = show ? 'text' : 'password';
            button.classList.toggle('is-active', show);
            button.setAttribute('aria-pressed', show ? 'true' : 'false');
        });
    });

    const shell = document.querySelector('.admin-shell');
    document.querySelectorAll('[data-sidebar-open]').forEach(button => button.addEventListener('click', () => shell?.classList.add('sidebar-open')));
    document.querySelectorAll('[data-sidebar-close]').forEach(button => button.addEventListener('click', () => shell?.classList.remove('sidebar-open')));

    document.querySelectorAll('[data-image-preview-input]').forEach(input => {
        input.addEventListener('change', () => {
            const target = document.querySelector(input.dataset.previewTarget || '');
            const file = input.files?.[0];
            if (!target || !file) return;
            const url = URL.createObjectURL(file);
            target.innerHTML = '';
            const img = document.createElement('img');
            img.src = url;
            img.alt = file.name;
            target.append(img);
        });
    });

    const fileInput = document.querySelector('#photos');
    const preview = document.querySelector('#photoPreview');
    const feedback = document.querySelector('#uploadFeedback');
    const dropArea = document.querySelector('[data-upload-box]');
    const form = fileInput?.closest('form');

    if (fileInput && preview) {
        const maxSize = Number(fileInput.dataset.maxSize || 5242880);
        const maxFiles = Number(fileInput.dataset.maxFiles || 10);
        const currentCount = Number(fileInput.dataset.currentCount || 0);
        const validTypes = new Set(['image/jpeg', 'image/png']);
        let valid = true;

        const formatSize = bytes => `${(bytes / 1024 / 1024).toFixed(2).replace('.', ',')} MB`;
        const showFeedback = (message, type = 'secondary') => {
            if (!feedback) return;
            feedback.className = `upload-feedback text-${type}`;
            feedback.textContent = message;
        };

        const renderFiles = () => {
            preview.innerHTML = '';
            const files = [...fileInput.files];
            const errors = [];
            valid = true;

            if (currentCount + files.length > maxFiles) {
                errors.push(`Você pode manter no máximo ${maxFiles} fotos por scrub. Já existem ${currentCount} cadastradas.`);
            }

            files.forEach(file => {
                const invalidType = !validTypes.has(file.type);
                const invalidSize = file.size <= 0 || file.size > maxSize;
                const isInvalid = invalidType || invalidSize;
                if (invalidType) errors.push(`${file.name}: formato inválido. Use JPG, JPEG ou PNG.`);
                if (invalidSize) errors.push(`${file.name}: o limite é 5 MB por imagem.`);

                const card = document.createElement('div');
                card.className = `photo-preview-card${isInvalid ? ' invalid' : ''}`;
                const img = document.createElement('img');
                img.alt = file.name;
                img.src = URL.createObjectURL(file);
                const label = document.createElement('div');
                label.className = 'photo-preview-label';
                label.textContent = file.name;
                const meta = document.createElement('div');
                meta.className = 'photo-preview-meta';
                meta.textContent = `${formatSize(file.size)}${isInvalid ? ' · não permitido' : ' · pronto para envio'}`;
                card.append(img, label, meta);
                preview.append(card);
            });

            valid = errors.length === 0;
            if (!files.length) {
                showFeedback(`Você pode adicionar até ${Math.max(0, maxFiles - currentCount)} novas fotos.`, 'secondary');
            } else if (valid) {
                showFeedback(`${files.length} ${files.length === 1 ? 'imagem selecionada' : 'imagens selecionadas'} e pronta(s) para envio.`, 'success');
            } else {
                showFeedback(errors.join(' '), 'danger');
            }
        };

        fileInput.addEventListener('change', renderFiles);
        form?.addEventListener('submit', event => {
            renderFiles();
            if (!valid) {
                event.preventDefault();
                feedback?.scrollIntoView({ behavior:'smooth', block:'center' });
            }
        });

        if (dropArea) {
            ['dragenter', 'dragover'].forEach(type => dropArea.addEventListener(type, event => {
                event.preventDefault();
                dropArea.classList.add('dragging');
            }));
            ['dragleave', 'drop'].forEach(type => dropArea.addEventListener(type, event => {
                event.preventDefault();
                dropArea.classList.remove('dragging');
            }));
            dropArea.addEventListener('drop', event => {
                if (!event.dataTransfer?.files?.length) return;
                fileInput.files = event.dataTransfer.files;
                renderFiles();
            });
        }

        renderFiles();
    }
})();
