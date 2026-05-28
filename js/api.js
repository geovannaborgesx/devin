const API = {
    baseUrl: '',

    async get(url) {
        const res = await fetch(this.baseUrl + url, {
            credentials: 'include'
        });
        return res.json();
    },

    async post(url, data) {
        const res = await fetch(this.baseUrl + url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'include',
            body: JSON.stringify(data)
        });
        return res.json();
    },

    async put(url, data) {
        const res = await fetch(this.baseUrl + url, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'include',
            body: JSON.stringify(data)
        });
        return res.json();
    }
};

function getUser() {
    const u = localStorage.getItem('user');
    return u ? JSON.parse(u) : null;
}

function requireLogin() {
    const user = getUser();
    if (!user) {
        window.location.href = 'index.html';
        return null;
    }
    return user;
}

function requireAdminLogin() {
    const user = getUser();
    if (!user || user.role !== 'admin') {
        window.location.href = 'admin-login.html';
        return null;
    }
    return user;
}

function logout() {
    localStorage.removeItem('user');
    API.get('api/auth.php?action=logout');
    window.location.href = 'index.html';
}

function formatCurrency(value) {
    return parseFloat(value || 0).toLocaleString('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr + 'T00:00:00');
    return d.toLocaleDateString('pt-BR');
}

function formatTime(timeStr) {
    if (!timeStr) return '-';
    return timeStr.substring(0, 5);
}

const MESES = [
    'Janeiro', 'Fevereiro', 'Marco', 'Abril', 'Maio', 'Junho',
    'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
];

function showAlert(msg, type, containerId = 'alert-container') {
    const container = document.getElementById(containerId);
    if (container) {
        container.innerHTML = `<div class="alert alert-${type}">${msg}</div>`;
        setTimeout(() => { container.innerHTML = ''; }, 5000);
    }
}

function getInitials(name) {
    return name.split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase();
}
