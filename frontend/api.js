function getToken() {
    return localStorage.getItem('token');
}

function getUserRole() {
    return localStorage.getItem('userRole');
}

function getUserName() {
    return localStorage.getItem('userName');
}

function saveAuth(token, user) {
    localStorage.setItem('token', token);
    localStorage.setItem('userRole', user.role);
    localStorage.setItem('userName', user.name);
}

function clearAuth() {
    localStorage.removeItem('token');
    localStorage.removeItem('userRole');
    localStorage.removeItem('userName');
}

function handleExpiredSession() {
    clearAuth();
    window.location.href = 'login.html?reason=expired';
}

async function apiFetch(endpoint, options = {}) {
    const token = getToken();
    const headers = {
        Accept: 'application/json',
        ...options.headers,
    };

    if (!(options.body instanceof FormData) && options.body) {
        headers['Content-Type'] = 'application/json';
    }

    if (token) {
        headers['Authorization'] = `Bearer ${token}`;
    }

    const response = await fetch(`${API_BASE_URL}${endpoint}`, {
        ...options,
        headers,
    });

    if (response.status === 401) {
        handleExpiredSession();
        const error = new Error('Sesi berakhir, silakan login ulang.');
        error.status = 401;
        error.isExpired = true;
        throw error;
    }

    if (!response.ok) {
        const errorBody = await response.json().catch(() => null);
        const error = new Error(errorBody?.message || 'Terjadi kesalahan pada server.');
        error.status = response.status;
        error.body = errorBody;
        throw error;
    }

    if (response.status === 204) {
        return null;
    }

    return response.json();
}

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function showBanner(element, message, type = 'error') {
    if (!element) {
        return;
    }
    element.textContent = message;
    element.className = `banner ${type}`;
    element.classList.remove('hidden');
}

function clearBanner(element) {
    if (!element) {
        return;
    }
    element.textContent = '';
    element.className = 'banner hidden';
}

function showFieldErrors(form, errors) {
    Object.entries(errors).forEach(([field, messages]) => {
        const errorEl = form.querySelector(`#error-${field}`);
        if (errorEl) {
            errorEl.textContent = messages[0];
        }
    });
}

function clearFieldErrors(form) {
    form.querySelectorAll('[id^="error-"]').forEach((el) => {
        el.textContent = '';
    });
}

function setButtonLoading(button, isLoading, loadingText, defaultText) {
    if (!button) {
        return;
    }
    button.disabled = isLoading;
    button.textContent = isLoading ? loadingText : defaultText;
}

function renderPagination(container, meta, onPageChange) {
    if (!container) {
        return;
    }
    container.innerHTML = '';

    if (!meta || meta.last_page <= 1) {
        return;
    }

    if (meta.current_page > 1) {
        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.className = 'btn btn-secondary';
        prevBtn.textContent = 'Sebelumnya';
        prevBtn.addEventListener('click', () => onPageChange(meta.current_page - 1));
        container.appendChild(prevBtn);
    }

    const info = document.createElement('span');
    info.className = 'page-info';
    info.textContent = `Halaman ${meta.current_page} dari ${meta.last_page}`;
    container.appendChild(info);

    if (meta.current_page < meta.last_page) {
        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.className = 'btn btn-secondary';
        nextBtn.textContent = 'Berikutnya';
        nextBtn.addEventListener('click', () => onPageChange(meta.current_page + 1));
        container.appendChild(nextBtn);
    }
}

async function logout() {
    try {
        await apiFetch('/auth/logout', { method: 'POST' });
    } catch (error) {
        if (error.isExpired) {
            return;
        }
    } finally {
        clearAuth();
        window.location.href = 'login.html?reason=logout';
    }
}

function renderNavigation() {
    const token = getToken();
    const role = getUserRole();
    const name = getUserName();

    const creatorMenu = document.querySelector('#nav-creator');
    const collectionMenu = document.querySelector('#nav-collection');
    const loginMenu = document.querySelector('#nav-login');
    const registerMenu = document.querySelector('#nav-register');
    const logoutBtn = document.querySelector('#nav-logout');
    const userBadge = document.querySelector('#nav-user-badge');

    if (token) {
        loginMenu?.classList.add('hidden');
        registerMenu?.classList.add('hidden');
        collectionMenu?.classList.remove('hidden');
        logoutBtn?.classList.remove('hidden');

        if (userBadge) {
            userBadge.textContent = `${name || 'User'} (${role || 'user'})`;
            userBadge.classList.remove('hidden');
        }

        if (role === 'creator') {
            creatorMenu?.classList.remove('hidden');
        } else {
            creatorMenu?.classList.add('hidden');
        }

        if (logoutBtn) {
            logoutBtn.onclick = logout;
        }
    } else {
        loginMenu?.classList.remove('hidden');
        registerMenu?.classList.remove('hidden');
        collectionMenu?.classList.add('hidden');
        creatorMenu?.classList.add('hidden');
        logoutBtn?.classList.add('hidden');
        userBadge?.classList.add('hidden');
    }
}

function attachImageFallbacks(container) {
    container.querySelectorAll('img[data-fallback]').forEach((img) => {
        img.addEventListener('error', () => {
            const placeholder = document.createElement('div');
            placeholder.className = 'media-placeholder';
            placeholder.textContent = 'No Cover';
            img.replaceWith(placeholder);
        });
    });
}
