import { Link } from "@tanstack/react-router";
import { ArrowUpRight } from "lucide-react";
import StatusBadge from "@/components/arenahub/StatusBadge";
import { GAMES, PACKAGES, formatDate, rupiah } from "@/lib/format";

export default function GridCard({ tournament }) {
  const game = GAMES[tournament.game] || GAMES.ML;
  const pkg = PACKAGES[tournament.package] || PACKAGES.reguler;
  const filled = Number(tournament.participants_count || 0);

  return (
    <Link
      to="/tournament/$id"
      params={{ id: tournament.id }}
      className="group flex items-center gap-4 rounded-xl border border-arena-line bg-white p-4 transition-all duration-300 hover:-translate-y-0.5 hover:border-arena-ink/15 hover:shadow-[0_22px_44px_-32px_rgba(44,38,34,0.55)]"
    >
      <div
        className="grid h-14 w-14 shrink-0 place-items-center rounded-lg font-mono text-[12px] font-semibold tracking-wide"
        style={{ backgroundColor: game.accent + "14", color: game.accent }}
      >
        {game.short}
      </div>

      <div className="min-w-0 flex-1">
        <div className="flex items-center gap-2">
          <h3 className="truncate text-[14.5px] font-medium text-arena-ink">{tournament.title}</h3>
          {tournament.package !== "reguler" && (
            <span className="shrink-0 rounded-full bg-arena-sand px-2 py-0.5 font-mono text-[9px] uppercase tracking-[0.12em] text-arena-ink/60">
              {pkg.label}
            </span>
          )}
        </div>
        <p className="mt-1 truncate font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-mute">
          {tournament.mode} · {filled}/{tournament.slots} tim · {formatDate(tournament.start_date)}
        </p>
        <div className="mt-2">
          <StatusBadge status={tournament.status} />
        </div>
      </div>

      <div className="hidden shrink-0 text-right sm:block">
        <p className="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">
          Pool prize
        </p>
        <p className="money text-[14px] font-medium">{rupiah(tournament.pool_prize)}</p>
      </div>

      <ArrowUpRight className="h-4 w-4 shrink-0 text-arena-mute transition-all duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 group-hover:text-arena-terra" />
    </Link>
  );
}