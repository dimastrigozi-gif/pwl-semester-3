import { useState } from "react";
import { createFileRoute, Link } from "@tanstack/react-router";
import { Loader2 } from "lucide-react";
import { useSession } from "@/lib/session";
import { rupiah } from "@/lib/format";

export const Route = createFileRoute("/_site/admin/dashboard")({
  head: () => ({
    meta: [
      { title: "Dashboard Admin — ArenaHub" },
      { name: "description", content: "Verifikasi turnamen dan pantau kantong escrow." },
    ],
// Hapus turnamen tidak diinginkan dari array dummy
const cleanDummyTournaments = dummyTournaments.filter(
  (t) => !["prapatan fc cup valorant", "go home"].includes(t.title),
);
  }),
  component: AdminDashboard,
});

const TABS = [
  "SEMUA",
  "MENUNGGU VERIFIKASI",
  "MENCARI PESERTA",
  "BERJALAN",
  "DANA SIAP DICAIRKAN",
  "SELESAI",
];

const dummyTournaments = [
  {
    id: 1,
    title: "MLBB Legends Cup",
    organizer: "ArenaHub",
    package: "PREMIUM",
    slots: "15/16",
    poolPrize: "Rp 5.000.000",
    status: "BERJALAN",
    currentRound: "Round 2 (Semifinal)",
  },
  {
    id: 2,
    title: "TURNAMEN UKM RPB CUP",
    organizer: "UKM Poliwangi",
    package: "PROMOSI",
    slots: "15/16",
    poolPrize: "Rp 1.500.000",
    status: "MENCARI PESERTA",
  },
  {
    id: 3,
    title: "MLBB Legends Cup",
    organizer: "ArenaHub",
    package: "PREMIUM",
    slots: "6/8",
    poolPrize: "Rp 3.000.000",
    status: "MENCARI PESERTA",
  },
  {
    id: 4,
    title: "TURNAMEN MLBB POLIWANGI",
    organizer: "Hima TI",
    package: "PROMOSI",
    slots: "4/8",
    poolPrize: "Rp 1.100.000",
    status: "MENCARI PESERTA",
  },
  {
    id: 5,
    title: "Turnamen Reguler 16 Tim",
    organizer: "ArenaHub",
    package: "REGULER",
    slots: "16/16",
    poolPrize: "Rp 330.000",
    status: "SELESAI",
    currentRound: "Selesai",
  },
  {
    id: 6,
    title: "Turnamen Reguler 8 Tim",
    organizer: "ArenaHub",
    package: "REGULER",
    slots: "5/8",
    poolPrize: "Rp 250.000",
    status: "MENCARI PESERTA",
  },
];

function AdminDashboard() {
  const { session, isReady, signInDemo } = useSession();
  const [activeTab, setActiveTab] = useState("SEMUA");

  if (!isReady) {
    return (
      <div className="grid min-h-[50vh] place-items-center bg-[#F7F5F0]">
        <Loader2 className="h-5 w-5 animate-spin text-slate-500" />
      </div>
    );
  }

  if (session?.role !== "admin") {
    return (
      <div className="mx-auto max-w-lg px-5 py-20 text-center">
        <p className="eyebrow">Area admin</p>
        <h1 className="mt-3 text-[1.8rem] font-semibold tracking-[-0.03em]">
          Halaman ini hanya untuk admin
        </h1>
        <p className="mt-3 text-[13.5px] leading-relaxed text-slate-500">
          Masuk sebagai Super Admin untuk memverifikasi pembayaran dan mengawasi kantong escrow.
        </p>
        <div className="mt-7 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
          <button
            type="button"
            onClick={() => signInDemo("admin")}
            className="rounded-lg bg-slate-900 px-5 py-3 text-[13.5px] font-medium text-white"
          >
            Masuk sebagai Super Admin (demo)
          </button>
          <Link
            to="/login"
            className="rounded-lg border border-slate-200 bg-white px-5 py-3 text-[13.5px] font-medium transition-colors hover:border-slate-300"
          >
            Masuk ke akun
          </Link>
        </div>
      </div>
    );
  }

  const totalTournaments = dummyTournaments.length;
  const totalTeams = dummyTournaments.reduce(
    (sum, t) => sum + Number(t.slots.split("/")[0]),
    0,
  );
  const totalEscrow = dummyTournaments.reduce(
    (sum, t) => sum + Number(t.poolPrize.replace(/\D/g, "")),
    0,
  );
  const adminRevenue = 115000;
  const packageRevenue = 2550000;
  const pendingCount = dummyTournaments.filter(
    (t) => t.status === "MENUNGGU VERIFIKASI",
  ).length;

  const filteredTournaments =
    activeTab === "SEMUA"
      ? dummyTournaments
      : dummyTournaments.filter((t) => t.status === activeTab);

  return (
    <div className="min-h-screen bg-[#F7F5F0] py-10 md:py-14">
      <div className="mx-auto max-w-6xl px-5 md:px-8">
        <div className="flex flex-wrap items-center justify-between gap-4">
          <div>
            <p className="eyebrow">Dashboard Admin</p>
            <h1 className="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] text-slate-900 md:text-[2.2rem]">
              Verifikasi &amp; escrow
            </h1>
            <p className="mt-2 text-[13px] text-slate-500">
              {pendingCount} menunggu verifikasi · {totalTournaments} turnamen terdaftar
            </p>
          </div>
          <Link
            to="/admin/activities"
            className="bg-slate-900 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-800 transition-colors flex items-center gap-2"
          >
            Lihat Log Aktivitas
          </Link>
        </div>

        <div className="flex flex-col lg:flex-row gap-6 mt-8 w-full">
          <div className="w-full lg:w-1/3 flex flex-col gap-4">
            <div className="flex flex-col gap-4">
              <Metric label="Total Turnamen" value={`${totalTournaments}`} />
              <Metric label="Total Tim" value={`${totalTeams}`} />
              <Metric label="Total Escrow" value={rupiah(totalEscrow)} accent />
              <Metric label="Pendapatan Admin Peserta" value={rupiah(adminRevenue)} accent />
              <Metric label="Pendapatan Paket EO" value={rupiah(packageRevenue)} />
            </div>

            <div className="flex flex-col gap-2 w-full mt-4">
              {TABS.map((tab) => (
                <button
                  key={tab}
                  type="button"
                  onClick={() => setActiveTab(tab)}
                  className={
                    activeTab === tab
                      ? "w-full text-left px-4 py-3 rounded-xl bg-slate-900 text-white font-semibold text-sm shadow-md transition-all"
                      : "w-full text-left px-4 py-3 rounded-xl text-slate-600 font-medium text-sm hover:bg-slate-50 hover:text-slate-900 transition-all"
                  }
                >
                  {tab}
                </button>
              ))}
            </div>
          </div>

          <div className="w-full lg:w-2/3 flex flex-col gap-4">
            <div>
              {filteredTournaments.map((t) => {
                const [filled, total] = t.slots.split("/").map(Number);
                const progress = total > 0 ? (filled / total) * 100 : 0;
                const statusBorder =
                  t.status === "BERJALAN"
                    ? "border-l-[#cc3333]"
                    : t.status === "MENCARI PESERTA"
                      ? "border-l-amber-400"
                      : t.status === "SELESAI"
                        ? "border-l-slate-300"
                        : "border-l-slate-400";

                return (
                  <div
                    key={t.id}
                    className={`w-full bg-white rounded-2xl border border-slate-200 border-l-4 ${statusBorder} p-6 shadow-sm hover:shadow-md transition-shadow mb-4`}
                  >
                    <div className="flex flex-wrap items-start justify-between gap-3">
                      <div>
                        <h2 className="text-xl font-bold text-slate-900">{t.title}</h2>
                        <p className="mt-1 text-sm text-slate-500">{t.organizer}</p>
                      </div>
                      <span className="rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-semibold text-slate-600">
                        {t.package}
                      </span>
                    </div>

                    <div className="mt-4 flex flex-wrap gap-6">
                      <div>
                        <p className="text-xs font-bold uppercase tracking-widest text-slate-400">👥 Slot</p>
                        <p className="mt-1 font-semibold text-slate-900">{t.slots} tim</p>
                      </div>
                      <div>
                        <p className="text-xs font-bold uppercase tracking-widest text-slate-400">🏆 Pool prize</p>
                        <p className="mt-1 font-semibold text-slate-900">{t.poolPrize}</p>
                      </div>
                    </div>

                    {t.status === "BERJALAN" && (
                      <div className="mt-4 flex flex-wrap items-center gap-3 border-t border-slate-200 pt-4">
                        <span className="inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-red-100 px-3 py-1 text-xs font-bold text-red-700 animate-pulse">
                          <span className="h-1.5 w-1.5 rounded-full bg-red-700" />
                          LIVE NOW
                        </span>
                        <p className="bg-slate-100 text-slate-700 px-3 py-1.5 rounded-lg text-sm font-medium">
                          Sedang berjalan di: {t.currentRound}
                        </p>
                      </div>
                    )}

                    {t.status === "MENCARI PESERTA" && (
                      <div className="mt-4 border-t border-slate-200 pt-4">
                        <div className="flex items-center justify-between gap-3">
                          <span className="text-sm font-semibold text-slate-700">
                            Kuota peserta
                          </span>
                          <span className="font-mono text-sm font-bold text-slate-900">
                            {t.slots}
                          </span>
                        </div>
                        <div className="mt-2 h-2.5 w-full rounded-full bg-slate-200">
                          <div
                            className="h-2.5 rounded-full bg-[#cc3333] transition-all"
                            style={{ width: `${progress}%` }}
                          />
                        </div>
                      </div>
                    )}

                    {t.status === "SELESAI" && (
                      <div className="mt-4 flex flex-wrap items-center gap-3 border-t border-slate-200 pt-4">
                        <span className="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                          SELESAI
                        </span>
                        <p className="text-sm text-slate-500">Turnamen telah selesai.</p>
                      </div>
                    )}

                    <div className="mt-4 flex flex-wrap items-center gap-2 border-t border-slate-200 pt-4">
                      <Link
                        to="/tournament/$id"
                        params={{ id: t.id }}
                        className="bg-slate-900 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-800 hover:-translate-y-0.5 transition-all shadow-sm flex items-center gap-2 w-max"
                      >
                        {t.status === "MENCARI PESERTA"
                          ? "Lihat Detail"
                          : "Lihat Detail Turnamen"}
                        <span aria-hidden="true">→</span>
                      </Link>
                    </div>
                  </div>
                );
              })}
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}

function Metric({ label, value, accent }) {
  return (
    <div
      className={`bg-gradient-to-br from-white to-slate-50 border rounded-2xl p-5 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:-translate-y-1 transition-all duration-300 ${
        accent ? "border-[#cc3333]/30" : "border-slate-200/60"
      }`}
    >
      <p
        className={`text-xs font-bold uppercase tracking-widest ${
          accent ? "text-[#cc3333]" : "text-slate-400"
        }`}
      >
        {label}
      </p>
      <p className="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{value}</p>
    </div>
  );
}
