import { useState } from "react";

const faqs = [
    {
        category: "Inscripciones",
        items: [
            {
                q: "¿Cuándo se abre el periodo de inscripción?",
                a: "El periodo de inscripción a una excursión se abre exactamente 1 mes antes de la fecha de la trobada. Por ejemplo, si la excursión es el 15 de noviembre, las inscripciones abren el 15 de octubre."
            }
        ]
    },
    {
        category: "Puntuaciones",
        items: [
            {
                q: "¿Cómo funciona el sistema de puntuación?",
                a: "Cada comentario incluye una puntuación del 0 al 5. La nota media de una excursión se calcula como la media de todas las puntuaciones de sus comentarios validados."
            }
        ]
    },
    {
        category: "Comentarios",
        items: [
            {
                q: "¿Quién puede publicar comentarios?",
                a: "Solo los usuarios registrados con rol de visitante pueden publicar comentarios sobre una trobada."
            },
        ]
    }
];

function FAQItem({ q, a }) {
    const [open, setOpen] = useState(false);
    return (
        <div
            className="card shadow-sm mb-2"
            style={{ cursor: "pointer", borderLeft: open ? "4px solid var(--green-light)" : "4px solid transparent" }}
            onClick={() => setOpen(!open)}
        >
            <div className="card-body py-3">
                <div className="d-flex justify-content-between align-items-center">
                    <span style={{ fontWeight: 600, color: "var(--green-deep)", fontSize: "0.95rem" }}>{q}</span>
                    <span style={{ color: "var(--text-muted)", fontSize: "1.1rem", marginLeft: "1rem" }}>
                        {open ? "−" : "+"}
                    </span>
                </div>
                {open && (
                    <p className="mb-0 mt-2" style={{ color: "var(--text-muted)", fontSize: "0.9rem", lineHeight: 1.7 }}>
                        {a}
                    </p>
                )}
            </div>
        </div>
    );
}

export default function FAQPage() {
    return (
        <main>
            <div className="container py-5 mb-5" style={{ maxWidth: "720px" }}>
                <h2 className="text-center mb-2">Ayuda y preguntas frecuentes</h2>
                <p className="text-center mb-5" style={{ color: "var(--text-muted)" }}>
                    Todo lo que necesitas saber sobre inscripciones, puntuaciones y comentarios.
                </p>

                {faqs.map(({ category, items }) => (
                    <div key={category} className="mb-5">
                        <p className="section-sublabel mb-3">{category}</p>
                        {items.map(({ q, a }) => (
                            <FAQItem key={q} q={q} a={a} />
                        ))}
                    </div>
                ))}

                <div className="card shadow-sm p-4 text-center mt-4">
                    <p style={{ color: "var(--text-muted)", marginBottom: "0.5rem" }}>
                        ¿No encuentras lo que buscas?
                    </p>
                    <a href="/contact" className="btn btn-outline-primary">Contáctanos</a>
                </div>
            </div>
        </main>
    );
}
