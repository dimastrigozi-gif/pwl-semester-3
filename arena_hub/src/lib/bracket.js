// Model bracket double elimination (upper + lower + grand final).
// Setiap match menyimpan: team1, team2, winner, room_id, room_password,
// next_match_id (tempat pemenang maju) dan loser_next_match_id (tempat lawan turun).

export const BRACKET_VERSION = 2;

const clone = (value) => JSON.parse(JSON.stringify(value));

const createMatch = (id) => ({
  id,
  team1: null,
  team2: null,
  winner: null,
  room_id: "",
  room_password: "",
  next_match_id: null,
  loser_next_match_id: null,
});

export function bracketSize(slots) {
  return Number(slots) > 8 ? 16 : 8;
}

export function buildBracket(teamNames = [], slots = 8) {
  const size = bracketSize(slots);
  const rounds = Math.log2(size);
  const names = (teamNames || []).filter(Boolean);
  const seeds = new Array(size).fill(null);

  // Sebar tim: match penuh lebih dulu, sisa tim mendapat bye di ronde pertama.
  const half = size / 2;
  const byes = Math.max(0, size - names.length);
  const fullMatches = Math.max(0, Math.min(half, Math.floor((names.length - Math.min(byes, half)) / 2)));
  let cursor = 0;
  for (let m = 0; m < fullMatches; m += 1) {
    seeds[2 * m] = names[cursor] || null;
    cursor += 1;
    seeds[2 * m + 1] = names[cursor] || null;
    cursor += 1;
  }
  for (let m = fullMatches; m < half && cursor < names.length; m += 1) {
    seeds[2 * m] = names[cursor] || null;
    cursor += 1;
  }

  const upper = [];
  for (let r = 1; r <= rounds; r += 1) {
    const count = size / 2 ** r;
    upper.push(Array.from({ length: count }, (_, i) => createMatch(`U${r}-${i + 1}`)));
  }

  const lower = [];
  const lowerRoundCount = 2 * rounds - 2;
  for (let j = 1; j <= lowerRoundCount; j += 1) {
    let count;
    if (j === 1) count = size / 4;
    else if (j % 2 === 0) count = lower[j - 2].length;
    else count = lower[j - 2].length / 2;
    lower.push(Array.from({ length: count }, (_, i) => createMatch(`L${j}-${i + 1}`)));
  }

  const grand = [createMatch("GF-1")];

  upper.forEach((round, rIdx) => {
    round.forEach((match, i) => {
      const isFinal = rIdx === rounds - 1;
      match.next_match_id = isFinal ? grand[0].id : upper[rIdx + 1][Math.floor(i / 2)].id;
      if (rIdx === 0) {
        match.loser_next_match_id = lower[0][Math.floor(i / 2)].id;
      } else {
        match.loser_next_match_id = lower[2 * rIdx - 1]?.[i]?.id ?? null;
      }
    });
  });

  lower.forEach((round, jIdx) => {
    round.forEach((match, i) => {
      const isLast = jIdx === lower.length - 1;
      const nextIdx = (jIdx + 1) % 2 === 1 ? i : Math.floor(i / 2);
      match.next_match_id = isLast ? grand[0].id : lower[jIdx + 1][nextIdx].id;
    });
  });

  return normalizeBracket({
    version: BRACKET_VERSION,
    size,
    seeds,
    upper,
    lower,
    grand,
    champion: null,
    runner_up: null,
  });
}

function allMatches(bracket) {
  return [...bracket.upper.flat(), ...bracket.lower.flat(), ...bracket.grand];
}

function validWinner(match) {
  if (!match.winner) return null;
  return match.winner === match.team1 || match.winner === match.team2 ? match.winner : null;
}

const slot = (team, pending) => ({ team: team || null, pending: Boolean(pending) });

function resultOf(match, slot1, slot2) {
  const manual = validWinner(match);
  if (manual) {
    return { winner: manual, loser: manual === match.team1 ? match.team2 : match.team1 };
  }
  if (slot1.pending || slot2.pending) return null;
  if (match.team1 && !match.team2) return { winner: match.team1, loser: null };
  if (match.team2 && !match.team1) return { winner: match.team2, loser: null };
  if (!match.team1 && !match.team2) return { winner: null, loser: null };
  return null;
}

// Isi ulang seluruh slot dari seeds + pemenang yang sudah dipilih.
// Match yang salah satu lawannya kosong (bye) otomatis diloloskan.
function fill(bracket) {
  const rounds = bracket.upper.length;
  const size = bracket.size;

  if (!Array.isArray(bracket.seeds) || bracket.seeds.length !== size) {
    bracket.seeds = Array.from({ length: size }, (_, i) => bracket.seeds?.[i] || null);
  }

  const resolved = new Map();

  for (let r = 0; r < rounds; r += 1) {
    bracket.upper[r].forEach((match, i) => {
      let slot1;
      let slot2;

      if (r === 0) {
        slot1 = slot(bracket.seeds[i * 2], false);
        slot2 = slot(bracket.seeds[i * 2 + 1], false);
      } else {
        const sourceA = resolved.get(bracket.upper[r - 1][2 * i].id);
        const sourceB = resolved.get(bracket.upper[r - 1][2 * i + 1].id);
        slot1 = slot(sourceA?.winner, !sourceA);
        slot2 = slot(sourceB?.winner, !sourceB);
      }

      match.team1 = slot1.team;
      match.team2 = slot2.team;
      resolved.set(match.id, resultOf(match, slot1, slot2));
    });
  }

  for (let j = 0; j < bracket.lower.length; j += 1) {
    bracket.lower[j].forEach((match, i) => {
      let slot1;
      let slot2;

      if (j === 0) {
        const sourceA = resolved.get(bracket.upper[0][2 * i].id);
        const sourceB = resolved.get(bracket.upper[0][2 * i + 1].id);
        slot1 = slot(sourceA ? sourceA.loser : null, !sourceA);
        slot2 = slot(sourceB ? sourceB.loser : null, !sourceB);
      } else if ((j + 1) % 2 === 1) {
        const sourceA = resolved.get(bracket.lower[j - 1][2 * i].id);
        const sourceB = resolved.get(bracket.lower[j - 1][2 * i + 1].id);
        slot1 = slot(sourceA?.winner, !sourceA);
        slot2 = slot(sourceB?.winner, !sourceB);
      } else {
        const previous = resolved.get(bracket.lower[j - 1][i].id);
        const fromUpper = resolved.get(bracket.upper[(j + 1) / 2]?.[i]?.id);
        slot1 = slot(previous?.winner, !previous);
        slot2 = slot(fromUpper ? fromUpper.loser : null, !fromUpper);
      }

      match.team1 = slot1.team;
      match.team2 = slot2.team;
      resolved.set(match.id, resultOf(match, slot1, slot2));
    });
  }

  const grand = bracket.grand[0];
  const upperFinal = resolved.get(bracket.upper[rounds - 1][0].id);
  const lowerFinal = resolved.get(bracket.lower[bracket.lower.length - 1][0].id);
  const grandSlot1 = slot(upperFinal?.winner, !upperFinal);
  const grandSlot2 = slot(lowerFinal?.winner, !lowerFinal);

  grand.team1 = grandSlot1.team;
  grand.team2 = grandSlot2.team;

  const champion = validWinner(grand);
  bracket.champion = champion;
  bracket.runner_up = champion ? (champion === grand.team1 ? grand.team2 : grand.team1) : null;
}

export function normalizeBracket(input) {
  const bracket = clone(input);
  let guard = 0;
  while (guard < 10) {
    fill(bracket);
    let stale = false;
    allMatches(bracket).forEach((match) => {
      if (match.winner && match.winner !== match.team1 && match.winner !== match.team2) {
        match.winner = null;
        stale = true;
      }
    });
    if (!stale) break;
    guard += 1;
  }
  fill(bracket);
  return bracket;
}

export function pickWinner(bracket, matchId, team) {
  if (!bracket) return bracket;
  const next = clone(bracket);
  const match = allMatches(next).find((m) => m.id === matchId);
  if (!match) return bracket;
  if (!team || (team !== match.team1 && team !== match.team2)) return bracket;
  match.winner = match.winner === team ? null : team;
  return normalizeBracket(next);
}

export function setSeed(bracket, index, team) {
  if (!bracket) return bracket;
  const next = clone(bracket);
  if (!Array.isArray(next.seeds)) next.seeds = [];
  next.seeds[index] = team && team.trim() ? team.trim() : null;
  return normalizeBracket(next);
}

export function setMatchField(bracket, matchId, field, value) {
  if (!bracket) return bracket;
  const next = clone(bracket);
  const match = allMatches(next).find((m) => m.id === matchId);
  if (match) match[field] = value;
  return next;
}

export function prepareBracket(existing, teamNames, slots) {
  if (
    existing &&
    existing.version === BRACKET_VERSION &&
    Array.isArray(existing.upper) &&
    existing.upper.length &&
    Array.isArray(existing.lower) &&
    existing.lower.length
  ) {
    return normalizeBracket(existing);
  }
  return buildBracket(teamNames, slots);
}

export function countMatches(bracket) {
  if (!bracket) return 0;
  const upper = (bracket.upper || []).reduce((sum, round) => sum + round.length, 0);
  const lower = (bracket.lower || []).reduce((sum, round) => sum + round.length, 0);
  return upper + lower + (bracket.grand?.length || 0);
}