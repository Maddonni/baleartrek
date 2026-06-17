import { MapContainer, TileLayer, Marker, Popup } from "react-leaflet";
import "leaflet/dist/leaflet.css";

export default function InterestingPlaceCard({ place }) {
    const [lat, lng] = place.gps.split(",").map(Number);

    return (
        <div className="card shadow-sm" style={{ overflow: "hidden" }}>
            <MapContainer 
                center={[lat, lng]} 
                zoom={15} 
                style={{ height: "200px", width: "100%" }}
                scrollWheelZoom={false}
            >
                <TileLayer
                    attribution='© OpenStreetMap'
                    url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
                />
                <Marker position={[lat, lng]}>
                    <Popup>{place.name}</Popup>
                </Marker>
            </MapContainer>
            <div className="card-body">
                <h5 className="card-title">{place.name}</h5>
            </div>
        </div>
    );
}