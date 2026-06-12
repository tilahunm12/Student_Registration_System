import React, { useState, useEffect } from 'react';
import { motion } from 'framer-motion';
import { Menu, X, ChevronDown, Search, Bell, User, LogOut } from 'lucide-react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import { useAuth } from '../../contexts/AuthContext';

const PremiumLayout = ({ children, role = 'admin' }) => {
  const [sidebarOpen, setSidebarOpen] = useState(true);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const [scrolled, setScrolled] = useState(false);
  const location = useLocation();
  const { logout } = useAuth();
  const navigate = useNavigate();

  useEffect(() => {
    const handleScroll = () => {
      setScrolled(window.scrollY > 10);
    };
    window.addEventListener('scroll', handleScroll);
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  const navigationItems =
    role === 'admin'
      ? [
          { name: 'Dashboard', href: '/admin/dashboard', icon: '📊' },
          { name: 'Analytics', href: '/admin/analytics', icon: '📈' },
          { name: 'Students', href: '/admin/students', icon: '👥' },
          { name: 'Courses', href: '/admin/courses', icon: '📚' },
          { name: 'Departments', href: '/admin/departments', icon: '🏢' },
          { name: 'Reports', href: '/admin/reports', icon: '📋' },
          { name: 'Settings', href: '/admin/settings', icon: '⚙️' },
        ]
      : [
          { name: 'Dashboard', href: '/dashboard', icon: '📊' },
          { name: 'Courses', href: '/courses', icon: '📚' },
          { name: 'Grades', href: '/grades', icon: '📝' },
          { name: 'Attendance', href: '/attendance', icon: '✓' },
          { name: 'Transcript', href: '/transcript', icon: '📄' },
        ];

  const isActive = (href) => location.pathname === href;

  const sidebarVariants = {
    open: { x: 0, opacity: 1 },
    closed: { x: '-100%', opacity: 0 },
  };

  return (
    <div className="flex h-screen bg-slate-950 text-slate-100 overflow-hidden">
      {/* Sidebar */}
      <motion.aside
        initial={{ x: -280 }}
        animate={{ x: 0 }}
        className="fixed left-0 top-0 h-screen w-72 bg-slate-900/95 backdrop-blur-xl border-r border-slate-700/50 z-40 hidden lg:block shadow-2xl"
      >
        <div className="flex flex-col h-full">
          {/* Logo */}
          <div className="px-8 py-6 border-b border-slate-700/30">
            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center font-bold text-lg">
                SR
              </div>
              <div>
                <h1 className="text-lg font-bold text-white">SRMS</h1>
                <p className="text-xs text-slate-400">Student Registry</p>
              </div>
            </div>
          </div>

          {/* Navigation */}
          <nav className="flex-1 overflow-y-auto py-8 px-4">
            <div className="space-y-1">
              {navigationItems.map((item, index) => (
                <Link key={item.href} to={item.href}>
                  <motion.div
                    initial={{ opacity: 0, x: -20 }}
                    animate={{ opacity: 1, x: 0 }}
                    transition={{ delay: index * 0.05 }}
                    className={`px-4 py-3 rounded-lg flex items-center gap-3 text-sm font-medium transition-all duration-200 ${
                      isActive(item.href)
                        ? 'bg-primary-500/20 text-primary-300 border border-primary-500/30 shadow-lg shadow-primary-500/20'
                        : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50'
                    }`}
                  >
                    <span className="text-lg">{item.icon}</span>
                    <span>{item.name}</span>
                    {isActive(item.href) && (
                      <motion.div
                        className="ml-auto w-2 h-2 rounded-full bg-primary-400"
                        layoutId="activeIndicator"
                      />
                    )}
                  </motion.div>
                </Link>
              ))}
            </div>
          </nav>

          {/* User Profile */}
          <div className="px-4 py-4 border-t border-slate-700/30">
            <button
              onClick={logout}
              className="w-full px-4 py-3 rounded-lg bg-slate-800/50 hover:bg-slate-700/50 text-slate-300 hover:text-slate-100 flex items-center gap-2 text-sm font-medium transition-all duration-200"
            >
              <LogOut className="w-4 h-4" />
              Logout
            </button>
          </div>
        </div>
      </motion.aside>

      {/* Mobile Sidebar */}
      {mobileMenuOpen && (
        <motion.div
          initial={{ opacity: 0 }}
          animate={{ opacity: 1 }}
          className="fixed inset-0 bg-black/50 z-30 lg:hidden"
          onClick={() => setMobileMenuOpen(false)}
        />
      )}

      <motion.aside
        variants={sidebarVariants}
        animate={mobileMenuOpen ? 'open' : 'closed'}
        className="fixed left-0 top-0 h-screen w-72 bg-slate-900/95 backdrop-blur-xl border-r border-slate-700/50 z-40 lg:hidden"
      >
        <div className="flex flex-col h-full">
          <div className="px-8 py-6 border-b border-slate-700/30 flex items-center justify-between">
            <div className="flex items-center gap-3">
              <div className="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center font-bold text-xs">
                SR
              </div>
              <h1 className="text-lg font-bold text-white">SRMS</h1>
            </div>
            <button
              onClick={() => setMobileMenuOpen(false)}
              className="p-1 hover:bg-slate-800 rounded-lg transition-colors"
            >
              <X className="w-5 h-5" />
            </button>
          </div>

          <nav className="flex-1 overflow-y-auto py-6 px-4 space-y-1">
            {navigationItems.map((item) => (
              <Link key={item.href} to={item.href} onClick={() => setMobileMenuOpen(false)}>
                <div
                  className={`px-4 py-3 rounded-lg flex items-center gap-3 text-sm font-medium transition-all duration-200 ${
                    isActive(item.href)
                      ? 'bg-primary-500/20 text-primary-300 border border-primary-500/30'
                      : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800/50'
                  }`}
                >
                  <span className="text-lg">{item.icon}</span>
                  <span>{item.name}</span>
                </div>
              </Link>
            ))}
          </nav>
        </div>
      </motion.aside>

      {/* Main Content */}
      <div className="flex-1 flex flex-col overflow-hidden lg:ml-72">
        {/* Top Navbar */}
        <motion.header
          className={`sticky top-0 z-30 transition-all duration-300 ${
            scrolled
              ? 'bg-slate-900/95 backdrop-blur-xl border-b border-slate-700/30 shadow-lg'
              : 'bg-slate-950/50 border-b border-slate-700/10'
          }`}
        >
          <div className="px-6 py-4 flex items-center justify-between">
            <div className="flex items-center gap-4 flex-1">
              <button
                onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
                className="p-2 hover:bg-slate-800 rounded-lg transition-colors lg:hidden"
              >
                <Menu className="w-6 h-6" />
              </button>

              {/* Search Bar */}
              <div className="hidden md:flex flex-1 max-w-sm items-center gap-2 px-4 py-2 rounded-lg bg-slate-800/50 border border-slate-700/30 hover:border-slate-600/50 transition-colors">
                <Search className="w-4 h-4 text-slate-500" />
                <input
                  type="text"
                  placeholder="Search..."
                  className="flex-1 bg-transparent text-sm text-slate-200 placeholder-slate-500 outline-none"
                />
              </div>
            </div>

            {/* Right Actions */}
            <div className="flex items-center gap-4">
              {/* Notifications */}
              <motion.button
                whileHover={{ scale: 1.05 }}
                whileTap={{ scale: 0.95 }}
                className="p-2 hover:bg-slate-800 rounded-lg transition-colors relative"
              >
                <Bell className="w-5 h-5 text-slate-400 hover:text-slate-200" />
                <motion.span
                  className="absolute top-1 right-1 w-2 h-2 bg-danger-500 rounded-full"
                  animate={{ scale: [1, 1.2, 1] }}
                  transition={{ duration: 2, repeat: Infinity }}
                />
              </motion.button>

              {/* User Menu */}
              <motion.button
                whileHover={{ scale: 1.05 }}
                className="p-2 hover:bg-slate-800 rounded-lg transition-colors"
              >
                <User className="w-5 h-5 text-slate-400 hover:text-slate-200" />
              </motion.button>
            </div>
          </div>
        </motion.header>

        {/* Main Content Area */}
        <main className="flex-1 overflow-y-auto">
          <motion.div
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            transition={{ duration: 0.3 }}
            className="min-h-full"
          >
            {children}
          </motion.div>
        </main>
      </div>
    </div>
  );
};

export default PremiumLayout;
