import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";
import { getTreksByRating } from "../../treks/treksApi";
import Spinner from "../../../components/spinner/Spinner";
import { FaStar } from "react-icons/fa6";
import { FaStarHalf } from "react-icons/fa";
import { CiStar } from "react-icons/ci";
import Carousel from "react-bootstrap/Carousel";

export default function FeaturedTreks() {
    const [treks, setTreks] = useState([]);
    const navigate = useNavigate();
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        setLoading(true);
        const token = localStorage.getItem("authToken");
        const fetchTreks = async () => {
            try {
                const res = await getTreksByRating(token);
                setTreks(res.slice(0, 5));
            } catch (error) {
                console.error("Error loading Treks", error);
            } finally {
                setLoading(false);
            }
        };
        fetchTreks();
    }, []);

    if (loading) return <Spinner />;
    

    return (
        <Carousel>
            {treks.map((trek) => {
                const media = trek.countScore > 0 ? trek.totalScore / trek.countScore : 0;
                const stars = [];
                const imagePath = `/images/treks/${trek.regNumber}.jpg`;
                for (let i = 1; i <= 5; i++) {
                    if (media >= i) stars.push(<FaStar key={i} style={{ color: "#facc15" }} />);
                    else if (i - 0.5 <= media) stars.push(<FaStarHalf key={i} style={{ color: "#facc15" }} />);
                    else stars.push(<CiStar key={i} style={{ color: "#facc15" }} />);
                }

                return (
                    <Carousel.Item key={trek.id}>
                    <div
                        onClick={() => navigate(`/treks/${trek.id}`)}
                        style={{ height: "400px", cursor: "pointer", position: "relative", overflow: "hidden", backgroundColor: "#d1d5db" }}
                    >
                        <img
                            src={`/images/treks/${trek.regNumber}.jpg`}
                            alt={trek.name}
                            onError={(e) => { e.target.style.display = "none"; }}
                            style={{ width: "100%", height: "100%", objectFit: "cover", display: "block" }}
                        />

                        {/* Overlay */}
                        <div style={{
                            position: "absolute", inset: 0,
                            background: "linear-gradient(to top, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.1) 60%)"
                        }} />

                        {/* Texto */}
                        <div style={{
                            position: "absolute", bottom: "2rem", left: 0, right: 0,
                            textAlign: "center", color: "white"
                        }}>
                            <h3 style={{ 
                                fontFamily: "var(--font-display)", 
                                fontSize: "1.8rem",
                                fontWeight: 900,
                                marginBottom: "0.25rem",
                                color: "white"
                            }}>
                                {trek.name}
                            </h3>
                            <p style={{ 
                                marginBottom: "0.4rem", 
                                opacity: 0.9,
                                fontSize: "0.95rem",
                                color: "white"
                            }}>
                                {trek.municipality?.name}
                            </p>
                        </div>
                    </div>
                </Carousel.Item>
                );
            })}
        </Carousel>
    );
}