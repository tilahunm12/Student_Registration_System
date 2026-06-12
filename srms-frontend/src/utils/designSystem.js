/**
 * Design System Utilities
 * Centralized styling and animation helpers
 */

// Color system
export const colors = {
  primary: '#0ea5e9',
  primaryDark: '#0284c7',
  accent: '#a855f7',
  success: '#22c55e',
  warning: '#f59e0b',
  danger: '#ef4444',
  slate: {
    50: '#f8fafc',
    100: '#f1f5f9',
    200: '#e2e8f0',
    300: '#cbd5e1',
    400: '#94a3b8',
    500: '#64748b',
    600: '#475569',
    700: '#334155',
    800: '#1e293b',
    900: '#0f172a',
    950: '#020617',
  },
};

// Spacing scale
export const spacing = {
  xs: '0.25rem',
  sm: '0.5rem',
  md: '1rem',
  lg: '1.5rem',
  xl: '2rem',
  '2xl': '3rem',
  '3xl': '4rem',
};

// Typography scale
export const typography = {
  h1: 'text-5xl font-bold tracking-tight',
  h2: 'text-4xl font-bold tracking-tight',
  h3: 'text-3xl font-semibold tracking-tight',
  h4: 'text-2xl font-semibold',
  h5: 'text-xl font-semibold',
  h6: 'text-lg font-semibold',
  body: 'text-base leading-relaxed',
  caption: 'text-sm text-slate-400',
  small: 'text-xs text-slate-500',
};

// Shadow system
export const shadows = {
  xs: '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
  sm: '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
  md: '0 4px 6px -1px rgba(0, 0, 0, 0.1)',
  lg: '0 10px 15px -3px rgba(0, 0, 0, 0.1)',
  xl: '0 20px 25px -5px rgba(0, 0, 0, 0.1)',
  glow: '0 0 20px rgba(14, 165, 233, 0.15)',
  elevation1: '0 1px 2px rgba(0, 0, 0, 0.05)',
  elevation2: '0 4px 6px rgba(0, 0, 0, 0.1)',
  elevation3: '0 10px 15px rgba(0, 0, 0, 0.15)',
  elevation4: '0 20px 25px rgba(0, 0, 0, 0.2)',
};

// Animation variants
export const animations = {
  fadeIn: {
    initial: { opacity: 0 },
    animate: { opacity: 1 },
    transition: { duration: 0.3 },
  },
  slideUp: {
    initial: { opacity: 0, y: 20 },
    animate: { opacity: 1, y: 0 },
    transition: { duration: 0.4, ease: 'easeOut' },
  },
  slideDown: {
    initial: { opacity: 0, y: -20 },
    animate: { opacity: 1, y: 0 },
    transition: { duration: 0.4, ease: 'easeOut' },
  },
  slideLeft: {
    initial: { opacity: 0, x: 20 },
    animate: { opacity: 1, x: 0 },
    transition: { duration: 0.4, ease: 'easeOut' },
  },
  slideRight: {
    initial: { opacity: 0, x: -20 },
    animate: { opacity: 1, x: 0 },
    transition: { duration: 0.4, ease: 'easeOut' },
  },
  scale: {
    initial: { opacity: 0, scale: 0.95 },
    animate: { opacity: 1, scale: 1 },
    transition: { duration: 0.3 },
  },
  staggerContainer: {
    animate: {
      transition: {
        staggerChildren: 0.1,
        delayChildren: 0.2,
      },
    },
  },
  staggerItem: {
    initial: { opacity: 0, y: 20 },
    animate: { opacity: 1, y: 0 },
  },
};

// Utility function to merge classNames
export const clsx = (...classes) => {
  return classes.filter(Boolean).join(' ');
};

// Get color value
export const getColor = (colorName, shade = 500) => {
  if (colorName === 'slate') return colors.slate[shade];
  return colors[colorName];
};

// Create gradient
export const createGradient = (fromColor, toColor) => {
  return `linear-gradient(135deg, ${fromColor}, ${toColor})`;
};

// Responsive breakpoints
export const breakpoints = {
  xs: 0,
  sm: 640,
  md: 768,
  lg: 1024,
  xl: 1280,
  '2xl': 1536,
};

// Z-index stack
export const zIndex = {
  hide: -1,
  base: 0,
  dropdown: 1000,
  sticky: 1020,
  fixed: 1030,
  backdrop: 1040,
  offcanvas: 1050,
  modal: 1060,
  popover: 1070,
  tooltip: 1080,
};

// Transition timings
export const transitionTimings = {
  fast: '100ms',
  base: '200ms',
  slow: '300ms',
  slower: '500ms',
};

// Easing functions
export const easing = {
  ease: 'ease',
  easeIn: 'ease-in',
  easeOut: 'ease-out',
  easeInOut: 'ease-in-out',
  linear: 'linear',
  cubic: 'cubic-bezier(0.4, 0, 0.2, 1)',
  easeInCubic: 'cubic-bezier(0.4, 0, 1, 1)',
  easeOutCubic: 'cubic-bezier(0, 0, 0.2, 1)',
};
