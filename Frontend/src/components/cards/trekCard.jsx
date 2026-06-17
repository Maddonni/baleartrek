import { useNavigate } from "react-router-dom";
import { FaStar } from "react-icons/fa6";
import { FaStarHalf } from "react-icons/fa";
import { CiStar } from "react-icons/ci";
import { useState } from "react";

export default function TrekCard({ trek }) {
    const navigate = useNavigate();
    const [imageError, setImageError] = useState(false);

    // Calculamos la media de puntuación
    const media = trek.countScore > 0 ? trek.totalScore / trek.countScore : 0;

    let arrayStars = [];

    for (let i = 1; i <= 5; i++) {
        if (media >= i) {
            arrayStars.push(
                <FaStar key={i} style={{ color: "#facc15" }} />
            );
        } else if (i - 0.5 <= media) {
            arrayStars.push(
                <FaStarHalf key={i} style={{ color: "#facc15" }} />
            );
        } else {
            arrayStars.push(
                <CiStar key={i} style={{ color: "#facc15" }} />
            );
        }
    }
    const imagePath = `/images/treks/${trek.regNumber}.jpg`;

    return (
        <div
            className="col-12 col-sm-6 col-md-4 col-lg-3 mb-4"
            onClick={() => navigate(`/treks/${trek.id}`)}
            style={{ cursor: "pointer" }}
        >
            <div className="card h-100 shadow-sm border-0">

                {/* Imagen si existe, gris si no */}
                {!imageError && imagePath ? (
                    <img
                        src={imagePath}
                        alt={trek.name}
                        style={{
                            height: "150px",
                            objectFit: "cover",
                            width: "100%"
                        }}
                        onError={() => setImageError(true)}
                    />
                ) : (
                    <div
                        className="d-flex align-items-center justify-content-center"
                        style={{
                            height: "150px",
                            backgroundColor: "#d1d5db"
                        }}
                    >
                        <span style={{ color: "#374151", fontWeight: "bold" }}>
                            Sin imagen
                        </span>
                    </div>
                )}

                <div className="card-body text-center">
                    {/* Nombre debajo de la imagen */}
                    <h5 className="card-title mb-1">{trek.name}</h5>

                    <p className="mb-1">{trek.municipality?.name}</p>

                    <div>
                        <i>{arrayStars}</i>
                    </div>

                    <button className="btn btn-sm btn-outline-primary mt-2">
                        View
                    </button>
                </div>
            </div>
        </div>
    );
}