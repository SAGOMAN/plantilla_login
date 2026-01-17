import api from './axios';

/**
 * Servicio de usuarios
 */
export const usersService = {
    /**
     * Obtiene todos los usuarios
     * @param {Object} params - Parámetros de búsqueda y paginación
     * @returns {Promise}
     */
    async getAll(params = {}) {
        const response = await api.get('/users', { params });
        return response.data;
    },

    /**
     * Obtiene un usuario por ID
     * @param {number} id 
     * @returns {Promise}
     */
    async getById(id) {
        const response = await api.get(`/users/${id}`);
        return response.data;
    },

    /**
     * Crea un nuevo usuario
     * @param {Object} data 
     * @returns {Promise}
     */
    async create(data) {
        const response = await api.post('/users', data);
        return response.data;
    },

    /**
     * Actualiza un usuario
     * @param {number} id 
     * @param {Object} data 
     * @returns {Promise}
     */
    async update(id, data) {
        const response = await api.put(`/users/${id}`, data);
        return response.data;
    },

    /**
     * Elimina un usuario
     * @param {number} id 
     * @returns {Promise}
     */
    async delete(id) {
        const response = await api.delete(`/users/${id}`);
        return response.data;
    },

    /**
     * Asigna un rol a un usuario
     * @param {number} userId 
     * @param {string} role 
     * @returns {Promise}
     */
    async assignRole(userId, role) {
        const response = await api.post(`/users/${userId}/assign-role`, { role });
        return response.data;
    },

    /**
     * Remueve un rol de un usuario
     * @param {number} userId 
     * @param {string} role 
     * @returns {Promise}
     */
    async removeRole(userId, role) {
        const response = await api.post(`/users/${userId}/remove-role`, { role });
        return response.data;
    },

    /**
     * Sincroniza los roles de un usuario
     * @param {number} userId 
     * @param {Array} roles 
     * @returns {Promise}
     */
    async syncRoles(userId, roles) {
        const response = await api.post(`/users/${userId}/sync-roles`, { roles });
        return response.data;
    }
};
