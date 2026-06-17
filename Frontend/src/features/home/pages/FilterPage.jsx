/* import HeroSection from "../components/HeroSection";*/
import IslandsGrid from "../components/IslandsGrid";
import AllTreks from "../components/AllTreks";

export default function HomePage() {
  return (
    <main className="bg-green-50 min-h-screen">
      <section className="container py-1 mt-5">
        <h2 className="text-center mb-5">Islas</h2>
        <IslandsGrid />
      </section>

      <section className="py-5">
        <div className="container">
          <h2 className="text-center mb-5">Treks</h2>
          <AllTreks />
        </div>
      </section>

    </main>
  );
}
