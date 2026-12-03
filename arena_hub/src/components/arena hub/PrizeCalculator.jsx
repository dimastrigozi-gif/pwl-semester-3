import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { rupiah, splitPool } from "@/lib/format";

function MoneyField({ label, value, onChange }) {
  return (
    <div>
      <Label className="text-[12px]">{label}</Label>
      <div className="mt-1.5 flex h-11 items-center gap-1.5 rounded-lg border border-arena-line bg-white px-3 focus-within:border-arena-ink/40">
        <span className="font-mono text-[11px] text-arena-mute">Rp</span>
        <Input
          type="number"
          min={0}
          step={1000}
          value={value}
          onChange={(event) => onChange(Number(event.target.value || 0))}
          className="h-8 border-0 bg-transparent px-0 font-mono text-[13px] shadow-none focus-visible:ring-0"
        />
      </div>
      <p className="mt-1 text-[10.5px] text-arena-mute">{rupiah(value)}</p>
    </div>
  );
}

export default function PrizeCalculator({ scenario, slots, value, balanced, onChange, onReset }) {
  const totalIn = Number(value.entry_fee || 0) * Number(slots || 0);
  const pool =
    Number(value.prize_1 || 0) + Number(value.prize_2 || 0) + Number(value.prize_mvp || 0);
  const allocated = pool + Number(value.commission || 0);
  const diff = totalIn - allocated;
  const suggested = totalIn - pool;

  return (
    <div className="rounded-xl border border-arena-line bg-arena-cream/40 p-4 md:p-5">
      <div className="flex flex-wrap items-start justify-between gap-3">
        <div>
          <p className="font-mono text-[10px] uppercase tracking-[0.16em] text-arena-mute">
            Kalkulasi ekonomi
          </p>
          <p className="mt-1 text-[11.5px] leading-relaxed text-arena-mute">
            Skenario {slots} tim · tiket {rupiah(scenario.entry_fee)}. Nominal terisi otomatis,
            tetap bisa diubah manual.
          </p>
        </div>
        <button
          type="button"
          onClick={onReset}
          className="rounded-lg border border-arena-line bg-white px-3 py-1.5 text-[11.5px] font-medium text-arena-ink/70 transition-colors hover:border-arena-ink/25"
        >
          Pakai skenario
        </button>
      </div>

      <div className="mt-4 grid gap-3 sm:grid-cols-2">
        <MoneyField
          label="Harga tiket / tim"
          value={value.entry_fee}
          onChange={(next) => onChange("entry_fee", next)}
        />
        <MoneyField
          label="Komisi penyelenggara"
          value={value.commission}
          onChange={(next) => onChange("commission", next)}
        />
      </div>

      <div className="mt-4 rounded-lg border border-arena-line bg-white p-3.5">
        <div className="flex flex-wrap items-baseline justify-between gap-2">
          <div>
            <p className="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">
              Pool prize
            </p>
            <p className="money mt-0.5 text-[17px] font-medium">{rupiah(pool)}</p>
          </div>
          <button
            type="button"
            onClick={() => onChange("prizes", splitPool(pool))}
            className="text-[11px] font-medium text-arena-terra underline-offset-2 hover:underline"
          >
            Bagi ulang 50 / 30 / 20
          </button>
        </div>

        <div className="mt-3 grid gap-3 sm:grid-cols-3">
          <MoneyField
            label="Juara 1"
            value={value.prize_1}
            onChange={(next) => onChange("prize_1", next)}
          />
          <MoneyField
            label="Juara 2"
            value={value.prize_2}
            onChange={(next) => onChange("prize_2", next)}
          />
          <MoneyField
            label="MVP"
            value={value.prize_mvp}
            onChange={(next) => onChange("prize_mvp", next)}
          />
        </div>
      </div>

      <div className="mt-4 rounded-lg border border-arena-line bg-white p-3.5">
        <div className="flex items-baseline justify-between gap-3 text-[12px]">
          <span className="text-arena-mute">Total dana masuk ({slots} × tiket)</span>
          <span className="money">{rupiah(totalIn)}</span>
        </div>
        <div className="mt-1.5 flex items-baseline justify-between gap-3 text-[12px]">
          <span className="text-arena-mute">Hadiah + komisi</span>
          <span className="money">{rupiah(allocated)}</span>
        </div>

        <div className="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-arena-line pt-3">
          {balanced ? (
            <span className="inline-flex items-center gap-1.5 rounded-full bg-arena-sage/15 px-2.5 py-1 font-mono text-[9.5px] uppercase tracking-[0.12em] text-[#42664A]">
              <span className="h-1.5 w-1.5 rounded-full bg-arena-sage" />
              Alokasi seimbang
            </span>
          ) : (
            <>
              <span className="inline-flex items-center gap-1.5 rounded-full bg-arena-terra/10 px-2.5 py-1 font-mono text-[9.5px] uppercase tracking-[0.12em] text-[#9C322B]">
                <span className="h-1.5 w-1.5 rounded-full bg-arena-terra" />
                Selisih {rupiah(Math.abs(diff))}
              </span>
              {suggested >= 0 && (
                <button
                  type="button"
                  onClick={() => onChange("commission", suggested)}
                  className="text-[11.5px] font-medium text-arena-terra underline-offset-2 hover:underline"
                >
                  Seimbangkan otomatis
                </button>
              )}
            </>
          )}
        </div>
      </div>
    </div>
  );
}