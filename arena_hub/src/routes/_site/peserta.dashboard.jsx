import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowUpRight, Loader2, Trophy, Wallet } from "lucide-react";
import { base44 } from "@/api/base44Client";
import StatusBadge from "@/components/arenahub/StatusBadge";
import { listTournaments, useAsync } from "@/lib/arena";
import { useSession } from "@/lib/session";
import { GAMES, formatDate, rupiah } from "@/lib/format";

export const Route = createFileRoute("/_site/peserta/dashboard")({
  head: () => ({
    meta: [
      { title: "Dashboard Peserta — ArenaHub" },
      {
        name: "description",
        content: "Turnamen yang kamu ikuti, status pembayaran, e-wallet, dan akses bracket.",
      },
    ],
  }),
  component: PesertaDashboard,
});

const TEAM_STATUS = {
  terdaftar: "Terdaftar",
  tereliminasi: "Tereliminasi",
  juara: "Juara",
};

function PesertaDashboard() {
  const { session, isReady, signInDemo } = useSession();
  const { data, loading } = useAsync(async () => {
    if (!session) return { entries: [] };
    const page = await base44.entities.Participant.filter(
      { owner_email: session.email },
      { sort: "-created_date", limit: 50 },
    );
    const participants = page.items ?? [];
    const tournaments = await listTournaments({}, 100);
    const byId = new Map(tournaments.map((t) => [t.id, t]));
    const entries = participants
      .map((participant) => ({ participant, tournament: byId.get(participant.tournament_id) }))
      .filter((entry) => entry.tournament);
    return { entries };
  }, [session?.email]);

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
        <p className="eyebrow">Dashboard Peserta</p>
        <h1 className="mt-3 text-[1.8rem] font-semibold tracking-[-0.03em]">
          Masuk untuk melihat turnamenmu
        </h1>
        <p className="mt-3 text-[13.5px] leading-relaxed text-arena-mute">
          Dashboard peserta menampilkan turnamen yang kamu ikuti, status pembayaran, dan akses
          bracket.
        </p>
        <div className="mt-7 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
          <button
            type="button"
            onClick={() => signInDemo("peserta")}
            className="rounded-lg bg-arena-terra px-5 py-3 text-[13.5px] font-medium text-white transition-colors hover:bg-[#AF3A32]"
          >
            Lanjut sebagai Bagas (demo)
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

  const entries = data?.entries || [];
  const joined = entries.length;
  const spent = entries.reduce(
    (sum, entry) => sum + Number(entry.tournament.entry_fee || 0),
    0,
  );
  const wallet = entries.find((entry) => entry.participant.contact)?.participant.contact || session.email;

  return (
    <div className="mx-auto max-w-6xl px-5 py-10 md:px-8 md:py-14">
      <div className="flex flex-wrap items-end justify-between gap-4">
        <div>
          <p className="eyebrow">Dashboard Peserta</p>
          <h1 className="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.2rem]">
            Halo, {session.name.split(" ")[0]}
          </h1>
          <p className="mt-2 text-[13px] text-arena-mute">
            {joined} turnamen diikuti · total biaya {rupiah(spent)}
          </p>
        </div>
        <Link
          to="/daftar-turnamen"
          className="inline-flex items-center gap-2 rounded-lg bg-arena-ink px-4 py-2.5 text-[12.5px] font-medium text-arena-cream transition-colors hover:bg-arena-ink/90"
        >
          <Trophy className="h-4 w-4" />
          Cari Turnamen
        </Link>
      </div>

      <div className="mt-8 grid gap-3.5 sm:grid-cols-3">
        <Metric label="Turnamen diikuti" value={`${joined} turnamen`} />
        <Metric label="Total biaya pendaftaran" value={rupiah(spent)} accent />
        <div className="rounded-xl border border-arena-line bg-white p-5">
          <div className="flex items-center gap-1.5 text-arena-mute">
            <Wallet className="h-3.5 w-3.5" strokeWidth={1.8} />
            <p className="font-mono text-[9.5px] uppercase tracking-[0.16em]">E-wallet terdaftar</p>
          </div>
          <p className="mt-2 truncate text-[13.5px] font-medium">{wallet}</p>
        </div>
      </div>

      <div className="mt-8 space-y-3">
        {loading && (
          <div className="grid place-items-center rounded-xl border border-arena-line bg-white py-16">
            <Loader2 className="h-5 w-5 animate-spin text-arena-mute" />
          </div>
        )}

        {!loading && entries.length === 0 && (
          <div className="rounded-xl border border-dashed border-arena-line bg-white/60 p-10 text-center">
            <p className="text-[14px] font-medium">Kamu belum mengikuti turnamen</p>
            <p className="mx-auto mt-1.5 max-w-sm text-[12.5px] leading-relaxed text-arena-mute">
              Pilih turnamen yang sedang mencari peserta, daftarkan tim, dan pantau bracket-nya di
              sini.
            </p>
            <Link
              to="/daftar-turnamen"
              className="mt-5 inline-flex items-center gap-2 rounded-lg bg-arena-ink px-4 py-2.5 text-[12.5px] font-medium text-arena-cream"
            >
              Daftar Turnamen
              <ArrowUpRight className="h-4 w-4" />
            </Link>
          </div>
        )}

        {entries.map(({ participant, tournament }) => {
          const game = GAMES[tournament.game] || GAMES.ML;
          const canSeeBracket = tournament.status === "berjalan" || tournament.status === "selesai";
          return (
            <div
              key={participant.id}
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
                      <h2 className="text-[14.5px] font-medium">{tournament.title}</h2>
                      <StatusBadge status={tournament.status} />
                    </div>
                    <p className="mt-1 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-mute">
                      Tim {participant.team_name} · {TEAM_STATUS[participant.status] || "Terdaftar"} ·{" "}
                      {formatDate(tournament.start_date)}
                    </p>
                  </div>
                </div>
                <div className="text-right">
                  <p className="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">
                    Biaya pendaftaran
                  </p>
                  <p className="money text-[14px] font-medium">{rupiah(tournament.entry_fee)}</p>
                </div>
              </div>

              <div className="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-arena-line pt-4">
                <p className="text-[12px] text-arena-mute">
                  Pembayaran{" "}
                  <span className="font-medium text-[#42664A]">Lunas · dana di escrow</span>
                </p>
                <p className="text-[12px] text-arena-mute">
                  E-wallet <span className="font-medium text-arena-ink">{participant.contact || wallet}</span>
                </p>
                <div className="ml-auto flex flex-wrap items-center gap-2">
                  {canSeeBracket && (
                    <Link
                      to="/organizer/bracket/$id"
                      params={{ id: tournament.id }}
                      className="inline-flex items-center gap-1.5 rounded-lg bg-arena-ink px-3.5 py-2 text-[12px] font-medium text-arena-cream transition-colors hover:bg-arena-ink/90"
                    >
                      Lihat Bracket
                    </Link>
                  )}
                  <Link
                    to="/tournament/$id"
                    params={{ id: tournament.id }}
                    className="inline-flex items-center gap-1.5 rounded-lg border border-arena-line px-3.5 py-2 text-[12px] font-medium transition-colors hover:border-arena-ink/25"
                  >
                    Detail Turnamen
                    <ArrowUpRight className="h-3.5 w-3.5" />
                  </Link>
                </div>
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