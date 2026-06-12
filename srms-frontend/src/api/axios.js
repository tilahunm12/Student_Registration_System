import axios from 'axios';
import toast from 'react-hot-toast';

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || '/api';

const apiClient = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
  withCredentials: false,
});

const getMessageFromError = (error) => {
  const data = error?.response?.data;
  if (!data) return error?.message || 'Request failed';

  if (typeof data?.message === 'string' && data.message.trim().length > 0) {
    return data.message;
  }

  const firstFieldError = data?.errors
    ? Object.values(data.errors)
        .flat()
        .find((v) => typeof v === 'string' && v.trim().length > 0)
    : null;

  return firstFieldError || 'Request failed';
};

apiClient.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('auth_token');
    const locale = localStorage.getItem('srms_locale') || 'en';

    if (token && config.headers) {
      config.headers.Authorization = `Bearer ${token}`;
    }

    if (config.headers) {
      config.headers['X-Locale'] = locale;
    }

    return config;
  },
  (error) => Promise.reject(error)
);

apiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    const status = error?.response?.status;

    if (status === 401 || status === 403) {
      toast.error('Your session has expired. Please sign in again.');
    } else if (status === 422) {
      toast.error(getMessageFromError(error));
    } else if (status && status >= 500) {
      toast.error('Server error. Please try again later.');
    } else {
      toast.error(getMessageFromError(error));
    }

    return Promise.reject(error);
  }
);

export default apiClient;
