import MeetingGrid from '../components/MeetingGrid'
import CommentsGrid from '../components/CommentsGrid'

export default function MeetingPage() {
    return (
        <>
            <main className="bg-green-50 min-h-screen">
                <section className="container py-1 mt-5">
                    <h2 className="text-center mb-5">Reunión</h2>
                    <MeetingGrid />
                </section>
                <section className="container py-1 mt-5 mb-5">
                    <h2 className="text-center mb-5">Comentarios</h2>
                    <CommentsGrid />
                </section>
            </main>
        </>
    )
}
