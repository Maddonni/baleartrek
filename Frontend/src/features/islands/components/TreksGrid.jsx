import { useEffect, useState } from "react";
import { getTreksByIsland } from "../islandsApi";
import { useParams } from "react-router-dom";
import Spinner from "../../../components/spinner/Spinner"
import TrekCard from "../../../components/cards/trekCard"


export default function TreksGrid() {
    const { islandId: islandId } = useParams();
    const [treks, setTreks] = useState([]);
    const token = localStorage.getItem("authToken");
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        setLoading(true);
        const fetchTreks = async () => {
            try {
                const data = await getTreksByIsland(islandId, token);
                console.log(data);
                setTreks(data);
            } catch (error) {
                console.error("Error loading treks for island", error);
            } finally {
                setLoading(false);
            }
        };
        if (islandId) fetchTreks();

    }, [islandId, token]);

    if (loading) return <Spinner />;

    return (
        <>
            <section className="container my-5">
                {treks.length === 0 ? (
                    <p className="text-center">No hay treks disponibles.</p>
                ) : (
                    <div className="row">
                    {treks.map((trek) => (
                        <TrekCard key={trek.id} trek={trek} />
                    ))}
                    </div>
                )}
            </section>
        </>
    )
}