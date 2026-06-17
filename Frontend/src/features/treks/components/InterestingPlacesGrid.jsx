import { useEffect, useState } from "react";
import { getInterestingPlacesByTrek } from "../treksApi";
import { useParams } from "react-router-dom";
import Spinner from "../../../components/spinner/Spinner";
import InterestingPlaceCard from "../../../components/cards/interestingPlaceCard";

export default function InterestingPlacesGrid() {
    const { trekId } = useParams();
    const [interestingPlaces, setInterestingPlaces] = useState([]);
    const token = localStorage.getItem("authToken");
    const [loading, setLoading] = useState(false);

    useEffect(() => {
        const fetchInterestingPlaces = async () => {
            try {
                setLoading(true);
                const data = await getInterestingPlacesByTrek(trekId, token);
                setInterestingPlaces(data);
            } catch (error) {
                console.error("Error loading Interesting Places", error);
            } finally {
                setLoading(false);
            }
        };

        fetchInterestingPlaces();
    }, [trekId, token]);

    if (loading) return <Spinner />;

    return (
        <section className="d-flex flex-column align-items-center">

            {interestingPlaces.length === 0 && <p>No hay Interesting Places disponibles.</p>}

            <div className="d-flex flex-wrap justify-content-center gap-3">
                <div className="row g-3">
                    {interestingPlaces.map(place => (
                        <div key={place.id} className="col-12 col-sm-6">
                            <InterestingPlaceCard key={place.id} place={place} />
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
