import api from './axios';

/**
 * Servicio de roles
 */
export const rolesService = {
    /**
     * Obtiene todos los roles
     * @param {Object} params - Parámetros de paginación
     * @returns {Promise}
     */
    async getAll(params = {}) {
        const response = await api.get('/roles', { params });
        return response.data;
    },

    /**
     * Obtiene todos los roles activos (sin paginación)
     * @returns {Promise}
     */
    async getList() {
        const response = await api.get('/roles/list');
        return response.data;
    },

    /**
     * Obtiene un rol por ID
     * @param {number} id 
     * @returns {Promise}
     */
    async getById(id) {
        const response = await api.get(`/roles/${id}`);
        return response.data;
    },

    /**
     * Crea un nuevo rol
     * @param {Object} data 
     * @returns {Promise}
     */
    async create(data) {
        const response = await api.post('/roles', data);
        return response.data;
    },

    /**
     * Actualiza un rol
     * @param {number} id 
     * @param {Object} data 
     * @returns {Promise}
     */
    async update(id, data) {
        const response = await api.put(`/roles/${id}`, data);
        return response.data;
    },

    /**
     * Elimina un rol
     * @param {number} id 
     * @returns {Promise}
     */
    async delete(id) {
        const response = await api.delete(`/roles/${id}`);
        return response.data;
    },

    /**
     * Activa un rol
     * @param {number} id 
     * @returns {Promise}
     */
    async activate(id) {
        const response = await api.post(`/roles/${id}/activate`);
        return response.data;
    },

    /**
     * Desactiva un rol
     * @param {number} id 
     * @returns {Promise}
     */
    async deactivate(id) {
        const response = await api.post(`/roles/${id}/deactivate`);
        return response.data;
    },

    /**
     * Obtiene los usuarios de un rol
     * @param {number} id 
     * @returns {Promise}
     */
    async getUsers(id) {
        const response = await api.get(`/roles/${id}/users`);
        return response.data;
    }
};
