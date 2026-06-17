import { useEffect, useState } from "react";
import { useNavigate, useParams } from "react-router-dom";
import { getMeetingsByTrek } from "../../meetings/meetingsApi";
import Spinner from "../../../components/spinner/Spinner";
import MeetingCard from '../../../components/cards/meetingCard';

export default function MeetingsGrid() {
    const { trekId } = useParams();
    const [meetings, setMeetings] = useState([]);
    const token = localStorage.getItem("authToken");
    const navigate = useNavigate();
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        const fetchMeetings = async () => {
            try {
                setLoading(true);
                const data = await getMeetingsByTrek(trekId, token);
                setMeetings(data.slice(0, 3));
            } catch (error) {
                console.error("Error loading Meetings", error);
            } finally {
                setLoading(false);
            }
        };

        fetchMeetings();
    }, [trekId, token]);

    if (loading) return <Spinner />;

    return (
        <section>
            <div className="d-flex flex-column gap-2 mb-3">
                {meetings.length === 0 && <p>No hay reuniones disponibles.</p>}

                {meetings.map((meeting) => (
                    <MeetingCard key={meeting.id} meeting={meeting} />
                ))}
            </div>

            <div className="d-flex justify-content-center">
                <button
                    className="btn btn-success"
                    onClick={() => navigate(`/meetings/${trekId}`)}
                >
                    Ver todas las reuniones
                </button>
            </div>
        </section>
    );
}
