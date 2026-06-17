import { useState } from "react";
import { register } from "../authApi"; // Importamos la función register
import { useAuth } from "../AuthContext";
import Spinner from "../../../components/spinner/Spinner";
import { useNavigate } from "react-router-dom";

export default function RegisterPage() {
    // Estados para cada campo del formulario
    const [formData, setFormData] = useState({
        dni: "",
        name: "",
        lastname: "",
        email: "",
        phone: "",
        password: "",
        role_id: 3 // Valor por defecto solicitado
    });

    const [message, setMessage] = useState("");
    const [loading, setLoading] = useState(false);

    const { login } = useAuth();
    const navigate = useNavigate();

    // Manejador único para actualizar cualquier campo del formulario
    const handleChange = (e) => {
        setFormData({
            ...formData,
            [e.target.name]: e.target.value
        });
    };

    const handleRegister = async () => {
        try {
            setLoading(true);
            setMessage("");

            // Llamamos a la API de registro pasando el objeto formData
            const data = await register(formData);

            // Procesamiento del token (siguiendo tu lógica de login)
            if (data.token) {
                const fullToken = data.token;
                const token = fullToken.includes("|") ? fullToken.split("|")[1] : fullToken;
                
                localStorage.setItem("authToken", token);
                
                // Actualizamos el contexto con el nuevo usuario
                login(data.user);
                
                setMessage("Registro e inicio de sesión exitosos");
                navigate("/"); 
            }

        } catch (error) {
            console.error("Error en el registro:", error.response?.data || error.message);
            setMessage("Error: " + (error.response?.data?.message || "No se pudo completar el registro"));
        } finally {
            setLoading(false);
        }
    };

    if (loading) return <Spinner />;

    return (
        <div className="container mt-5">
            <div className="row justify-content-center">
                <div className="col-md-6">
                    <div className="card p-4 shadow">
                        <h2 className="text-center mb-4">Crear Cuenta</h2>
                        
                        <div className="mb-3">
                            <input 
                                className="form-control"
                                name="dni"
                                type="text" 
                                placeholder="DNI" 
                                value={formData.dni} 
                                onChange={handleChange} 
                            />
                        </div>

                        <div className="mb-3">
                            <input 
                                className="form-control"
                                name="name"
                                type="text" 
                                placeholder="Nombre" 
                                value={formData.name} 
                                onChange={handleChange} 
                            />
                        </div>

                        <div className="mb-3">
                            <input 
                                className="form-control"
                                name="lastname"
                                type="text" 
                                placeholder="Apellidos" 
                                value={formData.lastname} 
                                onChange={handleChange} 
                            />
                        </div>

                        <div className="mb-3">
                            <input 
                                className="form-control"
                                name="email"
                                type="email" 
                                placeholder="Email" 
                                value={formData.email} 
                                onChange={handleChange} 
                            />
                        </div>

                        <div className="mb-3">
                            <input 
                                className="form-control"
                                name="phone"
                                type="text" 
                                placeholder="Teléfono" 
                                value={formData.phone} 
                                onChange={handleChange} 
                            />
                        </div>

                        <div className="mb-3">
                            <input 
                                className="form-control"
                                name="password"
                                type="password" 
                                placeholder="Contraseña" 
                                value={formData.password} 
                                onChange={handleChange} 
                            />
                        </div>

                        <button 
                            className="btn btn-primary w-100" 
                            onClick={handleRegister}
                        >
                            Registrarse
                        </button>

                        {message && (
                            <div className={`mt-3 alert ${message.includes("Error") ? "alert-danger" : "alert-success"}`}>
                                {message}
                            </div>
                        )}
                        
                        <div className="text-center mt-3">
                            <small>¿Ya tienes cuenta? <a href="/login">Inicia sesión</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}