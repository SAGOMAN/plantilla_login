import api from './axios';

/**
 * Servicio de programas
 */
export const programsService = {
    /**
     * Obtiene todos los programas
     * @param {Object} params - Parámetros de paginación
     * @returns {Promise}
     */
    async getAll(params = {}) {
        const response = await api.get('/programs', { params });
        return response.data;
    },

    /**
     * Obtiene todos los programas activos (sin paginación)
     * @returns {Promise}
     */
    async getList() {
        const response = await api.get('/programs/list');
        return response.data;
    },

    /**
     * Obtiene un programa por ID
     * @param {number} id 
     * @returns {Promise}
     */
    async getById(id) {
        const response = await api.get(`/programs/${id}`);
        return response.data;
    },

    /**
     * Crea un nuevo programa
     * @param {Object} data 
     * @returns {Promise}
     */
    async create(data) {
        const response = await api.post('/programs', data);
        return response.data;
    },

    /**
     * Actualiza un programa
     * @param {number} id 
     * @param {Object} data 
     * @returns {Promise}
     */
    async update(id, data) {
        const response = await api.put(`/programs/${id}`, data);
        return response.data;
    },

    /**
     * Elimina un programa
     * @param {number} id 
     * @returns {Promise}
     */
    async delete(id) {
        const response = await api.delete(`/programs/${id}`);
        return response.data;
    },

    /**
     * Activa un programa
     * @param {number} id 
     * @returns {Promise}
     */
    async activate(id) {
        const response = await api.post(`/programs/${id}/activate`);
        return response.data;
    },

    /**
     * Desactiva un programa
     * @param {number} id 
     * @returns {Promise}
     */
    async deactivate(id) {
        const response = await api.post(`/programs/${id}/deactivate`);
        return response.data;
    },

    /**
     * Asigna un rol a un programa
     * @param {number} programId 
     * @param {string} role 
     * @returns {Promise}
     */
    async assignRole(programId, role) {
        const response = await api.post(`/programs/${programId}/assign-role`, { role });
        return response.data;
    },

    /**
     * Remueve un rol de un programa
     * @param {number} programId 
     * @param {string} role 
     * @returns {Promise}
     */
    async removeRole(programId, role) {
        const response = await api.post(`/programs/${programId}/remove-role`, { role });
        return response.data;
    },

    /**
     * Sincroniza los roles de un programa
     * @param {number} programId 
     * @param {Array} roles 
     * @returns {Promise}
     */
    async syncRoles(programId, roles) {
        const response = await api.post(`/programs/${programId}/sync-roles`, { roles });
        return response.data;
    },

    /**
     * Obtiene los roles de un programa
     * @param {number} id 
     * @returns {Promise}
     */
    async getRoles(id) {
        const response = await api.get(`/programs/${id}/roles`);
        return response.data;
    },

    /**
     * Obtiene los programas por rol
     * @param {number} roleId 
     * @returns {Promise}
     */
    async getByRole(roleId) {
        const response = await api.get(`/programs/by-role/${roleId}`);
        return response.data;
    }
};
