import { useEffect, useState } from "react";
import { base44 } from "@/api/base44Client";

export async function listTournaments(query = {}, limit = 100) {
  const page = await base44.entities.Tournament.filter(query, { sort: "created_date", limit });
  return page.items ?? [];
}

export async function getTournament(id) {
  try {
    return await base44.entities.Tournament.get(id);
  } catch {
    return null;
  }
}

export async function listParticipants(tournamentId) {
  const page = await base44.entities.Participant.filter(
    { tournament_id: tournamentId },
    { sort: "seed", limit: 64 },
  );
  return page.items ?? [];
}

export async function listTransactions(tournamentId) {
  const page = await base44.entities.Transaction.filter(
    { tournament_id: tournamentId },
    { sort: "-created_date", limit: 50 },
  );
  return page.items ?? [];
}

export async function createTournamentRecord(payload) {
  const tournament = await base44.entities.Tournament.create(payload);
  await base44.entities.EscrowWallet.create({
    tournament_id: tournament.id,
    tournament_title: tournament.title,
    held_amount: payload.pool_prize,
    released_amount: 0,
    balance: payload.pool_prize,
    status: "menahan",
  });
  await base44.entities.Transaction.create({
    tournament_id: tournament.id,
    tournament_title: tournament.title,
    type: "biaya_platform",
    amount: payload.platform_fee,
    method: payload.payment_method,
    status: "menunggu",
    reference: "AH-" + String(tournament.id).slice(-6).toUpperCase(),
    account_type: payload.payout_account_type,
    account_number: payload.payout_account_number,
  });
  await base44.entities.Notification.create({
    title: "Pengajuan turnamen baru",
    message: `${tournament.title} menunggu verifikasi pembayaran.`,
    audience: "admin",
    tournament_id: tournament.id,
  });
  return tournament;
}

export async function verifyTournament(tournament) {
  await base44.entities.Tournament.update(tournament.id, { status: "mencari_peserta" });
  await base44.entities.Transaction.updateMany(
    { tournament_id: tournament.id, type: "biaya_platform" },
    { $set: { status: "lunas" } },
  );
  await base44.entities.Notification.create({
    title: "Turnamen terverifikasi",
    message: `Turnamen ${tournament.title} telah diverifikasi oleh Admin. Turnamen siap mencari peserta.`,
    audience: "penyelenggara",
    recipient_email: tournament.organizer_email || "",
    tournament_id: tournament.id,
  });
}

export async function startTournament(tournament, bracket) {
  await base44.entities.Tournament.update(tournament.id, {
    status: "berjalan",
    bracket: bracket ?? tournament.bracket,
  });
  await base44.entities.EscrowWallet.updateMany(
    { tournament_id: tournament.id },
    { $set: { status: "siap_cair" } },
  );
}

export async function saveRoomInfo(tournament, bracket) {
  await base44.entities.Tournament.update(tournament.id, { bracket });
}

export async function saveBracket(tournamentId, bracket, extra = {}) {
  await base44.entities.Tournament.update(tournamentId, { bracket, ...extra });
}

export async function registerTeam(tournament, team) {
  const seed = Number(tournament.participants_count || 0) + 1;
  await base44.entities.Participant.create({
    tournament_id: tournament.id,
    team_name: team.team_name,
    captain_name: team.captain_name,
    contact: team.contact,
    owner_email: team.owner_email || "",
    seed,
    status: "terdaftar",
  });
  await base44.entities.Tournament.update(tournament.id, { participants_count: seed });
  await base44.entities.Transaction.create({
    tournament_id: tournament.id,
    tournament_title: tournament.title,
    type: "pendaftaran",
    amount: tournament.entry_fee,
    method: "escrow",
    status: "lunas",
    reference: "ESC-" + String(tournament.id).slice(-4).toUpperCase() + "-" + seed,
  });
}

export function useAsync(fn, deps = []) {
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [nonce, setNonce] = useState(0);

  useEffect(() => {
    let alive = true;
    setLoading(true);
    Promise.resolve()
      .then(fn)
      .then((result) => {
        if (!alive) return;
        setData(result);
        setError(null);
      })
      .catch((err) => {
        if (alive) setError(err);
      })
      .finally(() => {
        if (alive) setLoading(false);
      });
    return () => {
      alive = false;
    };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [...deps, nonce]);

  return { data, loading, error, reload: () => setNonce((n) => n + 1) };
}