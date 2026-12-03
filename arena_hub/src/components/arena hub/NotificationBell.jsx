import { useEffect, useState } from "react";
import { Bell } from "lucide-react";
import { base44 } from "@/api/base44Client";
import { useSession } from "@/lib/session";

const AUDIENCE = { admin: "admin", organizer: "penyelenggara", peserta: "peserta" };

export default function NotificationBell() {
  const { session } = useSession();
  const [open, setOpen] = useState(false);
  const [items, setItems] = useState([]);

  const audience = session ? AUDIENCE[session.role] || "peserta" : null;

  useEffect(() => {
    let alive = true;
    if (!session || !audience) {
      setItems([]);
      return undefined;
    }
    base44.entities.Notification.filter(
      { audience },
      { sort: "-created_date", limit: 20 },
    )
      .then((page) => {
        if (!alive) return;
        const list = (page.items ?? []).filter(
          (item) => !item.recipient_email || item.recipient_email === session.email,
        );
        setItems(list);
      })
      .catch(() => {});
    return () => {
      alive = false;
    };
  }, [session?.id, session?.email, audience, open]);

  if (!session) return null;

  const unread = items.filter((item) => !item.read).length;

  async function markRead(item) {
    if (item.read) return;
    setItems((prev) => prev.map((n) => (n.id === item.id ? { ...n, read: true } : n)));
    try {
      await base44.entities.Notification.update(item.id, { read: true });
    } catch {
      /* ignore */
    }
  }

  return (
    <div className="relative">
      <button
        type="button"
        onClick={() => setOpen((v) => !v)}
        className="relative grid h-9 w-9 place-items-center rounded-lg text-arena-ink/70 transition-colors hover:bg-arena-sand hover:text-arena-ink"
        aria-label="Notifikasi"
      >
        <Bell size={17} strokeWidth={1.8} />
        {unread > 0 && (
          <span className="absolute right-1.5 top-1.5 grid h-4 min-w-4 place-items-center rounded-full bg-arena-terra px-1 font-mono text-[8.5px] font-semibold text-white">
            {unread > 9 ? "9+" : unread}
          </span>
        )}
      </button>

      {open && (
        <>
          <div className="fixed inset-0 z-10" onClick={() => setOpen(false)} />
          <div className="absolute right-0 z-20 mt-2 w-80 overflow-hidden rounded-xl border border-arena-line bg-white shadow-[0_24px_60px_-30px_rgba(44,38,34,0.5)]">
            <p className="border-b border-arena-line px-4 py-3 font-mono text-[10px] uppercase tracking-[0.18em] text-arena-mute">
              Notifikasi
            </p>
            <div className="max-h-80 overflow-y-auto">
              {items.length === 0 && (
                <p className="px-4 py-6 text-center text-[12px] text-arena-mute">
                  Belum ada notifikasi untuk peran ini.
                </p>
              )}
              {items.map((item) => (
                <button
                  key={item.id}
                  type="button"
                  onClick={() => markRead(item)}
                  className="block w-full border-b border-arena-line/70 px-4 py-3 text-left transition-colors last:border-0 hover:bg-arena-cream/60"
                >
                  <span className="flex items-start gap-2">
                    {!item.read && (
                      <span className="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-arena-terra" />
                    )}
                    <span className="min-w-0">
                      <span className="block text-[12.5px] font-medium text-arena-ink">
                        {item.title}
                      </span>
                      <span className="mt-0.5 block text-[11.5px] leading-relaxed text-arena-mute">
                        {item.message}
                      </span>
                    </span>
                  </span>
                </button>
              ))}
            </div>
          </div>
        </>
      )}
    </div>
  );
}