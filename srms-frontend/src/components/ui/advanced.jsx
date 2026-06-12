import React from 'react';
import { motion, AnimatePresence } from 'framer-motion';
import { X, AlertCircle, CheckCircle, InfoIcon } from 'lucide-react';

/**
 * Premium Modal Component with Glassmorphism
 */
export const Modal = ({ isOpen, onClose, title, children, size = 'md', footer }) => {
  const sizes = {
    sm: 'max-w-sm',
    md: 'max-w-md',
    lg: 'max-w-lg',
    xl: 'max-w-xl',
    '2xl': 'max-w-2xl',
  };

  return (
    <AnimatePresence>
      {isOpen && (
        <>
          <motion.div
            className="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm"
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            onClick={onClose}
          />

          <motion.div
            className={`fixed inset-0 z-50 flex items-center justify-center p-4`}
            initial={{ opacity: 0, scale: 0.95 }}
            animate={{ opacity: 1, scale: 1 }}
            exit={{ opacity: 0, scale: 0.95 }}
          >
            <motion.div
              className={`${sizes[size]} w-full bg-slate-900/95 backdrop-blur-xl rounded-2xl border border-slate-700/50 shadow-2xl overflow-hidden`}
              onClick={(e) => e.stopPropagation()}
            >
              {/* Header */}
              <div className="px-6 py-4 border-b border-slate-700/30 flex items-center justify-between">
                <h2 className="text-lg font-bold text-white">{title}</h2>
                <motion.button
                  whileHover={{ scale: 1.1 }}
                  whileTap={{ scale: 0.9 }}
                  onClick={onClose}
                  className="p-1 hover:bg-slate-800 rounded-lg transition-colors"
                >
                  <X className="w-5 h-5 text-slate-400 hover:text-slate-200" />
                </motion.button>
              </div>

              {/* Content */}
              <div className="px-6 py-6 max-h-96 overflow-y-auto">{children}</div>

              {/* Footer */}
              {footer && (
                <div className="px-6 py-4 border-t border-slate-700/30 flex items-center justify-end gap-3">
                  {footer}
                </div>
              )}
            </motion.div>
          </motion.div>
        </>
      )}
    </AnimatePresence>
  );
};

/**
 * Premium Alert Component
 */
export const Alert = ({ type = 'info', title, message, action, onClose, className = '' }) => {
  const typeConfig = {
    info: {
      bgColor: 'bg-primary-500/10 border-primary-500/30',
      iconColor: 'text-primary-400',
      icon: InfoIcon,
      accentColor: 'text-primary-300',
    },
    success: {
      bgColor: 'bg-success-500/10 border-success-500/30',
      iconColor: 'text-success-400',
      icon: CheckCircle,
      accentColor: 'text-success-300',
    },
    warning: {
      bgColor: 'bg-warning-500/10 border-warning-500/30',
      iconColor: 'text-warning-400',
      icon: AlertCircle,
      accentColor: 'text-warning-300',
    },
    error: {
      bgColor: 'bg-danger-500/10 border-danger-500/30',
      iconColor: 'text-danger-400',
      icon: AlertCircle,
      accentColor: 'text-danger-300',
    },
  };

  const config = typeConfig[type];
  const Icon = config.icon;

  return (
    <motion.div
      initial={{ opacity: 0, y: -10 }}
      animate={{ opacity: 1, y: 0 }}
      exit={{ opacity: 0, y: -10 }}
      className={`${config.bgColor} border rounded-lg p-4 backdrop-blur-sm ${className}`}
    >
      <div className="flex items-start justify-between gap-4">
        <div className="flex items-start gap-3 flex-1">
          <Icon className={`w-5 h-5 ${config.iconColor} flex-shrink-0 mt-0.5`} />
          <div>
            {title && <h4 className="font-semibold text-white mb-1">{title}</h4>}
            {message && <p className="text-sm text-slate-300">{message}</p>}
            {action && <div className="mt-3">{action}</div>}
          </div>
        </div>
        {onClose && (
          <motion.button
            whileHover={{ scale: 1.1 }}
            whileTap={{ scale: 0.9 }}
            onClick={onClose}
            className="p-1 hover:bg-slate-700/50 rounded transition-colors flex-shrink-0"
          >
            <X className="w-5 h-5 text-slate-400" />
          </motion.button>
        )}
      </div>
    </motion.div>
  );
};

/**
 * Premium Dropdown Menu
 */
export const Dropdown = ({ trigger, items = [], align = 'left' }) => {
  const [isOpen, setIsOpen] = React.useState(false);
  const dropdownRef = React.useRef(null);

  React.useEffect(() => {
    const handleClickOutside = (event) => {
      if (dropdownRef.current && !dropdownRef.current.contains(event.target)) {
        setIsOpen(false);
      }
    };

    document.addEventListener('mousedown', handleClickOutside);
    return () => document.removeEventListener('mousedown', handleClickOutside);
  }, []);

  return (
    <div className="relative" ref={dropdownRef}>
      <motion.div
        onClick={() => setIsOpen(!isOpen)}
        className="cursor-pointer"
      >
        {trigger}
      </motion.div>

      <AnimatePresence>
        {isOpen && (
          <motion.div
            className={`absolute top-full mt-2 ${align === 'right' ? 'right-0' : 'left-0'} min-w-48 bg-slate-900/95 backdrop-blur-xl rounded-xl border border-slate-700/50 shadow-xl overflow-hidden z-50`}
            initial={{ opacity: 0, y: -10, scale: 0.95 }}
            animate={{ opacity: 1, y: 0, scale: 1 }}
            exit={{ opacity: 0, y: -10, scale: 0.95 }}
          >
            {items.map((item, index) => (
              <motion.button
                key={index}
                onClick={() => {
                  item.onClick?.();
                  setIsOpen(false);
                }}
                className="w-full text-left px-4 py-3 hover:bg-slate-800/50 transition-colors border-b border-slate-700/30 last:border-0 text-sm text-slate-300 hover:text-white"
                whileHover={{ paddingLeft: '1.25rem' }}
              >
                {item.label}
              </motion.button>
            ))}
          </motion.div>
        )}
      </AnimatePresence>
    </div>
  );
};

/**
 * Premium Tabs Component
 */
export const Tabs = ({ tabs = [], defaultTab = 0, onChange }) => {
  const [activeTab, setActiveTab] = React.useState(defaultTab);

  const handleTabChange = (index) => {
    setActiveTab(index);
    onChange?.(index);
  };

  return (
    <div className="w-full">
      <div className="flex gap-1 border-b border-slate-700/30 overflow-x-auto">
        {tabs.map((tab, index) => (
          <motion.button
            key={index}
            onClick={() => handleTabChange(index)}
            className={`px-4 py-3 font-medium text-sm whitespace-nowrap transition-colors relative ${
              activeTab === index
                ? 'text-primary-300'
                : 'text-slate-400 hover:text-slate-300'
            }`}
          >
            {tab.label}
            {activeTab === index && (
              <motion.div
                className="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-primary-500 to-primary-400"
                layoutId="activeTab"
              />
            )}
          </motion.button>
        ))}
      </div>

      <div className="mt-6">
        <AnimatePresence mode="wait">
          <motion.div
            key={activeTab}
            initial={{ opacity: 0, y: 10 }}
            animate={{ opacity: 1, y: 0 }}
            exit={{ opacity: 0, y: -10 }}
            transition={{ duration: 0.2 }}
          >
            {tabs[activeTab]?.content}
          </motion.div>
        </AnimatePresence>
      </div>
    </div>
  );
};

/**
 * Premium Table Component
 */
export const Table = ({ headers = [], rows = [], loading = false }) => {
  return (
    <div className="w-full overflow-x-auto rounded-lg border border-slate-700/50">
      <table className="w-full">
        <thead className="bg-slate-800/50 border-b border-slate-700/50">
          <tr>
            {headers.map((header, index) => (
              <th
                key={index}
                className="px-6 py-4 text-left text-sm font-semibold text-slate-300"
              >
                {header}
              </th>
            ))}
          </tr>
        </thead>
        <tbody>
          {loading ? (
            Array.from({ length: 5 }).map((_, i) => (
              <tr key={i} className="border-b border-slate-700/30">
                {headers.map((_, j) => (
                  <td key={j} className="px-6 py-4">
                    <div className="h-4 bg-slate-700/20 rounded animate-pulse" />
                  </td>
                ))}
              </tr>
            ))
          ) : rows.length === 0 ? (
            <tr>
              <td colSpan={headers.length} className="px-6 py-12 text-center text-slate-500">
                No data available
              </td>
            </tr>
          ) : (
            rows.map((row, rowIndex) => (
              <motion.tr
                key={rowIndex}
                initial={{ opacity: 0 }}
                animate={{ opacity: 1 }}
                transition={{ delay: rowIndex * 0.05 }}
                className="border-b border-slate-700/30 hover:bg-slate-800/30 transition-colors"
              >
                {row.map((cell, cellIndex) => (
                  <td key={cellIndex} className="px-6 py-4 text-sm text-slate-300">
                    {cell}
                  </td>
                ))}
              </motion.tr>
            ))
          )}
        </tbody>
      </table>
    </div>
  );
};

/**
 * Premium Drawer Component (Side Panel)
 */
export const Drawer = ({ isOpen, onClose, title, children, position = 'right' }) => {
  return (
    <AnimatePresence>
      {isOpen && (
        <>
          <motion.div
            className="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm"
            initial={{ opacity: 0 }}
            animate={{ opacity: 1 }}
            exit={{ opacity: 0 }}
            onClick={onClose}
          />

          <motion.div
            className={`fixed top-0 ${position === 'right' ? 'right-0' : 'left-0'} h-screen w-full sm:w-96 z-50 bg-slate-900/95 backdrop-blur-xl border-${position === 'right' ? 'l' : 'r'} border-slate-700/50`}
            initial={{
              x: position === 'right' ? 400 : -400,
            }}
            animate={{
              x: 0,
            }}
            exit={{
              x: position === 'right' ? 400 : -400,
            }}
          >
            <div className="flex flex-col h-full">
              <div className="px-6 py-4 border-b border-slate-700/30 flex items-center justify-between">
                <h2 className="text-lg font-bold text-white">{title}</h2>
                <motion.button
                  whileHover={{ scale: 1.1 }}
                  whileTap={{ scale: 0.9 }}
                  onClick={onClose}
                  className="p-1 hover:bg-slate-800 rounded-lg transition-colors"
                >
                  <X className="w-5 h-5 text-slate-400 hover:text-slate-200" />
                </motion.button>
              </div>

              <div className="flex-1 overflow-y-auto px-6 py-6">{children}</div>
            </div>
          </motion.div>
        </>
      )}
    </AnimatePresence>
  );
};
