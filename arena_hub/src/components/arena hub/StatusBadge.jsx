import { STATUS } from "@/lib/format";
import { cn } from "@/lib/utils";

export default function StatusBadge({ status, className }) {
  const meta = STATUS[status] || STATUS.mencari_peserta;
  return (
    <span
      className={cn(
        "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 font-mono text-[10px] uppercase tracking-[0.12em]",
        meta.chip,
        className,
      )}
    >
      <span className={cn("h-1.5 w-1.5 rounded-full", meta.dot)} />
      {meta.label}
    </span>
  );
}