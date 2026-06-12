import apiClient from './axios';

export const getAnnouncements = (params = {}) =>
  apiClient.get('/announcements', { params });

export const createAnnouncement = (payload) =>
  apiClient.post('/announcements', payload);

export const updateAnnouncement = (id, payload) =>
  apiClient.put(`/announcements/${id}`, payload);

export const deleteAnnouncement = (id) =>
  apiClient.delete(`/announcements/${id}`);

