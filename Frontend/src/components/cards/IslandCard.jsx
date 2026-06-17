import { useNavigate } from "react-router-dom";

import "./IslandCard.css"

export default function IslandCard({ island }) {
    const navigate = useNavigate();

    return (
        <div className="col-12 col-sm-6 col-md-4 col-lg-4 mb-4">
            <div 
                className="card h-100 shadow-sm border-0 island-hover"
                style={{ cursor: "pointer" }}
                onClick={() => navigate(`/islas/${island.id}`)}
            >
                <img
                    src={island.image || `/images/${island.name.toLowerCase()}.jpg`}
                    className="card-img-top"
                    alt={island.name}
                    style={{ height: "200px", objectFit: "cover" }}
                />

                <div className="card-body text-center">
                    <h5 className="card-title fw-bold">{island.name}</h5>
                </div>
            </div>
        </div>
    );
}
