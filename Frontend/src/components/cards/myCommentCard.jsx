import { FaStar } from "react-icons/fa6";
import { FaStarHalf } from "react-icons/fa";
import { CiStar } from "react-icons/ci";

export default function CommentCard({ comment, func }) {
    const score = comment.score ?? 0;

    const stars = [];
    for (let i = 1; i <= 5; i++) {
        if (score >= i) {
            stars.push(<FaStar key={i} style={{ color: "#facc15" }} />);
        } else if (i - 0.5 <= score) {
            stars.push(<FaStarHalf key={i} style={{ color: "#facc15" }} />);
        } else {
            stars.push(<CiStar key={i} style={{ color: "#facc15" }} />);
        }
    }

    return (
        <div className="card shadow-sm flex-fill" style={{ position: "relative" }}>
            <button
                onClick={func}
                className="btn btn-danger btn-sm"
                style={{ position: "absolute", top: "10px", right: "10px" }}
            >
                Eliminar
            </button>
            <div className="card-body d-flex flex-column">
                <p className="card-text flex-grow-1 me-5">{comment.comment}</p>
                <div className="d-flex align-items-center justify-content-between mt-2">
                    <span>{stars}</span>
                    <span className={`meeting-status-badge ${comment.status === "y" ? "open" : "closed"}`}>
                        {comment.status === "y" ? "Aprobado" : "Pendiente"}
                    </span>
                </div>
            </div>
        </div>
    );
}