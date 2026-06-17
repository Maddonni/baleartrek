import { NavLink } from "react-router-dom";
import './Footer.css'

export default function Footer() {
  return (
    <footer>
      <div className="container-fluid px-5 py-5">
        <div className="row g-5">

          {/* Brand */}
          <div className="col-12 col-md-4">
            <h3>BalearTrek</h3>
            <p>
              Descubre las mejores excursiones y conecta con personas amantes
              de la naturaleza en las Islas Baleares.
            </p>
          </div>

          {/* Explorar */}
          <div className="col-6 col-md-4">
            <h4>Explorar</h4>
            <ul>
              <li><NavLink to="/filter">Excursiones</NavLink></li>
              <li><NavLink to="/faq">Ayuda y FAQ</NavLink></li>
              <li><NavLink to="/contact">Contacto</NavLink></li>
            </ul>
          </div>

          {/* Contacto */}
          <div className="col-6 col-md-4">
            <h4>Contacto</h4>
            <p>
              <a href="mailto:admin@baleartrek.com">admin@baleartrek.com</a>
            </p>
            <p className="mt-3" style={{ fontSize: "0.78rem", opacity: 0.5 }}>
              © {new Date().getFullYear()} BalearTrek — Todos los derechos reservados
            </p>
          </div>

        </div>
      </div>
    </footer>
  );
}