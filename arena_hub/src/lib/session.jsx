import { createContext, useContext, useEffect, useMemo, useState } from "react";
import { base44 } from "@/api/base44Client";
import { useAuth } from "@/lib/AuthContext";

const DEMO_PERSONAS = {
  admin: {
    id: "demo-admin",
    name: "Rangga Prasetya",
    email: "admin@arenahub.id",
    role: "admin",
    label: "Super Admin",
  },
  organizer: {
    id: "demo-organizer",
    name: "Nadia Kusuma",
    email: "user@arenahub.id",
    role: "organizer",
    label: "Penyelenggara",
  },
  peserta: {
    id: "demo-peserta",
    name: "Bagas Wirawan",
    email: "peserta@arenahub.id",
    role: "peserta",
    label: "Peserta",
  },
};

const STORAGE_KEY = "arenahub.persona";

const SessionContext = createContext({
  session: null,
  isReady: false,
  isDemo: false,
  signInDemo: () => {},
  signOut: () => {},
});

export function DemoSessionProvider({ children }) {
  const { user } = useAuth();
  const [persona, setPersona] = useState(null);
  const [loaded, setLoaded] = useState(false);

  useEffect(() => {
    try {
      const stored = window.localStorage.getItem(STORAGE_KEY);
      if (stored && DEMO_PERSONAS[stored]) setPersona(stored);
    } catch {
      /* ignore */
    }
    setLoaded(true);
  }, []);

  const value = useMemo(() => {
    let session = null;
    if (persona) {
      session = { ...DEMO_PERSONAS[persona], demo: true };
    } else if (user) {
      session = {
        id: user.id,
        name: user.full_name || user.email,
        email: user.email,
        role: user.role === "admin" ? "admin" : "organizer",
        label: user.role === "admin" ? "Super Admin" : "Penyelenggara",
        demo: false,
      };
    }

    return {
      session,
      isReady: loaded,
      isDemo: Boolean(persona),
      signInDemo: (key) => {
        if (!DEMO_PERSONAS[key]) return;
        try {
          window.localStorage.setItem(STORAGE_KEY, key);
        } catch {
          /* ignore */
        }
        setPersona(key);
      },
      signOut: async () => {
        try {
          window.localStorage.removeItem(STORAGE_KEY);
        } catch {
          /* ignore */
        }
        setPersona(null);
        if (!persona && user) {
          await base44.auth.logout();
        }
      },
    };
  }, [persona, user, loaded]);

  return <SessionContext.Provider value={value}>{children}</SessionContext.Provider>;
}

export function useSession() {
  return useContext(SessionContext);
}

export { DEMO_PERSONAS };