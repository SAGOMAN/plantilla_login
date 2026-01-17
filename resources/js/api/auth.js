import api from './axios';

/**
 * Servicio de autenticación
 */
export const authService = {
    /**
     * Inicia sesión
     * @param {string} email 
     * @param {string} password 
     * @returns {Promise}
     */
    async login(email, password) {
        try {
            const response = await api.post('/auth/login', {
                email,
                password
            });

            if (response.data.status === 200 && response.data.data) {
                // Guardar token, usuario y programas
                localStorage.setItem('token', response.data.data.token);
                localStorage.setItem('user', JSON.stringify(response.data.data.user));
                if (response.data.data.programs) {
                    localStorage.setItem('programs', JSON.stringify(response.data.data.programs));
                }
                return response.data;
            }

            throw new Error(response.data.message || 'Error al iniciar sesión');
        } catch (error) {
            throw error;
        }
    },

    /**
     * Cierra sesión
     * @returns {Promise}
     */
    async logout() {
        try {
            await api.post('/auth/logout');
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            localStorage.removeItem('programs');
            return true;
        } catch (error) {
            // Aunque falle, limpiamos el localStorage
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            localStorage.removeItem('programs');
            throw error;
        }
    },

    /**
     * Obtiene el usuario autenticado actual
     * @returns {Promise}
     */
    async getMe() {
        try {
            const response = await api.get('/auth/me');
            if (response.data.status === 200) {
                const userData = response.data.data.user || response.data.data;
                const programs = response.data.data.programs || [];
                localStorage.setItem('user', JSON.stringify(userData));
                localStorage.setItem('programs', JSON.stringify(programs));
                return userData;
            }
            throw new Error('No se pudo obtener el usuario');
        } catch (error) {
            throw error;
        }
    },

    /**
     * Obtiene los programas del usuario autenticado
     * @returns {Promise}
     */
    async getPrograms() {
        try {
            const response = await api.get('/auth/programs');
            if (response.data.status === 200) {
                localStorage.setItem('programs', JSON.stringify(response.data.data));
                return response.data.data;
            }
            throw new Error('No se pudieron obtener los programas');
        } catch (error) {
            throw error;
        }
    },

    /**
     * Verifica si el usuario está autenticado
     * @returns {boolean}
     */
    isAuthenticated() {
        return !!localStorage.getItem('token');
    },

    /**
     * Obtiene el usuario del localStorage
     * @returns {Object|null}
     */
    getUser() {
        const user = localStorage.getItem('user');
        return user ? JSON.parse(user) : null;
    },

    /**
     * Obtiene el token del localStorage
     * @returns {string|null}
     */
    getToken() {
        return localStorage.getItem('token');
    },

    /**
     * Obtiene los programas del localStorage
     * @returns {Array}
     */
    getPrograms() {
        const programs = localStorage.getItem('programs');
        return programs ? JSON.parse(programs) : [];
    }
};
