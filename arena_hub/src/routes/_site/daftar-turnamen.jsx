import { useState } from "react";
import { createFileRoute, Link } from "@tanstack/react-router";
import { CalendarDays, Loader2, Users } from "lucide-react";
import { toast } from "sonner";
import StatusBadge from "@/components/arenahub/StatusBadge";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import { base44 } from "@/api/base44Client";
import { listTournaments, registerTeam, useAsync } from "@/lib/arena";
import { useSession } from "@/lib/session";
import { GAMES, formatDate, rupiah } from "@/lib/format";

export const Route = createFileRoute("/_site/daftar-turnamen")({
  head: () => ({
    meta: [
      { title: "Daftar Turnamen — ArenaHub" },
      {
        name: "description",
        content: "Turnamen esports yang sedang mencari peserta. Daftarkan timmu dalam sekali klik.",
      },
    ],
  }),
  component: DaftarTurnamenPage,
});

function DaftarTurnamenPage() {
  const { session, isReady, signInDemo } = useSession();
  const { data, loading, reload } = useAsync(async () => {
    const open = await listTournaments({ status: "mencari_peserta" }, 100);
    let mine = [];
    if (session) {
      const page = await base44.entities.Participant.filter(
        { owner_email: session.email },
        { limit: 50 },
      );
      mine = page.items ?? [];
    }
    return {
      open: open.filter((t) => Number(t.participants_count || 0) < Number(t.slots || 8)),
      mine,
    };
  }, [session?.email]);

  const [selected, setSelected] = useState(null);
  const [team, setTeam] = useState({ team_name: "", captain_name: "", contact: "" });
  const [error, setError] = useState("");
  const [busy, setBusy] = useState(false);

  function openDialog(tournament) {
    setSelected(tournament);
    setError("");
    setTeam({
      team_name: "",
      captain_name: session?.name || "",
      contact: session?.email || "",
    });
  }

  async function submit(event) {
    event.preventDefault();
    if (!team.team_name.trim() || !team.captain_name.trim() || !team.contact.trim()) {
      setError("Lengkapi nama tim, kapten, dan e-wallet.");
      return;
    }
    setError("");
    setBusy(true);
    try {
      await registerTeam(selected, { ...team, owner_email: session.email });
      toast.success(`${team.team_name} terdaftar di ${selected.title}`);
      setSelected(null);
      reload();
    } catch {
      setError("Gagal mendaftarkan tim. Coba lagi.");
    } finally {
      setBusy(false);
    }
  }

  const tournaments = data?.open || [];
  const mine = data?.mine || [];

  return (
    <div className="mx-auto max-w-6xl px-5 py-10 md:px-8 md:py-14">
      <div className="flex flex-wrap items-end justify-between gap-4">
        <div>
          <p className="eyebrow">Daftar Turnamen</p>
          <h1 className="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.2rem]">
            Turnamen yang mencari peserta
          </h1>
          <p className="mt-2 text-[13px] text-arena-mute">
            Pilih turnamen, daftarkan tim, dan biaya masuk otomatis ke escrow.
          </p>
        </div>
        {session && (
          <Link
            to="/peserta/dashboard"
            className="inline-flex items-center gap-2 rounded-lg border border-arena-line bg-white px-4 py-2.5 text-[12.5px] font-medium transition-colors hover:border-arena-ink/25"
          >
            Dashboard Peserta
          </Link>
        )}
      </div>

      {isReady && !session && (
        <div className="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-arena-amber/30 bg-arena-amber/8 px-5 py-4">
          <p className="text-[12.5px] text-arena-ink/80">
            Masuk sebagai peserta untuk mendaftarkan tim dan memantau bracket.
          </p>
          <div className="flex gap-2">
            <button
              type="button"
              onClick={() => signInDemo("peserta")}
              className="rounded-lg bg-arena-ink px-3.5 py-2 text-[12px] font-medium text-arena-cream"
            >
              Masuk sebagai Bagas (demo)
            </button>
            <Link
              to="/login"
              className="rounded-lg border border-arena-ink/15 bg-white px-3.5 py-2 text-[12px] font-medium"
            >
              Masuk
            </Link>
          </div>
        </div>
      )}

      <div className="mt-8 grid gap-3.5 sm:grid-cols-2 lg:grid-cols-3">
        {loading && (
          <div className="grid place-items-center rounded-xl border border-arena-line bg-white py-16 sm:col-span-2 lg:col-span-3">
            <Loader2 className="h-5 w-5 animate-spin text-arena-mute" />
          </div>
        )}

        {!loading && tournaments.length === 0 && (
          <div className="rounded-xl border border-dashed border-arena-line bg-white/60 p-10 text-center sm:col-span-2 lg:col-span-3">
            <p className="text-[14px] font-medium">Belum ada turnamen yang membuka pendaftaran</p>
            <p className="mt-1.5 text-[12.5px] text-arena-mute">
              Cek lagi nanti, atau pantau turnamen yang sedang berjalan di beranda.
            </p>
          </div>
        )}

        {tournaments.map((tournament) => {
          const game = GAMES[tournament.game] || GAMES.ML;
          const filled = Number(tournament.participants_count || 0);
          const slots = Number(tournament.slots || 8);
          const registered = mine.some((p) => p.tournament_id === tournament.id);
          return (
            <div
              key={tournament.id}
              className="flex flex-col rounded-xl border border-arena-line bg-white p-5"
            >
              <div className="flex items-start justify-between gap-3">
                <div
                  className="grid h-11 w-11 place-items-center rounded-lg font-mono text-[10.5px] font-semibold"
                  style={{ backgroundColor: game.accent + "14", color: game.accent }}
                >
                  {game.short}
                </div>
                <StatusBadge status={tournament.status} />
              </div>

              <h2 className="mt-3.5 text-[14.5px] font-medium leading-snug">{tournament.title}</h2>
              <p className="mt-1 text-[11.5px] text-arena-mute">
                {game.name} · {tournament.mode} · oleh {tournament.organizer_name}
              </p>

              <div className="mt-3.5 space-y-1.5 border-t border-arena-line pt-3.5 text-[11.5px] text-arena-mute">
                <p className="flex items-center justify-between gap-2">
                  <span className="inline-flex items-center gap-1.5">
                    <Users className="h-3.5 w-3.5" strokeWidth={1.8} />
                    Slot terisi
                  </span>
                  <span className="font-medium text-arena-ink">
                    {filled}/{slots} tim
                  </span>
                </p>
                <p className="flex items-center justify-between gap-2">
                  <span className="inline-flex items-center gap-1.5">
                    <CalendarDays className="h-3.5 w-3.5" strokeWidth={1.8} />
                    Mulai
                  </span>
                  <span className="font-medium text-arena-ink">{formatDate(tournament.start_date)}</span>
                </p>
                <p className="flex items-center justify-between gap-2">
                  <span>Biaya tiket</span>
                  <span className="money font-medium text-arena-ink">
                    {rupiah(tournament.entry_fee)}
                  </span>
                </p>
                <p className="flex items-center justify-between gap-2">
                  <span>Pool prize</span>
                  <span className="money font-medium text-arena-ink">
                    {rupiah(tournament.pool_prize)}
                  </span>
                </p>
              </div>

              <div className="mt-4 flex items-center gap-2">
                <button
                  type="button"
                  disabled={registered || !session}
                  onClick={() => openDialog(tournament)}
                  className="flex-1 rounded-lg bg-arena-terra px-3.5 py-2.5 text-[12.5px] font-medium text-white transition-colors hover:bg-[#AF3A32] disabled:cursor-not-allowed disabled:bg-arena-ink/10 disabled:text-arena-mute"
                >
                  {registered ? "Sudah terdaftar" : "Daftar"}
                </button>
                <Link
                  to="/tournament/$id"
                  params={{ id: tournament.id }}
                  className="rounded-lg border border-arena-line px-3.5 py-2.5 text-[12.5px] font-medium transition-colors hover:border-arena-ink/25"
                >
                  Detail
                </Link>
              </div>
            </div>
          );
        })}
      </div>

      <Dialog open={Boolean(selected)} onOpenChange={(open) => !open && setSelected(null)}>
        <DialogContent className="max-w-md">
          <DialogHeader>
            <DialogTitle>Daftarkan tim</DialogTitle>
            <DialogDescription>
              {selected?.title} · biaya {rupiah(selected?.entry_fee)} per tim masuk ke escrow.
            </DialogDescription>
          </DialogHeader>
          <form onSubmit={submit} className="space-y-3.5">
            <div>
              <Label htmlFor="reg-team">Nama tim</Label>
              <Input
                id="reg-team"
                value={team.team_name}
                onChange={(event) => setTeam({ ...team, team_name: event.target.value })}
                placeholder="Contoh: Garuda Esport"
                className="mt-1.5 h-10"
              />
            </div>
            <div>
              <Label htmlFor="reg-captain">Nama kapten</Label>
              <Input
                id="reg-captain"
                value={team.captain_name}
                onChange={(event) => setTeam({ ...team, captain_name: event.target.value })}
                className="mt-1.5 h-10"
              />
            </div>
            <div>
              <Label htmlFor="reg-contact">E-wallet / WhatsApp</Label>
              <Input
                id="reg-contact"
                value={team.contact}
                onChange={(event) => setTeam({ ...team, contact: event.target.value })}
                placeholder="08xx atau email"
                className="mt-1.5 h-10"
              />
            </div>
            {error && <p className="text-[11.5px] text-arena-terra">{error}</p>}
            <DialogFooter className="gap-2">
              <button
                type="button"
                onClick={() => setSelected(null)}
                className="rounded-lg border border-arena-line px-4 py-2.5 text-[12.5px] font-medium transition-colors hover:border-arena-ink/25"
              >
                Batal
              </button>
              <button
                type="submit"
                disabled={busy}
                className="inline-flex items-center gap-1.5 rounded-lg bg-arena-terra px-4 py-2.5 text-[12.5px] font-medium text-white transition-colors hover:bg-[#AF3A32] disabled:opacity-60"
              >
                {busy && <Loader2 className="h-3.5 w-3.5 animate-spin" />}
                Daftar &amp; Bayar
              </button>
            </DialogFooter>
          </form>
        </DialogContent>
      </Dialog>
    </div>
  );
}