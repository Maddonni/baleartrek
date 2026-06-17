import { useEffect, useState } from "react";
import { useNavigate } from "react-router-dom";
import { getIslands } from "../../islands/islandsApi";
import Spinner from "../../../components/spinner/Spinner"
import IslandCard from "../../../components/cards/IslandCard";


export default function IslandsGrid() {
    const [islands, setIslands] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        setLoading(true);
        const token = localStorage.getItem("authToken");
        const fetchIslands = async () => {
            try {
                const res = await getIslands(token);
                setIslands(res);
            } catch (error) {
                console.error("Error loading islands", error);
            } finally {
                setLoading(false);
            }
        };
        fetchIslands();
    }, []);

    if (loading) return <Spinner />;

    return (
        <section className="container py-5">
            <div className="justify-content-center row">
                {islands.map((island) => (
                    <IslandCard key={island.id} island={island} />
                ))}
            </div>
        </section>
    );
};