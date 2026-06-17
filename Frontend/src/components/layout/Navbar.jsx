// src/components/layout/Navbar.jsx
import { NavLink } from "react-router-dom";
import { useAuth } from "../../features/auth/AuthContext";
import './Navbar.css';

export default function Navbar() {
  const { user, logout } = useAuth();

  const handleLogout = () => {
    logout();
    window.location.href = "/";
  };

  return (
    <nav className="navbar">
      <div className="navbar-container">
        <h2 className="logo">BalearTrek</h2>
        <div className="links">
          <NavLink to="/" end>Home</NavLink>

          {user ? (
            <>
              <NavLink to="/filter">Treks</NavLink>
              <NavLink to="/faq">Ayuda</NavLink>
              <NavLink to="/contact">Contacto</NavLink>
              <NavLink to="/profile"><span >Hola, {user.name}</span></NavLink>
              <button className="logout-btn" onClick={handleLogout}>Cerrar sesión</button>
            </>
          ) : (
            <>
              <NavLink to="/faq">Ayuda</NavLink>
              <NavLink to="/contact">Contacto</NavLink>
              <NavLink to="/login">Iniciar sesión</NavLink>
              <NavLink to="/register">Registrarse</NavLink>
            </>
          )}
        </div>
      </div>
    </nav>
  );
}
