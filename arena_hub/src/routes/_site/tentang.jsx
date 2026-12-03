import { createFileRoute, Link } from "@tanstack/react-router";
import { ArrowUpRight, HeartHandshake, ShieldCheck, Users } from "lucide-react";

export const Route = createFileRoute("/_site/tentang")({
  head: () => ({
    meta: [
      { title: "Tentang ArenaHub — panggung turnamen esports Indonesia" },
      {
        name: "description",
        content:
          "ArenaHub dibangun untuk komunitas esports di seluruh Indonesia: turnamen rapi, escrow aman, dan hadiah yang benar-benar sampai ke juara.",
      },
    ],
  }),
  component: AboutPage,
});

const VALUES = [
  {
    icon: ShieldCheck,
    title: "Uang hadiah tidak dipegang tangan pribadi",
    body: "Biaya pendaftaran masuk kantong escrow ArenaHub. Admin baru mencairkan setelah juara ditetapkan, langsung ke e-wallet penerima.",
  },
  {
    icon: Users,
    title: "Dibuat bersama komunitas",
    body: "Kami bekerja dengan penyelenggara komunitas esports di seluruh Indonesia, dari liga kampus sampai turnamen RT.",
  },
  {
    icon: HeartHandshake,
    title: "Transparan sejak awal",
    body: "Biaya platform terlihat sebelum kamu bayar. Tidak ada potongan diam-diam dari pool prize peserta.",
  },
];

function AboutPage() {
  return (
    <div className="mx-auto max-w-5xl px-5 md:px-8">
      <section className="pt-14 md:pt-20">
        <p className="eyebrow">Tentang ArenaHub</p>
        <h1 className="mt-4 max-w-2xl text-[2.4rem] font-semibold leading-[1.05] tracking-[-0.035em] md:text-[3.2rem]">
          Turnamen esports seharusnya tidak bikin panik.
        </h1>
        <p className="mt-6 max-w-xl text-[14.5px] leading-relaxed text-arena-mute">
          Selama ini menggelar turnamen berarti menagih uang ke puluhan orang, mencatat manual di
          spreadsheet, lalu berdebat soal siapa lawan siapa. ArenaHub merapikan semuanya: satu
          halaman turnamen, satu kantong dana, satu bracket yang diacak sekali klik.
        </p>
      </section>

      <section className="mt-14 grid gap-3.5 md:grid-cols-3">
        {VALUES.map((value) => (
          <div key={value.title} className="rounded-xl border border-arena-line bg-white p-6">
            <value.icon className="h-5 w-5 text-arena-terra" strokeWidth={1.6} />
            <h2 className="mt-4 text-[14.5px] font-medium leading-snug">{value.title}</h2>
            <p className="mt-2 text-[12.5px] leading-relaxed text-arena-mute">{value.body}</p>
          </div>
        ))}
      </section>

      <section className="mt-16 rounded-xl border border-arena-line bg-white p-7 md:p-10">
        <p className="eyebrow">Cara kerja escrow</p>
        <div className="mt-6 grid gap-8 md:grid-cols-3">
          {[
            {
              step: "01",
              title: "Peserta mendaftar",
              body: "Biaya pendaftaran dibayar ke kantong virtual turnamen, bukan ke rekening pribadi penyelenggara.",
            },
            {
              step: "02",
              title: "Admin mengunci dana",
              body: "Dana ditahan selama turnamen berjalan. Penyelenggara bisa melihat saldo, tapi tidak bisa menariknya.",
            },
            {
              step: "03",
              title: "Hadiah dicairkan",
              body: "Setelah juara ditetapkan, admin mencairkan 100% pool prize ke e-wallet juara.",
            },
          ].map((item) => (
            <div key={item.step}>
              <p className="money text-[11px] tracking-[0.2em] text-arena-terra">{item.step}</p>
              <p className="mt-2 text-[14px] font-medium">{item.title}</p>
              <p className="mt-1.5 text-[12.5px] leading-relaxed text-arena-mute">{item.body}</p>
            </div>
          ))}
        </div>
      </section>

      <section className="mt-16 grid gap-8 border-t border-arena-line pt-10 md:grid-cols-2">
        <div>
          <h2 className="text-[1.6rem] font-semibold tracking-[-0.03em]">Untuk siapa?</h2>
          <p className="mt-3 text-[13.5px] leading-relaxed text-arena-mute">
            Komunitas esports di seluruh Indonesia: liga kampus, komunitas Discord, kafe game,
            sampai penyelenggara yang ingin naik kelas dari turnamen grup chat ke turnamen resmi.
          </p>
        </div>
        <div>
          <h2 className="text-[1.6rem] font-semibold tracking-[-0.03em]">Game yang didukung</h2>
          <p className="mt-3 text-[13.5px] leading-relaxed text-arena-mute">
            Mobile Legends (1v1, 5v5), Valorant (5v5), dan eFootball (1v1, 2v2). Format bracket
            selalu sistem gugur dengan upper dan lower bracket.
          </p>
        </div>
      </section>

      <section className="mt-14 flex flex-col items-start justify-between gap-5 rounded-xl bg-arena-ink px-7 py-10 md:flex-row md:items-center md:px-10">
        <div>
          <p className="font-mono text-[10px] uppercase tracking-[0.2em] text-arena-cream/50">
            Siap jadi mitra
          </p>
          <h2 className="mt-2 max-w-md text-[1.6rem] font-semibold leading-tight text-arena-cream">
            Bawa komunitasmu ke ArenaHub.
          </h2>
        </div>
        <Link
          to="/paket-penyelenggara"
          className="inline-flex items-center gap-2 rounded-lg bg-arena-cream px-5 py-3 text-[13.5px] font-medium text-arena-ink transition-colors hover:bg-white"
        >
          Lihat Paket Penyelenggara
          <ArrowUpRight className="h-4 w-4" />
        </Link>
      </section>
    </div>
  );
}