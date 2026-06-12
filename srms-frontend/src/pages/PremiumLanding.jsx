import React from 'react';
import { motion } from 'framer-motion';
import { ArrowRight, Check, Zap, Shield, Users, BarChart3, Clock, BookOpen } from 'lucide-react';
import { Link } from 'react-router-dom';

const PremiumLanding = () => {
  const features = [
    {
      icon: Users,
      title: 'Student Management',
      description: 'Comprehensive student profiles with real-time updates and analytics',
      color: 'from-primary-500 to-primary-600',
    },
    {
      icon: BookOpen,
      title: 'Course Management',
      description: 'Organize and manage courses, sections, and academic calendars',
      color: 'from-accent-500 to-accent-600',
    },
    {
      icon: BarChart3,
      title: 'Advanced Analytics',
      description: 'Deep insights into student performance and institutional metrics',
      color: 'from-success-500 to-success-600',
    },
    {
      icon: Shield,
      title: 'Enterprise Security',
      description: 'Bank-level security with role-based access control',
      color: 'from-warning-500 to-warning-600',
    },
    {
      icon: Zap,
      title: 'Real-time Updates',
      description: 'Live notifications and instant data synchronization',
      color: 'from-danger-500 to-danger-600',
    },
    {
      icon: Clock,
      title: 'Attendance Tracking',
      description: 'QR-based attendance with real-time analytics',
      color: 'from-primary-500 to-accent-500',
    },
  ];

  const containerVariants = {
    hidden: { opacity: 0 },
    visible: {
      opacity: 1,
      transition: {
        staggerChildren: 0.1,
      },
    },
  };

  const itemVariants = {
    hidden: { opacity: 0, y: 20 },
    visible: {
      opacity: 1,
      y: 0,
      transition: { duration: 0.5 },
    },
  };

  return (
    <div className="min-h-screen bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950">
      {/* Navigation */}
      <nav className="fixed top-0 w-full z-50 bg-slate-950/80 backdrop-blur-xl border-b border-slate-700/30">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
          <div className="flex items-center gap-2">
            <div className="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center font-bold text-lg text-white">
              SR
            </div>
            <span className="text-xl font-bold text-white">SRMS</span>
          </div>
          <div className="flex items-center gap-4">
            <Link
              to="/login"
              className="px-4 py-2 text-slate-300 hover:text-white transition-colors font-medium"
            >
              Login
            </Link>
            <Link
              to="/register"
              className="px-6 py-2.5 bg-primary-500 hover:bg-primary-600 text-white rounded-lg font-semibold transition-all shadow-lg hover:shadow-glow-md"
            >
              Get Started
            </Link>
          </div>
        </div>
      </nav>

      {/* Hero Section */}
      <motion.section
        className="pt-32 pb-20 px-4"
        variants={containerVariants}
        initial="hidden"
        animate="visible"
      >
        <div className="max-w-5xl mx-auto text-center">
          <motion.div
            variants={itemVariants}
            className="inline-block mb-6 px-4 py-2 rounded-full bg-primary-500/10 border border-primary-500/20"
          >
            <span className="text-sm font-semibold text-primary-300">Welcome to SRMS</span>
          </motion.div>

          <motion.h1 variants={itemVariants} className="text-6xl sm:text-7xl font-bold text-white mb-6 leading-tight">
            Enterprise Student <span className="bg-gradient-to-r from-primary-400 to-accent-400 bg-clip-text text-transparent">
              Registration
            </span> System
          </motion.h1>

          <motion.p variants={itemVariants} className="text-xl text-slate-300 mb-8 max-w-2xl mx-auto">
            Built for modern universities. Featuring advanced analytics, real-time data synchronization,
            and enterprise-grade security to streamline your academic operations.
          </motion.p>

          <motion.div
            variants={itemVariants}
            className="flex flex-col sm:flex-row items-center justify-center gap-4"
          >
            <Link to="/admin/dashboard">
              <motion.button
                whileHover={{ scale: 1.05 }}
                whileTap={{ scale: 0.95 }}
                className="px-8 py-4 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-lg font-bold flex items-center gap-2 shadow-xl hover:shadow-glow-lg transition-all"
              >
                Explore Dashboard
                <ArrowRight className="w-5 h-5" />
              </motion.button>
            </Link>
            <motion.button
              whileHover={{ scale: 1.05 }}
              whileTap={{ scale: 0.95 }}
              className="px-8 py-4 border border-slate-600 hover:border-slate-500 text-white rounded-lg font-bold transition-all hover:bg-slate-800/50"
            >
              Watch Demo
            </motion.button>
          </motion.div>

          {/* Hero Image Placeholder */}
          <motion.div
            variants={itemVariants}
            className="mt-16 rounded-2xl border border-slate-700/50 bg-gradient-to-b from-slate-800/50 to-slate-900/50 p-1 shadow-2xl"
          >
            <div className="aspect-video rounded-xl bg-slate-900/50 flex items-center justify-center">
              <div className="text-center">
                <BarChart3 className="w-16 h-16 text-slate-600 mx-auto mb-4" />
                <p className="text-slate-400">Dashboard Preview</p>
              </div>
            </div>
          </motion.div>
        </div>
      </motion.section>

      {/* Features Grid */}
      <section className="py-20 px-4">
        <div className="max-w-6xl mx-auto">
          <motion.div
            className="text-center mb-16"
            variants={containerVariants}
            initial="hidden"
            whileInView="visible"
            viewport={{ once: true }}
          >
            <h2 className="text-4xl sm:text-5xl font-bold text-white mb-4">Powerful Features</h2>
            <p className="text-lg text-slate-400">
              Everything you need to manage student registration at scale
            </p>
          </motion.div>

          <motion.div
            className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
            variants={containerVariants}
            initial="hidden"
            whileInView="visible"
            viewport={{ once: true }}
          >
            {features.map((feature, index) => {
              const Icon = feature.icon;
              return (
                <motion.div
                  key={index}
                  variants={itemVariants}
                  whileHover={{ y: -8 }}
                  className="p-8 rounded-2xl bg-gradient-to-br from-slate-800/50 to-slate-900/50 border border-slate-700/50 hover:border-slate-600/50 transition-all group"
                >
                  <div
                    className={`w-14 h-14 rounded-xl bg-gradient-to-br ${feature.color} flex items-center justify-center mb-4 group-hover:scale-110 transition-transform`}
                  >
                    <Icon className="w-7 h-7 text-white" />
                  </div>
                  <h3 className="text-xl font-bold text-white mb-2">{feature.title}</h3>
                  <p className="text-slate-400">{feature.description}</p>
                </motion.div>
              );
            })}
          </motion.div>
        </div>
      </section>

      {/* CTA Section */}
      <motion.section
        className="py-20 px-4"
        initial={{ opacity: 0 }}
        whileInView={{ opacity: 1 }}
        viewport={{ once: true }}
      >
        <div className="max-w-4xl mx-auto text-center">
          <h2 className="text-4xl sm:text-5xl font-bold text-white mb-6">
            Ready to transform your institution?
          </h2>
          <p className="text-xl text-slate-300 mb-8">
            Join leading universities using SRMS for student management.
          </p>
          <Link to="/register">
            <motion.button
              whileHover={{ scale: 1.05 }}
              whileTap={{ scale: 0.95 }}
              className="px-10 py-4 bg-gradient-to-r from-primary-500 to-accent-500 text-white rounded-lg font-bold shadow-xl hover:shadow-glow-lg transition-all inline-flex items-center gap-2"
            >
              Get Started Free
              <ArrowRight className="w-5 h-5" />
            </motion.button>
          </Link>
        </div>
      </motion.section>

      {/* Footer */}
      <footer className="border-t border-slate-700/30 py-12 px-4">
        <div className="max-w-6xl mx-auto text-center text-slate-400">
          <p className="mb-4">© 2024 SRMS. Enterprise Student Registration Management System.</p>
          <div className="flex items-center justify-center gap-6 flex-wrap">
            <a href="#" className="hover:text-white transition-colors">Privacy</a>
            <a href="#" className="hover:text-white transition-colors">Terms</a>
            <a href="#" className="hover:text-white transition-colors">Contact</a>
          </div>
        </div>
      </footer>
    </div>
  );
};

export default PremiumLanding;
