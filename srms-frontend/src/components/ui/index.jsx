import React from 'react';
import { motion } from 'framer-motion';

/**
 * Premium Card Component with Glassmorphism and Hover Effects
 * Suitable for dashboards, analytics, and content sections
 */
export const Card = React.forwardRef(
  (
    {
      children,
      className = '',
      hover = true,
      animated = true,
      gradient = false,
      glassEffect = false,
      elevation = 'md',
      ...props
    },
    ref
  ) => {
    const hoverClasses = hover ? 'hover:shadow-lg hover:border-primary-500/30 transition-all duration-300' : '';
    const glassClasses = glassEffect
      ? 'backdrop-blur-xl bg-white/5 border border-white/10'
      : 'bg-slate-800/50 border border-slate-700/50';
    const elevationClasses = {
      xs: 'shadow-xs',
      sm: 'shadow-sm',
      md: 'shadow-md',
      lg: 'shadow-lg',
      xl: 'shadow-xl',
    }[elevation];

    const baseClasses = `rounded-xl overflow-hidden ${glassClasses} ${elevationClasses} ${hoverClasses} ${className}`;

    if (animated) {
      return (
        <motion.div
          ref={ref}
          className={baseClasses}
          initial={{ opacity: 0, y: 20 }}
          animate={{ opacity: 1, y: 0 }}
          transition={{ duration: 0.3, ease: 'easeOut' }}
          {...props}
        >
          {children}
        </motion.div>
      );
    }

    return (
      <div ref={ref} className={baseClasses} {...props}>
        {children}
      </div>
    );
  }
);

Card.displayName = 'Card';

/**
 * Premium Button Component with multiple variants
 */
export const Button = React.forwardRef(
  (
    {
      children,
      variant = 'primary',
      size = 'md',
      className = '',
      disabled = false,
      loading = false,
      ...props
    },
    ref
  ) => {
    const variants = {
      primary:
        'bg-primary-500 hover:bg-primary-600 text-white shadow-lg hover:shadow-glow-md disabled:opacity-50 disabled:cursor-not-allowed',
      secondary:
        'bg-slate-700 hover:bg-slate-600 text-slate-100 border border-slate-600 hover:border-slate-500',
      ghost:
        'bg-transparent hover:bg-slate-700/50 text-slate-300 hover:text-white border border-slate-700/50 hover:border-slate-600',
      danger:
        'bg-danger-500 hover:bg-danger-600 text-white shadow-lg hover:shadow-lg disabled:opacity-50',
      success:
        'bg-success-500 hover:bg-success-600 text-white shadow-lg hover:shadow-lg disabled:opacity-50',
    };

    const sizes = {
      xs: 'px-3 py-1.5 text-xs font-medium',
      sm: 'px-4 py-2 text-sm font-medium',
      md: 'px-6 py-2.5 text-base font-medium',
      lg: 'px-8 py-3 text-lg font-medium',
      xl: 'px-10 py-4 text-xl font-bold',
    };

    return (
      <motion.button
        ref={ref}
        className={`rounded-lg transition-all duration-200 flex items-center justify-center gap-2 ${variants[variant]} ${sizes[size]} ${className}`}
        whileHover={{ scale: disabled ? 1 : 1.02 }}
        whileTap={{ scale: disabled ? 1 : 0.98 }}
        disabled={disabled || loading}
        {...props}
      >
        {loading && <div className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" />}
        {children}
      </motion.button>
    );
  }
);

Button.displayName = 'Button';

/**
 * Premium Badge Component for status, tags, and labels
 */
export const Badge = ({ children, variant = 'default', size = 'md', className = '', ...props }) => {
  const variants = {
    default: 'bg-slate-700 text-slate-100 border border-slate-600',
    primary: 'bg-primary-500/20 text-primary-200 border border-primary-500/30',
    success: 'bg-success-500/20 text-success-200 border border-success-500/30',
    warning: 'bg-warning-500/20 text-warning-200 border border-warning-500/30',
    danger: 'bg-danger-500/20 text-danger-200 border border-danger-500/30',
    accent: 'bg-accent-500/20 text-accent-200 border border-accent-500/30',
  };

  const sizes = {
    sm: 'px-2.5 py-1 text-xs font-medium',
    md: 'px-3 py-1.5 text-sm font-medium',
    lg: 'px-4 py-2 text-base font-medium',
  };

  return (
    <span className={`inline-flex items-center rounded-full ${variants[variant]} ${sizes[size]} ${className}`} {...props}>
      {children}
    </span>
  );
};

/**
 * Premium Stat Card for displaying KPIs
 */
export const StatCard = ({ label, value, icon: Icon, trend, trendLabel, color = 'primary' }) => {
  const colorClasses = {
    primary: 'from-primary-500/20 to-primary-500/5 border-primary-500/20',
    success: 'from-success-500/20 to-success-500/5 border-success-500/20',
    warning: 'from-warning-500/20 to-warning-500/5 border-warning-500/20',
    danger: 'from-danger-500/20 to-danger-500/5 border-danger-500/20',
    accent: 'from-accent-500/20 to-accent-500/5 border-accent-500/20',
  };

  const trendColorClasses = {
    up: 'text-success-400',
    down: 'text-danger-400',
    neutral: 'text-slate-400',
  };

  return (
    <motion.div
      className={`bg-gradient-to-br ${colorClasses[color]} border rounded-lg p-6 backdrop-blur-sm`}
      initial={{ opacity: 0, y: 20 }}
      animate={{ opacity: 1, y: 0 }}
      transition={{ duration: 0.3 }}
      whileHover={{ translateY: -4 }}
    >
      <div className="flex items-start justify-between">
        <div>
          <p className="text-sm font-medium text-slate-400 mb-1">{label}</p>
          <h3 className="text-3xl font-bold text-white">{value}</h3>
          {trend && (
            <p className={`text-xs font-semibold mt-2 ${trendColorClasses[trend]}`}>
              {trend === 'up' && '↑'} {trend === 'down' && '↓'} {trendLabel}
            </p>
          )}
        </div>
        {Icon && <Icon className="w-8 h-8 text-slate-600" />}
      </div>
    </motion.div>
  );
};

/**
 * Premium Skeleton Loader for loading states
 */
export const Skeleton = ({ width = 'w-full', height = 'h-4', className = '', count = 1 }) => {
  return (
    <div className={`space-y-2 ${className}`}>
      {Array.from({ length: count }).map((_, i) => (
        <div
          key={i}
          className={`${width} ${height} bg-gradient-to-r from-slate-700 via-slate-600 to-slate-700 rounded animate-shimmer`}
          style={{
            backgroundSize: '200% 100%',
            animation: 'shimmer 2s infinite',
          }}
        />
      ))}
    </div>
  );
};

/**
 * Premium Empty State Component
 */
export const EmptyState = ({ icon: Icon, title, description, action, className = '' }) => {
  return (
    <motion.div
      className={`flex flex-col items-center justify-center py-12 ${className}`}
      initial={{ opacity: 0 }}
      animate={{ opacity: 1 }}
      transition={{ duration: 0.3 }}
    >
      {Icon && <Icon className="w-16 h-16 text-slate-600 mb-4" />}
      <h3 className="text-lg font-semibold text-slate-200 mb-2">{title}</h3>
      <p className="text-slate-400 text-sm mb-6 text-center max-w-sm">{description}</p>
      {action && <div>{action}</div>}
    </motion.div>
  );
};

/**
 * Premium Loading Spinner
 */
export const Spinner = ({ size = 'md', className = '' }) => {
  const sizes = {
    sm: 'w-4 h-4',
    md: 'w-8 h-8',
    lg: 'w-12 h-12',
    xl: 'w-16 h-16',
  };

  return (
    <motion.div
      className={`${sizes[size]} border-2 border-slate-600 border-t-primary-500 rounded-full ${className}`}
      animate={{ rotate: 360 }}
      transition={{ duration: 1, repeat: Infinity, ease: 'linear' }}
    />
  );
};

/**
 * Premium Toast Container
 */
export const Toast = ({ message, type = 'info', action }) => {
  const typeClasses = {
    info: 'bg-primary-500/20 border-primary-500/30 text-primary-200',
    success: 'bg-success-500/20 border-success-500/30 text-success-200',
    warning: 'bg-warning-500/20 border-warning-500/30 text-warning-200',
    error: 'bg-danger-500/20 border-danger-500/30 text-danger-200',
  };

  return (
    <motion.div
      className={`${typeClasses[type]} border rounded-lg p-4 backdrop-blur-sm flex items-center justify-between`}
      initial={{ opacity: 0, y: -20 }}
      animate={{ opacity: 1, y: 0 }}
      exit={{ opacity: 0, y: -20 }}
    >
      <p className="text-sm font-medium">{message}</p>
      {action && <button className="text-xs font-semibold ml-4">{action}</button>}
    </motion.div>
  );
};
