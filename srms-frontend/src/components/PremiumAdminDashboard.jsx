import { useMemo } from 'react';
import { motion } from 'framer-motion';
import { Skeleton, EmptyState, StatCard, Card, Button, Badge } from './ui';
import {
  TrendingUp,
  Users,
  BookOpen,
  AlertTriangle,
  Download,
  BarChart3,
  Sparkles,
} from 'lucide-react';
import {
  LineChart,
  Line,
  XAxis,
  YAxis,
  CartesianGrid,
  Tooltip,
  ResponsiveContainer,
  PieChart as RePieChart,
  Pie,
  Cell,
  BarChart,
  Bar,
} from 'recharts';

const ensureAnalyticsArray = (value) => {
  if (Array.isArray(value)) return value;
  if (value && typeof value === 'object') return Object.values(value);
  return [];
};

const statusColors = {
  Present: '#14b8a6',
  Late: '#f59e0b',
  Absent: '#ef4444',
  Excused: '#38bdf8',
};

const PremiumAdminDashboard = ({ analytics, loading, error, onExport }) => {
  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: {
        staggerChildren: 0.08,
        delayChildren: 0.16,
      },
    },
  };

  const itemVariants = {
    hidden: { opacity: 0, y: 20 },
    visible: {
      opacity: 1,
      y: 0,
      transition: { duration: 0.4, ease: 'easeOut' },
    },
  };

  const totals = analytics?.totals || {};
  const gpaTrendData = useMemo(() => ensureAnalyticsArray(analytics?.semester_gpa_trends), [analytics]);
  const attendanceData = useMemo(
    () => [
      { name: 'Present', value: analytics?.attendance_performance?.present || 0, color: statusColors.Present },
      { name: 'Late', value: analytics?.attendance_performance?.late || 0, color: statusColors.Late },
      { name: 'Absent', value: analytics?.attendance_performance?.absent || 0, color: statusColors.Absent },
      { name: 'Excused', value: analytics?.attendance_performance?.excused || 0, color: statusColors.Excused },
    ],
    [analytics]
  );
  const courseFailureData = useMemo(() => ensureAnalyticsArray(analytics?.course_failure_rates).slice(0, 6), [analytics]);
  const topStudents = useMemo(() => ensureAnalyticsArray(analytics?.top_students_by_gpa).slice(0, 5), [analytics]);
  const atRiskStudents = useMemo(() => ensureAnalyticsArray(analytics?.at_risk_students).slice(0, 5), [analytics]);

  if (error) {
    return (
      <EmptyState
        icon={AlertTriangle}
        title="Unable to load analytics"
        description={error}
        action={
          <Button variant="primary" onClick={() => onExport && onExport('csv')}>
            Retry Export
          </Button>
        }
        className="min-h-screen flex items-center justify-center"
      />
    );
  }

  return (
    <motion.div
      className="space-y-8 p-8"
      variants={containerVariants}
      initial="hidden"
      animate="visible"
    >
      <motion.div variants={itemVariants} className="flex flex-col gap-6 xl:flex-row xl:items-end xl:justify-between">
        <div className="space-y-3">
          <p className="text-sm uppercase tracking-[0.28em] text-primary-300">Enterprise Intelligence</p>
          <h1 className="text-4xl font-bold text-white tracking-tight">Admin Intelligence Hub</h1>
          <p className="max-w-2xl text-slate-400 leading-7">
            Real-time student, attendance, and course insights with premium SaaS polish for modern academic operations.
          </p>
        </div>

        <div className="flex flex-wrap items-center gap-3">
          <Button variant="secondary" onClick={() => onExport && onExport('csv')}>
            <Download className="w-4 h-4" /> Export CSV
          </Button>
          <Button variant="primary" onClick={() => onExport && onExport('pdf')}>
            <Download className="w-4 h-4" /> Export PDF
          </Button>
        </div>
      </motion.div>

      <motion.div variants={itemVariants} className="grid gap-6 xl:grid-cols-4">
        {loading ? (
          Array.from({ length: 4 }).map((_, index) => (
            <Skeleton key={index} height="h-36" className="rounded-3xl" />
          ))
        ) : (
          <>
            <StatCard label="Total Students" value={totals.students ?? analytics?.total_students ?? 0} icon={Users} trend={analytics?.students_trend ? 'up' : 'neutral'} trendLabel={`${analytics?.students_trend ?? 0}% this semester`} color="primary" />
            <StatCard label="Active Courses" value={totals.courses ?? analytics?.total_courses ?? 0} icon={BookOpen} trend={analytics?.courses_trend ? 'up' : 'neutral'} trendLabel={`${analytics?.courses_trend ?? 0}% growth`} color="accent" />
            <StatCard label="Avg. GPA" value={Number(analytics?.average_gpa ?? 0).toFixed(2)} icon={TrendingUp} trend={analytics?.gpa_trend > 0 ? 'up' : 'down'} trendLabel={`${Math.abs(analytics?.gpa_trend ?? 0)}% change`} color="success" />
            <StatCard label="At Risk" value={Array.isArray(analytics?.at_risk_students) ? analytics.at_risk_students.length : (analytics?.at_risk_students ?? 0)} icon={AlertTriangle} trend="down" trendLabel="Needs attention" color="danger" />
          </>
        )}
      </motion.div>

      <div className="grid gap-6 lg:grid-cols-[minmax(0,2fr)_1fr]">
        <div className="space-y-6">
          <Card elevated animation>
            <div className="p-6 space-y-5">
              <div className="flex items-center justify-between gap-4">
                <div>
                  <h2 className="text-xl font-semibold text-white">Semester GPA Trend</h2>
                  <p className="text-sm text-slate-400">Performance across recent semesters.</p>
                </div>
                <div className="inline-flex items-center gap-2 rounded-full bg-slate-900/60 px-4 py-2 text-sm text-slate-300">
                  <Sparkles className="w-4 h-4 text-primary-400" /> Premium insights
                </div>
              </div>

              {loading ? (
                <div className="h-72 rounded-3xl bg-slate-800/70 animate-pulse" />
              ) : gpaTrendData.length > 0 ? (
                <div className="h-72">
                  <ResponsiveContainer width="100%" height="100%">
                    <LineChart data={gpaTrendData} margin={{ top: 8, right: 18, left: -12, bottom: 0 }}>
                      <CartesianGrid strokeDasharray="4 4" stroke="rgba(148,163,184,0.16)" vertical={false} />
                      <XAxis dataKey="semester" axisLine={false} tickLine={false} tick={{ fill: '#94a3b8', fontSize: 12 }} />
                      <YAxis domain={[0, 4]} axisLine={false} tickLine={false} tick={{ fill: '#94a3b8', fontSize: 12 }} />
                      <Tooltip cursor={{ stroke: '#ffffff12', strokeWidth: 1 }} contentStyle={{ background: '#020617', borderRadius: 18, border: '1px solid rgba(148,163,184,0.16)' }} />
                      <Line type="monotone" dataKey="average_gpa" stroke="#38bdf8" strokeWidth={4} dot={{ r: 5, strokeWidth: 2, fill: '#0f172a' }} activeDot={{ r: 7 }} />
                    </LineChart>
                  </ResponsiveContainer>
                </div>
              ) : (
                <EmptyState title="No GPA data" description="Semester GPA trend is unavailable right now." className="py-10" />
              )}
            </div>
          </Card>

          <Card elevated animation>
            <div className="p-6 space-y-5">
              <div className="flex items-center justify-between gap-4">
                <div>
                  <h2 className="text-xl font-semibold text-white">Attendance Breakdown</h2>
                  <p className="text-sm text-slate-400">Active class attendance by status.</p>
                </div>
                <div className="inline-flex items-center gap-2 rounded-full bg-slate-900/60 px-4 py-2 text-sm text-slate-300">
                  <BarChart3 className="w-4 h-4 text-accent-400" /> Live overview
                </div>
              </div>

              {loading ? (
                <div className="h-72 rounded-3xl bg-slate-800/70 animate-pulse" />
              ) : attendanceData.some((entry) => entry.value > 0) ? (
                <div className="h-72">
                  <ResponsiveContainer width="100%" height="100%">
                    <RePieChart>
                      <Pie data={attendanceData} dataKey="value" nameKey="name" innerRadius={58} outerRadius={96} stroke="transparent" paddingAngle={4}>
                        {attendanceData.map((entry) => (
                          <Cell key={entry.name} fill={entry.color} />
                        ))}
                      </Pie>
                      <Tooltip contentStyle={{ background: '#020617', borderRadius: 18, border: '1px solid rgba(148,163,184,0.16)' }} />
                    </RePieChart>
                  </ResponsiveContainer>
                </div>
              ) : (
                <EmptyState title="No attendance data" description="Attendance performance is unavailable." className="py-10" />
              )}
            </div>
          </Card>

          <Card elevated animation>
            <div className="p-6 space-y-5">
              <div className="flex items-center justify-between gap-4">
                <div>
                  <h2 className="text-xl font-semibold text-white">Course Failure Heatmap</h2>
                  <p className="text-sm text-slate-400">Highest failure risk courses.</p>
                </div>
                <div className="inline-flex items-center gap-2 rounded-full bg-slate-900/60 px-4 py-2 text-sm text-slate-300">
                  <Users className="w-4 h-4 text-warning-400" /> Risk summary
                </div>
              </div>

              {loading ? (
                <Skeleton count={6} height="h-10" className="space-y-3" />
              ) : courseFailureData.length > 0 ? (
                <div className="h-72">
                  <ResponsiveContainer width="100%" height="100%">
                    <BarChart data={courseFailureData} layout="vertical" margin={{ top: 8, right: 12, left: -24, bottom: 0 }}>
                      <CartesianGrid strokeDasharray="4 4" stroke="rgba(148,163,184,0.16)" vertical={false} />
                      <XAxis type="number" domain={[0, 100]} axisLine={false} tickLine={false} tick={{ fill: '#94a3b8', fontSize: 12 }} />
                      <YAxis dataKey="course_code" type="category" width={140} axisLine={false} tickLine={false} tick={{ fill: '#cbd5e1', fontSize: 12 }} />
                      <Tooltip cursor={{ fill: 'rgba(255,255,255,0.05)' }} contentStyle={{ background: '#020617', borderRadius: 18, border: '1px solid rgba(148,163,184,0.16)' }} />
                      <Bar dataKey="failure_rate" radius={[12, 12, 12, 12]} fill="#fb923c" />
                    </BarChart>
                  </ResponsiveContainer>
                </div>
              ) : (
                <EmptyState title="No failure data" description="Course failure statistics are unavailable." className="py-10" />
              )}
            </div>
          </Card>
        </div>

        <motion.div variants={itemVariants} className="space-y-6">
          <Card elevated animation>
            <div className="p-6">
              <div className="flex items-center justify-between mb-6 gap-4">
                <div>
                  <h3 className="text-lg font-semibold text-white">Top Performers</h3>
                  <p className="text-sm text-slate-400">Leading GPA achievers this semester.</p>
                </div>
                <span className="rounded-full bg-slate-900/60 px-3 py-1 text-xs text-slate-300 uppercase tracking-[0.18em]">
                  Leaderboard
                </span>
              </div>

              {loading ? (
                <Skeleton count={4} height="h-12" className="space-y-2" />
              ) : topStudents.length > 0 ? (
                <div className="space-y-3">
                  {topStudents.map((student, index) => (
                    <motion.div
                      key={student.student_id || index}
                      initial={{ opacity: 0, x: -20 }}
                      animate={{ opacity: 1, x: 0 }}
                      transition={{ delay: index * 0.08 }}
                      className="grid grid-cols-[auto_1fr_auto] items-center gap-3 rounded-3xl border border-slate-700/50 bg-slate-900/80 px-4 py-4"
                    >
                      <div className="w-11 h-11 rounded-2xl bg-linear-to-br from-primary-500 to-accent-500 grid place-items-center text-sm font-bold text-white">
                        {index + 1}
                      </div>
                      <div className="min-w-0">
                        <p className="text-sm font-semibold text-white truncate">{student.name || 'Unnamed Student'}</p>
                        <p className="text-xs text-slate-500 truncate">{student.department || 'Unknown department'}</p>
                      </div>
                      <div className="text-right">
                        <p className="text-sm font-bold text-success-400">{student.gpa ?? 'N/A'}</p>
                        <p className="text-xs text-slate-500">GPA</p>
                      </div>
                    </motion.div>
                  ))}
                </div>
              ) : (
                <EmptyState title="No data" description="Student leaderboard not available" className="py-6" />
              )}
            </div>
          </Card>

          <Card elevated animation>
            <div className="p-6">
              <div className="flex items-center justify-between mb-6 gap-4">
                <div>
                  <h3 className="text-lg font-semibold text-white">At Risk Students</h3>
                  <p className="text-sm text-slate-400">Students needing extra support.</p>
                </div>
                <span className="rounded-full bg-danger-500/10 px-3 py-1 text-xs text-danger-200 uppercase tracking-[0.18em]">
                  Alerts
                </span>
              </div>

              {loading ? (
                <Skeleton count={3} height="h-14" className="space-y-3" />
              ) : atRiskStudents.length > 0 ? (
                <div className="space-y-3">
                  {atRiskStudents.map((student, index) => (
                    <motion.div
                      key={`${student.student_id || index}`}
                      initial={{ opacity: 0, x: -20 }}
                      animate={{ opacity: 1, x: 0 }}
                      transition={{ delay: index * 0.08 }}
                      className="rounded-3xl border border-danger-500/20 bg-slate-950/70 p-4"
                    >
                      <div className="flex items-start justify-between gap-3">
                        <div className="min-w-0">
                          <p className="text-sm font-semibold text-white truncate">{student.student?.name || student.name || 'Unknown'}</p>
                          <p className="text-xs text-danger-300 mt-2 line-clamp-2">{Array.isArray(student.risk_reason) ? student.risk_reason.join(', ') : student.risk_reason || 'No details provided'}</p>
                        </div>
                        <Badge variant="danger">{student.risk_level || 'HIGH'}</Badge>
                      </div>
                    </motion.div>
                  ))}
                </div>
              ) : (
                <EmptyState title="All clear" description="No students at risk" className="py-6" />
              )}
            </div>
          </Card>

          <Card elevated animation>
            <div className="p-6 space-y-4">
              <div>
                <h3 className="text-lg font-semibold text-white">Quick Stats</h3>
                <p className="text-sm text-slate-400">Key enrollment and graduation metrics.</p>
              </div>
              {loading ? (
                <Skeleton count={3} height="h-12" className="space-y-3" />
              ) : (
                <div className="space-y-3">
                  {[
                    { label: 'Graduation Ready', value: analytics?.graduation_eligibility?.eligible || 0, color: 'text-success-400' },
                    { label: 'Not Eligible', value: analytics?.graduation_eligibility?.not_eligible || 0, color: 'text-danger-400' },
                    { label: 'Departments', value: totals.departments ?? (analytics?.total_departments || 0), color: 'text-primary-400' },
                  ].map((stat) => (
                    <motion.div
                      key={stat.label}
                      className="flex items-center justify-between rounded-3xl border border-slate-700/30 bg-slate-900/70 px-4 py-4"
                      whileHover={{ scale: 1.02 }}
                    >
                      <span className="text-sm text-slate-400">{stat.label}</span>
                      <span className={`text-lg font-semibold ${stat.color}`}>{stat.value}</span>
                    </motion.div>
                  ))}
                </div>
              )}
            </div>
          </Card>
        </motion.div>
      </div>
    </motion.div>
  );
};

export default PremiumAdminDashboard;
