import { createContext, useContext, useEffect, useMemo, useState } from 'react';
import translations from '../i18n/translations';

const LOCALE_KEY = 'srms_locale';
const THEME_KEY = 'srms_theme';
const VOICE_KEY = 'srms_voice_enabled';

const UiPreferencesContext = createContext(null);

const getStored = (key, fallback) => {
  try {
    return window.localStorage.getItem(key) || fallback;
  } catch {
    return fallback;
  }
};

const resolveTheme = () => getStored(THEME_KEY, 'dark');
const resolveLocale = () => getStored(LOCALE_KEY, 'en');
const resolveVoice = () => getStored(VOICE_KEY, 'true') !== 'false';

function translate(key, locale, fallback = '') {
  const segments = key.split('.');
  return segments.reduce((value, segment) => {
    if (value && typeof value === 'object' && segment in value) {
      return value[segment];
    }
    return null;
  }, translations[locale] || translations.en) || fallback;
}

export const UiPreferencesProvider = ({ children }) => {
  const [locale, setLocale] = useState(resolveLocale());
  const [theme, setTheme] = useState(resolveTheme());
  const [voiceEnabled, setVoiceEnabled] = useState(resolveVoice());

  useEffect(() => {
    localStorage.setItem(LOCALE_KEY, locale);
  }, [locale]);

  useEffect(() => {
    localStorage.setItem(THEME_KEY, theme);
    document.documentElement.classList.toggle('dark', theme === 'dark');
  }, [theme]);

  useEffect(() => {
    localStorage.setItem(VOICE_KEY, voiceEnabled ? 'true' : 'false');
  }, [voiceEnabled]);

  const t = (key, fallback = '') => translate(key, locale, fallback);

  const value = useMemo(
    () => ({
      locale,
      setLocale,
      theme,
      setTheme,
      voiceEnabled,
      setVoiceEnabled,
      t,
    }),
    [locale, theme, voiceEnabled]
  );

  return <UiPreferencesContext.Provider value={value}>{children}</UiPreferencesContext.Provider>;
};

export const useUiPreferences = () => {
  const context = useContext(UiPreferencesContext);

  if (!context) {
    throw new Error('useUiPreferences must be used within UiPreferencesProvider');
  }

  return context;
};
