import { useSyncExternalStore } from "react";
import { portalSubscribe, portalSnapshotVersion } from "@/lib/portalStore";

export function usePortalVersion() {
  // Re-render components that read from the portal store when data changes.
  return useSyncExternalStore(portalSubscribe, portalSnapshotVersion, () => "");
}

