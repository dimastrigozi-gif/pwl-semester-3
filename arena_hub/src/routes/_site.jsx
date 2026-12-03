import { createFileRoute, Outlet } from "@tanstack/react-router";
import Navbar from "@/components/arenahub/Navbar";
import Footer from "@/components/arenahub/Footer";

export const Route = createFileRoute("/_site")({
  component: SiteLayout,
});

function SiteLayout() {
  return (
    <div className="flex min-h-screen flex-col bg-arena-cream">
      <Navbar />
      <main className="flex-1">
        <Outlet />
      </main>
      <Footer />
    </div>
  );
}