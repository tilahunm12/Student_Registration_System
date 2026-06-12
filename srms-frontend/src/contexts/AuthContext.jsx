import { createContext, useContext, useEffect, useMemo, useState } from 'react';
import toast from 'react-hot-toast';
import apiClient from '../api/axios';

const AuthContext = createContext(null);
const AUTH_TOKEN_KEY = 'auth_token';

export const AuthProvider = ({ children }) => {
  const [user, setUser] = useState(null);
  const [token, setToken] = useState(() => localStorage.getItem(AUTH_TOKEN_KEY));
  const [loading, setLoading] = useState(true);

  const authenticated = Boolean(user && token);
  const voiceEnabled = localStorage.getItem('srms_voice_enabled') !== 'false';
  const currentLocale = localStorage.getItem('srms_locale') || 'en';

  const speakText = (text) => {
    if (!voiceEnabled || typeof window === 'undefined' || !window.speechSynthesis) {
      return;
    }

    const utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = currentLocale === 'am' ? 'am-ET' : 'en-US';
    window.speechSynthesis.speak(utterance);
  };

  const saveToken = (newToken) => {
    localStorage.setItem(AUTH_TOKEN_KEY, newToken);
    setToken(newToken);
  };

  const clearAuth = () => {
    localStorage.removeItem(AUTH_TOKEN_KEY);
    setToken(null);
    setUser(null);
  };

  const handleInvalidToken = () => {
    clearAuth();
    toast.error('Your session has expired. Please sign in again.');
  };

  const fetchUser = async () => {
    const storedToken = localStorage.getItem(AUTH_TOKEN_KEY);

    if (!storedToken) {
      setUser(null);
      return null;
    }

    try {
      const response = await apiClient.get('/auth/me');
      const payload = response.data.data ?? response.data;
      const currentUser = payload.user ?? payload;

      setUser(currentUser);
      return currentUser;
    } catch (error) {
      if (error.response?.status === 401 || error.response?.status === 403) {
        handleInvalidToken();
      }

      return null;
    }
  };

  const login = async (credentials) => {
    setLoading(true);

    try {
      const response = await apiClient.post('/auth/login', credentials);
      const accessToken =
        response.data.token ||
        response.data.data?.access_token ||
        response.data.access_token ||
        response.data?.access_token;
      const userData =
        response.data.user ||
        response.data.data?.user ||
        response.data?.data?.user ||
        response.data;

      saveToken(accessToken);
      setUser(userData);
      toast.success('Welcome back!');
      speakText(`Welcome back, ${userData.name || userData.email || 'user'}`);
      return userData;
    } catch (error) {
      const message =
        error.response?.data?.message ||
        error.response?.data?.errors?.email?.[0] ||
        'Login failed. Please check your credentials.';

      toast.error(message);
      throw error;
    } finally {
      setLoading(false);
    }
  };

  const logout = async () => {
    setLoading(true);

    try {
      await apiClient.post('/auth/logout');
    } catch (error) {
      // Ignore backend logout failures; client should still clear local session.
    } finally {
      clearAuth();
      setLoading(false);
    }
  };

  useEffect(() => {
    const initializeAuth = async () => {
      const storedToken = localStorage.getItem(AUTH_TOKEN_KEY);

      if (!storedToken) {
        setLoading(false);
        return;
      }

      setToken(storedToken);
      await fetchUser();
      setLoading(false);
    };

    initializeAuth();
  }, []);

  const value = useMemo(
    () => ({
      user,
      token,
      loading,
      authenticated,
      login,
      logout,
      fetchUser,
    }),
    [user, token, loading, authenticated]
  );

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
};

export const useAuth = () => {
  const context = useContext(AuthContext);

  if (!context) {
    throw new Error('useAuth must be used within an AuthProvider');
  }

  return context;
};
