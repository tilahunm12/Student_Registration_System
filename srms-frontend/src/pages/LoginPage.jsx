import { useEffect, useState } from 'react';
import {
  Activity,
  ArrowRight,
  AtSign,
  BarChart3,
  BookOpenCheck,
  CheckCircle2,
  Eye,
  EyeOff,
  GraduationCap,
  Lock,
  Network,
  ShieldCheck,
  Sparkles,
  UsersRound,
} from 'lucide-react';
import { useNavigate } from 'react-router-dom';
import toast from 'react-hot-toast';
import { motion } from 'framer-motion';
import { useAuth } from '../contexts/AuthContext';
import { useUiPreferences } from '../contexts/UiPreferencesContext';

const initialState = {
  email: localStorage.getItem('remembered_email') || '',
  password: '',
  remember: Boolean(localStorage.getItem('remembered_email')),
};

const features = [
  { icon: BookOpenCheck, label: 'Smart registration', detail: 'Automated academic workflows' },
  { icon: Activity, label: 'Live attendance', detail: 'QR sessions and audit trails' },
  { icon: BarChart3, label: 'AI analytics', detail: 'Risk signals and GPA intelligence' },
];

const metrics = [
  { label: 'Active users', value: '12.8k', tone: 'text-cyan-200' },
  { label: 'Uptime', value: '99.9%', tone: 'text-emerald-200' },
  { label: 'Reports', value: '42k', tone: 'text-violet-200' },
];

const containerMotion = {
  hidden: { opacity: 0 },
  visible: {
    opacity: 1,
    transition: { staggerChildren: 0.08, delayChildren: 0.08 },
  },
};

const itemMotion = {
  hidden: { opacity: 0, y: 18 },
  visible: { opacity: 1, y: 0, transition: { duration: 0.45, ease: 'easeOut' } },
};

const LoginPage = () => {
  const navigate = useNavigate();
  const { login, loading, authenticated, user } = useAuth();
  const { t } = useUiPreferences();
  const [form, setForm] = useState(initialState);
  const [errors, setErrors] = useState({});
  const [showPassword, setShowPassword] = useState(false);

  const getDashboardPath = (currentUser) => {
    const role = currentUser?.role?.name?.toLowerCase();
    if (role === 'admin') return '/admin/dashboard';
    if (role === 'instructor') return '/instructor/dashboard';
    return '/student/dashboard';
  };

  useEffect(() => {
    if (authenticated && user) {
      navigate(getDashboardPath(user));
    }
  }, [authenticated, navigate, user]);

  const validate = () => {
    const validation = {};

    if (!form.email) {
      validation.email = t('login.requiredEmail', 'Email is required.');
    } else if (!/^[\w-.]+@([\w-]+\.)+[\w-]{2,4}$/.test(form.email)) {
      validation.email = t('login.invalidEmail', 'Enter a valid university email.');
    }

    if (!form.password) {
      validation.password = t('login.requiredPassword', 'Password is required.');
    } else if (form.password.length < 8) {
      validation.password = t('login.invalidPassword', 'Password must be at least 8 characters.');
    }

    setErrors(validation);
    return Object.keys(validation).length === 0;
  };

  const handleChange = (field) => (event) => {
    const value = field === 'remember' ? event.target.checked : event.target.value;
    setForm((previous) => ({ ...previous, [field]: value }));

    if (errors[field]) {
      setErrors((previous) => ({ ...previous, [field]: undefined }));
    }
  };

  const handleSubmit = async (event) => {
    event.preventDefault();

    if (!validate()) {
      toast.error(t('login.error', 'Please fix the form errors and try again.'));
      return;
    }

    try {
      const loggedUser = await login({
        email: form.email.trim(),
        password: form.password,
      });

      if (form.remember) {
        localStorage.setItem('remembered_email', form.email.trim());
      } else {
        localStorage.removeItem('remembered_email');
      }

      toast.success(t('login.success', 'Welcome back to SRMS!'));
      navigate(getDashboardPath(loggedUser));
    } catch {
      setErrors({ email: t('login.error', 'Login failed. Verify your email and password.') });
      toast.error(t('login.error', 'Login failed. Verify your email and password.'));
    }
  };

  return (
    <main className="relative min-h-screen overflow-hidden bg-[#020617] text-slate-100">
      <div className="absolute inset-0 pointer-events-none">
        <motion.div
          className="absolute inset-0 opacity-70"
          style={{
            background:
              'radial-gradient(circle at 15% 20%, rgba(14,165,233,0.22), transparent 30%), radial-gradient(circle at 72% 10%, rgba(124,58,237,0.18), transparent 28%), radial-gradient(circle at 85% 80%, rgba(16,185,129,0.12), transparent 30%), linear-gradient(135deg, #020617 0%, #07111f 46%, #020617 100%)',
          }}
          animate={{ filter: ['hue-rotate(0deg)', 'hue-rotate(12deg)', 'hue-rotate(0deg)'] }}
          transition={{ duration: 14, repeat: Infinity, ease: 'easeInOut' }}
        />
        <div className="absolute inset-0 bg-[linear-gradient(rgba(148,163,184,0.055)_1px,transparent_1px),linear-gradient(90deg,rgba(148,163,184,0.045)_1px,transparent_1px)] bg-[size:56px_56px] [mask-image:linear-gradient(to_bottom,black,transparent_90%)]" />
        <div className="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(255,255,255,0.055)_1px,transparent_1.5px)] bg-[size:22px_22px] opacity-30" />
      </div>

      <div className="relative z-10 grid min-h-screen grid-cols-1 lg:grid-cols-[1.08fr_0.92fr]">
        <section className="flex min-h-[54vh] flex-col justify-between border-b border-white/10 px-5 py-6 sm:px-8 lg:min-h-screen lg:border-b-0 lg:border-r lg:px-12 xl:px-16">
          <motion.div
            variants={containerMotion}
            initial="hidden"
            animate="visible"
            className="mx-auto flex w-full max-w-3xl flex-1 flex-col justify-between gap-10"
          >
            <motion.div variants={itemMotion} className="flex items-center justify-between">
              <div className="flex items-center gap-3">
                <div className="grid h-10 w-10 place-items-center rounded-base border border-cyan-300/25 bg-white/10 shadow-[0_0_32px_rgba(14,165,233,0.25)] backdrop-blur-xl">
                  <GraduationCap className="h-5 w-5 text-cyan-200" />
                </div>
                <div>
                  <p className="text-sm font-bold tracking-normal text-white">SRMS</p>
                  <p className="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400">
                    Academic Intelligence
                  </p>
                </div>
              </div>
              <div className="hidden items-center gap-2 rounded-base border border-emerald-300/20 bg-emerald-400/10 px-3 py-2 text-xs font-semibold text-emerald-100 shadow-[0_0_24px_rgba(16,185,129,0.12)] sm:flex">
                <span className="h-2 w-2 rounded-full bg-emerald-300 shadow-[0_0_12px_rgba(110,231,183,0.9)]" />
                Secure portal
              </div>
            </motion.div>

            <div className="grid items-center gap-8 xl:grid-cols-[1fr_0.82fr]">
              <motion.div variants={containerMotion} className="max-w-2xl">
                <motion.div
                  variants={itemMotion}
                  className="mb-5 inline-flex items-center gap-2 rounded-base border border-cyan-300/20 bg-cyan-300/10 px-3 py-2 text-xs font-bold uppercase tracking-[0.16em] text-cyan-100"
                >
                  <Sparkles className="h-4 w-4" />
                  Modern university operating system
                </motion.div>

                <motion.h1
                  variants={itemMotion}
                  className="max-w-2xl text-4xl font-black leading-[1.04] tracking-normal text-white sm:text-5xl lg:text-[3.35rem]"
                >
                  Enterprise University Management
                </motion.h1>

                <motion.p variants={itemMotion} className="mt-5 max-w-xl text-base leading-7 text-slate-300 sm:text-lg">
                  Modern AI-powered student registration, attendance, analytics, and academic intelligence platform.
                </motion.p>

                <motion.div variants={itemMotion} className="mt-7 grid gap-3 sm:grid-cols-3">
                  {metrics.map((metric) => (
                    <div
                      key={metric.label}
                      className="rounded-base border border-white/10 bg-white/[0.055] p-4 shadow-2xl backdrop-blur-xl"
                    >
                      <p className={`text-2xl font-black ${metric.tone}`}>{metric.value}</p>
                      <p className="mt-1 text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">{metric.label}</p>
                    </div>
                  ))}
                </motion.div>

                <motion.div variants={itemMotion} className="mt-7 space-y-3">
                  {features.map(({ icon: Icon, label, detail }, index) => (
                    <motion.div
                      key={label}
                      className="flex items-center gap-3 rounded-base border border-white/10 bg-slate-950/35 p-3 backdrop-blur-xl"
                      animate={{ y: [0, index % 2 === 0 ? -3 : 3, 0] }}
                      transition={{ duration: 5 + index, repeat: Infinity, ease: 'easeInOut' }}
                    >
                      <div className="grid h-9 w-9 shrink-0 place-items-center rounded-base border border-cyan-300/20 bg-cyan-300/10 text-cyan-100">
                        <Icon className="h-4 w-4" />
                      </div>
                      <div className="min-w-0">
                        <p className="text-sm font-bold text-white">{label}</p>
                        <p className="text-xs text-slate-400">{detail}</p>
                      </div>
                      <CheckCircle2 className="ml-auto h-4 w-4 shrink-0 text-emerald-300" />
                    </motion.div>
                  ))}
                </motion.div>
              </motion.div>

              <motion.div
                variants={itemMotion}
                className="relative hidden min-h-[430px] xl:block"
                aria-hidden="true"
              >
                <motion.div
                  className="absolute left-2 top-6 w-72 rounded-base border border-white/10 bg-white/[0.075] p-4 shadow-[0_26px_80px_rgba(0,0,0,0.45)] backdrop-blur-2xl"
                  animate={{ y: [0, -12, 0] }}
                  transition={{ duration: 6, repeat: Infinity, ease: 'easeInOut' }}
                >
                  <div className="mb-4 flex items-center justify-between">
                    <div>
                      <p className="text-xs font-semibold text-slate-400">Dashboard health</p>
                      <p className="text-lg font-black text-white">Operational</p>
                    </div>
                    <Network className="h-5 w-5 text-cyan-200" />
                  </div>
                  <div className="space-y-2">
                    {[82, 64, 91].map((width, index) => (
                      <div key={width} className="h-2 rounded-full bg-white/10">
                        <motion.div
                          className="h-full rounded-full bg-gradient-to-r from-cyan-300 via-blue-400 to-violet-400"
                          initial={{ width: '20%' }}
                          animate={{ width: `${width}%` }}
                          transition={{ duration: 1, delay: 0.25 + index * 0.12 }}
                        />
                      </div>
                    ))}
                  </div>
                </motion.div>

                <motion.div
                  className="absolute bottom-10 right-0 w-64 rounded-base border border-white/10 bg-slate-950/65 p-4 shadow-[0_26px_80px_rgba(0,0,0,0.55)] backdrop-blur-2xl"
                  animate={{ y: [0, 10, 0] }}
                  transition={{ duration: 7, repeat: Infinity, ease: 'easeInOut' }}
                >
                  <div className="flex items-center gap-3">
                    <div className="grid h-10 w-10 place-items-center rounded-base bg-violet-400/15 text-violet-100">
                      <UsersRound className="h-5 w-5" />
                    </div>
                    <div>
                      <p className="text-sm font-bold text-white">Registrar queue</p>
                      <p className="text-xs text-slate-400">128 approvals ready</p>
                    </div>
                  </div>
                  <div className="mt-4 grid grid-cols-4 gap-2">
                    {['#67e8f9', '#a78bfa', '#34d399', '#60a5fa'].map((color) => (
                      <div key={color} className="h-16 rounded-base bg-white/10 p-1">
                        <div className="h-full rounded-[6px]" style={{ backgroundColor: color, opacity: 0.45 }} />
                      </div>
                    ))}
                  </div>
                </motion.div>
              </motion.div>
            </div>

            <motion.p variants={itemMotion} className="text-xs text-slate-500">
              © 2026 SRMS. Enterprise-grade academic access with encrypted API tokens.
            </motion.p>
          </motion.div>
        </section>

        <section className="flex items-center justify-center px-5 py-10 sm:px-8 lg:px-10 xl:px-14">
          <motion.div
            initial={{ opacity: 0, x: 24 }}
            animate={{ opacity: 1, x: 0 }}
            transition={{ duration: 0.55, ease: 'easeOut' }}
            className="w-full max-w-[460px]"
          >
            <div className="rounded-base border border-white/10 bg-slate-950/68 p-5 shadow-[0_34px_110px_rgba(0,0,0,0.62)] backdrop-blur-2xl sm:p-7">
              <div className="mb-7">
                <div className="mb-5 inline-flex items-center gap-2 rounded-base border border-white/10 bg-white/[0.06] px-3 py-2 text-xs font-semibold text-slate-300">
                  <ShieldCheck className="h-4 w-4 text-emerald-300" />
                  Authorized academic access
                </div>
                <h2 className="text-3xl font-black tracking-normal text-white">{t('login.title', 'Welcome back')}</h2>
                <p className="mt-2 text-sm leading-6 text-slate-400">
                  {t('login.subtitle', 'Sign in with your university account to continue to your dashboard.')}
                </p>
              </div>

              <form onSubmit={handleSubmit} className="space-y-5">
                <div className="space-y-2">
                  <label htmlFor="email" className="block text-xs font-bold uppercase tracking-[0.16em] text-slate-300">
                    {t('login.emailLabel', 'University email')}
                  </label>
                  <div className="group relative">
                    <AtSign className="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500 transition-colors group-focus-within:text-cyan-200" />
                    <input
                      id="email"
                      type="email"
                      value={form.email}
                      onChange={handleChange('email')}
                      placeholder="admin@srms.com"
                      aria-invalid={Boolean(errors.email)}
                      aria-describedby={errors.email ? 'email-error' : undefined}
                      className={`h-14 w-full rounded-base border bg-white/[0.055] px-12 text-base text-white outline-none transition-all placeholder:text-slate-500 focus:bg-white/[0.075] focus:ring-4 ${
                        errors.email
                          ? 'border-rose-400/60 focus:border-rose-300 focus:ring-rose-400/10'
                          : 'border-white/10 focus:border-cyan-300/55 focus:ring-cyan-300/10'
                      }`}
                      required
                    />
                  </div>
                  {errors.email && (
                    <p id="email-error" className="text-sm font-semibold text-rose-300">
                      {errors.email}
                    </p>
                  )}
                </div>

                <div className="space-y-2">
                  <div className="flex items-center justify-between gap-3">
                    <label htmlFor="password" className="block text-xs font-bold uppercase tracking-[0.16em] text-slate-300">
                      {t('login.passwordLabel', 'Password')}
                    </label>
                    <button
                      type="button"
                      onClick={() => toast(t('login.forgot', 'Password recovery is managed by the Registrar.'))}
                      className="rounded-base px-2 py-1 text-sm font-bold text-cyan-200 outline-none transition hover:bg-cyan-300/10 hover:text-cyan-100 focus-visible:ring-2 focus-visible:ring-cyan-300/50"
                    >
                      Forgot password?
                    </button>
                  </div>
                  <div className="group relative">
                    <Lock className="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500 transition-colors group-focus-within:text-cyan-200" />
                    <input
                      id="password"
                      type={showPassword ? 'text' : 'password'}
                      value={form.password}
                      onChange={handleChange('password')}
                      placeholder="Enter your password"
                      aria-invalid={Boolean(errors.password)}
                      aria-describedby={errors.password ? 'password-error' : undefined}
                      className={`h-14 w-full rounded-base border bg-white/[0.055] px-12 text-base text-white outline-none transition-all placeholder:text-slate-500 focus:bg-white/[0.075] focus:ring-4 ${
                        errors.password
                          ? 'border-rose-400/60 focus:border-rose-300 focus:ring-rose-400/10'
                          : 'border-white/10 focus:border-cyan-300/55 focus:ring-cyan-300/10'
                      }`}
                      required
                    />
                    <button
                      type="button"
                      onClick={() => setShowPassword((visible) => !visible)}
                      className="absolute right-3 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-base text-slate-400 outline-none transition hover:bg-white/10 hover:text-white focus-visible:ring-2 focus-visible:ring-cyan-300/50"
                      aria-label={showPassword ? 'Hide password' : 'Show password'}
                    >
                      {showPassword ? <EyeOff className="h-5 w-5" /> : <Eye className="h-5 w-5" />}
                    </button>
                  </div>
                  {errors.password && (
                    <p id="password-error" className="text-sm font-semibold text-rose-300">
                      {errors.password}
                    </p>
                  )}
                </div>

                <div className="flex flex-wrap items-center justify-between gap-3">
                  <label htmlFor="remember" className="flex cursor-pointer select-none items-center gap-3 text-sm font-semibold text-slate-300">
                    <input
                      id="remember"
                      type="checkbox"
                      checked={form.remember}
                      onChange={handleChange('remember')}
                      className="h-5 w-5 rounded-base border-white/15 bg-slate-900 text-cyan-400 focus:ring-2 focus:ring-cyan-300/40 focus:ring-offset-0"
                    />
                    Remember me
                  </label>
                  <span className="text-xs font-semibold text-slate-500">Protected session</span>
                </div>

                <motion.button
                  type="submit"
                  disabled={loading}
                  whileHover={loading ? undefined : { scale: 1.01 }}
                  whileTap={loading ? undefined : { scale: 0.99 }}
                  className="group relative flex h-14 w-full items-center justify-center overflow-hidden rounded-base bg-gradient-to-r from-cyan-300 via-blue-400 to-violet-400 px-5 text-base font-black text-slate-950 shadow-[0_18px_50px_rgba(14,165,233,0.28)] outline-none transition-all hover:shadow-[0_22px_72px_rgba(99,102,241,0.34)] focus-visible:ring-4 focus-visible:ring-cyan-300/35 disabled:cursor-not-allowed disabled:opacity-70"
                >
                  <span className="absolute inset-0 translate-x-[-120%] bg-gradient-to-r from-transparent via-white/35 to-transparent transition-transform duration-700 group-hover:translate-x-[120%]" />
                  {loading ? (
                    <span className="relative flex items-center gap-3">
                      <span className="h-5 w-5 animate-spin rounded-full border-2 border-slate-950/25 border-t-slate-950" />
                      Verifying access
                    </span>
                  ) : (
                    <span className="relative flex items-center gap-2">
                      Access Dashboard
                      <ArrowRight className="h-5 w-5 transition-transform group-hover:translate-x-1" />
                    </span>
                  )}
                </motion.button>
              </form>

              <div className="mt-6 rounded-base border border-white/10 bg-white/[0.045] p-4">
                <div className="flex items-start gap-3">
                  <div className="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-base bg-emerald-300/10 text-emerald-200">
                    <ShieldCheck className="h-4 w-4" />
                  </div>
                  <p className="text-sm leading-6 text-slate-400">
                    Use your assigned SRMS credentials. New users should contact the registrar or system administrator for account activation.
                  </p>
                </div>
              </div>
            </div>
          </motion.div>
        </section>
      </div>
    </main>
  );
};

export default LoginPage;
