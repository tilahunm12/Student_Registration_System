import React from 'react';
import { AlertCircle, RefreshCw, Home } from 'lucide-react';
import { useNavigate } from 'react-router-dom';

class ErrorBoundary extends React.Component {
  constructor(props) {
    super(props);
    this.state = {
      hasError: false,
      error: null,
      errorInfo: null,
      errorCount: 0,
    };
  }

  static getDerivedStateFromError(error) {
    return { hasError: true };
  }

  componentDidCatch(error, errorInfo) {
    console.error('Error caught by boundary:', error, errorInfo);
    this.setState((prevState) => ({
      error,
      errorInfo,
      errorCount: prevState.errorCount + 1,
    }));

    // Log to server in production
    if (process.env.NODE_ENV === 'production') {
      this.logErrorToServer(error, errorInfo);
    }
  }

  logErrorToServer = async (error, errorInfo) => {
    try {
      await fetch('/api/logs/error', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          message: error.toString(),
          stack: error.stack,
          componentStack: errorInfo.componentStack,
          timestamp: new Date().toISOString(),
          userAgent: navigator.userAgent,
          url: window.location.href,
        }),
      });
    } catch (e) {
      console.error('Failed to log error to server:', e);
    }
  };

  handleReset = () => {
    this.setState({
      hasError: false,
      error: null,
      errorInfo: null,
    });
  };

  render() {
    if (this.state.hasError) {
      return (
        <main className="min-h-screen bg-slate-950 flex items-center justify-center px-4">
          <div className="w-full max-w-md">
            <div className="rounded-2xl border border-rose-500/30 bg-slate-900/80 backdrop-blur-xl p-8 shadow-2xl">
              <div className="flex items-center gap-3 mb-4">
                <div className="flex-shrink-0">
                  <AlertCircle className="h-8 w-8 text-rose-500" />
                </div>
                <h1 className="text-2xl font-semibold text-white">Oops! Something went wrong</h1>
              </div>

              <p className="text-slate-300 mb-6">
                We encountered an unexpected error. Our team has been notified, and we're working to fix it.
              </p>

              {process.env.NODE_ENV === 'development' && this.state.error && (
                <div className="mb-6 rounded-lg bg-slate-950/50 p-4 border border-slate-700">
                  <p className="text-sm font-mono text-rose-400 mb-2">
                    {this.state.error.toString()}
                  </p>
                  {this.state.errorInfo && (
                    <details className="text-xs text-slate-400">
                      <summary className="cursor-pointer mb-2 hover:text-slate-300">Stack trace</summary>
                      <pre className="overflow-auto max-h-40 text-xs">
                        {this.state.errorInfo.componentStack}
                      </pre>
                    </details>
                  )}
                </div>
              )}

              <div className="space-y-3">
                <button
                  onClick={this.handleReset}
                  className="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-cyan-500 hover:bg-cyan-600 text-white font-medium py-2 px-4 transition"
                >
                  <RefreshCw className="h-4 w-4" />
                  Try Again
                </button>
                <button
                  onClick={() => window.location.href = '/'}
                  className="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-100 font-medium py-2 px-4 transition"
                >
                  <Home className="h-4 w-4" />
                  Go Home
                </button>
              </div>

              {this.state.errorCount > 3 && (
                <div className="mt-6 p-4 rounded-lg bg-amber-500/10 border border-amber-500/30">
                  <p className="text-sm text-amber-300">
                    Experiencing persistent errors? Try clearing your cache or contact support.
                  </p>
                </div>
              )}
            </div>
          </div>
        </main>
      );
    }

    return this.props.children;
  }
}

export default ErrorBoundary;
