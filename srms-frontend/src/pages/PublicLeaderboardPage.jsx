import { useEffect, useState, useMemo } from 'react';
import { getPublicLeaderboard } from '../api/analytics';
import { motion, AnimatePresence } from 'framer-motion';
import { Trophy, ChevronLeft, Building2, Calendar, Award, Sparkles } from 'lucide-react';
import { Link } from 'react-router-dom';

const medalMap = {
  Gold: '🥇',
  Silver: '🥈',
  Bronze: '🥉',
};

const ensureArray = (val) => {
  if (Array.isArray(val)) return val;
  if (val && typeof val === 'object') return Object.values(val);
  return [];
};

export default function PublicLeaderboardPage() {
  const [leaderboard, setLeaderboard] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    getPublicLeaderboard()
      .then((response) => setLeaderboard(response.data.data))
      .catch(() => setLeaderboard(null))
      .finally(() => setLoading(false));
  }, []);

  const topGpaStudents = useMemo(() => ensureArray(leaderboard?.top_gpa_students), [leaderboard]);
  const departmentRankings = useMemo(() => ensureArray(leaderboard?.department_rankings), [leaderboard]);
  const bestAttendanceStudents = useMemo(() => ensureArray(leaderboard?.best_attendance_students), [leaderboard]);

  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: { staggerChildren: 0.1 }
    }
  };

  const itemVariants = {
    hidden: { opacity: 0, y: 15 },
    visible: {
      opacity: 1,
      y: 0,
      transition: { duration: 0.4, ease: 'easeOut' }
    }
  };

  return (
    <div className="min-h-screen bg-slate-950 text-slate-100 relative overflow-hidden flex flex-col justify-between">
      {/* Background radial glows */}
      <div className="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <div className="absolute left-1/4 -top-24 h-96 w-96 rounded-full bg-primary-500/5 blur-3xl animate-blob" />
        <div className="absolute right-1/4 bottom-1/4 h-96 w-96 rounded-full bg-accent-500/5 blur-3xl animate-blob animation-delay-2000" />
      </div>

      <div className="relative z-10 w-full max-w-7xl mx-auto px-6 py-10 lg:py-16 flex-1 flex flex-col">
        {/* Navigation back link */}
        <motion.div 
          initial={{ opacity: 0, x: -10 }}
          animate={{ opacity: 1, x: 0 }}
          className="mb-8"
        >
          <Link 
            to="/login"
            className="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-white bg-slate-900/60 border border-slate-800 hover:border-slate-700 px-3.5 py-2 rounded-xl transition-all duration-200"
          >
            <ChevronLeft className="w-4 h-4" /> Back to Sign In
          </Link>
        </motion.div>

        {/* Hero Header */}
        <motion.header 
          initial={{ opacity: 0, y: -10 }}
          animate={{ opacity: 1, y: 0 }}
          className="mb-12 space-y-3"
        >
          <div className="inline-flex items-center gap-1.5 rounded-full bg-primary-500/10 px-3 py-1 text-xs font-semibold text-primary-300 border border-primary-500/20">
            <Sparkles className="w-3.5 h-3.5 text-primary-400" /> 
            <span>University Recognition Program</span>
          </div>
          <h1 className="text-4xl lg:text-5xl font-black tracking-tight text-white leading-none">
            Academic Performance Leaderboard
          </h1>
          <p className="max-w-2xl text-sm text-slate-400">
            Celebrating academic milestones, GPA achievements, departmental ranking models, and perfect attendance records in real time.
          </p>
        </motion.header>

        {/* Loading Spinner */}
        <AnimatePresence mode="wait">
          {loading ? (
            <motion.div 
              key="loading"
              initial={{ opacity: 0 }}
              animate={{ opacity: 1 }}
              exit={{ opacity: 0 }}
              className="flex-1 flex flex-col items-center justify-center py-20"
            >
              <div className="w-10 h-10 border-4 border-slate-700 border-t-primary-500 rounded-full animate-spin mb-4" />
              <p className="text-xs text-slate-500 font-semibold tracking-wider uppercase">Fetching Leaderboard Data...</p>
            </motion.div>
          ) : (
            <motion.section 
              key="content"
              variants={containerVariants}
              initial="hidden"
              animate="visible"
              className="grid gap-6 md:grid-cols-2 lg:grid-cols-3 flex-1 items-start"
            >
              {/* GPA rankings */}
              <motion.div variants={itemVariants} className="rounded-2xl border border-slate-800/80 bg-slate-900/40 p-6 backdrop-blur-sm space-y-6 shadow-xl">
                <div className="flex items-center gap-3">
                  <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400/20 to-amber-600/5 border border-amber-500/20 flex items-center justify-center text-amber-400">
                    <Trophy className="w-5 h-5" />
                  </div>
                  <div>
                    <h2 className="text-base font-bold text-white">Top GPA Students</h2>
                    <p className="text-[11px] text-slate-400 mt-0.5">Highest GPA achievers this semester</p>
                  </div>
                </div>

                <div className="space-y-3">
                  {topGpaStudents.length > 0 ? (
                    topGpaStudents.map((student, index) => (
                      <div 
                        key={student.student_id || index}
                        className="flex items-center justify-between p-3.5 rounded-xl border border-slate-800 bg-slate-950/60 transition-all hover:border-slate-700/60"
                      >
                        <div className="flex items-center gap-3 min-w-0">
                          <div className="w-8 h-8 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center text-sm font-black text-slate-300">
                            {student.medal ? medalMap[student.medal] : student.rank || (index + 1)}
                          </div>
                          <div className="min-w-0">
                            <p className="text-xs font-bold text-white truncate">{student.name || student.student_id}</p>
                            <p className="text-[10px] text-slate-500 truncate mt-1">{student.department || 'Department'}</p>
                          </div>
                        </div>
                        <div className="text-right ml-3 flex-shrink-0">
                          <span className="text-xs font-black text-amber-400 bg-amber-500/10 border border-amber-500/20 rounded-md px-2 py-1">
                            {student.gpa} GPA
                          </span>
                        </div>
                      </div>
                    ))
                  ) : (
                    <div className="text-center py-8 text-xs text-slate-500 border border-dashed border-slate-800 rounded-xl">
                      No records found
                    </div>
                  )}
                </div>
              </motion.div>

              {/* Department rankings */}
              <motion.div variants={itemVariants} className="rounded-2xl border border-slate-800/80 bg-slate-900/40 p-6 backdrop-blur-sm space-y-6 shadow-xl">
                <div className="flex items-center gap-3">
                  <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-400/20 to-primary-600/5 border border-primary-500/20 flex items-center justify-center text-primary-400">
                    <Building2 className="w-5 h-5" />
                  </div>
                  <div>
                    <h2 className="text-base font-bold text-white">Department Rankings</h2>
                    <p className="text-[11px] text-slate-400 mt-0.5">Performance index by college</p>
                  </div>
                </div>

                <div className="space-y-3">
                  {departmentRankings.length > 0 ? (
                    departmentRankings.map((dept, index) => (
                      <div 
                        key={dept.department_id || index}
                        className="flex items-center justify-between p-3.5 rounded-xl border border-slate-800 bg-slate-950/60 transition-all hover:border-slate-700/60"
                      >
                        <div className="flex items-center gap-3 min-w-0">
                          <div className="w-8 h-8 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center text-xs font-bold text-slate-400">
                            #{index + 1}
                          </div>
                          <div className="min-w-0">
                            <p className="text-xs font-bold text-white truncate">{dept.department}</p>
                            <p className="text-[10px] text-slate-500 mt-1">{dept.students || 0} enrolled students</p>
                          </div>
                        </div>
                        <div className="text-right ml-3 flex-shrink-0">
                          <span className="text-xs font-black text-primary-400 bg-primary-500/10 border border-primary-500/20 rounded-md px-2 py-1">
                            {Number(dept.average_gpa).toFixed(2)} Avg
                          </span>
                        </div>
                      </div>
                    ))
                  ) : (
                    <div className="text-center py-8 text-xs text-slate-500 border border-dashed border-slate-800 rounded-xl">
                      No records found
                    </div>
                  )}
                </div>
              </motion.div>

              {/* Attendance excellence */}
              <motion.div variants={itemVariants} className="rounded-2xl border border-slate-800/80 bg-slate-900/40 p-6 backdrop-blur-sm space-y-6 shadow-xl">
                <div className="flex items-center gap-3">
                  <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400/20 to-emerald-600/5 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                    <Award className="w-5 h-5" />
                  </div>
                  <div>
                    <h2 className="text-base font-bold text-white">Attendance Excellence</h2>
                    <p className="text-[11px] text-slate-400 mt-0.5">Top attendance percentile leaders</p>
                  </div>
                </div>

                <div className="space-y-3">
                  {bestAttendanceStudents.length > 0 ? (
                    bestAttendanceStudents.map((student, index) => (
                      <div 
                        key={student.student_id || index}
                        className="flex items-center justify-between p-3.5 rounded-xl border border-slate-800 bg-slate-950/60 transition-all hover:border-slate-700/60"
                      >
                        <div className="flex items-center gap-3 min-w-0">
                          <div className="w-8 h-8 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center text-sm font-black text-slate-300">
                            {student.medal ? medalMap[student.medal] : student.rank || (index + 1)}
                          </div>
                          <div className="min-w-0">
                            <p className="text-xs font-bold text-white truncate">{student.name || student.student_id}</p>
                            <p className="text-[10px] text-slate-500 truncate mt-1">{student.department || 'Department'}</p>
                          </div>
                        </div>
                        <div className="text-right ml-3 flex-shrink-0">
                          <span className="text-xs font-black text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 rounded-md px-2 py-1">
                            {student.attendance_percentage}%
                          </span>
                        </div>
                      </div>
                    ))
                  ) : (
                    <div className="text-center py-8 text-xs text-slate-500 border border-dashed border-slate-800 rounded-xl">
                      No records found
                    </div>
                  )}
                </div>
              </motion.div>
            </motion.section>
          )}
        </AnimatePresence>
      </div>

      {/* Page Footer */}
      <footer className="relative z-10 border-t border-slate-850 py-8 text-center">
        <p className="text-xs text-slate-650">
          Academic statistics are fetched securely from direct registration cache pools.
        </p>
      </footer>
    </div>
  );
}
