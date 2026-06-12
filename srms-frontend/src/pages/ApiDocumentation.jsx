import { useState } from 'react';
import { ChevronDown, Copy, Code2, Lock, Globe } from 'lucide-react';
import toast from 'react-hot-toast';

const ApiDocumentation = () => {
  const [expanded, setExpanded] = useState(null);

  const endpoints = [
    {
      category: 'Authentication',
      icon: <Lock className="h-5 w-5" />,
      endpoints: [
        {
          method: 'POST',
          path: '/auth/register',
          description: 'Register a new user account',
          auth: false,
          request: {
            email: 'user@university.edu',
            password: 'SecurePass123',
            name: 'John Doe',
          },
          response: {
            success: true,
            message: 'User registered successfully',
            data: {
              user: { id: 1, email: 'user@university.edu', name: 'John Doe' },
              token: 'token_here',
            },
          },
        },
        {
          method: 'POST',
          path: '/auth/login',
          description: 'Authenticate and get access token',
          auth: false,
          request: {
            email: 'user@university.edu',
            password: 'SecurePass123',
          },
          response: {
            success: true,
            message: 'Login successful',
            data: {
              user: { id: 1, email: 'user@university.edu', role: 'student' },
              token: 'token_here',
            },
          },
        },
        {
          method: 'POST',
          path: '/auth/logout',
          description: 'Logout and invalidate token',
          auth: true,
          request: {},
          response: {
            success: true,
            message: 'Logout successful',
          },
        },
      ],
    },
    {
      category: 'Student Registration',
      icon: <Globe className="h-5 w-5" />,
      endpoints: [
        {
          method: 'POST',
          path: '/admin/student-registration',
          description: 'Submit student registration (admin)',
          auth: true,
          request: {
            first_name: 'Jane',
            last_name: 'Smith',
            email: 'jane@university.edu',
            phone: '+251912345678',
            date_of_birth: '2003-05-15',
            gender: 'female',
            address: 'Addis Ababa',
            city: 'Addis Ababa',
            country: 'Ethiopia',
            program_id: 1,
            semester_id: 1,
          },
          response: {
            success: true,
            message: 'Registration submitted successfully',
            data: { id: 1, status: 'pending' },
          },
        },
        {
          method: 'GET',
          path: '/admin/student-registration/pending',
          description: 'Get pending registrations',
          auth: true,
          request: {},
          response: {
            success: true,
            message: 'Success',
            data: [
              { id: 1, student_name: 'Jane Smith', status: 'pending', created_at: '2025-01-15T10:30:00Z' },
            ],
            pagination: { total: 1, per_page: 10, current_page: 1, last_page: 1 },
          },
        },
      ],
    },
    {
      category: 'Course Registration',
      icon: <Code2 className="h-5 w-5" />,
      endpoints: [
        {
          method: 'GET',
          path: '/course-offerings/current',
          description: 'Get current available courses',
          auth: true,
          request: {},
          response: {
            success: true,
            data: [
              {
                id: 1,
                course_code: 'CS101',
                course_name: 'Introduction to Programming',
                instructor: 'Dr. John Doe',
                capacity: 50,
              },
            ],
          },
        },
        {
          method: 'POST',
          path: '/course-registration/register',
          description: 'Register for a course',
          auth: true,
          request: {
            course_offering_id: 1,
          },
          response: {
            success: true,
            message: 'Course registered successfully',
            data: { id: 1, course: 'CS101', status: 'registered' },
          },
        },
      ],
    },
    {
      category: 'Health & System',
      icon: <Globe className="h-5 w-5" />,
      endpoints: [
        {
          method: 'GET',
          path: '/health/status',
          description: 'Get system health status',
          auth: false,
          request: {},
          response: {
            success: true,
            data: {
              status: 'healthy',
              checks: {
                database: { status: 'healthy', response_time_ms: 5 },
                cache: { status: 'healthy' },
                storage: { status: 'healthy', usage_percent: 45 },
              },
            },
          },
        },
      ],
    },
  ];

  const toggleExpanded = (category) => {
    setExpanded(expanded === category ? null : category);
  };

  const copyToClipboard = (text) => {
    navigator.clipboard.writeText(text);
    toast.success('Copied to clipboard!');
  };

  return (
    <div className="min-h-screen bg-slate-950 text-white px-6 py-12 sm:px-10 lg:px-12">
      <div className="mx-auto max-w-4xl">
        {/* Header */}
        <div className="mb-12">
          <h1 className="text-4xl font-bold mb-4">API Documentation</h1>
          <p className="text-lg text-slate-400">
            Complete API reference for the Student Registration Management System. All authenticated endpoints require a Bearer token.
          </p>
        </div>

        {/* Authentication Info */}
        <div className="rounded-lg border border-cyan-400/30 bg-cyan-400/5 p-6 mb-12 backdrop-blur-sm">
          <h2 className="font-semibold mb-3 flex items-center gap-2">
            <Lock className="h-5 w-5 text-cyan-400" />
            Authentication
          </h2>
          <p className="text-slate-300 mb-4">
            Include your access token in the Authorization header:
          </p>
          <div className="bg-slate-900 rounded p-3 flex items-center justify-between group">
            <code className="text-sm font-mono text-cyan-300">
              Authorization: Bearer YOUR_ACCESS_TOKEN
            </code>
            <button
              onClick={() => copyToClipboard('Authorization: Bearer YOUR_ACCESS_TOKEN')}
              className="p-2 hover:bg-slate-800 rounded transition opacity-0 group-hover:opacity-100"
            >
              <Copy className="h-4 w-4" />
            </button>
          </div>
        </div>

        {/* Endpoints */}
        <div className="space-y-6">
          {endpoints.map((category) => (
            <div key={category.category} className="rounded-lg border border-slate-700 overflow-hidden">
              <button
                onClick={() => toggleExpanded(category.category)}
                className="w-full px-6 py-4 flex items-center justify-between bg-slate-900/50 hover:bg-slate-900 transition"
              >
                <div className="flex items-center gap-3">
                  <div className="text-cyan-400">{category.icon}</div>
                  <span className="font-semibold text-lg">{category.category}</span>
                </div>
                <ChevronDown
                  className={`h-5 w-5 transition-transform ${
                    expanded === category.category ? 'rotate-180' : ''
                  }`}
                />
              </button>

              {expanded === category.category && (
                <div className="border-t border-slate-700 divide-y divide-slate-700">
                  {category.endpoints.map((endpoint, idx) => (
                    <div key={idx} className="px-6 py-4">
                      {/* Endpoint Header */}
                      <div className="flex items-start gap-4 mb-4">
                        <span
                          className={`px-3 py-1 rounded font-mono text-sm font-bold ${
                            endpoint.method === 'GET'
                              ? 'bg-blue-500/20 text-blue-300'
                              : endpoint.method === 'POST'
                              ? 'bg-emerald-500/20 text-emerald-300'
                              : endpoint.method === 'PUT'
                              ? 'bg-amber-500/20 text-amber-300'
                              : 'bg-rose-500/20 text-rose-300'
                          }`}
                        >
                          {endpoint.method}
                        </span>
                        <div className="flex-1">
                          <code className="text-sm font-mono text-slate-300">{endpoint.path}</code>
                          <p className="text-sm text-slate-400 mt-1">{endpoint.description}</p>
                          {endpoint.auth && (
                            <p className="text-xs text-amber-300 mt-2 flex items-center gap-1">
                              <Lock className="h-3 w-3" /> Authentication required
                            </p>
                          )}
                        </div>
                      </div>

                      {/* Request/Response */}
                      <div className="grid md:grid-cols-2 gap-4">
                        {/* Request */}
                        <div>
                          <h4 className="font-semibold text-sm mb-2">Request</h4>
                          <div className="bg-slate-950 rounded p-3 relative group">
                            <pre className="text-xs font-mono text-cyan-300 overflow-x-auto">
                              {JSON.stringify(endpoint.request, null, 2)}
                            </pre>
                            <button
                              onClick={() =>
                                copyToClipboard(JSON.stringify(endpoint.request, null, 2))
                              }
                              className="absolute top-2 right-2 p-2 bg-slate-800 rounded opacity-0 group-hover:opacity-100 transition hover:bg-slate-700"
                            >
                              <Copy className="h-3 w-3" />
                            </button>
                          </div>
                        </div>

                        {/* Response */}
                        <div>
                          <h4 className="font-semibold text-sm mb-2">Response</h4>
                          <div className="bg-slate-950 rounded p-3 relative group">
                            <pre className="text-xs font-mono text-emerald-300 overflow-x-auto">
                              {JSON.stringify(endpoint.response, null, 2)}
                            </pre>
                            <button
                              onClick={() =>
                                copyToClipboard(JSON.stringify(endpoint.response, null, 2))
                              }
                              className="absolute top-2 right-2 p-2 bg-slate-800 rounded opacity-0 group-hover:opacity-100 transition hover:bg-slate-700"
                            >
                              <Copy className="h-3 w-3" />
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
              )}
            </div>
          ))}
        </div>

        {/* Response Format Info */}
        <div className="mt-12 rounded-lg border border-slate-700 bg-slate-900/50 p-6 backdrop-blur-sm">
          <h2 className="font-semibold mb-4">Response Format</h2>
          <p className="text-slate-300 mb-4">
            All API responses follow a standardized JSON format:
          </p>
          <div className="bg-slate-950 rounded p-4">
            <pre className="text-sm font-mono text-cyan-300 overflow-x-auto">
{`{
  "success": true|false,
  "message": "Human readable message",
  "data": { /* Response data */ },
  "errors": { /* Validation or error details */ },
  "pagination": { /* For list endpoints */ },
  "timestamp": "ISO 8601 timestamp"
}`}
            </pre>
          </div>
        </div>
      </div>
    </div>
  );
};

export default ApiDocumentation;
