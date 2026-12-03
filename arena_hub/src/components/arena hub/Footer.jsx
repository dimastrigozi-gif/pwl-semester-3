import { Link } from "@tanstack/react-router";

export default function Footer() {
  return (
    <footer className="mt-24 border-t border-arena-line bg-arena-cream">
      <div className="mx-auto grid max-w-6xl gap-10 px-5 py-14 md:grid-cols-[1.4fr_1fr_1fr] md:px-8">
        <div>
          <p className="font-heading text-lg font-semibold tracking-[-0.03em]">
            arena<span className="text-arena-terra">hub</span>
          </p>
          <p className="mt-3 max-w-xs text-[13px] leading-relaxed text-arena-mute">
            Panggung turnamen esports Indonesia. Dana hadiah disimpan utuh di kantong escrow,
            bracket diacak otomatis, verifikasi oleh admin.
          </p>
        </div>

        <div>
          <p className="eyebrow">Navigasi</p>
          <div className="mt-4 space-y-2.5 text-[13px] text-arena-ink/75">
            <Link to="/home" hash="turnamen" className="block hover:text-arena-terra">
              Turnamen
            </Link>
            <Link to="/tentang" className="block hover:text-arena-terra">
              Tentang
            </Link>
            <Link to="/paket-penyelenggara" className="block hover:text-arena-terra">
              Paket Penyelenggara
            </Link>
            <Link to="/organizer/buat-turnamen" className="block hover:text-arena-terra">
              Gelar Turnamen
            </Link>
          </div>
        </div>

        <div>
          <p className="eyebrow">Kontak</p>
          <div className="mt-4 space-y-2.5 text-[13px] text-arena-ink/75">
            <p>halo@arenahub.id</p>
            <p>Jakarta, Indonesia</p>
            <p className="text-arena-mute">Senin–Sabtu, 09.00–21.00 WIB</p>
          </div>
        </div>
      </div>

      <div className="border-t border-arena-line">
        <div className="mx-auto flex max-w-6xl flex-col gap-2 px-5 py-5 text-[11.5px] text-arena-mute md:flex-row md:items-center md:justify-between md:px-8">
          <p>© 2026 ArenaHub. Pay-per-tournament, tanpa langganan.</p>
          <p className="font-mono uppercase tracking-[0.16em]">Escrow · Verifikasi admin · Bracket otomatis</p>
        </div>
      </div>
    </footer>
  );
}