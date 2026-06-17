import { Outlet } from "react-router-dom";
import Footer from "./Footer";
import Navbar from "./Navbar";

export default function Layout() {
  return (
    <>
      <div className="d-flex flex-column min-vh-100">
        <Navbar />
          <main className="flex-fill">
            <Outlet />
          </main>
        <Footer />
      </div>
    </>
  );
}
