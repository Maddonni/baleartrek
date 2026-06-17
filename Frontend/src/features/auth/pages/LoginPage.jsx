import { useState } from "react";
import { loginApi } from "../authApi";
import { useAuth } from "../AuthContext";
import Spinner from "../../../components/spinner/Spinner"
import { useNavigate } from "react-router-dom";

export default function LoginPage() {
    const [email, setEmail] = useState("");
    const [password, setPassword] = useState("");
    const [message, setMessage] = useState("");
    const [loading, setLoading] = useState(false);

    // Sacamos la función login de nuestro AuthContext para actualizar el usuario logueado
    const { login } = useAuth();

    // Hook para redirigir al usuario a otra ruta
    const navigate = useNavigate();

    // Función que se ejecuta cuando el usuario hace click en el botón de login
    const handleLogin = async () => {
      try {
        setLoading(true);
        // Llamamos a la API con el email y password y esperamos la respuesta
        const data = await loginApi(email, password);
        // Obtenemos el token completo que nos devuelve la API (ej: "4|eee")
        const fullToken = data.token; 
        // Nos quedamos solo con la parte que nos interesa del token (después del "|")
        const token = fullToken.split("|")[1]; 
        // Guardamos el token en el localStorage para mantener la sesión
        localStorage.setItem("authToken", token);
        // Actualizamos el context con el usuario completo que nos devuelve la API
        // Esto permite que cualquier componente que use el AuthContext sepa que estamos logueados
        login(data.user);  // <- data.user tiene info tipo { name, email, ... }
        // Actualizamos el mensaje para que el usuario vea que todo fue bien
        setMessage("Login correcto");
        // Redirigimos al home después del login
        navigate("/"); 

      } catch (error) {
        // Si hay un error en el login lo mostramos en consola
        console.error("Error login.", error.response?.data || error.message);
        // También actualizamos el mensaje para que el usuario sepa que algo falló
        setMessage("Error: " + (error.response?.data?.message || error.message));
      } finally {
        setLoading(false);
      }
    };
    
    if (loading) return <Spinner />;

    return (
    <div>
      <h1>Login Test</h1>

      <input 
        type="email" 
        placeholder="email" 
        value={email} 
        onChange={e => setEmail(e.target.value)} 
      />

      <input 
        type="password" 
        placeholder="password" 
        value={password} 
        onChange={e => setPassword(e.target.value)} 
      />

      <button onClick={handleLogin}>Login</button>

      <p>{message}</p>
    </div>
    );
}
