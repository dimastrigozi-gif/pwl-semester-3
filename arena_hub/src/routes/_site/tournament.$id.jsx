import { useState } from "react";
import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowLeft, Loader2, MapPin, ShieldCheck, Trophy, Users } from "lucide-react";
import { toast } from "sonner";
import StatusBadge from "@/components/arenahub/StatusBadge";
import { Image } from "@/components/ui/image";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { getTournament, listParticipants, registerTeam, useAsync } from "@/lib/arena";
import { GAMES, PACKAGES, formatDate, rupiah } from "@/lib/format";

export const Route = createFileRoute("/_site/tournament/$id")({
  head: () => ({
    meta: [
      { title: "Detail Turnamen — ArenaHub" },
      { name: "description", content: "Detail turnamen, pool prize, dan pendaftaran tim." },
    ],
  }),
  component: TournamentDetailPage,
});

function TournamentDetailPage() {
  const { id } = Route.useParams();
  const { data, loading, reload } = useAsync(async () => {
    const tournament = await getTournament(id);
    if (!tournament) return null;
    const participants = await listParticipants(id);
    return { tournament, participants };
  }, [id]);

  const [team, setTeam] = useState({ team_name: "", captain_name: "", contact: "" });
  const [joinError, setJoinError] = useState("");
  const [joining, setJoining] = useState(false);

  if (loading) {
    return (
      <div className="grid min-h-[50vh] place-items-center">
        <Loader2 className="h-5 w-5 animate-spin text-arena-mute" />
      </div>
    );
  }

  if (!data?.tournament) {
    return (
      <div className="mx-auto max-w-lg px-5 py-20 text-center">
        <p className="eyebrow">404</p>
        <h1 className="mt-3 text-[1.7rem] font-semibold">Turnamen tidak ditemukan</h1>
        <Link
          to="/home"
          className="mt-5 inline-flex rounded-lg bg-arena-ink px-4 py-2.5 text-[12.5px] font-medium text-arena-cream"
        >
          Kembali ke beranda
        </Link>
      </div>
    );
  }

  const { tournament, participants } = data;
  const game = GAMES[tournament.game] || GAMES.ML;
  const pkg = PACKAGES[tournament.package] || PACKAGES.reguler;
  const filled = Number(tournament.participants_count || 0);
  const slots = Number(tournament.slots || 8);
  const full = filled >= slots;
  const open = tournament.status === "mencari_peserta" && !full;
  const prizeRows = [
    { label: "Juara 1", amount: tournament.prize_1 ?? Math.round(Number(tournament.pool_prize || 0) * 0.5) },
    { label: "Juara 2", amount: tournament.prize_2 ?? Math.round(Number(tournament.pool_prize || 0) * 0.3) },
    {
      label: "MVP",
      amount:
        tournament.prize_mvp ??
        Number(tournament.pool_prize || 0) -
          Math.round(Number(tournament.pool_prize || 0) * 0.5) -
          Math.round(Number(tournament.pool_prize || 0) * 0.3),
    },
  ];

  async function handleJoin(event) {
    event.preventDefault();
    if (!team.team_name.trim() || !team.captain_name.trim() || !team.contact.trim()) {
      setJoinError("Lengkapi nama tim, kapten, dan kontak.");
      return;
    }
    setJoinError("");
    setJoining(true);
    try {
      await registerTeam(tournament, team);
      toast.success("Tim terdaftar. Dana pendaftaran masuk escrow.");
      setTeam({ team_name: "", captain_name: "", contact: "" });
      reload();
    } catch {
      setJoinError("Gagal mendaftarkan tim. Coba lagi.");
    } finally {
      setJoining(false);
    }
  }

  return (
    <div className="mx-auto max-w-6xl px-5 py-8 md:px-8 md:py-12">
      <Link
        to="/home"
        hash="turnamen"
        className="inline-flex items-center gap-1.5 text-[12px] text-arena-mute transition-colors hover:text-arena-ink"
      >
        <ArrowLeft className="h-3.5 w-3.5" />
        Semua turnamen
      </Link>

      <div className="mt-6 grid gap-8 lg:grid-cols-[340px_1fr]">
        <div className="lg:sticky lg:top-24 lg:h-fit">
          <div className="overflow-hidden rounded-xl border border-arena-line bg-white">
            <div className="aspect-[3/4] w-full bg-arena-ink">
              {tournament.poster_url ? (
                <Image
                  src={tournament.poster_url}
                  alt={tournament.title}
                  className="h-full w-full object-cover"
                  fittingType="fill"
                />
              ) : (
                <div
                  className="grid h-full w-full place-items-center"
                  style={{ backgroundColor: game.accent + "1F" }}
                >
                  <span className="font-heading text-4xl font-semibold" style={{ color: game.accent }}>
                    {game.short}
                  </span>
                </div>
              )}
            </div>
            <div className="p-5">
              <p className="eyebrow">Pool prize</p>
              <p className="money mt-1.5 text-[1.6rem] font-medium">{rupiah(tournament.pool_prize)}</p>
              <div className="mt-3 flex items-center gap-2 rounded-lg bg-arena-sage/8 px-3 py-2">
                <ShieldCheck className="h-4 w-4 shrink-0 text-arena-sage" />
                <p className="text-[11px] leading-relaxed text-arena-ink/70">
                  Ditahan di escrow sampai juara ditetapkan.
                </p>
              </div>
            </div>
          </div>
        </div>

        <div>
          <div className="flex flex-wrap items-center gap-2">
            <span className="rounded-full bg-arena-sand px-2.5 py-1 font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-ink/60">
              Paket {pkg.label}
            </span>
            <StatusBadge status={tournament.status} />
          </div>

          <h1 className="mt-4 text-[2rem] font-semibold leading-tight tracking-[-0.035em] md:text-[2.5rem]">
            {tournament.title}
          </h1>
          <p className="mt-3 font-mono text-[11px] uppercase tracking-[0.12em] text-arena-mute">
            {game.name} · {tournament.mode} · {filled}/{slots} tim · oleh{" "}
            {tournament.organizer_name}
          </p>

          <div className="mt-6 grid gap-3 sm:grid-cols-2">
            <Info icon={Trophy} label="Biaya pendaftaran" value={`${rupiah(tournament.entry_fee)} / tim`} />
            <Info icon={MapPin} label="Tanggal mulai" value={formatDate(tournament.start_date)} />
            <Info icon={Users} label="Kuota tim" value={`${filled} dari ${slots} tim`} />
            <Info icon={ShieldCheck} label="Format" value="Sistem gugur · upper & lower" />
          </div>

          {tournament.description && (
            <div className="mt-7">
              <p className="eyebrow">Tentang turnamen</p>
              <p className="mt-2.5 text-[13.5px] leading-relaxed text-arena-ink/75">
                {tournament.description}
              </p>
            </div>
          )}

          <div className="mt-7 rounded-xl border border-arena-line bg-white p-5">
            <p className="eyebrow">Pembagian hadiah</p>
            <div className="mt-4 space-y-3">
              {prizeRows.map((prize) => {
                const pool = Number(tournament.pool_prize || 0);
                const share = pool > 0 ? Math.round((Number(prize.amount) / pool) * 100) : 0;
                return (
                  <div key={prize.label}>
                    <div className="flex items-baseline justify-between gap-4">
                      <span className="text-[12.5px] text-arena-ink/75">{prize.label}</span>
                      <span className="font-mono text-[10px] uppercase tracking-[0.12em] text-arena-mute">
                        {share}%
                      </span>
                    </div>
                    <div className="mt-1.5 flex items-center gap-3">
                      <div className="h-1.5 flex-1 overflow-hidden rounded-full bg-arena-sand">
                        <div
                          className="h-full rounded-full bg-arena-terra"
                          style={{ width: `${share}%` }}
                        />
                      </div>
                      <span className="money w-24 text-right text-[12px]">
                        {rupiah(prize.amount)}
                      </span>
                    </div>
                  </div>
                );
              })}
            </div>
          </div>

          {tournament.status === "berjalan" && (
            <div className="mt-5 rounded-xl border border-arena-terra/25 bg-arena-terra/5 p-5">
              <p className="eyebrow">Turnamen berjalan</p>
              <p className="mt-2 text-[13px] text-arena-ink/80">
                Room ID dan password dibagikan penyelenggara di halaman bracket.
              </p>
              <Link
                to="/organizer/bracket/$id"
                params={{ id: tournament.id }}
                className="mt-3 inline-flex rounded-lg bg-arena-ink px-4 py-2 text-[12px] font-medium text-arena-cream"
              >
                Buka Bracket
              </Link>
            </div>
          )}

          <div className="mt-7">
            <div className="flex items-end justify-between">
              <p className="eyebrow">Peserta terdaftar</p>
              <span className="font-mono text-[10px] uppercase tracking-[0.14em] text-arena-mute">
                {filled}/{slots}
              </span>
            </div>
            {participants.length === 0 ? (
              <p className="mt-3 rounded-xl border border-dashed border-arena-line p-5 text-[12.5px] text-arena-mute">
                Belum ada tim terdaftar. Jadilah yang pertama.
              </p>
            ) : (
              <div className="mt-3 grid gap-2 sm:grid-cols-2">
                {participants.map((participant) => (
                  <div
                    key={participant.id}
                    className="flex items-center gap-3 rounded-lg border border-arena-line bg-white px-3.5 py-2.5"
                  >
                    <span className="grid h-7 w-7 place-items-center rounded-md bg-arena-cream font-mono text-[10.5px] text-arena-mute">
                      {String(participant.seed || 0).padStart(2, "0")}
                    </span>
                    <div className="min-w-0">
                      <p className="truncate text-[12.5px] font-medium">{participant.team_name}</p>
                      <p className="truncate text-[10.5px] text-arena-mute">
                        Kapten {participant.captain_name || "—"}
                      </p>
                    </div>
                  </div>
                ))}
              </div>
            )}
          </div>

          <div className="mt-8 rounded-xl border border-arena-line bg-white p-6">
            {open ? (
              <form onSubmit={handleJoin}>
                <p className="text-[15px] font-medium">Daftarkan tim kamu</p>
                <p className="mt-1.5 text-[12.5px] leading-relaxed text-arena-mute">
                  Biaya {rupiah(tournament.entry_fee)} per tim masuk ke kantong escrow dan
                  dikembalikan 100% sebagai hadiah.
                </p>
                <div className="mt-4 grid gap-3 sm:grid-cols-2">
                  <div>
                    <Label htmlFor="team_name">Nama tim</Label>
                    <Input
                      id="team_name"
                      value={team.team_name}
                      onChange={(e) => setTeam({ ...team, team_name: e.target.value })}
                      placeholder="Contoh: Garuda Esport"
                      className="mt-1.5 h-10"
                    />
                  </div>
                  <div>
                    <Label htmlFor="captain">Nama kapten</Label>
                    <Input
                      id="captain"
                      value={team.captain_name}
                      onChange={(e) => setTeam({ ...team, captain_name: e.target.value })}
                      placeholder="Nama lengkap"
                      className="mt-1.5 h-10"
                    />
                  </div>
                  <div className="sm:col-span-2">
                    <Label htmlFor="contact">Kontak (WhatsApp / e-wallet)</Label>
                    <Input
                      id="contact"
                      value={team.contact}
                      onChange={(e) => setTeam({ ...team, contact: e.target.value })}
                      placeholder="08xx atau email"
                      className="mt-1.5 h-10"
                    />
                  </div>
                </div>
                {joinError && <p className="mt-2 text-[11.5px] text-arena-terra">{joinError}</p>}
                <button
                  type="submit"
                  disabled={joining}
                  className="mt-4 inline-flex items-center gap-2 rounded-lg bg-arena-terra px-5 py-2.5 text-[13px] font-medium text-white transition-colors hover:bg-[#AF3A32] disabled:opacity-60"
                >
                  {joining && <Loader2 className="h-4 w-4 animate-spin" />}
                  Daftar & Bayar ke Escrow
                </button>
              </form>
            ) : (
              <div>
                <p className="text-[14px] font-medium">
                  {full ? "Kuota peserta penuh" : "Pendaftaran belum dibuka"}
                </p>
                <p className="mt-1.5 text-[12.5px] leading-relaxed text-arena-mute">
                  {full
                    ? "Penyelenggara akan mengacak bracket dan memulai turnamen."
                    : "Turnamen ini masih menunggu verifikasi admin sebelum pendaftaran dibuka."}
                </p>
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}

function Info({ icon: Icon, label, value }) {
  return (
    <div className="rounded-xl border border-arena-line bg-white px-4 py-3.5">
      <div className="flex items-center gap-1.5 text-arena-mute">
        <Icon className="h-3.5 w-3.5" strokeWidth={1.8} />
        <span className="font-mono text-[9.5px] uppercase tracking-[0.14em]">{label}</span>
      </div>
      <p className="mt-1.5 text-[13px] font-medium">{value}</p>
    </div>
  );
}