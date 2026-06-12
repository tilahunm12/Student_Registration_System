export default function StudentDashboard() {
  return (
    <div className="min-h-screen bg-slate-950 text-slate-100">
      <div className="mx-auto max-w-6xl px-6 py-12 sm:px-10">
        <div className="rounded-[32px] border border-white/10 bg-slate-900/80 p-10 shadow-2xl shadow-slate-950/40 backdrop-blur-xl">
          <h1 className="text-4xl font-semibold text-white">Student Dashboard</h1>
          <p className="mt-4 text-slate-400">
            View your enrolled courses, registrations, academic status, and personal schedule.
          </p>
        </div>
      </div>
    </div>
  );
}
