import { useEffect, useState } from "react";
import { createFileRoute, Link, useNavigate } from "@tanstack/react-router";
import { ArrowLeft, ArrowRight, Check, Loader2, Upload } from "lucide-react";
import { toast } from "sonner";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { base44 } from "@/api/base44Client";
import { createTournamentRecord } from "@/lib/arena";
import { useSession } from "@/lib/session";
import {
  ACCOUNT_TYPES,
  GAMES,
  GAME_POSTERS,
  PACKAGES,
  SLOT_OPTIONS,
  availableSlots,
  moneyFromScenario,
  poolOf,
  rupiah,
  scenarioFor,
} from "@/lib/format";
import PrizeCalculator from "@/components/arenahub/PrizeCalculator";

export const Route = createFileRoute("/_site/organizer/buat-turnamen")({
  validateSearch: (search) => ({ paket: search.paket }),
  head: () => ({
    meta: [
      { title: "Gelar Turnamen — ArenaHub" },
      { name: "description", content: "Buat turnamen esports dalam dua langkah: detail turnamen lalu pembayaran." },
    ],
  }),
  component: CreateTournamentPage,
});

function CreateTournamentPage() {
  const { paket } = Route.useSearch();
  const packageKey = paket === "promosi" || paket === "premium" ? paket : "reguler";
  const plan = PACKAGES[packageKey];
  const navigate = useNavigate();
  const { session, isReady, signInDemo } = useSession();

  const [step, setStep] = useState(1);
  const [errors, setErrors] = useState({});
  const [submitting, setSubmitting] = useState(false);
  const [uploading, setUploading] = useState(false);
  const [form, setForm] = useState({
    title: "",
    game: "ML",
    mode: "5v5",
    slots: 8,
    start_date: "",
    description: "",
    brochure_description: "",
    design_reference_uri: "",
    design_reference_name: "",
    payment_method: "qris",
    payout_account_type: "BCA",
    payout_account_number: "",
  });

  const [money, setMoney] = useState(() => moneyFromScenario(packageKey, 8));

  const set = (key, value) => setForm((prev) => ({ ...prev, [key]: value }));
  const game = GAMES[form.game];
  const scenario = scenarioFor(packageKey, form.slots);
  const isPaid = packageKey !== "reguler";
  const totalIn = Number(money.entry_fee || 0) * Number(form.slots || 0);
  const pool = poolOf(money);
  const allocated = pool + Number(money.commission || 0);
  const balanced = totalIn > 0 && allocated === totalIn;

  useEffect(() => {
    const slots = availableSlots(packageKey);
    if (!slots.includes(form.slots)) set("slots", slots[0]);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [packageKey]);

  useEffect(() => {
    setMoney(moneyFromScenario(packageKey, form.slots));
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [packageKey, form.slots]);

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
        <p className="eyebrow">Perlu masuk</p>
        <h1 className="mt-3 text-[1.9rem] font-semibold tracking-[-0.03em]">
          Masuk untuk menggelar turnamen
        </h1>
        <p className="mt-3 text-[13.5px] leading-relaxed text-arena-mute">
          Dashboard penyelenggara menyimpan turnamenmu, memantau pembayaran, dan mengacak bracket.
        </p>
        <div className="mt-7 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
          <button
            type="button"
            onClick={() => signInDemo("organizer")}
            className="rounded-lg bg-arena-terra px-5 py-3 text-[13.5px] font-medium text-white transition-colors hover:bg-[#AF3A32]"
          >
            Lanjut sebagai Nadia (demo)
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

  function validateStepOne() {
    const next = {};
    if (form.title.trim().length < 4) next.title = "Nama turnamen minimal 4 karakter.";
    if (!form.start_date) next.start_date = "Pilih tanggal mulai.";
    if (!balanced)
      next.money =
        "Total dana masuk (tiket × slot) harus sama dengan Juara 1 + Juara 2 + MVP + komisi.";
    setErrors(next);
    return Object.keys(next).length === 0;
  }

  function goToPayment() {
    if (validateStepOne()) {
      setStep(2);
      window.scrollTo({ top: 0, behavior: "smooth" });
    }
  }

  async function handleUpload(event) {
    const file = event.target.files?.[0];
    if (!file) return;
    setUploading(true);
    try {
      const { file_uri } = await base44.integrations.Core.UploadPrivateFile({ file });
      setForm((prev) => ({
        ...prev,
        design_reference_uri: file_uri,
        design_reference_name: file.name,
      }));
      toast.success("Referensi desain terunggah");
    } catch {
      toast.error("Gagal mengunggah berkas");
    } finally {
      setUploading(false);
    }
  }

  async function publish(event) {
    event.preventDefault();
    const next = {};
    if (form.payout_account_number.replace(/\D/g, "").length < 6) {
      next.payout_account_number = "Nomor rekening minimal 6 digit.";
    }
    setErrors(next);
    if (Object.keys(next).length > 0) return;

    setSubmitting(true);
    try {
      const tournament = await createTournamentRecord({
        title: form.title.trim(),
        game: form.game,
        mode: form.mode,
        slots: form.slots,
        participants_count: 0,
        package: packageKey,
        status: "menunggu_verifikasi",
        pool_prize: Number(pool),
        prize_1: Number(money.prize_1),
        prize_2: Number(money.prize_2),
        prize_mvp: Number(money.prize_mvp),
        commission: Number(money.commission),
        entry_fee: Number(money.entry_fee),
        platform_fee: plan.fee,
        start_date: form.start_date,
        poster_url: isPaid ? GAME_POSTERS[form.game] : "",
        description: form.description.trim(),
        brochure_description: isPaid ? form.brochure_description.trim() : "",
        design_reference_uri: isPaid ? form.design_reference_uri : "",
        is_spotlight: isPaid,
        organizer_name: session.name,
        organizer_email: session.email,
        organizer_id: session.id,
        payment_method: form.payment_method,
        payout_account_type: form.payout_account_type,
        payout_account_number: form.payout_account_number,
      });
      navigate({ to: "/organizer/status-pembayaran", search: { id: tournament.id } });
    } catch {
      toast.error("Gagal menyimpan turnamen. Coba lagi.");
      setSubmitting(false);
    }
  }

  return (
    <div className="mx-auto max-w-5xl px-5 pb-10 md:px-8">
      <div className="flex flex-col gap-4 border-b border-arena-line py-8 md:flex-row md:items-end md:justify-between">
        <div>
          <p className="eyebrow">Gelar Turnamen</p>
          <h1 className="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.2rem]">
            {step === 1 ? "Detail turnamen" : "Pembayaran & rekening"}
          </h1>
        </div>
        <div className="flex items-center gap-2 font-mono text-[10px] uppercase tracking-[0.14em]">
          <span className={step === 1 ? "text-arena-terra" : "text-arena-mute"}>01 Detail</span>
          <span className="h-px w-8 bg-arena-line" />
          <span className={step === 2 ? "text-arena-terra" : "text-arena-mute"}>02 Bayar</span>
        </div>
      </div>

      <div className="mt-4">
        <span className="inline-flex items-center gap-2 rounded-full border border-arena-line bg-white px-3 py-1.5 text-[11px] font-medium text-arena-mute">
          Anda mendaftar dengan Paket:
          <span className="font-semibold text-arena-ink">{plan.label}</span>
        </span>
      </div>

      <div className="mt-8 grid gap-6 lg:grid-cols-[1.6fr_1fr]">
        <div className="rounded-xl border border-arena-line bg-white p-6 md:p-7">
          {step === 1 ? (
            <div className="space-y-6">
              <div>
                <Label>Game</Label>
                <div className="mt-2 grid grid-cols-3 gap-2">
                  {Object.entries(GAMES).map(([key, value]) => (
                    <button
                      key={key}
                      type="button"
                      onClick={() =>
                        setForm((prev) => ({ ...prev, game: key, mode: value.modes[0] }))
                      }
                      className={
                        form.game === key
                          ? "rounded-lg border border-arena-terra bg-arena-terra/5 px-3 py-3 text-left"
                          : "rounded-lg border border-arena-line px-3 py-3 text-left transition-colors hover:border-arena-ink/25"
                      }
                    >
                      <p className="font-mono text-[10px] uppercase tracking-[0.12em] text-arena-mute">
                        {value.short}
                      </p>
                      <p className="mt-1 text-[12.5px] font-medium">{value.name}</p>
                    </button>
                  ))}
                </div>
              </div>

              <div>
                <Label htmlFor="title">Nama turnamen</Label>
                <Input
                  id="title"
                  value={form.title}
                  onChange={(e) => set("title", e.target.value)}
                  placeholder="Contoh: MLBB Community Cup Season 7"
                  className="mt-2 h-11"
                />
                {errors.title && <p className="mt-1.5 text-[11.5px] text-arena-terra">{errors.title}</p>}
              </div>

              <div className="grid gap-4 sm:grid-cols-2">
                <div>
                  <Label>Mode game</Label>
                  <div className="mt-2 flex gap-2">
                    {game.modes.map((mode) => (
                      <button
                        key={mode}
                        type="button"
                        onClick={() => set("mode", mode)}
                        className={
                          form.mode === mode
                            ? "flex-1 rounded-lg border border-arena-ink bg-arena-ink px-3 py-2.5 font-mono text-[12px] text-arena-cream"
                            : "flex-1 rounded-lg border border-arena-line px-3 py-2.5 font-mono text-[12px] text-arena-ink/70 transition-colors hover:border-arena-ink/25"
                        }
                      >
                        {mode}
                      </button>
                    ))}
                  </div>
                  <p className="mt-1.5 text-[11px] text-arena-mute">
                    Mode mengikuti game yang dipilih.
                  </p>
                </div>

                <div>
                  <Label>Jumlah slot</Label>
                  <div className="mt-2 flex gap-2">
                    {SLOT_OPTIONS.map((slot) => {
                      const enabled = availableSlots(packageKey).includes(slot);
                      return (
                        <button
                          key={slot}
                          type="button"
                          disabled={!enabled}
                          onClick={() => set("slots", slot)}
                          className={
                            form.slots === slot
                              ? "flex-1 rounded-lg border border-arena-ink bg-arena-ink px-3 py-2.5 font-mono text-[12px] text-arena-cream"
                              : enabled
                                ? "flex-1 rounded-lg border border-arena-line px-3 py-2.5 font-mono text-[12px] text-arena-ink/70 transition-colors hover:border-arena-ink/25"
                                : "flex-1 cursor-not-allowed rounded-lg border border-dashed border-arena-line px-3 py-2.5 font-mono text-[12px] text-arena-mute/50"
                          }
                        >
                          {slot} tim
                        </button>
                      );
                    })}
                  </div>
                  <p className="mt-1.5 text-[11px] leading-relaxed text-arena-mute">
                    Skenario {form.slots} tim: tiket{" "}
                    <span className="money">{rupiah(scenario.entry_fee)}</span>, pool{" "}
                    <span className="money">{rupiah(scenario.pool_prize)}</span>. Paket{" "}
                    {plan.label} tersedia untuk {availableSlots(packageKey).join(" & ")} tim.
                  </p>
                </div>
              </div>

              <div>
                <Label htmlFor="start_date">Tanggal mulai</Label>
                <Input
                  id="start_date"
                  type="date"
                  value={form.start_date}
                  onChange={(e) => set("start_date", e.target.value)}
                  className="mt-2 h-11 sm:max-w-xs"
                />
                {errors.start_date && (
                  <p className="mt-1.5 text-[11.5px] text-arena-terra">{errors.start_date}</p>
                )}
              </div>

              <PrizeCalculator
                scenario={scenario}
                slots={form.slots}
                value={money}
                balanced={balanced}
                onChange={(key, value) =>
                  setMoney((prev) =>
                    key === "prizes" ? { ...prev, ...value } : { ...prev, [key]: value },
                  )
                }
                onReset={() => setMoney(moneyFromScenario(packageKey, form.slots))}
              />
              {errors.money && <p className="text-[11.5px] text-arena-terra">{errors.money}</p>}

              <div>
                <Label htmlFor="description">Deskripsi turnamen</Label>
                <Textarea
                  id="description"
                  rows={3}
                  value={form.description}
                  onChange={(e) => set("description", e.target.value)}
                  placeholder="Aturan singkat, jadwal, dan format pertandingan."
                  className="mt-2"
                />
              </div>

              {isPaid && (
                <div className="rounded-xl border border-arena-amber/30 bg-arena-amber/5 p-4">
                  <p className="font-mono text-[10px] uppercase tracking-[0.16em] text-[#8A6614]">
                    Banner khusus · Paket {plan.label}
                  </p>
                  <div className="mt-3 space-y-3">
                    <Textarea
                      id="brochure"
                      rows={2}
                      value={form.brochure_description}
                      onChange={(e) => set("brochure_description", e.target.value)}
                      placeholder="Deskripsi custom brosur yang tampil di poster turnamen."
                      className="bg-white"
                    />
                    <div>
                      <label
                        htmlFor="design"
                        className="flex cursor-pointer items-center gap-2 rounded-lg border border-dashed border-arena-line bg-white px-3 py-2.5 text-[12px] text-arena-mute transition-colors hover:border-arena-ink/30"
                      >
                        {uploading ? (
                          <Loader2 className="h-4 w-4 animate-spin" />
                        ) : (
                          <Upload className="h-4 w-4" />
                        )}
                        {form.design_reference_name || "Unggah referensi desain (JPG/PNG)"}
                      </label>
                      <input
                        id="design"
                        type="file"
                        accept="image/*"
                        onChange={handleUpload}
                        className="hidden"
                      />
                      <p className="mt-1.5 text-[11px] text-arena-mute">
                        Berkas disimpan privat, hanya dibaca admin verifikasi.
                      </p>
                    </div>
                  </div>
                </div>
              )}

              <div className="flex flex-col items-end gap-2 border-t border-arena-line pt-5">
                {!balanced && (
                  <p className="text-[11.5px] text-arena-terra">
                    Seimbangkan alokasi dana sebelum lanjut ke pembayaran.
                  </p>
                )}
                <button
                  type="button"
                  onClick={goToPayment}
                  disabled={!balanced}
                  className="inline-flex items-center gap-2 rounded-lg bg-arena-terra px-5 py-3 text-[13.5px] font-medium text-white transition-colors hover:bg-[#AF3A32] disabled:cursor-not-allowed disabled:opacity-50"
                >
                  Lanjut ke Pembayaran
                  <ArrowRight className="h-4 w-4" />
                </button>
              </div>
            </div>
          ) : (
            <form onSubmit={publish} className="space-y-6">
              <div>
                <Label>Metode pembayaran</Label>
                <div className="mt-2 grid grid-cols-2 gap-2">
                  {[
                    { key: "qris", label: "QRIS" },
                    { key: "bank", label: "Transfer Bank" },
                  ].map((method) => (
                    <button
                      key={method.key}
                      type="button"
                      onClick={() => set("payment_method", method.key)}
                      className={
                        form.payment_method === method.key
                          ? "rounded-lg border border-arena-terra bg-arena-terra/5 px-3 py-2.5 text-[12.5px] font-medium"
                          : "rounded-lg border border-arena-line px-3 py-2.5 text-[12.5px] text-arena-ink/70 transition-colors hover:border-arena-ink/25"
                      }
                    >
                      {method.label}
                    </button>
                  ))}
                </div>
              </div>

              <div className="rounded-xl border border-arena-line bg-arena-cream/50 p-5">
                {form.payment_method === "qris" ? (
                  <div className="flex flex-col items-center gap-3 sm:flex-row sm:items-center">
                    <QrisDummy />
                    <div>
                      <p className="text-[13px] font-medium">Scan QRIS ArenaHub</p>
                      <p className="mt-1 text-[12px] leading-relaxed text-arena-mute">
                        Nominal <span className="money text-arena-ink">{rupiah(plan.fee)}</span>{" "}
                        sudah termasuk biaya platform paket {plan.label}.
                      </p>
                      <p className="mt-2 font-mono text-[10px] uppercase tracking-[0.14em] text-arena-mute">
                        QR demo · verifikasi manual oleh admin
                      </p>
                    </div>
                  </div>
                ) : (
                  <div>
                    <p className="text-[13px] font-medium">Transfer ke rekening escrow</p>
                    <p className="money mt-2 text-[17px] font-medium">1234 5678 90 · BCA</p>
                    <p className="mt-1 text-[12px] text-arena-mute">a.n. ArenaHub Escrow Indonesia</p>
                    <p className="mt-3 text-[12px] leading-relaxed text-arena-mute">
                      Nominal <span className="money text-arena-ink">{rupiah(plan.fee)}</span>.
                      Cantumkan nama turnamen pada berita transfer.
                    </p>
                  </div>
                )}
              </div>

              <div className="grid gap-4 sm:grid-cols-[1fr_1.2fr]">
                <div>
                  <Label htmlFor="account-type">Tipe rekening komisi</Label>
                  <select
                    id="account-type"
                    value={form.payout_account_type}
                    onChange={(e) => set("payout_account_type", e.target.value)}
                    className="mt-2 h-11 w-full rounded-lg border border-input bg-background px-3 text-[13px]"
                  >
                    {ACCOUNT_TYPES.map((type) => (
                      <option key={type} value={type}>
                        {type}
                      </option>
                    ))}
                  </select>
                </div>
                <div>
                  <Label htmlFor="account-number">Nomor rekening penerima komisi</Label>
                  <Input
                    id="account-number"
                    value={form.payout_account_number}
                    onChange={(e) => set("payout_account_number", e.target.value)}
                    placeholder="1234567890"
                    className="mt-2 h-11"
                  />
                  {errors.payout_account_number && (
                    <p className="mt-1.5 text-[11.5px] text-arena-terra">
                      {errors.payout_account_number}
                    </p>
                  )}
                </div>
              </div>

              <div className="flex flex-col-reverse gap-2.5 border-t border-arena-line pt-5 sm:flex-row sm:justify-between">
                <button
                  type="button"
                  onClick={() => setStep(1)}
                  className="inline-flex items-center justify-center gap-2 rounded-lg border border-arena-line px-4 py-3 text-[13px] font-medium transition-colors hover:border-arena-ink/25"
                >
                  <ArrowLeft className="h-4 w-4" />
                  Kembali
                </button>
                <button
                  type="submit"
                  disabled={submitting}
                  className="inline-flex items-center justify-center gap-2 rounded-lg bg-arena-terra px-5 py-3 text-[13.5px] font-medium text-white transition-colors hover:bg-[#AF3A32] disabled:opacity-60"
                >
                  {submitting ? <Loader2 className="h-4 w-4 animate-spin" /> : <Check className="h-4 w-4" />}
                  Selesaikan & Publikasikan Turnamen
                </button>
              </div>
            </form>
          )}
        </div>

        <aside className="h-fit rounded-xl border border-arena-line bg-white p-6 lg:sticky lg:top-24">
          <p className="eyebrow">Ringkasan</p>
          <div className="mt-4 space-y-3 text-[12.5px]">
            <Row label="Paket" value={plan.label} />
            <Row label="Game" value={`${game.name} · ${form.mode}`} />
            <Row label="Slot" value={`${form.slots} tim`} />
            <Row label="Harga tiket / tim" value={rupiah(money.entry_fee)} mono />
            <Row label="Komisi penyelenggara" value={rupiah(money.commission)} mono />
            <div className="border-t border-arena-line pt-3">
              <Row label="Pool prize" value={rupiah(pool)} mono strong />
              <div className="mt-2.5 space-y-1.5 pl-3">
                <Row label="Juara 1" value={rupiah(money.prize_1)} mono />
                <Row label="Juara 2" value={rupiah(money.prize_2)} mono />
                <Row label="MVP" value={rupiah(money.prize_mvp)} mono />
              </div>
            </div>
            <div className="border-t border-arena-line pt-3">
              <Row label="Total dana masuk" value={rupiah(totalIn)} mono />
            </div>
            {step === 2 && (
              <div className="rounded-lg bg-arena-cream/70 p-3">
                <p className="font-mono text-[10px] uppercase tracking-[0.14em] text-arena-mute">
                  Biaya platform
                </p>
                <p className="money mt-1 text-[17px] font-medium">{rupiah(plan.fee)}</p>
                <p className="mt-1 text-[11px] leading-relaxed text-arena-mute">
                  Dibayar sekali di Step 2. Dana peserta tetap utuh di escrow.
                </p>
              </div>
            )}
          </div>
        </aside>
      </div>
    </div>
  );
}

function Row({ label, value, mono, strong }) {
  return (
    <div className="flex items-baseline justify-between gap-3">
      <span className="text-arena-mute">{label}</span>
      <span className={`${mono ? "money" : ""} ${strong ? "text-[14px] font-medium" : ""}`}>
        {value}
      </span>
    </div>
  );
}

function QrisDummy() {
  const cells = [];
  for (let row = 0; row < 11; row += 1) {
    for (let col = 0; col < 11; col += 1) {
      const corner =
        (row < 3 && col < 3) || (row < 3 && col > 7) || (row > 7 && col < 3);
      const filled = corner || (row * 7 + col * 5) % 3 === 0;
      if (filled) cells.push(`${row}-${col}`);
    }
  }
  return (
    <div className="grid h-28 w-28 shrink-0 grid-cols-11 gap-[2px] rounded-lg bg-white p-2 ring-1 ring-arena-line">
      {Array.from({ length: 121 }, (_, i) => {
        const row = Math.floor(i / 11);
        const col = i % 11;
        return (
          <span
            key={i}
            className={cells.includes(`${row}-${col}`) ? "rounded-[1px] bg-arena-ink" : ""}
          />
        );
      })}
    </div>
  );
}