import { useEffect, useState } from 'react';
import { Activity, Database, HardDrive, Zap, Server, RefreshCw } from 'lucide-react';
import apiClient from '../api/axios';

const SystemHealthWidget = () => {
  const [health, setHealth] = useState(null);
  const [loading, setLoading] = useState(true);
  const [lastUpdate, setLastUpdate] = useState(null);

  const fetchHealth = async () => {
    try {
      setLoading(true);
      const response = await apiClient.get('/health/status');
      setHealth(response.data.data);
      setLastUpdate(new Date());
    } catch (error) {
      console.error('Failed to fetch health status:', error);
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    fetchHealth();
    const interval = setInterval(fetchHealth, 60000); // Update every minute
    return () => clearInterval(interval);
  }, []);

  const getStatusColor = (status) => {
    switch (status) {
      case 'healthy':
        return 'bg-emerald-500/10 border-emerald-500/30 text-emerald-300';
      case 'degraded':
        return 'bg-amber-500/10 border-amber-500/30 text-amber-300';
      case 'critical':
        return 'bg-rose-500/10 border-rose-500/30 text-rose-300';
      default:
        return 'bg-slate-500/10 border-slate-500/30 text-slate-300';
    }
  };

  const getStatusIcon = (status) => {
    switch (status) {
      case 'healthy':
        return '✓';
      case 'degraded':
        return '⚠';
      case 'critical':
        return '✕';
      default:
        return '?';
    }
  };

  if (loading || !health) {
    return (
      <div className="rounded-xl border border-slate-700 bg-slate-900/50 p-6">
        <div className="flex items-center justify-center">
          <div className="h-8 w-8 animate-spin rounded-full border-2 border-slate-600 border-t-cyan-400" />
        </div>
      </div>
    );
  }

  return (
    <div className="rounded-xl border border-slate-700 bg-slate-900/50 p-6">
      <div className="mb-6 flex items-center justify-between">
        <div className="flex items-center gap-2">
          <Activity className="h-5 w-5 text-cyan-400" />
          <h3 className="font-semibold text-white">System Health</h3>
        </div>
        <button
          onClick={fetchHealth}
          className="rounded-lg p-1 hover:bg-slate-800 transition"
          title="Refresh"
        >
          <RefreshCw className="h-4 w-4 text-slate-400 hover:text-slate-200" />
        </button>
      </div>

      {/* Overall Status */}
      <div className={`mb-4 rounded-lg border p-3 flex items-center justify-between ${getStatusColor(health.status)}`}>
        <span className="font-medium capitalize">{health.status}</span>
        <span className="text-lg">{getStatusIcon(health.status)}</span>
      </div>

      {/* Individual Checks */}
      <div className="space-y-3">
        {/* Database */}
        {health.checks?.database && (
          <div className="rounded-lg border border-slate-700 bg-slate-950/50 p-3">
            <div className="flex items-center justify-between mb-1">
              <div className="flex items-center gap-2">
                <Database className="h-4 w-4 text-cyan-400" />
                <span className="text-sm text-slate-300">Database</span>
              </div>
              <span className={`text-xs font-medium px-2 py-1 rounded ${getStatusColor(health.checks.database.status)}`}>
                {health.checks.database.status}
              </span>
            </div>
            <p className="text-xs text-slate-400">
              Response: {health.checks.database.response_time_ms}ms
            </p>
          </div>
        )}

        {/* Cache */}
        {health.checks?.cache && (
          <div className="rounded-lg border border-slate-700 bg-slate-950/50 p-3">
            <div className="flex items-center justify-between mb-1">
              <div className="flex items-center gap-2">
                <Zap className="h-4 w-4 text-cyan-400" />
                <span className="text-sm text-slate-300">Cache</span>
              </div>
              <span className={`text-xs font-medium px-2 py-1 rounded ${getStatusColor(health.checks.cache.status)}`}>
                {health.checks.cache.status}
              </span>
            </div>
            <p className="text-xs text-slate-400">{health.checks.cache.driver}</p>
          </div>
        )}

        {/* Storage */}
        {health.checks?.storage && (
          <div className="rounded-lg border border-slate-700 bg-slate-950/50 p-3">
            <div className="flex items-center justify-between mb-2">
              <div className="flex items-center gap-2">
                <HardDrive className="h-4 w-4 text-cyan-400" />
                <span className="text-sm text-slate-300">Storage</span>
              </div>
              <span className={`text-xs font-medium px-2 py-1 rounded ${getStatusColor(health.checks.storage.status)}`}>
                {health.checks.storage.status}
              </span>
            </div>
            {health.checks.storage.usage_percent !== undefined && (
              <div className="space-y-1">
                <div className="flex justify-between text-xs text-slate-400">
                  <span>Usage</span>
                  <span>{health.checks.storage.usage_percent}%</span>
                </div>
                <div className="h-2 bg-slate-700 rounded-full overflow-hidden">
                  <div
                    className="h-full bg-cyan-500 transition-all"
                    style={{ width: `${health.checks.storage.usage_percent}%` }}
                  />
                </div>
                <p className="text-xs text-slate-500">
                  {health.checks.storage.free_space_gb}GB free
                </p>
              </div>
            )}
          </div>
        )}

        {/* Memory */}
        {health.checks?.memory && (
          <div className="rounded-lg border border-slate-700 bg-slate-950/50 p-3">
            <div className="flex items-center justify-between mb-2">
              <div className="flex items-center gap-2">
                <Server className="h-4 w-4 text-cyan-400" />
                <span className="text-sm text-slate-300">Memory</span>
              </div>
              <span className={`text-xs font-medium px-2 py-1 rounded ${getStatusColor(health.checks.memory.status)}`}>
                {health.checks.memory.status}
              </span>
            </div>
            <div className="space-y-1">
              <div className="flex justify-between text-xs text-slate-400">
                <span>Usage</span>
                <span>{health.checks.memory.usage_percent}%</span>
              </div>
              <div className="h-2 bg-slate-700 rounded-full overflow-hidden">
                <div
                  className={`h-full transition-all ${
                    health.checks.memory.usage_percent > 90
                      ? 'bg-rose-500'
                      : health.checks.memory.usage_percent > 75
                      ? 'bg-amber-500'
                      : 'bg-emerald-500'
                  }`}
                  style={{ width: `${health.checks.memory.usage_percent}%` }}
                />
              </div>
              <p className="text-xs text-slate-500">
                {health.checks.memory.used_mb}MB / {health.checks.memory.limit_mb}MB
              </p>
            </div>
          </div>
        )}
      </div>

      {/* Last Update */}
      {lastUpdate && (
        <p className="mt-4 text-xs text-slate-500 text-center">
          Last updated: {lastUpdate.toLocaleTimeString()}
        </p>
      )}
    </div>
  );
};

export default SystemHealthWidget;
