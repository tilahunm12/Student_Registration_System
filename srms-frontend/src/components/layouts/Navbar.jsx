import { useMemo } from 'react';
import { Moon, Sun, Globe, Volume2, LogOut, Sparkles } from 'lucide-react';
import { useAuth } from '../../contexts/AuthContext';
import { useUiPreferences } from '../../contexts/UiPreferencesContext';
import { motion } from 'framer-motion';

export default function Navbar() {
  const { logout, user } = useAuth();
  const { locale, setLocale, theme, setTheme, voiceEnabled, setVoiceEnabled, t } = useUiPreferences();

  const roleLabel = useMemo(() => {
    const role = user?.role?.name?.toLowerCase();
    if (role === 'admin') return 'Academic Administrator';
    if (role === 'instructor') return 'Academic Instructor';
    if (role === 'student') return 'Enrolled Student';
    return 'SRMS Hub';
  }, [user]);

  return (
    <motion.header 
      initial={{ opacity: 0, y: -10 }}
      animate={{ opacity: 1, y: 0 }}
      className="sticky top-0 z-30 w-full border-b border-slate-800/60 bg-slate-950/60 backdrop-blur-md px-6 py-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
    >
      {/* Welcome Title */}
      <div>
        <div className="flex items-center gap-2">
          <h2 className="text-xl font-bold tracking-tight text-white">{t('navbar.dashboard', 'Dashboard')}</h2>
          <span className="inline-flex items-center gap-1 rounded-full bg-primary-500/10 px-2.5 py-0.5 text-xs font-medium text-primary-300 border border-primary-500/20">
            <Sparkles className="w-3 h-3 text-primary-400" /> Active Session
          </span>
        </div>
        <p className="text-xs text-slate-400 mt-1.5 font-medium">{roleLabel}</p>
      </div>

      {/* Action Settings Panel */}
      <div className="flex flex-wrap items-center gap-3">
        {/* Language Selection */}
        <div className="flex items-center gap-2 rounded-xl border border-slate-800 bg-slate-950/70 px-3 py-1.5 text-sm text-slate-200 focus-within:border-primary-500/30 transition-all duration-200">
          <Globe className="h-4 w-4 text-slate-400" />
          <label htmlFor="language-select" className="sr-only">{t('navbar.language', 'Language')}</label>
          <select
            id="language-select"
            value={locale}
            onChange={(event) => setLocale(event.target.value)}
            className="bg-transparent text-xs text-slate-100 outline-none cursor-pointer border-none p-0 pr-6"
          >
            <option value="en" className="bg-slate-900 text-slate-100">English</option>
            <option value="am" className="bg-slate-900 text-slate-100">አማርኛ</option>
          </select>
        </div>

        {/* Theme Toggler */}
        <motion.button
          type="button"
          onClick={() => setTheme(theme === 'dark' ? 'light' : 'dark')}
          whileHover={{ scale: 1.02 }}
          whileTap={{ scale: 0.98 }}
          className="rounded-xl border border-slate-800 bg-slate-950/70 hover:bg-slate-900/50 hover:border-slate-700/60 px-4 py-2 text-slate-200 transition-all duration-200 flex items-center gap-2 text-xs font-semibold shadow-sm"
        >
          {theme === 'dark' ? (
            <Sun className="h-4 w-4 text-amber-400" />
          ) : (
            <Moon className="h-4 w-4 text-primary-400" />
          )}
          <span>{t('navbar.theme', 'Theme')}</span>
        </motion.button>

        {/* Voice Greeting Toggler */}
        <motion.button
          type="button"
          onClick={() => setVoiceEnabled(!voiceEnabled)}
          whileHover={{ scale: 1.02 }}
          whileTap={{ scale: 0.98 }}
          className={`rounded-xl border px-4 py-2 transition-all duration-200 flex items-center gap-2 text-xs font-semibold shadow-sm ${
            voiceEnabled 
              ? 'border-primary-500/30 bg-primary-500/10 text-primary-300' 
              : 'border-slate-800 bg-slate-950/70 hover:bg-slate-900/50 hover:border-slate-700/60 text-slate-200'
          }`}
        >
          <Volume2 className={`h-4 w-4 ${voiceEnabled ? 'text-primary-400' : 'text-slate-400'}`} />
          <span>{t('navbar.voice', 'Voice')}</span>
        </motion.button>

        {/* Logout Toggler */}
        <motion.button
          type="button"
          onClick={logout}
          whileHover={{ scale: 1.02 }}
          whileTap={{ scale: 0.98 }}
          className="rounded-xl border border-danger-500/20 bg-danger-500/10 hover:bg-danger-500/20 text-danger-300 px-4 py-2 transition-all duration-200 flex items-center gap-2 text-xs font-semibold shadow-sm"
        >
          <LogOut className="h-4 w-4 text-danger-400" />
          <span>{t('navbar.logout', 'Log Out')}</span>
        </motion.button>
      </div>
    </motion.header>
  );
}