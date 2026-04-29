import { useEffect, useSyncExternalStore } from "react";
import { ensureSeed, seedPasswords, getCurrentUser, refreshDbFromStorage } from "@/lib/portalStore";

function subscribe(cb: () => void) {
  if (typeof window === "undefined") return () => {};
  const handler = () => cb();
  const storageHandler = () => refreshDbFromStorage();
  window.addEventListener("lf_portal_change", handler);
  window.addEventListener("storage", storageHandler);
  return () => {
    window.removeEventListener("lf_portal_change", handler);
    window.removeEventListener("storage", storageHandler);
  };
}

function getSnapshot() {
  return getCurrentUser() ?? null;
}

export function useCurrentUser() {
  // Seed once per browser profile
  useEffect(() => {
    ensureSeed();
    seedPasswords().catch(() => {});
  }, []);

  return useSyncExternalStore(subscribe, getSnapshot, () => null);
}
