/**
 * Lógica de Autenticação Frontend
 * MasterClass Studio
 */

class AuthManager {
    constructor() {
        this.user = null;
        this.isAuthenticated = false;
        this.init();
    }

    async init() {
        const token = localStorage.getItem('auth_token');
        if (token) {
            try {
                const response = await api.auth.verify();
                if (response.success) {
                    this.user = response.user;
                    this.isAuthenticated = true;
                    this.updateUI();
                }
            } catch (error) {
                this.logout();
            }
        }
    }

    async login(email, password) {
        try {
            const response = await api.auth.login(email, password);
            if (response.success) {
                api.setToken(response.token);
                this.user = response.user;
                this.isAuthenticated = true;
                this.updateUI();
                return { success: true, message: 'Login realizado com sucesso' };
            }
            return { success: false, message: response.message };
        } catch (error) {
            return { success: false, message: error.message };
        }
    }

    async register(name, email, password, confirmPassword, interest) {
        try {
            const response = await api.auth.register(name, email, password, confirmPassword, interest);
            if (response.success) {
                return { success: true, message: 'Registro realizado com sucesso' };
            }
            return { success: false, message: response.message };
        } catch (error) {
            return { success: false, message: error.message };
        }
    }

    async logout() {
        try {
            await api.auth.logout();
        } catch (error) {
            console.error('Erro ao fazer logout:', error);
        }
        
        api.clearToken();
        this.user = null;
        this.isAuthenticated = false;
        this.updateUI();
        window.location.href = '/masterclass-studio/frontend/index.html';
    }

    updateUI() {
        const authButtons = document.querySelector('.auth-buttons');
        if (!authButtons) return;

        if (this.isAuthenticated && this.user) {
            authButtons.innerHTML = `
                <a href="/masterclass-studio/frontend/dashboard.html" class="btn btn-secondary btn-sm">Dashboard</a>
                <button onclick="authManager.logout()" class="btn btn-dark btn-sm">Sair</button>
            `;
        } else {
            authButtons.innerHTML = `
                <a href="/masterclass-studio/frontend/login.html" class="btn btn-secondary btn-sm">Login</a>
                <a href="/masterclass-studio/frontend/register.html" class="btn btn-primary btn-sm">Cadastro</a>
            `;
        }
    }

    requireAuth() {
        if (!this.isAuthenticated) {
            window.location.href = '/masterclass-studio/frontend/login.html';
        }
    }

    requireAdmin() {
        if (!this.isAuthenticated || this.user.role !== 'admin') {
            window.location.href = '/masterclass-studio/frontend/index.html';
        }
    }
}

const authManager = new AuthManager();
