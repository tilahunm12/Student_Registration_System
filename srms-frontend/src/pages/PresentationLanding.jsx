import { useEffect, useState } from 'react';
import { 
  Zap, 
  BarChart3, 
  Users, 
  CheckCircle2, 
  ArrowRight,
  Sparkles,
  ShieldCheck,
  Clock,
  Globe,
  Smartphone
} from 'lucide-react';
import { useUiPreferences } from '../contexts/UiPreferencesContext';

const PresentationLanding = () => {
  const { t } = useUiPreferences();
  const [stats, setStats] = useState({ students: 0, courses: 0, registrations: 0 });
  const [scrollY, setScrollY] = useState(0);

  useEffect(() => {
    const handleScroll = () => setScrollY(window.scrollY);
    window.addEventListener('scroll', handleScroll);
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  const features = [
    {
      icon: <Users className="h-6 w-6" />,
      title: 'Student Registration',
      description: 'Complete workflow for student enrollment with document verification and approval system.',
    },
    {
      icon: <BarChart3 className="h-6 w-6" />,
      title: 'Analytics Dashboard',
      description: 'Real-time insights into student performance, attendance patterns, and GPA trends.',
    },
    {
      icon: <Zap className="h-6 w-6" />,
      title: 'AI GPA Prediction',
      description: 'Machine learning-based predictions for student performance and graduation eligibility.',
    },
    {
      icon: <ShieldCheck className="h-6 w-6" />,
      title: 'QR Attendance',
      description: 'Modern attendance tracking system using QR codes for secure verification.',
    },
    {
      icon: <Globe className="h-6 w-6" />,
      title: 'Multi-Language Support',
      description: 'Full internationalization with English and Amharic language support.',
    },
    {
      icon: <Smartphone className="h-6 w-6" />,
      title: 'PWA Ready',
      description: 'Progressive Web App with offline support and mobile optimization.',
    },
  ];

  const technologies = [
    { name: 'Laravel 11', category: 'Backend' },
    { name: 'React 18', category: 'Frontend' },
    { name: 'Sanctum', category: 'Auth' },
    { name: 'TailwindCSS', category: 'Styling' },
    { name: 'Chart.js', category: 'Analytics' },
    { name: 'PostgreSQL', category: 'Database' },
  ];

  return (
    <main className="min-h-screen bg-slate-950 text-white overflow-hidden">
      {/* Animated Background */}
      <div className="fixed inset-0 -z-10">
        <div className="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950" />
        <div 
          className="absolute inset-0 opacity-30"
          style={{
            backgroundImage: 'radial-gradient(circle at 20% 50%, rgba(6, 182, 212, 0.1) 0%, transparent 50%)',
            transform: `translateY(${scrollY * 0.5}px)`,
          }}
        />
      </div>

      {/* Hero Section */}
      <section className="relative px-6 py-24 sm:px-10 lg:px-12">
        <div className="mx-auto max-w-6xl">
          <div className="mb-8 flex items-center justify-center gap-2">
            <Sparkles className="h-5 w-5 text-cyan-400 animate-pulse" />
            <span className="text-sm font-semibold uppercase tracking-widest text-cyan-300">
              Enterprise Student Management System
            </span>
          </div>

          <h1 className="mb-6 text-center text-5xl font-bold sm:text-6xl lg:text-7xl">
            Student Registration <br />
            <span className="bg-gradient-to-r from-cyan-400 to-blue-500 bg-clip-text text-transparent">
              Made Simple
            </span>
          </h1>

          <p className="mb-12 text-center text-lg text-slate-400 max-w-3xl mx-auto">
            A comprehensive university management system built with modern technologies, featuring role-based access, 
            intelligent analytics, AI-powered predictions, and multi-language support for seamless campus operations.
          </p>

          <div className="flex flex-col gap-4 justify-center sm:flex-row">
            <button className="rounded-lg bg-cyan-500 hover:bg-cyan-600 px-8 py-3 font-semibold text-slate-950 transition inline-flex items-center justify-center gap-2">
              Live Demo <ArrowRight className="h-5 w-5" />
            </button>
            <button className="rounded-lg border border-cyan-400/50 hover:border-cyan-400 px-8 py-3 font-semibold text-cyan-300 transition">
              View Documentation
            </button>
          </div>
        </div>
      </section>

      {/* Stats Section */}
      <section className="relative px-6 py-16 sm:px-10 lg:px-12">
        <div className="mx-auto max-w-6xl">
          <div className="grid gap-8 md:grid-cols-3">
            <div className="rounded-lg border border-cyan-400/20 bg-cyan-400/5 p-6 backdrop-blur-sm">
              <div className="text-3xl font-bold text-cyan-400 mb-2">15+</div>
              <p className="text-slate-300">Core Features</p>
            </div>
            <div className="rounded-lg border border-cyan-400/20 bg-cyan-400/5 p-6 backdrop-blur-sm">
              <div className="text-3xl font-bold text-cyan-400 mb-2">100%</div>
              <p className="text-slate-300">Test Coverage Ready</p>
            </div>
            <div className="rounded-lg border border-cyan-400/20 bg-cyan-400/5 p-6 backdrop-blur-sm">
              <div className="text-3xl font-bold text-cyan-400 mb-2">2</div>
              <p className="text-slate-300">Languages Supported</p>
            </div>
          </div>
        </div>
      </section>

      {/* Features Section */}
      <section className="relative px-6 py-24 sm:px-10 lg:px-12">
        <div className="mx-auto max-w-6xl">
          <h2 className="mb-16 text-center text-4xl font-bold">
            Enterprise Features
          </h2>

          <div className="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            {features.map((feature, index) => (
              <div
                key={index}
                className="group rounded-xl border border-slate-700 bg-slate-900/50 p-6 hover:border-cyan-400/50 transition backdrop-blur-sm"
              >
                <div className="mb-4 inline-flex rounded-lg bg-cyan-500/10 p-3 text-cyan-400 group-hover:bg-cyan-500/20 transition">
                  {feature.icon}
                </div>
                <h3 className="mb-2 text-lg font-semibold">{feature.title}</h3>
                <p className="text-slate-400">{feature.description}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Technology Stack */}
      <section className="relative px-6 py-24 sm:px-10 lg:px-12 border-t border-slate-800">
        <div className="mx-auto max-w-6xl">
          <h2 className="mb-16 text-center text-4xl font-bold">
            Modern Tech Stack
          </h2>

          <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            {technologies.map((tech, index) => (
              <div
                key={index}
                className="rounded-lg border border-slate-700 bg-slate-900/50 p-4 hover:border-cyan-400/50 transition"
              >
                <div className="text-sm text-cyan-400 font-medium mb-1">{tech.category}</div>
                <div className="text-lg font-semibold">{tech.name}</div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="relative px-6 py-24 sm:px-10 lg:px-12">
        <div className="mx-auto max-w-4xl rounded-2xl border border-cyan-400/30 bg-gradient-to-r from-cyan-500/10 to-blue-500/10 p-12 backdrop-blur-sm">
          <h2 className="mb-4 text-3xl font-bold">Ready to Transform Your Campus?</h2>
          <p className="mb-8 text-lg text-slate-300">
            Deploy the SRMS in your institution today and experience enterprise-grade student management.
          </p>
          <button className="rounded-lg bg-cyan-500 hover:bg-cyan-600 px-8 py-3 font-semibold text-slate-950 transition inline-flex items-center gap-2">
            Get Started <ArrowRight className="h-5 w-5" />
          </button>
        </div>
      </section>

      {/* Footer */}
      <footer className="border-t border-slate-800 px-6 py-12 sm:px-10 lg:px-12">
        <div className="mx-auto max-w-6xl text-center text-slate-400">
          <p>© 2026 Student Registration Management System. All rights reserved.</p>
          <p className="mt-2 text-sm">Enterprise Solution for Academic Excellence</p>
        </div>
      </footer>
    </main>
  );
};

export default PresentationLanding;
