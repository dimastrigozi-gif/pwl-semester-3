import { useEffect, useRef, useState } from "react";
import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowLeft, Loader2, Play, Trophy } from "lucide-react";
import { toast } from "sonner";
import { base44 } from "@/api/base44Client";
import {
  getTournament,
  listParticipants,
  saveBracket,
  startTournament,
  useAsync,
} from "@/lib/arena";
import {
  countMatches,
  pickWinner,
  prepareBracket,
  setMatchField,
  setSeed,
} from "@/lib/bracket";
import { GAMES, commissionOf, rupiah } from "@/lib/format";
import { useSession } from "@/lib/session";
import StatusBadge from "@/components/arenahub/StatusBadge";
import BracketBoard from "@/components/arenahub/bracket/BracketBoard";
import MatchBox from "@/components/arenahub/bracket/MatchBox";

export const Route = createFileRoute("/_site/organizer/bracket/$id")({
  head: () => ({
    meta: [
      { title: "Bracket Turnamen — ArenaHub" },
      {
        name: "description",
        content: "Bagan upper, lower, dan grand final dengan pemilihan pemenang interaktif.",
      },
    ],
  }),
  component: BracketPage,
});

function BracketPage() {
  const { id } = Route.useParams();
  const { session } = useSession();
  const canEdit = Boolean(session) && (session.role === "organizer" || session.role === "admin");
  const { data, loading } = useAsync(async () => {
    const tournament = await getTournament(id);
    if (!tournament) return null;
    const participants = await listParticipants(id);
    return { tournament, participants };
  }, [id]);

  const [bracket, setBracket] = useState(null);
  const [status, setStatus] = useState("");
  const [saving, setSaving] = useState(false);
  const [busy, setBusy] = useState(false);
  const bracketRef = useRef(null);

  useEffect(() => {
    if (!data?.tournament) return;
    const next = prepareBracket(
      data.tournament.bracket,
      data.participants.map((participant) => participant.team_name),
      data.tournament.slots,
    );
    setBracket(next);
    bracketRef.current = next;
    setStatus(data.tournament.status);
  }, [data]);

  async function persist(next, extra = {}) {
    setSaving(true);
    try {
      await saveBracket(id, next, extra);
    } catch {
      toast.error("Gagal menyimpan bracket");
    } finally {
      setSaving(false);
    }
  }

  function apply(next, extra) {
    setBracket(next);
    bracketRef.current = next;
    persist(next, extra);
  }

  function ownerOf(teamName) {
    return data?.participants?.find((p) => p.team_name === teamName)?.owner_email || "";
  }

  function notify(payload) {
    base44.entities.Notification.create(payload).catch(() => {});
  }

  function handlePick(matchId, team) {
    if (!canEdit || !bracketRef.current) return;
    const previous = bracketRef.current;
    const next = pickWinner(previous, matchId, team);
    if (next === previous) return;

    const championDecided = next.champion && next.champion !== previous.champion;
    const championCleared = !next.champion && previous.champion;

    const previousMatch = [
      ...previous.upper.flat(),
      ...previous.lower.flat(),
      ...previous.grand,
    ].find((m) => m.id === matchId);
    const loser =
      previousMatch && team
        ? team === previousMatch.team1
          ? previousMatch.team2
          : previousMatch.team1
        : null;
    const allNext = [...next.upper.flat(), ...next.lower.flat(), ...next.grand];

    const nextMatch = allNext.find(
      (m) => m.id !== matchId && !m.winner && (m.team1 === team || m.team2 === team),
    );
    const winnerOwner = ownerOf(team);
    if (team && nextMatch && winnerOwner) {
      notify({
        title: "Tim lolos ronde berikutnya",
        message: `Tim Anda (${team}) LOLOS ke ronde selanjutnya! Room ID: ${
          nextMatch.room_id || "menyusul"
        } - Password: ${nextMatch.room_password || "menyusul"}`,
        audience: "peserta",
        recipient_email: winnerOwner,
        tournament_id: id,
      });
    }

    const loserOwner = ownerOf(loser);
    if (loser && loserOwner && !matchId.startsWith("GF")) {
      const alive = allNext.some((m) => m.team1 === loser || m.team2 === loser);
      if (!alive) {
        notify({
          title: "Tim gugur",
          message: `Tim Anda (${loser}) GUGUR dari turnamen ${data.tournament.title}.`,
          audience: "peserta",
          recipient_email: loserOwner,
          tournament_id: id,
        });
        base44.entities.Participant.updateMany(
          { tournament_id: id, team_name: loser },
          { $set: { status: "tereliminasi" } },
        ).catch(() => {});
      }
    }

    if (championDecided) {
      setStatus("selesai");
      apply(next, { status: "selesai" });
      base44.entities.Participant.updateMany(
        { tournament_id: id, team_name: next.champion },
        { $set: { status: "juara" } },
      ).catch(() => {});
      notify({
        title: "Dana komisi dicairkan",
        message: `Dana komisi dari turnamen ${
          data.tournament.title
        } sebesar ${rupiah(commissionOf(data.tournament))} telah dicairkan ke rekening Anda.`,
        audience: "penyelenggara",
        recipient_email: data.tournament.organizer_email || "",
        tournament_id: id,
      });
      toast.success(`${next.champion} juara 1`);
      return;
    }

    if (championCleared) {
      setStatus("berjalan");
      apply(next, { status: "berjalan" });
      return;
    }

    apply(next);
  }

  function handleRoom(matchId, field, value, commit) {
    if (!canEdit || !bracketRef.current) return;
    const next = setMatchField(bracketRef.current, matchId, field, value);
    setBracket(next);
    bracketRef.current = next;
    if (commit) persist(next);
  }

  function handleSeed(index, value) {
    if (!canEdit || !bracketRef.current) return;
    apply(setSeed(bracketRef.current, index, value));
  }

  async function handleStart() {
    setBusy(true);
    try {
      await startTournament(data.tournament, bracketRef.current);
      setStatus("berjalan");
      toast.success("Turnamen dimulai");
    } catch {
      toast.error("Gagal memulai turnamen");
    } finally {
      setBusy(false);
    }
  }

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
        <p className="text-[14px] font-medium">Turnamen tidak ditemukan.</p>
        <Link
          to="/organizer/dashboard"
          className="mt-4 inline-flex rounded-lg bg-arena-ink px-4 py-2.5 text-[12.5px] font-medium text-arena-cream"
        >
          Kembali ke Dashboard
        </Link>
      </div>
    );
  }

  const { tournament } = data;
  const game = GAMES[tournament.game] || GAMES.ML;
  const grand = bracket?.grand?.[0];

  return (
    <div className="mx-auto max-w-[1240px] px-5 py-10 md:px-8 md:py-12">
      <Link
        to="/organizer/dashboard"
        className="inline-flex items-center gap-1.5 text-[12px] text-arena-mute transition-colors hover:text-arena-ink"
      >
        <ArrowLeft className="h-3.5 w-3.5" />
        Dashboard Penyelenggara
      </Link>

      <div className="mt-5 flex flex-wrap items-start justify-between gap-4">
        <div>
          <div className="flex flex-wrap items-center gap-2">
            <h1 className="text-[1.8rem] font-semibold tracking-[-0.03em]">{tournament.title}</h1>
            <StatusBadge status={status || tournament.status} />
          </div>
          <p className="mt-2 font-mono text-[10.5px] uppercase tracking-[0.12em] text-arena-mute">
            {game.name} · {tournament.mode} · {tournament.participants_count}/{tournament.slots} tim
            · pool {rupiah(tournament.pool_prize)} · {countMatches(bracket)} match
          </p>
        </div>
        <div className="flex flex-wrap items-center gap-2">
          <span className="font-mono text-[10px] uppercase tracking-[0.14em] text-arena-mute">
            {saving ? "Menyimpan…" : "Tersimpan"}
          </span>
          {status === "mencari_peserta" && canEdit && (
            <button
              type="button"
              onClick={handleStart}
              disabled={busy}
              className="inline-flex items-center gap-1.5 rounded-lg bg-arena-terra px-4 py-2.5 text-[12.5px] font-medium text-white transition-colors hover:bg-[#AF3A32] disabled:opacity-60"
            >
              {busy ? <Loader2 className="h-3.5 w-3.5 animate-spin" /> : <Play className="h-3.5 w-3.5" />}
              Mulai Turnamen
            </button>
          )}
        </div>
      </div>

      <div className="mt-5 flex flex-wrap items-center gap-x-5 gap-y-1.5 rounded-lg border border-arena-line bg-white px-4 py-3 text-[11.5px] text-arena-mute">
        {canEdit ? (
          <>
            <span>
              Klik ikon <span className="text-arena-ink">centang</span> di samping nama tim untuk
              memilih pemenang.
            </span>
            <span>Pemenang otomatis maju ke ronde berikutnya.</span>
            <span>Yang kalah turun ke Lower Bracket.</span>
          </>
        ) : (
          <span>
            Tampilan peserta: bagan diperbarui penyelenggara. Room ID dan password dibagikan lewat
            notifikasi saat tim lolos.
          </span>
        )}
      </div>

      <section className="mt-9">
        <div className="flex items-end justify-between gap-4">
          <div>
            <p className="eyebrow">Upper Bracket</p>
            <p className="mt-1 text-[12px] text-arena-mute">
              Kalah di upper tidak langsung habis: turun ke lower.
            </p>
          </div>
          <span className="hidden font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute md:block">
            Geser →
          </span>
        </div>
        <div className="no-scrollbar mt-2 overflow-x-auto pb-3">
          <div className="min-w-max px-1 pt-1">
            <BracketBoard
              rounds={bracket?.upper}
              group="upper"
              size={bracket?.size}
              readOnly={!canEdit}
              onPick={handlePick}
              onRoom={handleRoom}
              onSeed={handleSeed}
            />
          </div>
        </div>
      </section>

      <section className="mt-6 border-t border-arena-line pt-8">
        <div className="flex items-end justify-between gap-4">
          <div>
            <p className="eyebrow">Lower Bracket</p>
            <p className="mt-1 text-[12px] text-arena-mute">
              Jalur kedua menuju grand final. Kalah di sini berarti tereliminasi.
            </p>
          </div>
        </div>
        <div className="no-scrollbar mt-2 overflow-x-auto pb-3">
          <div className="min-w-max px-1 pt-1">
            <BracketBoard
              rounds={bracket?.lower}
              group="lower"
              size={bracket?.size}
              readOnly={!canEdit}
              onPick={handlePick}
              onRoom={handleRoom}
              onSeed={handleSeed}
            />
          </div>
        </div>
      </section>

      <section className="mt-8 border-t border-arena-line pt-8">
        <p className="eyebrow">Grand Final</p>
        <div className="mt-4 grid gap-4 lg:grid-cols-[320px_1fr]">
          <div style={{ width: 320, height: 118 }}>
            {grand && (
              <MatchBox
                match={grand}
                readOnly={!canEdit}
                onPick={handlePick}
                onRoom={handleRoom}
                onSeed={handleSeed}
              />
            )}
          </div>

          {bracket?.champion ? (
            <div className="rounded-xl border border-arena-sage/40 bg-arena-sage/10 p-5">
              <div className="flex items-center gap-2 text-[#42664A]">
                <Trophy className="h-4 w-4" />
                <span className="font-mono text-[10px] uppercase tracking-[0.16em]">
                  Juara 1 · Turnamen selesai
                </span>
              </div>
              <p className="mt-2 text-[1.4rem] font-semibold tracking-[-0.02em]">
                {bracket.champion}
              </p>
              <p className="mt-1 text-[12.5px] text-arena-ink/70">
                Juara 2 · {bracket.runner_up || "TBD"} · hadiah dicairkan admin dari escrow.
              </p>
            </div>
          ) : (
            <div className="rounded-xl border border-dashed border-arena-line bg-white/60 p-5">
              <div className="flex items-center gap-2 text-arena-mute">
                <Trophy className="h-4 w-4" />
                <span className="font-mono text-[10px] uppercase tracking-[0.16em]">
                  Juara 1 &amp; Juara 2
                </span>
              </div>
              <p className="mt-2 text-[13px] leading-relaxed text-arena-mute">
                Pemenang upper final dan lower final bertemu di grand final. Pilih pemenangnya untuk
                menetapkan juara 1 dan juara 2.
              </p>
            </div>
          )}
        </div>
      </section>
    </div>
  );
}