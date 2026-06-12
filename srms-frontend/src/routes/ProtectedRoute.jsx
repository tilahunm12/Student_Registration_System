import { Navigate, Outlet, useLocation } from 'react-router-dom';
import { useAuth } from '../contexts/AuthContext';

const roleMatches = (userRole, allowedRoles) => {
  if (!userRole || !allowedRoles?.length) {
    return true;
  }

  const normalizedRole = String(userRole).toLowerCase();
  return allowedRoles.some((role) => String(role).toLowerCase() === normalizedRole);
};

const ProtectedRoute = ({ children, allowedRole, allowedRoles = [] }) => {
  const { authenticated, loading, user } = useAuth();
  const location = useLocation();
  const normalizedAllowedRoles = allowedRoles.length
    ? allowedRoles
    : allowedRole
      ? [allowedRole]
      : [];

  if (loading) {
    return (
      <div className="flex min-h-screen items-center justify-center bg-slate-950 text-slate-100">
        <div className="inline-flex flex-col items-center gap-4 rounded-3xl border border-slate-800/80 bg-slate-900/90 px-8 py-10 text-center shadow-2xl shadow-slate-950/50 backdrop-blur-xl">
          <div className="h-12 w-12 animate-spin rounded-full border-4 border-cyan-400/20 border-t-cyan-300" />
          <p className="text-sm text-slate-300">Verifying access. Please wait…</p>
        </div>
      </div>
    );
  }

  if (!authenticated) {
    return <Navigate to="/login" replace state={{ from: location }} />;
  }

  const userRole = user?.role?.name || user?.role;
  const authorized = roleMatches(userRole, normalizedAllowedRoles);

  if (!authorized) {
    return <Navigate to="/dashboard" replace />;
  }

  return children ?? <Outlet />;
};

export default ProtectedRoute;
