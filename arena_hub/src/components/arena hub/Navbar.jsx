import { useState } from "react";
import { Link, useNavigate } from "@tanstack/react-router";
import { ChevronDown, LayoutDashboard, ListChecks, LogOut, Menu, Plus, X } from "lucide-react";
import NotificationBell from "@/components/arenahub/NotificationBell";
import { useSession } from "@/lib/session";
import { cn } from "@/lib/utils";

const NAV = [
  { label: "Turnamen", to: "/home", hash: "turnamen" },
  { label: "Daftar Turnamen", to: "/daftar-turnamen" },
  { label: "Tentang", to: "/tentang" },
  { label: "Paket Penyelenggara", to: "/paket-penyelenggara" },
];

function initials(name) {
  if (!name) return "AH";
  return name
    .split(" ")
    .slice(0, 2)
    .map((part) => part[0])
    .join("")
    .toUpperCase();
}

function Logo() {
  return (
    <Link to="/home" className="group flex items-center gap-2.5">
      <span className="grid h-9 w-9 place-items-center rounded-[11px] bg-arena-ink transition-transform duration-300 group-hover:-rotate-6">
        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
          <path d="M2 15.5 9 2.5l7 13" stroke="#F7F3EE" strokeWidth="1.8" strokeLinecap="round" />
          <path d="M6 12h6" stroke="#C4453C" strokeWidth="1.8" strokeLinecap="round" />
        </svg>
      </span>
      <span className="font-heading text-[17px] font-semibold tracking-[-0.03em]">
        arena<span className="text-arena-terra">hub</span>
      </span>
    </Link>
  );
}

export default function Navbar() {
  const { session, signOut, isDemo } = useSession();
  const navigate = useNavigate();
  const [mobileOpen, setMobileOpen] = useState(false);
  const [profileOpen, setProfileOpen] = useState(false);

  const dashboardPath =
    session?.role === "admin"
      ? "/admin/dashboard"
      : session?.role === "peserta"
        ? "/peserta/dashboard"
        : "/organizer/dashboard";

  const handleSignOut = async () => {
    await signOut();
    setProfileOpen(false);
    setMobileOpen(false);
    navigate({ to: "/home" });
  };

  return (
    <header className="sticky top-0 z-50 border-b border-arena-line/80 bg-arena-cream/85 backdrop-blur-xl">
      <div className="mx-auto flex h-16 max-w-6xl items-center justify-between gap-6 px-5 md:px-8">
        <div className="flex items-center gap-8">
          <Logo />
          <nav className="hidden items-center gap-7 md:flex">
            {NAV.map((item) => (
              <Link
                key={item.label}
                to={item.to}
                hash={item.hash}
                className="text-[13.5px] text-arena-ink/70 transition-colors hover:text-arena-ink"
                activeProps={{ className: "text-arena-ink font-medium" }}
              >
                {item.label}
              </Link>
            ))}
          </nav>
        </div>

        <div className="flex items-center gap-1.5">
          <NotificationBell />

          {session ? (
            <div className="relative">
              <button
                type="button"
                onClick={() => setProfileOpen((v) => !v)}
                className="flex items-center gap-2 rounded-lg border border-transparent py-1 pl-1 pr-2 transition-colors hover:border-arena-line hover:bg-white"
              >
                <span className="grid h-8 w-8 place-items-center rounded-lg bg-arena-ink font-mono text-[11px] font-medium text-arena-cream">
                  {initials(session.name)}
                </span>
                <span className="hidden text-left sm:block">
                  <span className="block text-[12.5px] font-medium leading-tight">
                    {session.name}
                  </span>
                  <span className="block text-[10.5px] leading-tight text-arena-mute">
                    {session.label}
                  </span>
                </span>
                <ChevronDown className="h-3.5 w-3.5 text-arena-mute" />
              </button>

              {profileOpen && (
                <>
                  <div className="fixed inset-0 z-10" onClick={() => setProfileOpen(false)} />
                  <div className="absolute right-0 z-20 mt-2 w-60 overflow-hidden rounded-xl border border-arena-line bg-white shadow-[0_24px_60px_-30px_rgba(44,38,34,0.5)]">
                    <div className="border-b border-arena-line px-4 py-3">
                      <p className="text-[13px] font-medium">{session.name}</p>
                      <p className="text-[11px] text-arena-mute">{session.email}</p>
                      {isDemo && (
                        <p className="mt-1.5 inline-flex rounded-full bg-arena-amber/10 px-2 py-0.5 font-mono text-[9px] uppercase tracking-[0.14em] text-[#8A6614]">
                          Mode demo
                        </p>
                      )}
                    </div>
                    <Link
                      to={dashboardPath}
                      onClick={() => setProfileOpen(false)}
                      className="flex items-center gap-2.5 px-4 py-2.5 text-[13px] transition-colors hover:bg-arena-cream"
                    >
                      <LayoutDashboard className="h-4 w-4 text-arena-mute" />
                      Dashboard{" "}
                      {session.role === "admin"
                        ? "Admin"
                        : session.role === "peserta"
                          ? "Peserta"
                          : "Penyelenggara"}
                    </Link>
                    {session.role === "peserta" ? (
                      <Link
                        to="/daftar-turnamen"
                        onClick={() => setProfileOpen(false)}
                        className="flex items-center gap-2.5 px-4 py-2.5 text-[13px] transition-colors hover:bg-arena-cream"
                      >
                        <ListChecks className="h-4 w-4 text-arena-mute" />
                        Daftar Turnamen
                      </Link>
                    ) : (
                      <Link
                        to="/organizer/buat-turnamen"
                        onClick={() => setProfileOpen(false)}
                        className="flex items-center gap-2.5 px-4 py-2.5 text-[13px] transition-colors hover:bg-arena-cream"
                      >
                        <Plus className="h-4 w-4 text-arena-mute" />
                        Gelar Turnamen
                      </Link>
                    )}
                    <button
                      type="button"
                      onClick={handleSignOut}
                      className="flex w-full items-center gap-2.5 border-t border-arena-line px-4 py-2.5 text-left text-[13px] text-arena-terra transition-colors hover:bg-arena-terra/5"
                    >
                      <LogOut className="h-4 w-4" />
                      Keluar
                    </button>
                  </div>
                </>
              )}
            </div>
          ) : (
            <Link
              to="/login"
              className="ml-1 hidden rounded-lg bg-arena-ink px-4 py-2 text-[13px] font-medium text-arena-cream transition-colors hover:bg-arena-ink/90 sm:inline-flex"
            >
              Masuk
            </Link>
          )}

          <button
            type="button"
            onClick={() => setMobileOpen((v) => !v)}
            className="grid h-9 w-9 place-items-center rounded-lg text-arena-ink md:hidden"
            aria-label="Menu"
          >
            {mobileOpen ? <X className="h-5 w-5" /> : <Menu className="h-5 w-5" />}
          </button>
        </div>
      </div>

      <div
        className={cn(
          "overflow-hidden border-t border-arena-line bg-arena-cream md:hidden",
          mobileOpen ? "block" : "hidden",
        )}
      >
        <div className="space-y-1 px-5 py-4">
          {NAV.map((item) => (
            <Link
              key={item.label}
              to={item.to}
              hash={item.hash}
              onClick={() => setMobileOpen(false)}
              className="block rounded-lg px-3 py-2.5 text-sm text-arena-ink/80 hover:bg-white"
            >
              {item.label}
            </Link>
          ))}
          {!session ? (
            <Link
              to="/login"
              onClick={() => setMobileOpen(false)}
              className="mt-2 block rounded-lg bg-arena-ink px-3 py-2.5 text-center text-sm font-medium text-arena-cream"
            >
              Masuk
            </Link>
          ) : (
            <button
              type="button"
              onClick={handleSignOut}
              className="mt-2 flex w-full items-center gap-2 rounded-lg px-3 py-2.5 text-sm text-arena-terra hover:bg-white"
            >
              <LogOut className="h-4 w-4" /> Keluar
            </button>
          )}
        </div>
      </div>
    </header>
  );
}