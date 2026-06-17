import { useNavigate } from "react-router-dom";

export default function MeetingCard({ meeting }) {
    const navigate = useNavigate();

    const now = new Date();
    now.setHours(now.getHours() + 1);

    const meetingDateTime = new Date(`${meeting.day}T${meeting.time}`);
    const isOpen = meetingDateTime > now;

    return (
        <div
            key={meeting.id}
            className="d-flex justify-content-between align-items-center p-3 mb-2 border rounded bg-light"
        >
            <div className="d-flex gap-3">
                <p className="mb-0">{meeting.day}</p>
                <p className="mb-0">{isOpen ? "Abierto" : "Cerrado"}</p>
            </div>
            <button
                className="btn btn-primary"
                onClick={() => navigate(`/meeting/${meeting.id}`)}
            >
                Ver reunión
            </button>
        </div>
    );
}
