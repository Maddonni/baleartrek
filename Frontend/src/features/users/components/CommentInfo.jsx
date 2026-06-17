import React from "react";
import { FaStar } from "react-icons/fa6";
import { FaStarHalf } from "react-icons/fa";
import { CiStar } from "react-icons/ci";

export default function CommentsInfo({ comments }) {
  if (!comments || comments.length === 0) {
    return (
      <div className="container mb-4">
        <div className="alert alert-secondary">No hay comentarios registrados.</div>
      </div>
    );
  }

  return (
    <div className="container mb-5">
      <div className="card shadow-sm">
        <div className="card-header bg-secondary text-white">
          <h5 className="mb-0">Comentarios</h5>
        </div>
        <div className="card-body">
          <ul className="list-group list-group-flush">
            {comments.map((comment) => {
              const score = comment.score ?? 0;
              const stars = [];
              for (let i = 1; i <= 5; i++) {
                if (score >= i) stars.push(<FaStar key={i} style={{ color: "#facc15" }} />);
                else if (i - 0.5 <= score) stars.push(<FaStarHalf key={i} style={{ color: "#facc15" }} />);
                else stars.push(<CiStar key={i} style={{ color: "#facc15" }} />);
              }

              return (
                <li key={comment.id} className="list-group-item">
                  <div className="d-flex justify-content-between align-items-start">
                    <div>
                      <p className="mb-1">{comment.comment}</p>
                    </div>
                    <span>{stars}</span>
                  </div>
                </li>
              );
            })}
          </ul>
        </div>
      </div>
    </div>
  );
}