import { Navigate } from "react-router-dom";
import { useAuth } from "./AuthContext";

// Componente que protege rutas, solo deja pasar si hay usuario
export default function ProtectedRoute({ children, allowedRoles }) {
  // Sacamos el usuario del context
  const { user } = useAuth();

  // Si no hay usuario, significa que no está logueado
  if (!user) {
    // Redirigimos al login, y replace evita que el usuario pueda volver atrás con el botón de atrás del navegador
    return <Navigate to="/login" replace />;
  }

  if (allowedRoles && !allowedRoles.includes(user.role_id)) {
    return <Navigate to="/" replace />;
  }

  // Si hay usuario, simplemente mostramos lo que está dentro (children)
  return children;
}
