import { Link } from "@tanstack/react-router";
import { ArrowUpRight } from "lucide-react";
import { Image } from "@/components/ui/image";
import { GAMES, PACKAGES, rupiah } from "@/lib/format";

export default function PosterCard({ tournament, index = 0 }) {
  const game = GAMES[tournament.game] || GAMES.ML;
  const pkg = PACKAGES[tournament.package] || PACKAGES.reguler;

  return (
    <Link
      to="/tournament/$id"
      params={{ id: tournament.id }}
      className="group relative block w-[248px] shrink-0 snap-start overflow-hidden rounded-xl bg-arena-ink sm:w-[286px]"
    >
      <div className="relative aspect-[3/4] w-full">
        {tournament.poster_url ? (
          <Image
            src={tournament.poster_url}
            alt={tournament.title}
            className="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.05]"
            fittingType="fill"
          />
        ) : (
          <div className="h-full w-full bg-arena-ink" />
        )}

        <div className="absolute inset-0 bg-gradient-to-t from-[#171310] via-[#171310]/35 to-transparent" />

        <div className="absolute inset-x-0 top-0 flex items-start justify-between p-4">
          <span className="rounded-full border border-white/25 bg-white/10 px-2.5 py-1 font-mono text-[9.5px] uppercase tracking-[0.16em] text-white/90 backdrop-blur">
            {pkg.label}
          </span>
          <span className="font-mono text-[10px] tracking-[0.14em] text-white/45">
            {String(index + 1).padStart(2, "0")}
          </span>
        </div>

        <div className="absolute inset-x-0 bottom-0 p-4">
          <p className="font-mono text-[10px] uppercase tracking-[0.18em] text-white/60">
            {game.name} · {tournament.mode}
          </p>
          <h3 className="mt-1.5 font-heading text-[19px] font-semibold leading-snug text-white">
            {tournament.title}
          </h3>
          <div className="mt-3 flex items-end justify-between">
            <div>
              <p className="font-mono text-[9.5px] uppercase tracking-[0.16em] text-white/50">
                Pool prize
              </p>
              <p className="money text-[15px] font-medium text-white">
                {rupiah(tournament.pool_prize)}
              </p>
            </div>
            <span className="inline-flex items-center gap-1 rounded-lg bg-white px-3 py-2 text-[11.5px] font-medium text-arena-ink transition-all duration-300 group-hover:bg-arena-terra group-hover:text-white">
              Lihat Detail
              <ArrowUpRight className="h-3.5 w-3.5" />
            </span>
          </div>
        </div>
      </div>
    </Link>
  );
}