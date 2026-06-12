import apiClient from './axios';

export const recordManualAttendance = (payload) =>
  apiClient.post('/attendance/manual', payload);

export const generateAttendanceQr = (payload) =>
  apiClient.post('/attendance/qr/generate', payload);

export const scanAttendanceQr = (payload) =>
  apiClient.post('/attendance/qr/scan', payload);

export const getStudentAttendance = (params = {}) =>
  apiClient.get('/attendance/student', { params });

export const getCourseAttendance = (courseOfferingId, params = {}) =>
  apiClient.get(`/attendance/course/${courseOfferingId}`, { params });

export const getAttendanceAnalytics = (params = {}) =>
  apiClient.get('/attendance/analytics', { params });

