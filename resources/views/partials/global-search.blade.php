<div class="modal fade" id="searchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" style="margin-top: 8vh;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 1rem;">
            <div class="modal-header border-0 pb-0">
                <div class="input-group input-group-lg">
                    <span class="input-group-text bg-transparent border-0"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchInput" class="form-control border-0 shadow-none" placeholder="{{ __('Search products, categories, users, pages...') }}" autocomplete="off">
                    <span class="input-group-text bg-transparent border-0"><kbd>Esc</kbd></span>
                </div>
            </div>

            <div class="modal-body px-0 pb-2" id="searchResults"></div>

            <div class="modal-footer border-0 justify-content-start gap-3 small text-muted py-2">
                <span><kbd>&uarr;</kbd> <kbd>&darr;</kbd> {{ __('navigate') }}</span>
                <span><kbd>Enter</kbd> {{ __('open') }}</span>
                <span><kbd>Ctrl</kbd> + <kbd>K</kbd> {{ __('toggle') }}</span>
            </div>
        </div>
    </div>
</div>

<style>
    .search-group {
        font-size: .7rem; text-transform: uppercase; letter-spacing: .08em;
        color: var(--bs-secondary-color); padding: .75rem 1.25rem .35rem;
    }
    .search-item {
        display: flex; align-items: center; gap: .85rem;
        padding: .55rem 1.25rem; color: var(--bs-body-color); text-decoration: none;
    }
    .search-item:hover, .search-item.active { background: var(--soft-bg); color: var(--bs-body-color); }
    .search-icon {
        width: 38px; height: 38px; border-radius: .6rem; flex-shrink: 0;
        background: var(--soft-bg); color: #8b8ff5; overflow: hidden;
        display: inline-flex; align-items: center; justify-content: center;
    }
    .search-icon img { width: 100%; height: 100%; object-fit: contain; background: #fff; }
    .search-item .sub { font-size: .8rem; color: var(--bs-secondary-color); }
</style>

<script>
    (function () {
        const endpoint = @json(route('search'));
        const modalEl = document.getElementById('searchModal');
        const modal = new bootstrap.Modal(modalEl);
        const input = document.getElementById('searchInput');
        const results = document.getElementById('searchResults');

        let timer = null;
        let controller = null;
        let items = [];
        let active = -1;

        const openBtn = document.getElementById('openSearch');
        if (openBtn) openBtn.addEventListener('click', () => modal.show());

        // Ctrl/Cmd + K, ya "/" (jab kisi input me type na kar rahe hon)
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                modalEl.classList.contains('show') ? modal.hide() : modal.show();
                return;
            }
            const tag = document.activeElement.tagName;
            if (e.key === '/' && !/INPUT|TEXTAREA|SELECT/.test(tag) && !document.activeElement.isContentEditable) {
                e.preventDefault();
                modal.show();
            }
        });

        modalEl.addEventListener('shown.bs.modal', () => {
            input.focus();
            input.select();
            search(input.value.trim());
        });
        modalEl.addEventListener('hidden.bs.modal', () => {
            input.value = '';
            results.replaceChildren();
        });

        input.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => search(input.value.trim()), 250);
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowDown') { e.preventDefault(); setActive(active + 1); }
            else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(active - 1); }
            else if (e.key === 'Enter') {
                const target = items[active] || results.querySelector('.search-item');
                if (target) { e.preventDefault(); window.location.href = target.href; }
            }
        });

        function setActive(n) {
            items = [...results.querySelectorAll('.search-item')];
            if (!items.length) return;
            active = (n + items.length) % items.length;
            items.forEach((el, i) => el.classList.toggle('active', i === active));
            items[active].scrollIntoView({ block: 'nearest' });
        }

        async function search(q) {
            if (controller) controller.abort();
            controller = new AbortController();
            results.style.opacity = .5;

            try {
                const res = await fetch(endpoint + '?q=' + encodeURIComponent(q), {
                    signal: controller.signal,
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                });
                if (!res.ok) throw new Error('Search failed');
                const data = await res.json();
                render(data.groups, q);
            } catch (err) {
                if (err.name !== 'AbortError') showMessage(t('Search failed. Please try again.'));
            }
            results.style.opacity = 1;
        }

        function showMessage(message) {
            results.replaceChildren();
            const div = document.createElement('div');
            div.className = 'p-4 text-center text-muted';
            div.textContent = message;
            results.appendChild(div);
        }

        // textContent use hota hai, taaki product ke naam me HTML ho to bhi safe rahe
        function render(groups, q) {
            items = [];
            active = -1;

            if (!groups.length) {
                return showMessage(t('No results for ":q"', { q: q }));
            }

            results.replaceChildren();

            groups.forEach(group => {
                const title = document.createElement('div');
                title.className = 'search-group';
                title.textContent = group.title;
                results.appendChild(title);

                group.items.forEach(item => {
                    const link = document.createElement('a');
                    link.href = item.url;
                    link.className = 'search-item';

                    const icon = document.createElement('span');
                    icon.className = 'search-icon';
                    if (item.image) {
                        const img = document.createElement('img');
                        img.src = item.image;
                        img.alt = '';
                        icon.appendChild(img);
                    } else {
                        const i = document.createElement('i');
                        i.className = 'bi ' + item.icon;
                        icon.appendChild(i);
                    }

                    const text = document.createElement('div');
                    text.className = 'overflow-hidden';
                    const name = document.createElement('div');
                    name.className = 'fw-semibold text-truncate';
                    name.textContent = item.title;
                    text.appendChild(name);

                    if (item.subtitle) {
                        const sub = document.createElement('div');
                        sub.className = 'sub text-truncate';
                        sub.textContent = item.subtitle;
                        text.appendChild(sub);
                    }

                    link.append(icon, text);
                    results.appendChild(link);
                });
            });
        }
    })();
</script>