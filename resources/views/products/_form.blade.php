@php
    $existingImages = isset($product) ? $product->images : collect();
    $mainId = $existingImages->firstWhere('is_main', true)?->id ?? $existingImages->first()?->id;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('Product Name') }}</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror" placeholder="{{ __('e.g. Wireless Mouse') }}">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('Category') }}</label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
            <option value="">{{ __('- No category -') }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('Price') }} ({{ \App\Support\Settings::currency() }})</label>
        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price ?? '') }}"
               class="form-control @error('price') is-invalid @enderror" placeholder="0.00">
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">{{ __('Stock') }}</label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}"
               class="form-control @error('stock') is-invalid @enderror">
        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    @include('products._variants')

    {{-- ---------- Image gallery ---------- --}}
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label fw-semibold mb-0">{{ __('Product Images') }}</label>
            <small class="text-muted">
                <span id="imgCounter">0</span> / {{ \App\Http\Controllers\ProductController::MAX_IMAGES }}
            </small>
        </div>

        <div id="dropzone" class="dropzone @error('images') is-invalid @enderror" role="button" tabindex="0">
            <i class="bi bi-cloud-arrow-up fs-1 d-block"></i>
            <div class="fw-semibold">{{ __('Drag & drop images here, or click to browse') }}</div>
            <small>{{ __('JPG, PNG or WEBP, up to 4 MB each. You can crop every image before adding it.') }}</small>
        </div>
        @error('images') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        @error('images.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

        <div class="gal-grid mt-3">
            @foreach ($existingImages as $image)
                <div class="gal-tile js-existing-tile">
                    <img src="{{ $image->url }}" alt="">
                    <label class="gal-main">
                        <input type="radio" class="form-check-input mt-0" name="main_image"
                               value="existing-{{ $image->id }}"
                               @checked(old('main_image', 'existing-' . $mainId) === 'existing-' . $image->id)>
                        {{ __('Main') }}
                    </label>
                    <label class="gal-remove-check">
                        <input type="checkbox" class="form-check-input mt-0 js-remove-existing"
                               name="remove_images[]" value="{{ $image->id }}">
                        {{ __('Remove') }}
                    </label>
                </div>
            @endforeach

            <div id="pendingTiles" class="contents"></div>
        </div>

        {{-- Cropped files yahan jati hain aur form ke saath submit hoti hain --}}
        <input type="file" name="images[]" id="galleryInput" class="d-none" multiple>
        <input type="file" id="galleryPicker" class="d-none" multiple accept="image/jpeg,image/png,image/webp">
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">{{ __('Description') }}</label>
        <textarea name="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="{{ __('Short description...') }}">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

@push('scripts')
<div class="modal fade" id="cropModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 1rem;">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-crop me-1"></i> {{ __('Crop image') }}
                    <small class="text-muted fs-6 ms-1" id="cropFileName"></small>
                </h5>
            </div>

            <div class="modal-body">
                <div class="crop-stage"><img id="cropImage" alt=""></div>

                <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
                    <div class="btn-group btn-group-sm" role="group" id="ratioGroup">
                        <button type="button" class="btn btn-outline-secondary active" data-ratio="1">{{ __('Square') }}</button>
                        <button type="button" class="btn btn-outline-secondary" data-ratio="1.3333">4:3</button>
                        <button type="button" class="btn btn-outline-secondary" data-ratio="1.7778">16:9</button>
                        <button type="button" class="btn btn-outline-secondary" data-ratio="free">{{ __('Free') }}</button>
                    </div>

                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary" id="cropRotateLeft" title="{{ __('Rotate left') }}">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="cropRotateRight" title="{{ __('Rotate right') }}">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="cropReset">{{ __('Reset') }}</button>
                    </div>

                    <small class="text-muted ms-auto" id="cropRemaining"></small>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-link text-muted me-auto" id="cropCancelAll">{{ __('Cancel all') }}</button>
                <button type="button" class="btn btn-outline-secondary" id="cropSkip">{{ __('Skip this image') }}</button>
                <button type="button" class="btn btn-outline-primary" id="cropOriginal">{{ __('Use original') }}</button>
                <button type="button" class="btn btn-primary" id="cropApply"><i class="bi bi-check2"></i> {{ __('Crop & add') }}</button>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script>
(function () {
    const MAX_IMAGES = {{ \App\Http\Controllers\ProductController::MAX_IMAGES }};
    const MAX_BYTES = 4 * 1024 * 1024;

    const picker = document.getElementById('galleryPicker');
    const finalInput = document.getElementById('galleryInput');
    const dropzone = document.getElementById('dropzone');
    const pendingBox = document.getElementById('pendingTiles');
    const counter = document.getElementById('imgCounter');

    const cropModalEl = document.getElementById('cropModal');
    const cropModal = new bootstrap.Modal(cropModalEl, { backdrop: 'static', keyboard: false });
    const cropImg = document.getElementById('cropImage');

    let pending = [];        // [{ id, file, url }]  crop ho chuki, submit hone wali images
    let queue = [];          // crop ka intezaar karti files
    let currentFile = null;  // abhi crop dialog me wali file
    let cropper = null;
    let nextId = 1;
    let mainChoice = null;   // 'p<id>' jab nayi image ko main chuna ho

    const keptExisting = () => document.querySelectorAll('.js-existing-tile:not(.removed)').length;
    const used = () => keptExisting() + pending.length;
    const mainRadios = () => [...document.querySelectorAll('input[name="main_image"]:not(:disabled)')];

    function updateCounter() {
        counter.textContent = used();
    }

    // Pehli (bachi hui) image ko main bana do agar koi chuni na ho
    function ensureMain() {
        const radios = mainRadios();
        if (!radios.length || radios.some(r => r.checked)) return;
        radios[0].checked = true;
        mainChoice = radios[0].value.startsWith('new-') ? 'p' + pending[0].id : null;
    }

    // Cropped files ko asli form input me daalo, taaki normal submit se chali jayein
    function syncInput() {
        const dt = new DataTransfer();
        pending.forEach(p => dt.items.add(p.file));
        finalInput.files = dt.files;
    }

    function renderPending() {
        pendingBox.replaceChildren();

        pending.forEach((p, index) => {
            const tile = document.createElement('div');
            tile.className = 'gal-tile';

            const img = document.createElement('img');
            img.src = p.url;
            img.alt = '';

            const label = document.createElement('label');
            label.className = 'gal-main';
            const radio = document.createElement('input');
            radio.type = 'radio';
            radio.name = 'main_image';
            radio.value = 'new-' + index;     // server isi index se file pehchanta hai
            radio.className = 'form-check-input mt-0';
            radio.checked = mainChoice === 'p' + p.id;
            radio.addEventListener('change', () => { mainChoice = 'p' + p.id; });
            label.append(radio, document.createTextNode(' ' + t('Main')));

            const del = document.createElement('button');
            del.type = 'button';
            del.className = 'btn-close gal-remove';
            del.title = t('Remove');
            del.addEventListener('click', () => {
                URL.revokeObjectURL(p.url);
                pending = pending.filter(x => x.id !== p.id);
                if (mainChoice === 'p' + p.id) mainChoice = null;
                renderPending();
            });

            tile.append(img, label, del);
            pendingBox.appendChild(tile);
        });

        syncInput();
        ensureMain();
        updateCounter();
    }

    function addPending(file) {
        pending.push({ id: nextId++, file, url: URL.createObjectURL(file) });
        renderPending();
    }

    // ---------- Files aane par: queue me daalo, ek ek karke crop dikhao ----------
    function handleFiles(fileList) {
        const all = [...fileList];
        const files = all.filter(f => /^image\/(jpeg|png|webp)$/.test(f.type));

        if (files.length !== all.length) {
            showToast(t('Only JPG, PNG or WEBP images are allowed.'), 'danger');
        }

        const room = Math.max(0, MAX_IMAGES - used() - queue.length - (currentFile ? 1 : 0));
        if (files.length > room) {
            showToast(t('You can add :p0 more image(s).', { p0: room }), 'info');
        }

        queue.push(...files.slice(0, room));
        if (!currentFile) nextInQueue();
    }

    function nextInQueue() {
        if (!queue.length) {
            currentFile = null;
            return;
        }

        currentFile = queue.shift();
        document.getElementById('cropFileName').textContent = currentFile.name;
        document.getElementById('cropRemaining').textContent =
            queue.length ? t(':p0 more waiting', { p0: queue.length }) : '';

        cropImg.src = URL.createObjectURL(currentFile);
        cropModal.show();
    }

    function initCropper() {
        if (cropper) cropper.destroy();
        cropper = new Cropper(cropImg, {
            viewMode: 1,
            aspectRatio: 1,
            autoCropArea: 1,
            background: false,
            responsive: true,
        });
        setRatioButtons('1');
    }

    cropModalEl.addEventListener('shown.bs.modal', () => {
        if (cropImg.complete && cropImg.naturalWidth) initCropper();
        else cropImg.addEventListener('load', initCropper, { once: true });
    });

    cropModalEl.addEventListener('hidden.bs.modal', () => {
        if (cropper) { cropper.destroy(); cropper = null; }
        URL.revokeObjectURL(cropImg.src);
        currentFile = null;
        nextInQueue(); // agli file (agar hai)
    });

    // ---------- Crop dialog ke buttons ----------
    const ratioButtons = [...document.querySelectorAll('#ratioGroup [data-ratio]')];
    function setRatioButtons(value) {
        ratioButtons.forEach(b => b.classList.toggle('active', b.dataset.ratio === value));
    }
    ratioButtons.forEach(btn => btn.addEventListener('click', () => {
        if (!cropper) return;
        cropper.setAspectRatio(btn.dataset.ratio === 'free' ? NaN : parseFloat(btn.dataset.ratio));
        setRatioButtons(btn.dataset.ratio);
    }));

    document.getElementById('cropRotateLeft').addEventListener('click', () => cropper && cropper.rotate(-90));
    document.getElementById('cropRotateRight').addEventListener('click', () => cropper && cropper.rotate(90));
    document.getElementById('cropReset').addEventListener('click', () => cropper && cropper.reset());

    document.getElementById('cropApply').addEventListener('click', () => {
        if (!cropper) return;
        const canvas = cropper.getCroppedCanvas({ maxWidth: 1600, maxHeight: 1600, fillColor: '#ffffff' });
        canvas.toBlob((blob) => {
            if (!blob) return showToast(t('Could not crop this image.'), 'danger');
            const base = currentFile.name.replace(/\.[^.]+$/, '');
            addPending(new File([blob], base + '.jpg', { type: 'image/jpeg' }));
            cropModal.hide();
        }, 'image/jpeg', 0.88);
    });

    document.getElementById('cropOriginal').addEventListener('click', () => {
        if (currentFile.size > MAX_BYTES) {
            return showToast(t('This image is larger than 4 MB. Please crop it instead.'), 'danger');
        }
        addPending(currentFile);
        cropModal.hide();
    });

    document.getElementById('cropSkip').addEventListener('click', () => cropModal.hide());

    document.getElementById('cropCancelAll').addEventListener('click', () => {
        queue = [];
        cropModal.hide();
    });

    // ---------- Dropzone ----------
    ['dragenter', 'dragover'].forEach(ev => dropzone.addEventListener(ev, (e) => {
        e.preventDefault();
        dropzone.classList.add('dz-active');
    }));
    ['dragleave', 'drop'].forEach(ev => dropzone.addEventListener(ev, (e) => {
        e.preventDefault();
        dropzone.classList.remove('dz-active');
    }));
    dropzone.addEventListener('drop', (e) => handleFiles(e.dataTransfer.files));
    dropzone.addEventListener('click', () => picker.click());
    dropzone.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); picker.click(); }
    });
    picker.addEventListener('change', () => { handleFiles(picker.files); picker.value = ''; });

    // ---------- Pehle se saved images: remove tick aur main choice ----------
    document.querySelectorAll('.js-remove-existing').forEach(cb => cb.addEventListener('change', () => {
        const tile = cb.closest('.js-existing-tile');
        tile.classList.toggle('removed', cb.checked);

        const radio = tile.querySelector('input[name="main_image"]');
        if (radio) {
            radio.disabled = cb.checked;
            if (cb.checked) radio.checked = false;
        }
        ensureMain();
        updateCounter();
    }));

    document.addEventListener('change', (e) => {
        if (e.target.name === 'main_image' && e.target.value.startsWith('existing-')) mainChoice = null;
    });

    updateCounter();
    ensureMain();
})();
</script>
@endpush
