import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowRight, Clock, Loader2 } from "lucide-react";
import { getTournament, useAsync } from "@/lib/arena";
import { PACKAGES, formatDate, rupiah } from "@/lib/format";

export const Route = createFileRoute("/_site/organizer/status-pembayaran")({
  validateSearch: (search) => ({ id: search.id }),
  head: () => ({
    meta: [
      { title: "Status Pembayaran — ArenaHub" },
      { name: "description", content: "Pantau status verifikasi pembayaran turnamen kamu." },
    ],
  }),
  component: PaymentStatusPage,
});

function PaymentStatusPage() {
  const { id } = Route.useSearch();
  const { data: tournament, loading } = useAsync(() => (id ? getTournament(id) : null), [id]);

  if (loading) {
    return (
      <div className="grid min-h-[50vh] place-items-center">
        <Loader2 className="h-5 w-5 animate-spin text-arena-mute" />
      </div>
    );
  }

  return (
    <div className="mx-auto max-w-2xl px-5 py-14 md:px-8 md:py-20">
      <div className="rounded-xl border border-arena-line bg-white p-8 text-center md:p-10">
        <div className="mx-auto grid h-14 w-14 place-items-center rounded-full bg-arena-amber/12">
          <Clock className="h-6 w-6 text-arena-amber" strokeWidth={1.8} />
        </div>
        <h1 className="mt-5 text-[1.6rem] font-semibold tracking-[-0.03em]">
          Menunggu Verifikasi Admin
        </h1>
        <p className="mx-auto mt-3 max-w-md text-[13px] leading-relaxed text-arena-mute">
          Pembayaran biaya platform sudah kami terima. Admin akan memverifikasi dalam 1×24 jam,
          lalu turnamen otomatis tayang di halaman turnamen.
        </p>

        {tournament ? (
          <div className="mt-8 space-y-3 rounded-xl border border-arena-line bg-arena-cream/50 p-5 text-left">
            <Row label="Turnamen" value={tournament.title} />
            <Row label="Paket" value={PACKAGES[tournament.package]?.label || "Reguler"} />
            <Row label="Biaya platform" value={rupiah(tournament.platform_fee)} mono />
            <Row
              label="Metode"
              value={tournament.payment_method === "qris" ? "QRIS" : "Transfer Bank"}
            />
            <Row label="Mulai" value={formatDate(tournament.start_date)} />
            <Row
              label="Rekening komisi"
              value={`${tournament.payout_account_type} · ${tournament.payout_account_number}`}
            />
          </div>
        ) : (
          <p className="mt-8 rounded-xl border border-dashed border-arena-line p-5 text-[12.5px] text-arena-mute">
            Detail turnamen tidak ditemukan. Kamu tetap bisa kembali ke dashboard.
          </p>
        )}

        <div className="mt-8 flex flex-col justify-center gap-2.5 sm:flex-row">
          <Link
            to="/organizer/dashboard"
            className="inline-flex items-center justify-center gap-2 rounded-lg bg-arena-ink px-5 py-3 text-[13.5px] font-medium text-arena-cream transition-colors hover:bg-arena-ink/90"
          >
            Kembali ke Dashboard
            <ArrowRight className="h-4 w-4" />
          </Link>
          {tournament && (
            <Link
              to="/tournament/$id"
              params={{ id: tournament.id }}
              className="inline-flex items-center justify-center rounded-lg border border-arena-line px-5 py-3 text-[13.5px] font-medium transition-colors hover:border-arena-ink/25"
            >
              Lihat Halaman Turnamen
            </Link>
          )}
        </div>
      </div>
    </div>
  );
}

function Row({ label, value, mono }) {
  return (
    <div className="flex items-baseline justify-between gap-4">
      <span className="text-[12px] text-arena-mute">{label}</span>
      <span className={`text-right text-[12.5px] font-medium ${mono ? "money" : ""}`}>{value}</span>
    </div>
  );
}