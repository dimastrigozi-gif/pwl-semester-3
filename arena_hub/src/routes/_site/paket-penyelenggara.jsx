import { createFileRoute, Link } from "@tanstack/react-router";
import { Check, Sparkles } from "lucide-react";

export const Route = createFileRoute("/_site/paket-penyelenggara")({
  head: () => ({
    meta: [
      { title: "Paket Penyelenggara — ArenaHub" },
      {
        name: "description",
        content:
          "Promosi Rp 500.000 atau Premium Rp 2.000.000. Bayar per turnamen, tanpa langganan.",
      },
    ],
  }),
  component: PackagesPage,
});

const PLANS = [
  {
    key: "promosi",
    name: "Promosi",
    price: 500000,
    tagline: "Tampil di spotlight dan dapat perhatian komunitas.",
    features: [
      "Turnamen tayang di bagian spotlight",
      "Poster vertikal 3:4 otomatis",
      "Kantong escrow & verifikasi admin",
      "Bracket otomatis upper / lower",
      "Pool prize 8 tim Rp 600.000 · 16 tim Rp 1.000.000",
    ],
  },
  {
    key: "premium",
    name: "Premium",
    price: 2000000,
    tagline: "Untuk komunitas yang ingin tampil seperti liga resmi.",
    features: [
      "Semua fitur paket Promosi",
      "Deskripsi brosur & referensi desain khusus",
      "Prioritas verifikasi admin",
      "Halaman turnamen tanpa branding penyelenggara lain",
      "Pool prize 8 tim Rp 1.200.000 · 16 tim Rp 2.000.000",
    ],
    highlight: true,
  },
];

function PackagesPage() {
  return (
    <div className="mx-auto max-w-5xl px-5 md:px-8">
      <section className="pt-14 text-center md:pt-20">
        <p className="eyebrow">Paket Penyelenggara</p>
        <h1 className="mx-auto mt-4 max-w-2xl text-[2.3rem] font-semibold leading-[1.05] tracking-[-0.035em] md:text-[3rem]">
          Bayar per turnamen. Tanpa langganan, tanpa koin.
        </h1>
        <p className="mx-auto mt-5 max-w-lg text-[14px] leading-relaxed text-arena-mute">
          Biaya platform dibayar di awal, sekali per turnamen. Uang pendaftaran peserta tetap utuh
          100% di kantong escrow untuk hadiah.
        </p>
      </section>

      <section className="mt-12 grid gap-4 md:grid-cols-2">
        {PLANS.map((plan) => (
          <div
            key={plan.key}
            className={
              plan.highlight
                ? "relative flex flex-col rounded-xl bg-arena-ink p-7 text-arena-cream md:p-8"
                : "relative flex flex-col rounded-xl border border-arena-line bg-white p-7 md:p-8"
            }
          >
            {plan.highlight && (
              <span className="absolute right-6 top-6 inline-flex items-center gap-1.5 rounded-full bg-arena-terra px-2.5 py-1 font-mono text-[9px] uppercase tracking-[0.14em] text-white">
                <Sparkles className="h-3 w-3" /> Populer
              </span>
            )}
            <p
              className={
                plan.highlight
                  ? "font-mono text-[10px] uppercase tracking-[0.2em] text-arena-cream/50"
                  : "font-mono text-[10px] uppercase tracking-[0.2em] text-arena-mute"
              }
            >
              {plan.name}
            </p>
            <p className="money mt-4 text-[2rem] font-medium leading-none">
              Rp {plan.price.toLocaleString("id-ID")}
            </p>
            <p
              className={
                plan.highlight
                  ? "mt-3 text-[13px] leading-relaxed text-arena-cream/60"
                  : "mt-3 text-[13px] leading-relaxed text-arena-mute"
              }
            >
              {plan.tagline}
            </p>

            <ul className="mt-6 flex-1 space-y-3">
              {plan.features.map((feature) => (
                <li key={feature} className="flex gap-2.5">
                  <Check
                    className={
                      plan.highlight
                        ? "mt-0.5 h-4 w-4 shrink-0 text-arena-sage"
                        : "mt-0.5 h-4 w-4 shrink-0 text-arena-terra"
                    }
                    strokeWidth={2}
                  />
                  <span
                    className={
                      plan.highlight
                        ? "text-[12.5px] leading-relaxed text-arena-cream/80"
                        : "text-[12.5px] leading-relaxed text-arena-ink/75"
                    }
                  >
                    {feature}
                  </span>
                </li>
              ))}
            </ul>

            <Link
              to="/organizer/buat-turnamen"
              search={{ paket: plan.key }}
              className={
                plan.highlight
                  ? "mt-7 inline-flex items-center justify-center rounded-lg bg-arena-cream px-5 py-3 text-[13.5px] font-medium text-arena-ink transition-colors hover:bg-white"
                  : "mt-7 inline-flex items-center justify-center rounded-lg bg-arena-terra px-5 py-3 text-[13.5px] font-medium text-white transition-colors hover:bg-[#AF3A32]"
              }
            >
              Pilih {plan.name}
            </Link>
          </div>
        ))}
      </section>

      <section className="mt-10 rounded-xl border border-arena-line bg-white p-6 md:p-8">
        <p className="eyebrow">Jalur reguler</p>
        <div className="mt-4 flex flex-col justify-between gap-4 md:flex-row md:items-center">
          <div>
            <p className="text-[15px] font-medium">Reguler · Rp 50.000 per turnamen</p>
            <p className="mt-1.5 max-w-lg text-[12.5px] leading-relaxed text-arena-mute">
              Tetap bisa menggelar turnamen tanpa biaya promosi. Tidak tampil di spotlight, tapi
              escrow, verifikasi admin, dan bracket otomatis tetap berjalan. Pool prize 8 tim Rp
              300.000 · 12 tim Rp 750.000.
            </p>
          </div>
          <Link
            to="/organizer/buat-turnamen"
            search={{ paket: "reguler" }}
            className="inline-flex shrink-0 items-center justify-center rounded-lg border border-arena-ink/15 px-5 py-3 text-[13px] font-medium transition-colors hover:border-arena-ink/35"
          >
            Mulai Reguler
          </Link>
        </div>
      </section>
    </div>
  );
}