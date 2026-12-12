import { useState } from "react";
import { createFileRoute, Link } from "@tanstack/react-router";

export const Route = createFileRoute("/_site/admin/activities")({
  head: () => ({
    meta: [
      { title: "Log Aktivitas Sistem — ArenaHub" },
      {
        name: "description",
        content: "Pantau semua pergerakan pengguna dan transaksi platform.",
      },
    ],
  }),
  component: AdminActivityLog,
});

const dummyLogs = [
  {
    id: 1,
    waktu: "12 Des 2026, 08:00",
    aktor: "Budi Santoso",
    role: "PESERTA",
    aktivitas: "Registrasi Akun",
    detail: "Membuat akun baru dengan email budi@gmail.com.",
  },
  {
    id: 2,
    waktu: "12 Des 2026, 08:15",
    aktor: "Budi Santoso",
    role: "PESERTA",
    aktivitas: "Membuat Tim",
    detail: "Membuat tim 'EVOS Glory' untuk game Mobile Legends.",
  },
  {
    id: 3,
    waktu: "12 Des 2026, 10:00",
    aktor: "Budi Santoso",
    role: "PESERTA",
    aktivitas: "Pendaftaran Turnamen",
    detail: "Mendaftarkan tim 'EVOS Glory' ke MLBB Legends Cup.",
  },
  {
    id: 4,
    waktu: "12 Des 2026, 10:15",
    aktor: "Budi Santoso",
    role: "PESERTA",
    aktivitas: "Pembayaran Escrow",
    detail: "Mentransfer Rp 150.000 ke rekening Super Admin & mengunggah bukti.",
  },
  {
    id: 5,
    waktu: "12 Des 2026, 13:00",
    aktor: "Hima TI Poliwangi",
    role: "PENYELENGGARA",
    aktivitas: "Membuat Turnamen",
    detail: "Mengajukan turnamen 'TURNAMEN UKM RPB CUP' (Paket Promosi).",
  },
  {
    id: 6,
    waktu: "12 Des 2026, 13:10",
    aktor: "Hima TI Poliwangi",
    role: "PENYELENGGARA",
    aktivitas: "Pembayaran Paket",
    detail: "Membayar biaya layanan Promosi Rp 500.000 ke Super Admin.",
  },
  {
    id: 7,
    waktu: "12 Des 2026, 15:00",
    aktor: "Hima TI Poliwangi",
    role: "PENYELENGGARA",
    aktivitas: "Verifikasi Peserta",
    detail: "Menyetujui pendaftaran tim EVOS Glory di turnamennya.",
  },
  {
    id: 8,
    waktu: "12 Des 2026, 16:30",
    aktor: "Hima TI Poliwangi",
    role: "PENYELENGGARA",
    aktivitas: "Membuat Jadwal Match",
    detail: "Membuat jadwal babak penyisihan 16 besar.",
  },
  {
    id: 9,
    waktu: "12 Des 2026, 09:00",
    aktor: "Super Admin",
    role: "SUPER ADMIN",
    aktivitas: "Menambah Master Game",
    detail: "Menambahkan game baru 'Valorant' ke dalam sistem.",
  },
  {
    id: 10,
    waktu: "12 Des 2026, 11:00",
    aktor: "Super Admin",
    role: "SUPER ADMIN",
    aktivitas: "Verifikasi Pembayaran",
    detail: "Memvalidasi dana escrow Rp 150.000 dari tim EVOS Glory.",
  },
  {
    id: 11,
    waktu: "12 Des 2026, 14:00",
    aktor: "Super Admin",
    role: "SUPER ADMIN",
    aktivitas: "Verifikasi Turnamen",
    detail: "Menyetujui turnamen UKM RPB CUP milik Hima TI. Status: MENCARI PESERTA.",
  },
  {
    id: 12,
    waktu: "13 Des 2026, 09:00",
    aktor: "Super Admin",
    role: "SUPER ADMIN",
    aktivitas: "Pencairan Dana Escrow",
    detail: "Mencairkan hadiah Juara 1 (Rp 900.000) ke tim EVOS Glory.",
  },
  {
    id: 13,
    waktu: "13 Des 2026, 09:05",
    aktor: "Super Admin",
    role: "SUPER ADMIN",
    aktivitas: "Pencairan Komisi",
    detail: "Mencairkan komisi bersih Rp 400.000 ke Hima TI Poliwangi.",
  },
  {
    id: 14,
    waktu: "13 Des 2026, 11:00",
    aktor: "Super Admin",
    role: "SUPER ADMIN",
    aktivitas: "Nonaktifkan Pengguna",
    detail: "Menonaktifkan akun EO 'Nakal_Esport' karena melanggar aturan.",
  },
  {
    id: 15,
    waktu: "13 Des 2026, 10:00",
    aktor: "Sistem",
    role: "SYSTEM",
    aktivitas: "Turnamen Selesai",
    detail: "Turnamen UKM RPB CUP telah selesai dan dana telah didistribusikan.",
  },
];

const ROLE_STYLES = {
  PESERTA: "bg-blue-100 text-blue-700 px-2 py-0.5 rounded text-[10px] font-bold",
  PENYELENGGARA:
    "bg-purple-100 text-purple-700 px-2 py-0.5 rounded text-[10px] font-bold",
  "SUPER ADMIN":
    "bg-[#cc3333]/10 text-[#cc3333] px-2 py-0.5 rounded text-[10px] font-bold",
  SYSTEM: "bg-slate-100 text-slate-600 px-2 py-0.5 rounded text-[10px] font-bold",
};

const FILTERS = ["SEMUA", "PESERTA", "PENYELENGGARA", "SUPER ADMIN"];

function AdminActivityLog() {
  const [filterRole, setFilterRole] = useState("SEMUA");

  const filteredLogs =
    filterRole === "SEMUA"
      ? dummyLogs
      : dummyLogs.filter((log) => log.role === filterRole);

  return (
    <div className="min-h-screen bg-[#F7F5F0] py-10 md:py-14">
      <div className="mx-auto max-w-6xl px-5 md:px-8">
        <div className="flex flex-wrap items-start justify-between gap-4">
          <div>
            <h1 className="text-3xl font-extrabold text-slate-900 mb-2">
              Log Aktivitas Sistem
            </h1>
            <p className="text-slate-500 mb-8">
              Pantau semua pergerakan pengguna dan transaksi platform.
            </p>
          </div>
          <Link
            to="/admin/dashboard"
            className="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50"
          >
            Kembali ke Dashboard
          </Link>
        </div>

        <div className="flex flex-wrap gap-2 mb-6">
          {FILTERS.map((role) => (
            <button
              key={role}
              type="button"
              onClick={() => setFilterRole(role)}
              className={
                filterRole === role
                  ? "bg-slate-900 text-white rounded-full px-4 py-2 text-sm font-semibold"
                  : "bg-white text-slate-600 border border-slate-200 rounded-full px-4 py-2 text-sm font-medium hover:bg-slate-50"
              }
            >
              {role}
            </button>
          ))}
        </div>

        <div className="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 overflow-hidden">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                <th className="w-1/6 py-3 px-2">Waktu</th>
                <th className="w-2/6 py-3 px-2">Aktor</th>
                <th className="w-1/6 py-3 px-2">Aktivitas</th>
                <th className="w-2/6 py-3 px-2">Detail</th>
              </tr>
            </thead>
            <tbody>
              {filteredLogs.map((log) => (
                <tr
                  key={log.id}
                  className="border-b border-slate-100 hover:bg-slate-50 transition-colors"
                >
                  <td className="py-4 px-2 align-top">
                    <span className="text-sm text-slate-500 font-mono">{log.waktu}</span>
                  </td>
                  <td className="py-4 px-2 align-top">
                    <p className="text-sm font-semibold text-slate-800">{log.aktor}</p>
                    <span className={`inline-block mt-1 ${ROLE_STYLES[log.role] || ROLE_STYLES.SYSTEM}`}>
                      {log.role}
                    </span>
                  </td>
                  <td className="py-4 px-2 align-top">
                    <span className="text-sm font-semibold text-slate-800">{log.aktivitas}</span>
                  </td>
                  <td className="py-4 px-2 align-top">
                    <span className="text-sm text-slate-500 leading-relaxed">{log.detail}</span>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
