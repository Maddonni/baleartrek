import CommentsGrid from "../components/CommentsGrid"
import InterestingPlacesGrid from "../components/InterestingPlacesGrid"
import MeetingsGrid from "../components/MeetingsGrid"

export default function islandPage() {
    return (
        <>
            <main className="bg-green-50 min-h-screen">
                <section className="container py-1 mt-5">
                    <h2 className="text-center mb-5">Próximas reuniones</h2>
                    <MeetingsGrid />
                </section>
                <section className="container py-1 mt-5">
                    <h2 className="text-center mb-5">Sitios destacables</h2>
                    <InterestingPlacesGrid />
                </section>
                <section className="container py-1 mt-5">
                    <h2 className="text-center mb-5">Comentarios</h2>
                    <CommentsGrid />
                </section>
            </main>
        </>
    )
}