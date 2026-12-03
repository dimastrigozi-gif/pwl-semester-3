export const rupiah = (value) =>
  "Rp " + new Intl.NumberFormat("id-ID").format(Number(value || 0));

export const compactRupiah = (value) => {
  const n = Number(value || 0);
  if (n >= 1000000) return "Rp " + (n / 1000000).toLocaleString("id-ID", { maximumFractionDigits: 1 }) + "jt";
  if (n >= 1000) return "Rp " + Math.round(n / 1000) + "rb";
  return "Rp " + n;
};

export const formatDate = (value) => {
  if (!value) return "TBA";
  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return "TBA";
  return date.toLocaleDateString("id-ID", {
    day: "numeric",
    month: "short",
    year: "numeric",
    timeZone: "Asia/Jakarta",
  });
};

export const GAMES = {
  ML: { name: "Mobile Legends", short: "ML", accent: "#C4453C", modes: ["1v1", "5v5"] },
  VAL: { name: "Valorant", short: "VAL", accent: "#6B8F71", modes: ["5v5"] },
  EFB: { name: "eFootball", short: "EFB", accent: "#C99A3C", modes: ["1v1", "2v2"] },
};

export const PACKAGES = {
  reguler: { key: "reguler", label: "Reguler", fee: 50000, tagline: "Jalur standar" },
  promosi: { key: "promosi", label: "Promosi", fee: 500000, tagline: "Tampil di spotlight" },
  premium: { key: "premium", label: "Premium", fee: 2000000, tagline: "Poster & prioritas" },
};

export const STATUS = {
  menunggu_verifikasi: {
    label: "Menunggu Verifikasi",
    chip: "bg-arena-amber/10 text-[#8A6614] border-arena-amber/30",
    dot: "bg-arena-amber",
  },
  mencari_peserta: {
    label: "Mencari Peserta",
    chip: "bg-arena-sage/10 text-[#42664A] border-arena-sage/30",
    dot: "bg-arena-sage",
  },
  berjalan: {
    label: "Berjalan",
    chip: "bg-arena-terra/10 text-[#9C322B] border-arena-terra/30",
    dot: "bg-arena-terra",
  },
  selesai: {
    label: "Selesai",
    chip: "bg-arena-ink/6 text-arena-ink/70 border-arena-ink/15",
    dot: "bg-arena-ink/50",
  },
};

export const STATUS_ORDER = ["menunggu_verifikasi", "mencari_peserta", "berjalan", "selesai"];

export const SLOT_OPTIONS = [8, 16];

// Skenario ekonomi resmi ArenaHub: tiket × slot = pool prize + komisi penyelenggara.
export const SCENARIOS = {
  reguler: {
    8: { entry_fee: 50000, pool_prize: 300000, platform_fee: 50000 },
    16: { entry_fee: 50000, pool_prize: 600000, platform_fee: 50000 },
  },
  promosi: {
    8: { entry_fee: 150000, pool_prize: 600000, platform_fee: 500000 },
    16: { entry_fee: 100000, pool_prize: 1000000, platform_fee: 500000 },
  },
  premium: {
    8: { entry_fee: 450000, pool_prize: 1200000, platform_fee: 2000000 },
    16: { entry_fee: 300000, pool_prize: 2000000, platform_fee: 2000000 },
  },
};

// Bagi pool prize ke Juara 1 (50%), Juara 2 (30%), dan MVP (20%).
export function splitPool(pool) {
  const total = Math.max(0, Number(pool) || 0);
  const prize1 = Math.round(total * 0.5);
  const prize2 = Math.round(total * 0.3);
  return { prize_1: prize1, prize_2: prize2, prize_mvp: total - prize1 - prize2 };
}

export function moneyFromScenario(pkg, slots) {
  const base = scenarioFor(pkg, slots);
  return {
    entry_fee: base.entry_fee,
    commission: base.entry_fee * Number(slots) - base.pool_prize,
    ...splitPool(base.pool_prize),
  };
}

export function poolOf(money) {
  return (
    Number(money?.prize_1 || 0) + Number(money?.prize_2 || 0) + Number(money?.prize_mvp || 0)
  );
}

export function commissionOf(tournament) {
  if (tournament?.commission !== undefined && tournament?.commission !== null) {
    return Number(tournament.commission);
  }
  return (
    Number(tournament?.entry_fee || 0) * Number(tournament?.slots || 0) -
    Number(tournament?.pool_prize || 0)
  );
}

export function availableSlots(pkg) {
  const table = SCENARIOS[pkg] || SCENARIOS.reguler;
  return Object.keys(table)
    .map(Number)
    .sort((a, b) => a - b);
}

export function scenarioFor(pkg, slots) {
  const table = SCENARIOS[pkg] || SCENARIOS.reguler;
  return table[Number(slots)] || table[availableSlots(pkg)[0]];
}

export function poolPrize(pkg, slots) {
  return scenarioFor(pkg, slots).pool_prize;
}

export function entryFee(pkg, slots) {
  return scenarioFor(pkg, slots).entry_fee;
}

// Hadiah hanya untuk Juara 1, Juara 2, dan MVP.
export const PRIZE_SPLIT = [
  { key: "juara1", label: "Juara 1", share: 0.5 },
  { key: "juara2", label: "Juara 2", share: 0.3 },
  { key: "mvp", label: "MVP", share: 0.2 },
];

export const ACCOUNT_TYPES = ["BCA", "BNI", "Mandiri", "BRI", "GoPay", "OVO", "DANA"];

export const GAME_POSTERS = {
  ML: "https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/985d8a2be27447c574983a15571bdb32_generated_image.png",
  VAL: "https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/6d7b182014adce83e60bccefa2c868ae_generated_image.png",
  EFB: "https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/87a0ae8a27e1fe34e1e8fa3b81f09bdd_generated_image.png",
};