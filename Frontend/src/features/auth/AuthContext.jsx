import { createContext, useContext, useState, useEffect } from "react";

// Creamos el contexto de autenticación
// Esto es como una caja donde guardaremos info de login y funciones relacionadas
const AuthContext = createContext();

export default function AuthProvider({ children }) {
  // Inicializamos user directamente desde localStorage
  const [user, setUser] = useState(() => {
    const storedUser = localStorage.getItem("authUser");
    return storedUser ? JSON.parse(storedUser) : null;
  });
  

  // Función para loguear al usuario
  const login = (userData) => {
    setUser(userData); // actualizamos el estado local
    localStorage.setItem("authUser", JSON.stringify(userData)); // guardamos en localStorage para que persista
  };

  // Función para cerrar sesión
  const logout = () => {
    setUser(null); // borramos el usuario del estado
    localStorage.removeItem("authUser"); // borramos del localStorage
    localStorage.removeItem("authToken"); // también borramos el token por seguridad
  };

  // Aquí es donde "entregamos" nuestro contexto a todos los hijos que lo necesiten
  // value es lo que podrán usar: user, login y logout
  return (
    <AuthContext.Provider value={{ user, login, logout }}>
      {children}
    </AuthContext.Provider>
  );
}

// Hook personalizado para usar nuestro contexto más fácil
// Así en cualquier componente solo hacemos: const { user, login } = useAuth()
export function useAuth() {
  return useContext(AuthContext);
}
