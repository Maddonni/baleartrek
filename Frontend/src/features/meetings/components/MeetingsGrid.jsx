import { useEffect, useState } from "react";
import { useNavigate, useParams } from "react-router-dom";
import { getMeetingsByTrek } from "../../meetings/meetingsApi";
import Spinner from "../../../components/spinner/Spinner";

export default function MeetingsGrid() {
    const { trekId } = useParams();
    const [meetings, setMeetings] = useState([]);
    const token = localStorage.getItem("authToken");
    const navigate = useNavigate();
    const [loading, setLoading] = useState(false);

    const now = new Date();
    now.setHours(now.getHours() + 1);

    useEffect(() => {
        const fetchMeetings = async () => {
            try {
                setLoading(true);
                const data = await getMeetingsByTrek(trekId, token);
                setMeetings(data);
            } catch (error) {
                console.error("Error loading Meetings", error);
            } finally {
                setLoading(false);
            }
        };
        fetchMeetings();
    }, [trekId, token]);

    if (loading) return <Spinner />;

    const formatDate = (dateStr) => {
        if (!dateStr) return "-";
        const [y, m, d] = dateStr.split("-");
        return `${d}/${m}/${y}`;
    };

    return (
        <div className="container my-4">
            {meetings.length === 0 ? (
                <p className="text-center" style={{ color: "var(--text-muted)" }}>No hay reuniones disponibles.</p>
            ) : (
                <div className="d-flex flex-column gap-3">
                    {meetings.map(meeting => {
                        const meetingDateTime = new Date(`${meeting.day}T${meeting.time}`);
                        const isOpen = meetingDateTime > now;

                        return (
                            <div key={meeting.id} className="card shadow-sm"
                                style={{ cursor: "pointer", borderLeft: `4px solid ${isOpen ? "var(--green-light)" : "#fca5a5"}` }}
                                onClick={() => navigate(`/meeting/${meeting.id}`)}
                            >
                                <div className="card-body">
                                    <div className="d-flex justify-content-between align-items-center flex-wrap gap-3">

                                        {/* Fecha y hora */}
                                        <div>
                                            <p className="section-sublabel mb-1">Fecha</p>
                                            <span style={{ fontFamily: "var(--font-display)", fontWeight: 700, fontSize: "1.1rem", color: "var(--green-deep)" }}>
                                                {formatDate(meeting.day)}
                                            </span>
                                            <span style={{ color: "var(--text-muted)", fontSize: "0.9rem", marginLeft: "0.5rem" }}>
                                                {meeting.time?.slice(0, 5)}h
                                            </span>
                                        </div>

                                        {/* Inscripciones */}
                                        <div>
                                            <p className="section-sublabel mb-1">Inscripciones</p>
                                            <span style={{ fontSize: "0.9rem", color: "var(--text-main)" }}>
                                                {formatDate(meeting.appDateIni)} → {formatDate(meeting.appDateEnd)}
                                            </span>
                                        </div>

                                        {/* Guía */}
                                        <div>
                                            <p className="section-sublabel mb-1">Guía</p>
                                            <span style={{ fontSize: "0.9rem", color: "var(--text-main)" }}>
                                                {meeting.user?.name}
                                            </span>
                                        </div>

                                        {/* Participantes */}
                                        <div>
                                            <p className="section-sublabel mb-1">Participantes</p>
                                            <span style={{ fontSize: "0.9rem", color: "var(--text-main)" }}>
                                                {meeting.users?.length}
                                            </span>
                                        </div>

                                        {/* Estado + botón */}
                                        <div className="d-flex align-items-center gap-3">
                                            <span className={`meeting-status-badge ${isOpen ? "open" : "closed"}`}>
                                                {isOpen ? "Abierto" : "Cerrado"}
                                            </span>
                                            <button
                                                className="btn btn-primary btn-sm"
                                                onClick={(e) => { e.stopPropagation(); navigate(`/meeting/${meeting.id}`); }}
                                            >
                                                Ver
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        );
                    })}
                </div>
            )}
        </div>
    );
}