import { useEffect, useState } from "react";
import { getCommentByMeeting, postComment, getPendingComments, deleteComment } from "../meetingsApi";
import { useParams } from "react-router-dom";
import Spinner from "../../../components/spinner/Spinner";
import CommentCard from "../../../components/cards/commentCard";
import MyCommentCard from "../../../components/cards/myCommentCard";

export default function CommentsGrid() {
    const [comments, setComments] = useState([]);
    const [pendingComments, setPendingComments] = useState([]);
    const [newComment, setNewComment] = useState("");
    const [loading, setLoading] = useState(false);
    const [posting, setPosting] = useState(false);
    const [score, setScore] = useState(3);
    const token = localStorage.getItem("authToken");
    const user = JSON.parse(localStorage.getItem("authUser"));
    const { meetingId } = useParams();

    useEffect(() => {
        const fetchComments = async () => {
            try {
                setLoading(true);
                const data = await getCommentByMeeting(meetingId, user.id, token);
                const data2 = await getPendingComments(meetingId, user.id, token);
                setComments(data);
                setPendingComments(data2);
            } catch (error) {
                console.error("Error loading Comments", error);
            } finally {
                setLoading(false);
            }
        };
        fetchComments();
    }, [meetingId, token]);

    const handlePostComment = async () => {
        if (!newComment.trim()) return;
        try {
            setPosting(true);
            const user = JSON.parse(localStorage.getItem("authUser"));
            await postComment(meetingId, user.id, newComment, score, token);
            setNewComment("");
            setScore(3);
            window.location.reload();
        } catch (error) {
            console.error(error);
        } finally {
            setPosting(false);
        }
    };

    const handleDelete = async (commentId) => {
        try {
            await deleteComment(commentId, token);
            window.location.reload();
        } catch (error) {
            console.error(error);
            alert("Error al eliminar comentario ❌");
        }
    };

    if (loading) return <Spinner />;

    return (
        <section>
            {user?.role_id === 3 && (
                <div className="comment-form">
                    <textarea
                        className="form-control mb-3"
                        placeholder="Escribe tu comentario..."
                        value={newComment}
                        onChange={(e) => setNewComment(e.target.value)}
                        rows={3}
                    />
                    <div className="d-flex align-items-center gap-3">
                        <div className="d-flex align-items-center gap-2">
                            <label className="form-label mb-0">Puntuación:</label>
                            <select
                                className="form-select w-auto"
                                value={score}
                                onChange={(e) => setScore(Number(e.target.value))}
                            >
                                {[1, 2, 3, 4, 5].map((s) => (
                                    <option key={s} value={s}>{s} ⭐</option>
                                ))}
                            </select>
                        </div>
                        <button
                            className="btn btn-primary"
                            onClick={handlePostComment}
                            disabled={posting}
                        >
                            {posting ? "Publicando..." : "Publicar comentario"}
                        </button>
                    </div>
                </div>
            )}

            {comments.length > 0 && (
                <div className="mt-4">
                    <p className="section-sublabel">Comentarios aprobados</p>
                    <div className="row g-3">
                        {comments.map(comment => (
                            <div key={comment.id} className="col-12 col-sm-6 col-md-4 d-flex">
                                {comment.user_id === user.id ? (
                                    <MyCommentCard comment={comment} func={() => handleDelete(comment.id)} />
                                ) : (
                                    <CommentCard comment={comment} />
                                )}
                            </div>
                        ))}
                    </div>
                </div>
            )}

            {/* Comentarios pendientes */}
            {pendingComments.length > 0 && (
                <div className="mt-4">
                    <p className="section-sublabel pending">Pendientes de aprobación</p>
                    <div className="row g-3">
                        {pendingComments.map(comment => (
                            <div key={comment.id} className="col-12 col-sm-6 col-md-4 d-flex">
                                <MyCommentCard comment={comment} func={() => handleDelete(comment.id)} />
                            </div>
                        ))}
                    </div>
                </div>
            )}

            {comments.length === 0 && pendingComments.length === 0 && (
                <p className="text-center mt-4" style={{ color: "var(--text-muted)" }}>
                    Sé el primero en comentar esta excursión.
                </p>
            )}
        </section>
    );
}
