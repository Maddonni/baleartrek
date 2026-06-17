import { useState } from "react";

export default function ContactPage() {
    const [formData, setFormData] = useState({ name: "", email: "", subject: "", message: "" });
    const [sent, setSent] = useState(false);
    const [sending, setSending] = useState(false);

    const handleChange = (e) => setFormData({ ...formData, [e.target.name]: e.target.value });

    const handleSubmit = async () => {
        if (!formData.name || !formData.email || !formData.subject || !formData.message) {
            alert("Por favor rellena todos los campos.");
            return;
        }
        setSending(true);
        // Simulamos envio, aqui pondriamos api de contacto
        await new Promise(res => setTimeout(res, 800));
        setSent(true);
        setSending(false);
    };

    return (
        <main>
            <div className="container py-5 mb-5" style={{ maxWidth: "640px" }}>
                <h2 className="text-center mb-2">Contacto</h2>
                <p className="text-center mb-5" style={{ color: "var(--text-muted)" }}>
                    ¿Tienes alguna pregunta? Escríbenos a{" "}
                    <a href="mailto:admin@baleartrek.com">admin@baleartrek.com</a>
                </p>

                {sent ? (
                    <div className="card shadow-sm p-5 text-center">
                        <div style={{ fontSize: "2.5rem", marginBottom: "1rem" }}>✅</div>
                        <h4 style={{ fontFamily: "var(--font-display)", color: "var(--green-deep)" }}>
                            Mensaje enviado
                        </h4>
                        <p style={{ color: "var(--text-muted)" }}>
                            Nos pondremos en contacto contigo lo antes posible.
                        </p>
                        <button className="btn btn-outline-primary mt-3" onClick={() => { setSent(false); setFormData({ name: "", email: "", subject: "", message: "" }); }}>
                            Enviar otro mensaje
                        </button>
                    </div>
                ) : (
                    <div className="card shadow-sm p-4">
                        <div className="mb-3">
                            <label className="form-label">Nombre</label>
                            <input className="form-control" name="name" value={formData.name} onChange={handleChange} placeholder="Tu nombre" />
                        </div>
                        <div className="mb-3">
                            <label className="form-label">Email</label>
                            <input className="form-control" type="email" name="email" value={formData.email} onChange={handleChange} placeholder="tu@email.com" />
                        </div>
                        <div className="mb-3">
                            <label className="form-label">Asunto</label>
                            <input className="form-control" name="subject" value={formData.subject} onChange={handleChange} placeholder="Asunto del mensaje" />
                        </div>
                        <div className="mb-4">
                            <label className="form-label">Mensaje</label>
                            <textarea className="form-control" name="message" value={formData.message} onChange={handleChange} rows={5} placeholder="Escribe tu mensaje..." />
                        </div>
                        <button className="btn btn-primary w-100" onClick={handleSubmit} disabled={sending}>
                            {sending ? "Enviando..." : "Enviar mensaje"}
                        </button>
                    </div>
                )}
            </div>
        </main>
    );
}
