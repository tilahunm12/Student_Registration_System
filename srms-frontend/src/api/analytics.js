import apiClient from './axios';

export const getAdminAnalytics = () => apiClient.get('/admin/analytics');

export const getAtRiskStudents = (params = {}) =>
  apiClient.get('/admin/at-risk-students', { params });

export const getGpaPrediction = (studentId) =>
  apiClient.get(`/admin/students/${studentId}/gpa-prediction`);

export const getGraduationEligibility = (studentId) =>
  apiClient.get(`/admin/students/${studentId}/graduation-eligibility`);

export const getPublicLeaderboard = () => apiClient.get('/leaderboard');

export const exportAnalytics = (format = 'csv') =>
  apiClient.get('/admin/analytics/export', {
    params: { format },
    responseType: 'blob',
  });

