import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowRight, ArrowUpRight, ShieldCheck, Swords, Trophy } from "lucide-react";
import GridCard from "@/components/arenahub/GridCard";
import PosterCard from "@/components/arenahub/PosterCard";
import { Image } from "@/components/ui/image";
import { listTournaments, useAsync } from "@/lib/arena";
import { GAME_POSTERS, compactRupiah } from "@/lib/format";

export const Route = createFileRoute("/_site/home")({
  head: () => ({
    meta: [
      { title: "ArenaHub — Turnamen esports yang dikelola rapi" },
      {
        name: "description",
        content:
          "Jelajahi turnamen Mobile Legends, Valorant, dan eFootball dari seluruh Indonesia. Gelar turnamen sendiri dengan escrow aman dan bracket otomatis.",
      },
    ],
  }),
  component: HomePage,
});

function HomePage() {
  const { data, loading } = useAsync(() => listTournaments({}, 60), []);
  const tournaments = (data || []).filter((t) => t.status !== "menunggu_verifikasi" && !["prapatan fc cup valorant", "go home"].includes(t.title));
  const spotlight = tournaments.filter((t) => t.is_spotlight && t.poster_url).slice(0, 6);
  const heroPosters = spotlight.length
    ? spotlight.map((t) => t.poster_url)
    : [GAME_POSTERS.ML, GAME_POSTERS.VAL];

  const scrollToTournaments = () => {
    document.getElementById("turnamen")?.scrollIntoView({ behavior: "smooth", block: "start" });
  };

  return (
    <div>
      <section className="relative overflow-hidden">
        <div className="pointer-events-none absolute -right-40 top-0 h-[520px] w-[520px] rounded-full bg-arena-terra/10 blur-3xl" />
        <div className="mx-auto max-w-6xl px-5 pb-16 pt-14 md:px-8 md:pb-24 md:pt-20">
          <div className="grid items-center gap-14 md:grid-cols-[1.05fr_0.95fr]">
            <div className="fade-up">
              <span className="inline-flex items-center gap-2 rounded-full border border-arena-line bg-white/70 px-3 py-1.5">
                <span className="h-1.5 w-1.5 rounded-full bg-arena-sage" />
                <span className="font-mono text-[10px] uppercase tracking-[0.18em] text-arena-ink/60">
                  Turnamen esports · Seluruh Indonesia
                </span>
              </span>

              <h1 className="mt-6 text-[2.6rem] font-semibold leading-[1.03] tracking-[-0.035em] md:text-[3.6rem]">
                Turnamen yang dikelola
                <br className="hidden sm:block" /> seperti liga sungguhan.
              </h1>

              <p className="mt-6 max-w-md text-[14.5px] leading-relaxed text-arena-mute">
                Gelar turnamen Mobile Legends, Valorant, dan eFootball dalam hitungan menit. Dana
                pendaftaran disimpan utuh di escrow, bracket diacak otomatis, setiap turnamen
                diverifikasi admin.
              </p>

              <div className="mt-8 flex flex-wrap items-center gap-3">
                <button
                  type="button"
                  onClick={scrollToTournaments}
                  className="inline-flex items-center gap-2 rounded-lg bg-arena-terra px-5 py-3 text-[13.5px] font-medium text-white transition-all duration-300 hover:bg-[#AF3A32] hover:shadow-[0_16px_30px_-16px_rgba(196,69,60,0.7)]"
                >
                  Jelajahi Turnamen
                  <ArrowRight className="h-4 w-4" />
                </button>
                <Link
                  to="/organizer/buat-turnamen"
                  className="inline-flex items-center gap-2 rounded-lg border border-arena-ink/15 bg-white px-5 py-3 text-[13.5px] font-medium text-arena-ink transition-colors hover:border-arena-ink/30"
                >
                  Gelar Turnamen
                </Link>
              </div>

              <div className="mt-10 flex flex-wrap gap-x-10 gap-y-4 border-t border-arena-line pt-6">
                <Stat value={`${tournaments.length}`} label="Turnamen terdaftar" />
                <Stat
                  value={compactRupiah(
                    tournaments.reduce((sum, t) => sum + Number(t.pool_prize || 0), 0),
                  )}
                  label="Total pool prize"
                />
                <Stat
                  value={`${tournaments.reduce((sum, t) => sum + Number(t.participants_count || 0), 0)}`}
                  label="Tim bertanding"
                />
              </div>
            </div>

            <div className="relative mx-auto hidden w-full max-w-sm md:block">
              <div className="relative z-0 ml-auto w-[74%] -rotate-[4deg] overflow-hidden rounded-xl border border-white/60 shadow-[0_50px_90px_-45px_rgba(44,38,34,0.65)]">
                <div className="aspect-[3/4]">
                  <Image
                    src={heroPosters[0]}
                    alt="Poster turnamen"
                    className="h-full w-full object-cover"
                    fittingType="fill"
                  />
                </div>
              </div>
              <div className="relative -mt-28 ml-2 w-[58%] rotate-[5deg] overflow-hidden rounded-xl border-[6px] border-arena-cream shadow-[0_30px_60px_-30px_rgba(44,38,34,0.6)]">
                <div className="aspect-[3/4]">
                  <Image
                    src={heroPosters[1] || GAME_POSTERS.VAL}
                    alt="Poster turnamen"
                    className="h-full w-full object-cover"
                    fittingType="fill"
                  />
                </div>
              </div>
              <div className="relative -mt-40 ml-auto w-[62%] rounded-xl border border-arena-line bg-white/95 px-4 py-3 shadow-[0_24px_50px_-30px_rgba(44,38,34,0.5)] backdrop-blur">
                <p className="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">
                  Escrow terkunci
                </p>
                <p className="money mt-1 text-lg font-medium">{compactRupiah(4850000)}</p>
                <p className="mt-1 text-[11px] text-arena-mute">
                  Dana hadiah aman sampai juara ditetapkan.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section id="turnamen" className="scroll-mt-20">
        <div className="mx-auto max-w-6xl px-5 md:px-8">
          <div className="flex items-end justify-between gap-4">
            <div>
              <p className="eyebrow">Turnamen Paling Dicari</p>
              <h2 className="mt-2 text-[1.75rem] font-semibold tracking-[-0.03em] md:text-[2rem]">
                Paling dicari pekan ini
              </h2>
            </div>
            <span className="hidden font-mono text-[10px] uppercase tracking-[0.16em] text-arena-mute md:block">
              Geser →
            </span>
          </div>

          <div className="no-scrollbar mt-7 flex gap-5 overflow-x-auto pb-3">
            {loading &&
              Array.from({ length: 4 }).map((_, i) => (
                <div
                  key={i}
                  className="aspect-[3/4] w-[248px] shrink-0 animate-pulse rounded-xl bg-arena-sand sm:w-[286px]"
                />
              ))}
            {!loading &&
              spotlight.map((t, i) => <PosterCard key={t.id} tournament={t} index={i} />)}
            {!loading && spotlight.length === 0 && (
              <p className="rounded-xl border border-dashed border-arena-line p-6 text-[12.5px] text-arena-mute">
                Belum ada turnamen spotlight. Pilih paket Promosi atau Premium untuk tampil di sini.
              </p>
            )}
          </div>
        </div>
      </section>

      <section className="mx-auto mt-20 max-w-6xl px-5 md:px-8">
        <div className="flex flex-wrap items-end justify-between gap-4">
          <div>
            <p className="eyebrow">Semua Turnamen</p>
            <h2 className="mt-2 text-[1.75rem] font-semibold tracking-[-0.03em] md:text-[2.1rem]">
              Jadwal yang sedang dibuka
            </h2>
          </div>
          <p className="max-w-xs text-[12.5px] leading-relaxed text-arena-mute">
            Setiap turnamen melewati verifikasi admin sebelum tayang. Pendaftaran dibuka sampai
            kuota tim penuh.
          </p>
        </div>

        <div className="mt-7 grid gap-3.5 md:grid-cols-2">
          {loading &&
            Array.from({ length: 6 }).map((_, i) => (
              <div key={i} className="h-[104px] animate-pulse rounded-xl bg-arena-sand" />
            ))}
          {!loading && tournaments.map((t) => <GridCard key={t.id} tournament={t} />)}
        </div>
      </section>

      <section className="mx-auto mt-20 max-w-6xl px-5 md:px-8">
        <div className="grid gap-px overflow-hidden rounded-xl border border-arena-line bg-arena-line md:grid-cols-3">
          {[
            {
              icon: ShieldCheck,
              title: "Escrow 100% utuh",
              body: "Uang pendaftaran masuk kantong virtual. Admin mencairkan hadiah ke e-wallet juara.",
            },
            {
              icon: Swords,
              title: "Bracket otomatis",
              body: "Kuota penuh, bracket diacak sekali klik. Upper dan lower bracket langsung terbentuk.",
            },
            {
              icon: Trophy,
              title: "Tanpa langganan",
              body: "Bayar per turnamen. Reguler Rp 50.000, Promosi Rp 500.000, Premium Rp 2.000.000.",
            },
          ].map((item) => (
            <div key={item.title} className="bg-white p-6">
              <item.icon className="h-5 w-5 text-arena-terra" strokeWidth={1.6} />
              <p className="mt-4 text-[14px] font-medium">{item.title}</p>
              <p className="mt-1.5 text-[12.5px] leading-relaxed text-arena-mute">{item.body}</p>
            </div>
          ))}
        </div>
      </section>

      <section className="mx-auto mt-20 max-w-6xl px-5 md:px-8">
        <div className="relative overflow-hidden rounded-xl bg-arena-ink px-7 py-12 md:px-14 md:py-16">
          <div className="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-arena-terra/25 blur-3xl" />
          <div className="relative flex flex-col items-start justify-between gap-8 md:flex-row md:items-center">
            <div>
              <p className="font-mono text-[10px] uppercase tracking-[0.2em] text-arena-cream/50">
                Untuk penyelenggara & komunitas
              </p>
              <h2 className="mt-3 max-w-lg text-[1.9rem] font-semibold leading-tight text-arena-cream md:text-[2.4rem]">
                Punya komunitas? Gelar turnamen malam ini juga.
              </h2>
              <p className="mt-3 max-w-md text-[13.5px] leading-relaxed text-arena-cream/60">
                Isi detail, bayar biaya platform, turnamen tayang setelah diverifikasi. Hadiah
                peserta dipegang escrow, bukan rekening pribadi.
              </p>
            </div>
            <Link
              to="/paket-penyelenggara"
              className="inline-flex shrink-0 items-center gap-2 rounded-lg bg-arena-cream px-5 py-3 text-[13.5px] font-medium text-arena-ink transition-colors hover:bg-white"
            >
              Lihat Paket
              <ArrowUpRight className="h-4 w-4" />
            </Link>
          </div>
        </div>
      </section>
    </div>
  );
}

function Stat({ value, label }) {
  return (
    <div>
      <p className="money text-[19px] font-medium">{value}</p>
      <p className="mt-0.5 font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">
        {label}
      </p>
    </div>
  );
}