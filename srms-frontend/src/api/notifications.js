import apiClient from './axios';

export const getNotifications = (params = {}) =>
  apiClient.get('/notifications', { params });

export const getLatestNotifications = (params = {}) =>
  apiClient.get('/notifications/latest', { params });

export const markNotificationAsRead = (id) =>
  apiClient.post(`/notifications/${id}/read`);

export const markAllNotificationsAsRead = () =>
  apiClient.post('/notifications/read-all');

export const deleteNotification = (id) =>
  apiClient.delete(`/notifications/${id}`);

