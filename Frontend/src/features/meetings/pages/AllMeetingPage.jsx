import MeetingsGrid from '../components/MeetingsGrid'

export default function AllMeetingPage() {
    return (
        <>
            <section className="container py-1 mt-5">
                <h2 className="text-center mb-5">Reuniones disponibles</h2>
                <MeetingsGrid />
            </section>
        </>
    )
}