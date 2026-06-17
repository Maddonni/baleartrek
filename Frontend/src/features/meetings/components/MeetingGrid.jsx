import { useEffect, useState } from "react";
import { useParams } from "react-router-dom";
import { getMeeting, registerToMeeting, unRegisterToMeeting } from "../../meetings/meetingsApi";
import Spinner from "../../../components/spinner/Spinner"
import { useAuth } from "../../../features/auth/AuthContext";


export default function MeetingGrid() {
    const [meeting, setMeeting] = useState(null);
    const [loading, setLoading] = useState(false);
    const { user } = useAuth();
    const { meetingId } = useParams();
    const authUser = JSON.parse(localStorage.getItem("authUser"));
    const token = localStorage.getItem("authToken");

    useEffect(() => {
        setLoading(true);
        const fetchMeeting = async () => {
            try {
                const data = await getMeeting(meetingId, token);
                setMeeting(data);
            } catch (error) {
                console.error("Error loading meeting", error);
            } finally {
                setLoading(false);
            }
        };
        if (meetingId) fetchMeeting();
    }, [meetingId, token]);

    const handleRegister = async () => {
        try {
            const user = JSON.parse(localStorage.getItem("authUser"));
            await registerToMeeting(meetingId, user.id, token);
            window.location.reload();
        } catch (error) {
            console.error(error);
            alert("Error al inscribirse ❌");
        }
    };

    const handleUnRegister = async () => {
        try {
            const user = JSON.parse(localStorage.getItem("authUser"));
            await unRegisterToMeeting(meetingId, user.id, token);
            window.location.reload();
        } catch (error) {
            console.error(error);
            alert("Error al desinscribirse ❌");
        }
    };

    if (loading || !meeting) return <Spinner />;

    const now = new Date();
    now.setHours(now.getHours() + 1);
    const meetingDateTime = new Date(`${meeting.day}T${meeting.time}`);
    const isOpen = meetingDateTime > now;

    const isRegistered = meeting?.users?.find(u => u.id === Number(authUser?.id));

    return (
        <div className="meeting-header">
            {/* Info principal */}
            <div className="meeting-info-card">
                <div className="meeting-info-row">
                    <div className="meeting-info-item">
                        <span className="meeting-info-label">Fecha</span>
                        <span className="meeting-info-value">{meeting.day}</span>
                    </div>
                    <div className="meeting-info-item">
                        <span className="meeting-info-label">Hora</span>
                        <span className="meeting-info-value">{meeting.time?.slice(0, 5)}</span>
                    </div>
                    <div className="meeting-info-item">
                        <span className="meeting-info-label">Inscripciones abiertas</span>
                        <span className="meeting-info-value">{meeting.appDateIni} → {meeting.appDateEnd}</span>
                    </div>
                    <div className="meeting-info-item">
                        <span className="meeting-info-label">Guía</span>
                        <span className="meeting-info-value">{meeting.user?.name}</span>
                    </div>
                    <div className="meeting-info-item">
                        <span className="meeting-info-label">Participantes</span>
                        <span className="meeting-info-value">{meeting.users?.length}</span>
                    </div>
                    <div className="meeting-info-item">
                        <span className="meeting-info-label">Estado</span>
                        <span className={`meeting-status-badge ${isOpen ? "Abierto" : "Cerrado"}`}>
                            {isOpen ? "Abierto" : "Cerrado"}
                        </span>
                    </div>
                </div>

                {/* Botón inscripción */}
                {user?.role_id === 3 && isOpen && (
                    <div className="meeting-action">
                        {!isRegistered ? (
                            <button onClick={handleRegister} className="btn-register">Inscribirme</button>
                        ) : (
                            <button onClick={handleUnRegister} className="btn-register btn-unregister">Desinscribirme</button>
                        )}
                    </div>
                )}
            </div>
        </div>
    );
}
