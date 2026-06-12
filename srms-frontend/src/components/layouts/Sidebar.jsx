import { useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { motion, AnimatePresence } from 'framer-motion';
import { 
  LayoutDashboard, 
  Users, 
  Trophy, 
  Building2, 
  GraduationCap, 
  BookOpen, 
  ChevronLeft, 
  ChevronRight,
  Sparkles
} from 'lucide-react';
import { useUiPreferences } from '../../contexts/UiPreferencesContext';

export default function Sidebar() {
  const [collapsed, setCollapsed] = useState(false);
  const { t } = useUiPreferences();
  const location = useLocation();

  const menuItems = [
    { name: t('navbar.dashboard', 'Dashboard'), href: '/admin/dashboard', icon: LayoutDashboard },
    { name: t('navbar.users', 'Users'), href: '/admin/users', icon: Users },
    { name: t('navbar.leaderboard', 'Leaderboard'), href: '/leaderboard', icon: Trophy },
    { name: t('navbar.departments', 'Departments'), href: '/admin/departments', icon: Building2 },
    { name: t('navbar.programs', 'Programs'), href: '/admin/programs', icon: GraduationCap },
    { name: t('navbar.courses', 'Courses'), href: '/admin/courses', icon: BookOpen },
  ];

  const isActive = (href) => location.pathname === href;

  return (
    <motion.aside 
      animate={{ width: collapsed ? 80 : 256 }}
      transition={{ duration: 0.3, ease: [0.25, 0.8, 0.25, 1] }}
      className="relative min-h-screen border-r border-slate-800/80 bg-slate-950/80 backdrop-blur-xl text-slate-100 flex flex-col justify-between hidden md:flex shrink-0 shadow-2xl z-40"
    >
      <div className="p-4 flex-1">
        {/* Brand Logo Header */}
        <div className="mb-8 px-2 flex items-center justify-between min-h-[52px]">
          <AnimatePresence mode="wait">
            {!collapsed ? (
              <motion.div 
                key="full-logo"
                initial={{ opacity: 0, x: -10 }}
                animate={{ opacity: 1, x: 0 }}
                exit={{ opacity: 0, x: -10 }}
                className="flex items-center gap-3"
              >
                <div className="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-400 to-accent-500 flex items-center justify-center font-bold text-base text-white shadow-glow-sm">
                  SR
                </div>
                <div>
                  <h1 className="text-md font-bold leading-none text-white tracking-tight">SRMS</h1>
                  <p className="text-[10px] text-slate-400 mt-1 uppercase tracking-widest">University SaaS</p>
                </div>
              </motion.div>
            ) : (
              <motion.div 
                key="collapsed-logo"
                initial={{ opacity: 0, scale: 0.8 }}
                animate={{ opacity: 1, scale: 1 }}
                exit={{ opacity: 0, scale: 0.8 }}
                className="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-400 to-accent-500 flex items-center justify-center font-bold text-sm text-white mx-auto shadow-glow-sm"
              >
                SR
              </motion.div>
            )}
          </AnimatePresence>
        </div>

        {/* Navigation Items */}
        <nav className="space-y-1.5 px-1">
          {menuItems.map((item) => {
            const Icon = item.icon;
            const active = isActive(item.href);

            return (
              <Link key={item.href} to={item.href} className="block group">
                <motion.div
                  className={`relative flex items-center gap-3.5 px-3 py-3 rounded-xl text-sm font-medium transition-all duration-200 ${
                    active 
                      ? 'bg-primary-500/10 text-primary-300 border border-primary-500/20 shadow-glow-sm'
                      : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/30'
                  }`}
                  whileHover={{ scale: 1.02, x: collapsed ? 0 : 4 }}
                  whileTap={{ scale: 0.98 }}
                >
                  <Icon className={`w-5 h-5 flex-shrink-0 ${active ? 'text-primary-400' : 'text-slate-400 group-hover:text-slate-200'}`} />
                  
                  {!collapsed && (
                    <motion.span 
                      initial={{ opacity: 0 }}
                      animate={{ opacity: 1 }}
                      className="truncate"
                    >
                      {item.name}
                    </motion.span>
                  )}

                  {/* Active indicator bar */}
                  {active && (
                    <motion.div 
                      layoutId="activeSideBarBorder"
                      className="absolute left-0 top-1/4 bottom-1/4 w-1 rounded-r bg-primary-400"
                    />
                  )}

                  {/* Collapsed Tooltip */}
                  {collapsed && (
                    <div className="absolute left-full ml-4 px-2.5 py-1.5 rounded-lg bg-slate-900 border border-slate-700/50 text-xs font-semibold text-white whitespace-nowrap opacity-0 group-hover:opacity-100 pointer-events-none transition-all duration-250 transform translate-x-2 group-hover:translate-x-0 shadow-xl">
                      {item.name}
                    </div>
                  )}
                </motion.div>
              </Link>
            );
          })}
        </nav>
      </div>

      {/* Collapse Action Footer */}
      <div className="p-3 border-t border-slate-800/60 flex items-center justify-center">
        <button
          onClick={() => setCollapsed(!collapsed)}
          className="w-10 h-10 rounded-xl bg-slate-900/60 border border-slate-800 hover:bg-slate-800/50 flex items-center justify-center text-slate-400 hover:text-white transition-all shadow-md"
          aria-label={collapsed ? "Expand sidebar" : "Collapse sidebar"}
        >
          {collapsed ? <ChevronRight className="w-5 h-5" /> : <ChevronLeft className="w-5 h-5" />}
        </button>
      </div>
    </motion.aside>
  );
}
