import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowUpRight, Loader2, Plus, Shuffle } from "lucide-react";
import StatusBadge from "@/components/arenahub/StatusBadge";
import DashboardNav from "@/components/arenahub/DashboardNav";
import { listTournaments, useAsync } from "@/lib/arena";
import { useSession } from "@/lib/session";
import { GAMES, PACKAGES, commissionOf, formatDate, rupiah } from "@/lib/format";

export const Route = createFileRoute("/_site/organizer/dashboard")({
  head: () => ({
    meta: [
      { title: "Dashboard Penyelenggara — ArenaHub" },
      { name: "description", content: "Kelola turnamen, pantau kuota, dan acak bracket." },
    ],
  }),
  component: OrganizerDashboard,
});

function OrganizerDashboard() {
  const { session, isReady, signInDemo } = useSession();
  const { data, loading, reload } = useAsync(
    () => (session ? listTournaments({ organizer_id: session.id }) : Promise.resolve([])),
    [session?.id],
  );

  if (!isReady) {
    return (
      <div className="grid min-h-[50vh] place-items-center">
        <Loader2 className="h-5 w-5 animate-spin text-arena-mute" />
      </div>
    );
  }

  if (!session) {
    return (
      <div className="mx-auto max-w-lg px-5 py-20 text-center">
        <p className="eyebrow">Dashboard</p>
        <h1 className="mt-3 text-[1.8rem] font-semibold tracking-[-0.03em]">
          Masuk sebagai penyelenggara
        </h1>
        <p className="mt-3 text-[13.5px] leading-relaxed text-arena-mute">
          Dashboard ini menampilkan turnamen yang kamu gelar beserta status pembayarannya.
        </p>
        <div className="mt-7 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
          <button
            type="button"
            onClick={() => signInDemo("organizer")}
            className="rounded-lg bg-arena-terra px-5 py-3 text-[13.5px] font-medium text-white transition-colors hover:bg-[#AF3A32]"
          >
            Masuk sebagai Nadia (demo)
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
  const totalPrize = tournaments.reduce((sum, t) => sum + Number(t.pool_prize || 0), 0);
  const escrow = tournaments
    .filter((t) => t.status !== "selesai")
    .reduce((sum, t) => sum + Number(t.pool_prize || 0), 0);
  const teams = tournaments.reduce((sum, t) => sum + Number(t.participants_count || 0), 0);
  const finished = tournaments.filter((t) => t.status === "selesai");
  const commissionTotal = finished.reduce((sum, t) => sum + commissionOf(t), 0);

  return (
    <div className="mx-auto max-w-6xl px-5 py-10 md:px-8 md:py-14">
      <div className="flex flex-wrap items-end justify-between gap-4">
        <div>
          <p className="eyebrow">Dashboard Penyelenggara</p>
          <h1 className="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.2rem]">
            Halo, {session.name.split(" ")[0]}
          </h1>
          <p className="mt-2 text-[13px] text-arena-mute">
            {tournaments.length} turnamen digelar · {teams} tim terdaftar
          </p>
        </div>
        <div className="flex gap-2">
          <button
            type="button"
            onClick={reload}
            className="rounded-lg border border-arena-line bg-white px-4 py-2.5 text-[12.5px] font-medium transition-colors hover:border-arena-ink/25"
          >
            Muat ulang
          </button>
          <Link
            to="/organizer/buat-turnamen"
            className="inline-flex items-center gap-2 rounded-lg bg-arena-terra px-4 py-2.5 text-[12.5px] font-medium text-white transition-colors hover:bg-[#AF3A32]"
          >
            <Plus className="h-4 w-4" />
            Buat Turnamen
          </Link>
        </div>
      </div>

      <div className="mt-8 grid gap-3.5 sm:grid-cols-3">
        <Metric label="Total pool prize" value={rupiah(totalPrize)} />
        <Metric label="Dana di escrow" value={rupiah(escrow)} accent />
        <Metric label="Tim terdaftar" value={`${teams} tim`} />
      </div>

      <div className="mt-6 rounded-xl border border-arena-line bg-white p-5">
        <div className="flex flex-wrap items-end justify-between gap-3">
          <div>
            <p className="eyebrow">Pendapatan komisi</p>
            <p className="mt-1.5 text-[12px] text-arena-mute">
              Komisi bersih dari turnamen yang sudah selesai.
            </p>
          </div>
          <p className="money text-[1.5rem] font-medium">{rupiah(commissionTotal)}</p>
        </div>
        {finished.length === 0 ? (
          <p className="mt-4 border-t border-arena-line pt-4 text-[12px] text-arena-mute">
            Belum ada turnamen selesai. Komisi dicairkan setelah juara 1 ditetapkan.
          </p>
        ) : (
          <div className="mt-4 divide-y divide-arena-line border-t border-arena-line">
            {finished.map((t) => (
              <div key={t.id} className="flex items-center justify-between gap-3 py-2.5">
                <span className="truncate text-[12.5px]">{t.title}</span>
                <span className="money shrink-0 text-[12.5px]">{rupiah(commissionOf(t))}</span>
              </div>
            ))}
          </div>
        )}
      </div>

      <div className="mt-6">
        <DashboardNav />
      </div>

      <div className="mt-8 space-y-3">
        {loading && (
          <div className="grid place-items-center rounded-xl border border-arena-line bg-white py-16">
            <Loader2 className="h-5 w-5 animate-spin text-arena-mute" />
          </div>
        )}

        {!loading && tournaments.length === 0 && (
          <div className="rounded-xl border border-dashed border-arena-line bg-white/60 p-10 text-center">
            <p className="text-[14px] font-medium">Belum ada turnamen yang dibuat</p>
            <p className="mx-auto mt-1.5 max-w-sm text-[12.5px] leading-relaxed text-arena-mute">
              Mulai dari paket reguler gratis biaya promosi, atau pilih Promosi agar turnamen
              tampil di spotlight.
            </p>
            <Link
              to="/organizer/buat-turnamen"
              className="mt-5 inline-flex items-center gap-2 rounded-lg bg-arena-ink px-4 py-2.5 text-[12.5px] font-medium text-arena-cream"
            >
              Buat Turnamen Baru
              <ArrowUpRight className="h-4 w-4" />
            </Link>
          </div>
        )}

        {tournaments.map((t) => {
          const game = GAMES[t.game] || GAMES.ML;
          const full = Number(t.participants_count || 0) >= Number(t.slots || 0);
          return (
            <div
              key={t.id}
              className="rounded-xl border border-arena-line bg-white p-5 transition-colors hover:border-arena-ink/15"
            >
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
                      {t.mode} · {t.participants_count || 0}/{t.slots} tim ·{" "}
                      {formatDate(t.start_date)} · {PACKAGES[t.package]?.label}
                    </p>
                  </div>
                </div>
                <div className="text-right">
                  <p className="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">
                    Pool prize
                  </p>
                  <p className="money text-[14px] font-medium">{rupiah(t.pool_prize)}</p>
                </div>
              </div>

              <div className="mt-4 flex flex-wrap items-center gap-2 border-t border-arena-line pt-4">
                {t.status === "menunggu_verifikasi" && (
                  <p className="mr-auto text-[12px] text-arena-mute">
                    Menunggu verifikasi admin. Turnamen tayang setelah pembayaran diverifikasi.
                  </p>
                )}
                {t.status === "mencari_peserta" && (
                  <p className="mr-auto text-[12px] text-arena-mute">
                    {full
                      ? "Kuota penuh. Bracket siap diacak."
                      : `Menunggu ${Number(t.slots) - Number(t.participants_count || 0)} tim lagi.`}
                  </p>
                )}
                {t.status === "berjalan" && (
                  <p className="mr-auto text-[12px] text-arena-mute">
                    Turnamen berjalan. Isi room ID untuk setiap match.
                  </p>
                )}
                {t.status === "selesai" && (
                  <p className="mr-auto text-[12px] text-arena-mute">
                    Turnamen selesai. Hadiah sudah dicairkan admin.
                  </p>
                )}

                {t.status !== "menunggu_verifikasi" && (
                  <Link
                    to="/organizer/bracket/$id"
                    params={{ id: t.id }}
                    className={
                      t.status === "mencari_peserta" && full
                        ? "inline-flex items-center gap-1.5 rounded-lg bg-arena-terra px-3.5 py-2 text-[12px] font-medium text-white transition-colors hover:bg-[#AF3A32]"
                        : "inline-flex items-center gap-1.5 rounded-lg border border-arena-line px-3.5 py-2 text-[12px] font-medium transition-colors hover:border-arena-ink/25"
                    }
                  >
                    {t.status === "mencari_peserta" && full ? (
                      <>
                        <Shuffle className="h-3.5 w-3.5" />
                        Acak Bracket &amp; Mulai Turnamen
                      </>
                    ) : (
                      "Buka Bracket"
                    )}
                  </Link>
                )}

                <Link
                  to="/tournament/$id"
                  params={{ id: t.id }}
                  className="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-[12px] font-medium text-arena-ink/70 transition-colors hover:bg-arena-cream hover:text-arena-ink"
                >
                  Lihat Detail
                  <ArrowUpRight className="h-3.5 w-3.5" />
                </Link>
              </div>
            </div>
          );
        })}
      </div>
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