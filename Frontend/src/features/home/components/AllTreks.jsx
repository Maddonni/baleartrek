import { useEffect, useState } from "react";
import { getTreksByRating } from "../../treks/treksApi";
import Spinner from "../../../components/spinner/Spinner";
import TrekCard from "../../../components/cards/trekCard";

const PER_PAGE = 8;

export default function AllTreks() {
    const [treks, setTreks] = useState([]);
    const [loading, setLoading] = useState(true);
    const [page, setPage] = useState(1);

    // Filtros
    const [search, setSearch] = useState("");
    const [filterIsland, setFilterIsland] = useState("");
    const [filterStatus, setFilterStatus] = useState("");
    const [sortBy, setSortBy] = useState("rating"); // rating | name | comments

    useEffect(() => {
        setLoading(true);
        const token = localStorage.getItem("authToken");
        getTreksByRating(token)
            .then(res => setTreks(res))
            .catch(console.error)
            .finally(() => setLoading(false));
    }, []);

    if (loading) return <Spinner />;

    // Islas únicas para el selector
    const islands = [...new Map(
        treks.map(t => [t.municipality?.island?.id, t.municipality?.island])
    ).values()].filter(Boolean);

    // Aplicar filtros
    let filtered = treks.filter(trek => {
        const matchSearch = trek.name.toLowerCase().includes(search.toLowerCase()) ||
            trek.municipality?.name.toLowerCase().includes(search.toLowerCase());
        const matchIsland = filterIsland === "" || trek.municipality?.island?.id === Number(filterIsland);
        const matchStatus = filterStatus === "" || trek.status === filterStatus;
        return matchSearch && matchIsland && matchStatus;
    });

    // Ordenar
    filtered = [...filtered].sort((a, b) => {
        if (sortBy === "rating") {
            const ratingA = a.countScore > 0 ? a.totalScore / a.countScore : 0;
            const ratingB = b.countScore > 0 ? b.totalScore / b.countScore : 0;
            return ratingB - ratingA;
        }
        if (sortBy === "name") return a.name.localeCompare(b.name);
        if (sortBy === "comments") return b.countScore - a.countScore;
        return 0;
    });

    // Paginación
    const totalPages = Math.ceil(filtered.length / PER_PAGE);
    const paginated = filtered.slice((page - 1) * PER_PAGE, page * PER_PAGE);

    const handleFilterChange = (setter) => (e) => {
        setter(e.target.value);
        setPage(1); // reset página al filtrar
    };

    return (
        <section className="container my-5">

            {/* Barra de filtros */}
            <div className="card shadow-sm p-3 mb-4">
                <div className="row g-2 align-items-end">
                    <div className="col-12 col-md-4">
                        <label className="form-label">Buscar</label>
                        <input
                            type="text"
                            className="form-control"
                            placeholder="Nombre o municipio..."
                            value={search}
                            onChange={handleFilterChange(setSearch)}
                        />
                    </div>
                    <div className="col-6 col-md-2">
                        <label className="form-label">Isla</label>
                        <select className="form-select" value={filterIsland} onChange={handleFilterChange(setFilterIsland)}>
                            <option value="">Todas</option>
                            {islands.map(island => (
                                <option key={island.id} value={island.id}>{island.name}</option>
                            ))}
                        </select>
                    </div>
                    <div className="col-6 col-md-2">
                        <label className="form-label">Disponibilidad</label>
                        <select className="form-select" value={filterStatus} onChange={handleFilterChange(setFilterStatus)}>
                            <option value="">Todas</option>
                            <option value="y">Disponible</option>
                            <option value="n">No disponible</option>
                        </select>
                    </div>
                    <div className="col-6 col-md-2">
                        <label className="form-label">Ordenar por</label>
                        <select className="form-select" value={sortBy} onChange={handleFilterChange(setSortBy)}>
                            <option value="rating">Mejor nota</option>
                            <option value="name">Nombre A-Z</option>
                            <option value="comments">Más comentarios</option>
                        </select>
                    </div>
                    <div className="col-6 col-md-2 d-flex align-items-end">
                        <button className="btn btn-outline-primary w-100" onClick={() => {
                            setSearch(""); setFilterIsland(""); setFilterStatus(""); setSortBy("rating"); setPage(1);
                        }}>
                            Limpiar
                        </button>
                    </div>
                </div>
                <small className="text-muted mt-2">{filtered.length} excursiones encontradas</small>
            </div>

            {/* Grid de treks */}
            {paginated.length === 0 ? (
                <p className="text-center">No hay treks que coincidan con los filtros.</p>
            ) : (
                <div className="row">
                    {paginated.map(trek => (
                        <TrekCard key={trek.id} trek={trek} />
                    ))}
                </div>
            )}

            {/* Paginación */}
            {totalPages > 1 && (
                <div className="d-flex justify-content-center align-items-center gap-2 mt-4">
                    <button
                        className="btn btn-outline-primary btn-sm"
                        onClick={() => setPage(p => p - 1)}
                        disabled={page === 1}
                    >
                        ← Anterior
                    </button>
                    {Array.from({ length: totalPages }, (_, i) => i + 1).map(p => (
                        <button
                            key={p}
                            className={`btn btn-sm ${p === page ? "btn-primary" : "btn-outline-primary"}`}
                            onClick={() => setPage(p)}
                        >
                            {p}
                        </button>
                    ))}
                    <button
                        className="btn btn-outline-primary btn-sm"
                        onClick={() => setPage(p => p + 1)}
                        disabled={page === totalPages}
                    >
                        Siguiente →
                    </button>
                </div>
            )}
        </section>
    );
}