import HeroSection from "../components/HeroSection";
import IslandsGrid from "../components/IslandsGrid";
import FeaturedTreks from "../components/FeaturedTreks";

export default function HomePage() {
  return (
    <main>
      <HeroSection />

      <section className="container py-5 mt-5">
        <h2 className="text-center ">Explora por zonas</h2>
        <IslandsGrid />
      </section>

      <section className="py-5">
        <div className="container">
          <h2 className="text-center mb-5">Excursiones destacadas</h2>
          <FeaturedTreks />
        </div>
      </section>
    </main>
  );
}