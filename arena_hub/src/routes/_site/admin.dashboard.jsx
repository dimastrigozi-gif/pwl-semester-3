import { useState } from "react";
import { createFileRoute, Link } from "@tanstack/react-router";
import { CheckCircle2, Loader2 } from "lucide-react";
import { toast } from "sonner";
import StatusBadge from "@/components/arenahub/StatusBadge";
import DashboardNav from "@/components/arenahub/DashboardNav";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import { listTournaments, useAsync, verifyTournament } from "@/lib/arena";
import { useSession } from "@/lib/session";
import { GAMES, PACKAGES, STATUS, STATUS_ORDER, formatDate, rupiah } from "@/lib/format";

export const Route = createFileRoute("/_site/admin/dashboard")({
  head: () => ({
    meta: [
      { title: "Dashboard Admin — ArenaHub" },
      { name: "description", content: "Verifikasi turnamen dan pantau kantong escrow." },
    ],
  }),
  component: AdminDashboard,
});

function AdminDashboard() {
  const { session, isReady, signInDemo } = useSession();
  const { data, loading, reload } = useAsync(
    () => (session?.role === "admin" ? listTournaments({}) : Promise.resolve([])),
    [session?.id, session?.role],
  );
  const [filter, setFilter] = useState("semua");
  const [selected, setSelected] = useState(null);
  const [verifying, setVerifying] = useState(false);

  if (!isReady) {
    return (
      <div className="grid min-h-[50vh] place-items-center">
        <Loader2 className="h-5 w-5 animate-spin text-arena-mute" />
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
        <p className="mt-3 text-[13.5px] leading-relaxed text-arena-mute">
          Masuk sebagai Super Admin untuk memverifikasi pembayaran dan mengawasi kantong escrow.
        </p>
        <div className="mt-7 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
          <button
            type="button"
            onClick={() => signInDemo("admin")}
            className="rounded-lg bg-arena-ink px-5 py-3 text-[13.5px] font-medium text-arena-cream"
          >
            Masuk sebagai Super Admin (demo)
          </button>
          <Link
            to="/login"
            className="rounded-lg border border-arena-ink/15 bg-white px-5 py-3 text-[13.5px] font-medium transition-colors hover:border-arena-ink/30"
          >
            Masuk ke akun
          </Link>
        </div>
      </div>
    );
  }

  const tournaments = data || [];
  const pending = tournaments.filter((t) => t.status === "menunggu_verifikasi");
  const teams = tournaments.reduce((sum, t) => sum + Number(t.participants_count || 0), 0);
  const escrow = tournaments.reduce(
    (sum, t) => sum + Number(t.entry_fee || 0) * Number(t.slots || 0),
    0,
  );
  const filtered =
    filter === "semua" ? tournaments : tournaments.filter((t) => t.status === filter);

  async function confirmVerify() {
    if (!selected) return;
    setVerifying(true);
    try {
      await verifyTournament(selected);
      toast.success(`${selected.title} terbit dan sedang mencari peserta`);
      setSelected(null);
      reload();
    } catch {
      toast.error("Gagal memverifikasi turnamen");
    } finally {
      setVerifying(false);
    }
  }

  return (
    <div className="mx-auto max-w-6xl px-5 py-10 md:px-8 md:py-14">
      <div className="flex flex-wrap items-end justify-between gap-4">
        <div>
          <p className="eyebrow">Dashboard Admin</p>
          <h1 className="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.2rem]">
            Verifikasi & escrow
          </h1>
          <p className="mt-2 text-[13px] text-arena-mute">
            {pending.length} menunggu verifikasi · {tournaments.length} turnamen terdaftar
          </p>
        </div>
      </div>

      <div className="mt-8">
        <DashboardNav />
      </div>

      <div className="mt-6 grid gap-3.5 sm:grid-cols-3">
        <Metric label="Total turnamen dikelola" value={`${tournaments.length} turnamen`} />
        <Metric label="Total tim pendaftar" value={`${teams} tim`} />
        <Metric label="Total dana escrow disimpan" value={rupiah(escrow)} accent />
      </div>

      <div className="mt-8 flex flex-wrap gap-2">
        {[{ key: "semua", label: "Semua" }, ...STATUS_ORDER.map((key) => ({ key, label: STATUS[key].label }))].map(
          (item) => (
            <button
              key={item.key}
              type="button"
              onClick={() => setFilter(item.key)}
              className={
                filter === item.key
                  ? "rounded-full bg-arena-ink px-3.5 py-1.5 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-cream"
                  : "rounded-full border border-arena-line bg-white px-3.5 py-1.5 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-ink/60 transition-colors hover:border-arena-ink/25"
              }
            >
              {item.label}
            </button>
          ),
        )}
      </div>

      <div className="mt-5 space-y-3">
        {loading && (
          <div className="grid place-items-center rounded-xl border border-arena-line bg-white py-16">
            <Loader2 className="h-5 w-5 animate-spin text-arena-mute" />
          </div>
        )}

        {!loading && filtered.length === 0 && (
          <div className="rounded-xl border border-dashed border-arena-line bg-white/60 p-10 text-center text-[13px] text-arena-mute">
            Tidak ada turnamen pada filter ini.
          </div>
        )}

        {filtered.map((t) => {
          const game = GAMES[t.game] || GAMES.ML;
          return (
            <div key={t.id} className="rounded-xl border border-arena-line bg-white p-5">
              <div className="flex flex-wrap items-start justify-between gap-4">
                <div className="flex min-w-0 items-start gap-3.5">
                  <div
                    className="grid h-12 w-12 shrink-0 place-items-center rounded-lg font-mono text-[11px] font-semibold"
                    style={{ backgroundColor: game.accent + "14", color: game.accent }}
                  >
                    {game.short}
                  </div>
                  <div className="min-w-0">
                    <div className="flex flex-wrap items-center gap-2">
                      <h2 className="text-[14.5px] font-medium">{t.title}</h2>
                      <StatusBadge status={t.status} />
                    </div>
                    <p className="mt-1 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-mute">
                      {t.organizer_name} · {PACKAGES[t.package]?.label} · {t.mode} ·{" "}
                      {t.participants_count || 0}/{t.slots} tim · {formatDate(t.start_date)}
                    </p>
                  </div>
                </div>
                <div className="flex items-center gap-4">
                  <div className="text-right">
                    <p className="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">
                      Biaya platform
                    </p>
                    <p className="money text-[13px] font-medium">{rupiah(t.platform_fee)}</p>
                  </div>
                  {t.status === "menunggu_verifikasi" ? (
                    <button
                      type="button"
                      onClick={() => setSelected(t)}
                      className="inline-flex items-center gap-1.5 rounded-lg bg-arena-terra px-3.5 py-2 text-[12px] font-medium text-white transition-colors hover:bg-[#AF3A32]"
                    >
                      <CheckCircle2 className="h-3.5 w-3.5" />
                      Verifikasi & Terbitkan
                    </button>
                  ) : (
                    <Link
                      to="/tournament/$id"
                      params={{ id: t.id }}
                      className="inline-flex rounded-lg border border-arena-line px-3.5 py-2 text-[12px] font-medium transition-colors hover:border-arena-ink/25"
                    >
                      Lihat
                    </Link>
                  )}
                </div>
              </div>
            </div>
          );
        })}
      </div>

      <Dialog open={Boolean(selected)} onOpenChange={(open) => !open && setSelected(null)}>
        <DialogContent className="max-w-md">
          <DialogHeader>
            <DialogTitle>Verifikasi turnamen?</DialogTitle>
            <DialogDescription>
              {selected?.title} akan langsung tayang dengan status “Mencari Peserta”, dan biaya
              platform {rupiah(selected?.platform_fee)} tercatat lunas.
            </DialogDescription>
          </DialogHeader>
          <DialogFooter className="gap-2">
            <button
              type="button"
              onClick={() => setSelected(null)}
              className="rounded-lg border border-arena-line px-4 py-2.5 text-[12.5px] font-medium transition-colors hover:border-arena-ink/25"
            >
              Batal
            </button>
            <button
              type="button"
              onClick={confirmVerify}
              disabled={verifying}
              className="inline-flex items-center gap-1.5 rounded-lg bg-arena-terra px-4 py-2.5 text-[12.5px] font-medium text-white transition-colors hover:bg-[#AF3A32] disabled:opacity-60"
            >
              {verifying && <Loader2 className="h-3.5 w-3.5 animate-spin" />}
              Ya, Verifikasi
            </button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </div>
  );
}

function Metric({ label, value, accent }) {
  return (
    <div
      className={
        accent
          ? "rounded-xl border border-arena-sage/30 bg-arena-sage/8 p-5"
          : "rounded-xl border border-arena-line bg-white p-5"
      }
    >
      <p className="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">{label}</p>
      <p className="money mt-2 text-[1.35rem] font-medium">{value}</p>
    </div>
  );
}