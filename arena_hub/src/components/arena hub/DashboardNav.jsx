import { Link } from "@tanstack/react-router";
import { ListChecks, PlusCircle, Trophy, UserRound } from "lucide-react";

const MENU = [
  {
    label: "Dashboard Peserta",
    note: "Turnamen yang kamu ikuti",
    to: "/peserta/dashboard",
    icon: UserRound,
  },
  {
    label: "Dashboard Penyelenggara",
    note: "Kelola turnamen & bracket",
    to: "/organizer/dashboard",
    icon: Trophy,
  },
  {
    label: "Gelar Turnamen",
    note: "Buat turnamen baru",
    to: "/organizer/buat-turnamen",
    icon: PlusCircle,
  },
  {
    label: "Daftar Turnamen",
    note: "Cari turnamen terbuka",
    to: "/daftar-turnamen",
    icon: ListChecks,
  },
];

export default function DashboardNav() {
  return (
    <div className="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
      {MENU.map((item) => (
        <Link
          key={item.to}
          to={item.to}
          className="group flex items-center gap-3 rounded-xl border border-arena-line bg-white px-4 py-3.5 transition-colors hover:border-arena-ink/25"
        >
          <span className="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-arena-cream text-arena-ink/70 transition-colors group-hover:bg-arena-ink group-hover:text-arena-cream">
            <item.icon className="h-4 w-4" strokeWidth={1.8} />
          </span>
          <span className="min-w-0">
            <span className="block truncate text-[12.5px] font-medium">{item.label}</span>
            <span className="block truncate text-[10.5px] text-arena-mute">{item.note}</span>
          </span>
        </Link>
      ))}
    </div>
  );
}