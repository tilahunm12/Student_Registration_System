import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { Toaster } from 'react-hot-toast';
import { AuthProvider, useAuth } from './contexts/AuthContext';
import LoginPage from './pages/LoginPage';
import AdminDashboard from './pages/admin/AdminDashboard';
import InstructorDashboard from './pages/instructor/InstructorDashboard';
import StudentDashboard from './pages/student/StudentDashboard';
import UsersPage from './pages/admin/UsersPage';
import PublicLeaderboardPage from './pages/PublicLeaderboardPage';
import ProtectedRoute from './routes/ProtectedRoute';

const RoleRedirect = () => {
  const { user } = useAuth();
  const role = user?.role?.name?.toLowerCase();

  if (role === 'admin') {
    return <Navigate to="/admin/dashboard" replace />;
  }

  if (role === 'instructor') {
    return <Navigate to="/instructor/dashboard" replace />;
  }

  return <Navigate to="/student/dashboard" replace />;
};

const HomeRedirect = () => {
  const { authenticated, loading } = useAuth();

  if (loading) {
    return null;
  }

  return authenticated ? (
    <Navigate to="/dashboard" replace />
  ) : (
    <Navigate to="/login" replace />
  );
};

const AppContent = () => {
  const { user } = useAuth();

  return (
    <div className="min-h-screen bg-slate-950 text-slate-100">
      <Toaster position="top-center" toastOptions={{ duration: 4000 }} />

      <Routes>
        <Route path="/login" element={<LoginPage />} />
        <Route path="/leaderboard" element={<PublicLeaderboardPage />} />

        <Route
          path="/dashboard"
          element={
            <ProtectedRoute user={user}>
              <RoleRedirect />
            </ProtectedRoute>
          }
        />

        <Route
          path="/admin/dashboard"
          element={
            <ProtectedRoute user={user} allowedRole="admin">
              <AdminDashboard />
            </ProtectedRoute>
          }
        />

        <Route
          path="/admin/users"
          element={
            <ProtectedRoute user={user} allowedRole="admin">
              <UsersPage />
            </ProtectedRoute>
          }
        />

        <Route
          path="/instructor/dashboard"
          element={
            <ProtectedRoute user={user} allowedRole="instructor">
              <InstructorDashboard />
            </ProtectedRoute>
          }
        />

        <Route
          path="/student/dashboard"
          element={
            <ProtectedRoute user={user} allowedRole="student">
              <StudentDashboard />
            </ProtectedRoute>
          }
        />

        <Route path="/" element={<HomeRedirect />} />
        <Route path="*" element={<Navigate to="/login" replace />} />
      </Routes>
    </div>
  );
};

function App() {
  return (
    <AuthProvider>
      <BrowserRouter>
        <AppContent />
      </BrowserRouter>
    </AuthProvider>
  );
}

export default App;
