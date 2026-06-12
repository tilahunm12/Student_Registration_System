import { Navigate } from "react-router-dom";

export default function ProtectedRoute({
    children,
    user,
    allowedRole,
}) {
    if (!user) {
        return <Navigate to="/login" replace />;
    }

    if (
        allowedRole &&
        user.role?.name?.toLowerCase() !== allowedRole.toLowerCase()
    ) {
        return <Navigate to="/login" replace />;
    }

    return children;
}