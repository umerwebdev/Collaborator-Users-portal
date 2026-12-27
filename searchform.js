(() => {
    const searchForm = document.getElementById('search-form');
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-Results');

    if (searchForm && searchInput && searchResults) {
        const searchEndpoint = searchForm.dataset.searchUrl || searchForm.getAttribute('action') || '';
        let debounceTimer = null;
        let activeController = null;

        const clearResults = () => {
            searchResults.replaceChildren();
            searchResults.classList.remove('is-visible');
        };

        const renderMessage = (text) => {
            const p = document.createElement('p');
            p.textContent = text;
            searchResults.replaceChildren(p);
            searchResults.classList.add('is-visible');
        };

        const renderUsers = (users) => {
            if (!Array.isArray(users) || users.length === 0) {
                renderMessage('No matching users found.');
                return;
            }

            const list = document.createElement('ul');
            list.className = 'collection';

            users.forEach((user) => {
                const item = document.createElement('li');
                item.className = 'dynamic-search-results';

                const usernameEl = document.createElement('p');
                usernameEl.textContent = String(user.username ?? '');
                item.appendChild(usernameEl);

                if (typeof user.email === 'string' && user.email !== '') {
                    const emailEl = document.createElement('p');
                    emailEl.textContent = user.email;
                    item.appendChild(emailEl);
                }

                const roleEl = document.createElement('p');
                roleEl.textContent = String(user.role ?? '');
                item.appendChild(roleEl);

                list.appendChild(item);
            });

            searchResults.replaceChildren(list);
            searchResults.classList.add('is-visible');
        };

        const runSearch = async (query) => {
            if (!searchEndpoint) {
                return;
            }

            if (activeController) {
                activeController.abort();
            }
            activeController = new AbortController();

            renderMessage('Loading...');

            try {
                const url = `${searchEndpoint}?targetValue=${encodeURIComponent(query)}`;
                const response = await fetch(url, {
                    method: 'GET',
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                    signal: activeController.signal,
                });

                if (!response.ok) {
                    renderMessage('Unable to fetch search results.');
                    return;
                }

                const payload = await response.json();
                renderUsers(payload.results);
            } catch (err) {
                if (err && err.name === 'AbortError') {
                    return;
                }
                renderMessage('Search request failed. Please try again.');
            }
        };

        searchForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const value = searchInput.value.trim();
            if (value.length >= 2) {
                runSearch(value);
            } else {
                clearResults();
            }
        });

        searchInput.addEventListener('input', (event) => {
            const targetValue = event.target.value.trim();
            window.clearTimeout(debounceTimer);

            if (targetValue.length === 0) {
                if (activeController) {
                    activeController.abort();
                }
                clearResults();
                return;
            }

            if (targetValue.length < 2) {
                renderMessage('Type at least 2 characters to search.');
                return;
            }

            debounceTimer = window.setTimeout(() => {
                runSearch(targetValue);
            }, 250);
        });

        searchInput.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                clearResults();
            }
        });
    }

    // Handle confirmation dialogs on destructive forms without inline JavaScript
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || 'Are you sure?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
})();
