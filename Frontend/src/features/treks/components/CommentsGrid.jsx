import { useEffect, useState } from "react";
import { getCommentsByTrek } from "../treksApi";
import { useParams } from "react-router-dom";
import Spinner from "../../../components/spinner/Spinner";
import CommentCard from "../../../components/cards/commentCard";

export default function CommentsGrid() {
    const { trekId } = useParams();
    const [comments, setComments] = useState([]);
    const token = localStorage.getItem("authToken");
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        const fetchComments = async () => {
            try {
                setLoading(true);
                const data = await getCommentsByTrek(trekId, token);
                setComments(data);
            } catch (error) {
                console.error("Error loading Comments", error);
            } finally {
                setLoading(false);
            }
        };

        fetchComments();
    }, [trekId, token]);

    if (loading) return <Spinner />;

    return (
        <section className="container my-4">

            {comments.length === 0 && <p className="text-center">No hay Comments disponibles.</p>}

            <div className="row justify-content-center g-3">
                {comments.map(comment => (
                    <div key={comment.id} className="col-12 col-sm-6 col-md-4 d-flex">
                        <CommentCard comment={comment} />
                    </div>
                ))}
            </div>
        </section>
    );
}
