import { useMemo } from 'react';
import { useAuth } from '../contexts/AuthContext';

const Dashboard = () => {
  const { user } = useAuth();

  const roleLabel = useMemo(() => {
    return user?.role?.name ? user.role.name.toUpperCase() : 'USER';
  }, [user]);

  return (
    <div className="min-h-screen bg-slate-950 text-slate-100">
      <div className="mx-auto max-w-6xl px-6 py-12 sm:px-10">
        <div className="rounded-[32px] border border-white/10 bg-slate-900/80 p-10 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
          <header className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <p className="text-sm uppercase tracking-[0.24em] text-cyan-300/80">Dashboard</p>
              <h1 className="mt-3 text-3xl font-semibold text-white sm:text-4xl">
                Welcome back, {user?.first_name ?? 'Student'}
              </h1>
              <p className="mt-2 max-w-2xl text-sm text-slate-400 sm:text-base">
                This is the secure student registration dashboard placeholder. Your role is <span className="font-semibold text-cyan-300">{roleLabel}</span>.
              </p>
            </div>
            <div className="rounded-3xl bg-slate-950/70 px-5 py-3 text-sm text-slate-300 ring-1 ring-slate-700/80">
              <div className="font-semibold text-white">Authenticated user</div>
              <div className="mt-2 text-sm text-slate-400">{user?.email}</div>
            </div>
          </header>

          <div className="mt-10 grid gap-6 lg:grid-cols-3">
            <article className="rounded-[28px] border border-slate-800/80 bg-slate-950/80 p-6 shadow-sm shadow-slate-950/20">
              <p className="text-sm uppercase tracking-[0.22em] text-cyan-300/80">Overview</p>
              <h2 className="mt-4 text-xl font-semibold text-white">Secure routes ready</h2>
              <p className="mt-3 text-sm leading-6 text-slate-400">
                Your login flow is protected with Sanctum and only authenticated users can reach this page.
              </p>
            </article>
            <article className="rounded-[28px] border border-slate-800/80 bg-slate-950/80 p-6 shadow-sm shadow-slate-950/20">
              <p className="text-sm uppercase tracking-[0.22em] text-cyan-300/80">Status</p>
              <h2 className="mt-4 text-xl font-semibold text-white">Role-based support</h2>
              <p className="mt-3 text-sm leading-6 text-slate-400">
                The route system supports role-based protection for admin, registrar, instructor, and student users.
              </p>
            </article>
            <article className="rounded-[28px] border border-slate-800/80 bg-slate-950/80 p-6 shadow-sm shadow-slate-950/20">
              <p className="text-sm uppercase tracking-[0.22em] text-cyan-300/80">Next step</p>
              <h2 className="mt-4 text-xl font-semibold text-white">Build your dashboard</h2>
              <p className="mt-3 text-sm leading-6 text-slate-400">
                Add charts, academic workflows, registration tools, and role-specific panels to complete the university management experience.
              </p>
            </article>
          </div>
        </div>
      </div>
    </div>
  );
};

export default Dashboard;
