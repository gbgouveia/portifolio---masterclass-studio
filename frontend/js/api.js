/**
 * Cliente HTTP para APIs do Backend
 * MasterClass Studio
 */

class API {
    constructor(baseURL = 'http://localhost/masterclass-studio/backend/api') {
        this.baseURL = baseURL;
        this.token = localStorage.getItem('auth_token');
    }

    setToken(token) {
        this.token = token;
        localStorage.setItem('auth_token', token);
    }

    clearToken() {
        this.token = null;
        localStorage.removeItem('auth_token');
    }

    async request(endpoint, options = {}) {
        const url = `${this.baseURL}${endpoint}`;
        const headers = {
            'Content-Type': 'application/json',
            ...options.headers
        };

        if (this.token) {
            headers['Authorization'] = `Bearer ${this.token}`;
        }

        try {
            const response = await fetch(url, {
                ...options,
                headers
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Erro na requisição');
            }

            return data;
        } catch (error) {
            console.error('Erro na API:', error);
            throw error;
        }
    }

    auth = {
        login: (email, password) => 
            this.request('/auth/login.php', {
                method: 'POST',
                body: JSON.stringify({ email, password })
            }),

        register: (name, email, password, confirmPassword, interest) =>
            this.request('/auth/register.php', {
                method: 'POST',
                body: JSON.stringify({ name, email, password, confirm_password: confirmPassword, interest })
            }),

        logout: () =>
            this.request('/auth/logout.php', {
                method: 'POST'
            }),

        verify: () =>
            this.request('/auth/verify.php', {
                method: 'GET'
            })
    };

    courses = {
        list: () =>
            this.request('/courses/list.php', {
                method: 'GET'
            })
    };

    leads = {
        capture: (name, email, interest) =>
            this.request('/leads/capture.php', {
                method: 'POST',
                body: JSON.stringify({ name, email, interest })
            })
    };
}

const api = new API();
