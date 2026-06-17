import { Routes, Route } from "react-router-dom";
import Layout from "../components/layout/Layout";
import ProtectedRoute from "../features/auth/ProtectedRoute";

import LoginPage from "../features/auth/pages/LoginPage";
import RegisterPage from "../features/auth/pages/RegisterPage";
import HomePage from "../features/home/pages/HomePage";
import FilterPage from "../features/home/pages/FilterPage";
import IslandPage from "../features/islands/pages/IslandPage";
import TrekPage from "../features/treks/pages/TrekPage";
import AllMeetingPage from "../features/meetings/pages/AllMeetingPage";
import MeetingPage from "../features/meetings/pages/MeetingPage";
import ProfilePage from "../features/users/pages/ProfilePage";
import ContactPage from "../components/layout/ContactPage";
import FAQPage from "../components/layout/FAQPage";

export default function AppRoutes() {
  return (
    <Routes>
      <Route element={<Layout />}>
        <Route path="/" element={<HomePage />} />
        <Route path="/contact" element={<ContactPage />} />
        <Route path="/faq" element={<FAQPage />} />

        {/* Cualquier usuario logueado */}
        <Route path="/filter"              element={<ProtectedRoute><FilterPage /></ProtectedRoute>} />
        <Route path="/islas/:islandId"     element={<ProtectedRoute><IslandPage /></ProtectedRoute>} />
        <Route path="/treks/:trekId"       element={<ProtectedRoute><TrekPage /></ProtectedRoute>} />
        <Route path="/meetings/:trekId"    element={<ProtectedRoute><AllMeetingPage /></ProtectedRoute>} />
        <Route path="/meeting/:meetingId"  element={<ProtectedRoute><MeetingPage /></ProtectedRoute>} />

        {/* Solo visitantes */}
        <Route path="/profile" element={<ProtectedRoute allowedRoles={[3]}><ProfilePage /></ProtectedRoute>} />

        {/* Solo guías (descomenta cuando tengas la página) */}
        {/* <Route path="/guia" element={<ProtectedRoute allowedRoles={[2]}><GuiaPage /></ProtectedRoute>} /> */}

        {/* Solo admin (descomenta cuando tengas la página) */}
        {/* <Route path="/admin" element={<ProtectedRoute allowedRoles={[1]}><AdminPage /></ProtectedRoute>} /> */}
      </Route>

      <Route path="/login"    element={<LoginPage />} />
      <Route path="/register" element={<RegisterPage />} />
      <Route path="*"         element={<div>404 - Página no encontrada</div>} />
    </Routes>
  );
}