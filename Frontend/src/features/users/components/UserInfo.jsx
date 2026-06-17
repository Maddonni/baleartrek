import { useState } from "react";
import { updateUser } from "../usersApi";

export default function UserInfo({ user }) {
    if (!user) return null;

    const token = localStorage.getItem("authToken");
    const [editing, setEditing] = useState(false);
    const [saving, setSaving] = useState(false);
    const [formData, setFormData] = useState({
        name:     user.name     ?? "",
        lastname: user.lastname ?? "",
        dni:      user.dni      ?? "",
        email:    user.email    ?? "",
        phone:    user.phone    ?? "",
        password: "",
    });

    const handleChange = (e) => {
        setFormData({ ...formData, [e.target.name]: e.target.value });
    };

    const handleSave = async () => {
        try {
            setSaving(true);
            await updateUser(user.id, formData.name, formData.lastname, formData.dni, formData.email, formData.phone, formData.password, token);
            setEditing(false);
            setFormData({ ...formData, password: "" }); // limpia la contraseña tras guardar
        } catch (error) {
            console.error(error);
        } finally {
            setSaving(false);
        }
    };

    const fields = [
        { label: "Nombre",     name: "name" },
        { label: "Apellidos",  name: "lastname" },
        { label: "DNI",        name: "dni" },
        { label: "Email",      name: "email",    type: "email" },
        { label: "Teléfono",   name: "phone" },
        { label: "Contraseña", name: "password", type: "password" },
    ];

    return (
        <div className="container mb-5">
            <div className="row justify-content-center">
                <div className="col-md-8 col-lg-6">
                    <div className="card shadow-sm">

                        {/* Cabecera */}
                        <div className="card-body text-center pt-4 pb-3"
                            style={{ borderBottom: "1px solid rgba(45,106,79,0.10)" }}>
                            <h4 style={{ fontFamily: "var(--font-display)", color: "var(--green-deep)", marginBottom: "0.25rem" }}>
                                {formData.name} {formData.lastname}
                            </h4>
                            <span style={{ fontSize: "0.78rem", textTransform: "uppercase", letterSpacing: "0.08em", color: "var(--text-muted)" }}>
                                {user.role_id === 1 ? "Administrador" : user.role_id === 2 ? "Guía" : "Usuario"}
                            </span>
                        </div>

                        {/* Campos */}
                        <div className="card-body">
                            {fields.map(({ label, name, type = "text" }) => {
                                // En modo lectura, ocultar la fila de contraseña
                                if (name === "password" && !editing) return null;

                                return (
                                    <div key={name} className="d-flex justify-content-between align-items-center py-2"
                                        style={{ borderBottom: "1px solid rgba(45,106,79,0.07)" }}>
                                        <span style={{ fontSize: "0.82rem", textTransform: "uppercase", letterSpacing: "0.06em", color: "var(--text-muted)", fontWeight: 500, minWidth: "100px" }}>
                                            {label}
                                        </span>
                                        {editing ? (
                                            <input
                                                type={type}
                                                name={name}
                                                value={formData[name]}
                                                onChange={handleChange}
                                                className="form-control form-control-sm text-end"
                                                style={{ maxWidth: "260px" }}
                                                placeholder={name === "password" ? "Nueva contraseña (opcional)" : ""}
                                            />
                                        ) : (
                                            <span style={{ color: "var(--green-deep)", fontWeight: 500 }}>
                                                {formData[name]}
                                            </span>
                                        )}
                                    </div>
                                );
                            })}

                            {/* Email verificado (solo lectura) */}
                            <div className="d-flex justify-content-between align-items-center py-2">
                                <span style={{ fontSize: "0.82rem", textTransform: "uppercase", letterSpacing: "0.06em", color: "var(--text-muted)", fontWeight: 500 }}>
                                    Estado email
                                </span>
                                {user.email_verified_at
                                    ? <span className="badge bg-success">Verificado</span>
                                    : <span className="badge bg-warning text-dark">No verificado</span>
                                }
                            </div>
                        </div>

                        {/* Footer */}
                        <div className="card-footer d-flex justify-content-end gap-2">
                            {editing ? (
                                <>
                                    <button className="btn btn-outline-primary" onClick={() => { setEditing(false); setFormData({ ...formData, password: "" }); }} disabled={saving}>
                                        Cancelar
                                    </button>
                                    <button className="btn btn-primary" onClick={handleSave} disabled={saving}>
                                        {saving ? "Guardando..." : "Guardar cambios"}
                                    </button>
                                </>
                            ) : (
                                <button className="btn btn-outline-primary" onClick={() => setEditing(true)}>
                                    Editar perfil
                                </button>
                            )}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    );
}