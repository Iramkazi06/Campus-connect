import { createFileRoute } from "@tanstack/react-router";
import { decideClaim, listPendingClaims, getLostItem, getFoundItem } from "@/lib/portalStore";
import { useState } from "react";
import { useCurrentUser } from "@/hooks/usePortal";
import { usePortalVersion } from "@/hooks/usePortalVersion";

export const Route = createFileRoute("/admin/claims")({
  component: AdminClaimsPage,
});

function AdminClaimsPage() {
  const user = useCurrentUser();
  usePortalVersion();
  const [error, setError] = useState<string | null>(null);

  if (!user || user.role !== "admin") {
    return (
      <div className="rounded-lg border bg-card p-6">
        <div className="text-sm">Forbidden.</div>
      </div>
    );
  }

  const rows = listPendingClaims();

  return (
    <div className="grid gap-4">
      <div className="flex items-center justify-between gap-3">
        <h1 className="text-xl font-semibold">Pending Claims</h1>
      </div>

      {error ? <div className="rounded-md border border-destructive/30 bg-destructive/10 p-3 text-sm">{error}</div> : null}

      <div className="overflow-hidden rounded-lg border bg-card">
        <div className="overflow-x-auto">
          <table className="w-full text-left text-sm">
            <thead className="bg-muted/40 text-muted-foreground">
              <tr>
                <th className="px-4 py-3 font-medium">Claim</th>
                <th className="px-4 py-3 font-medium">Item</th>
                <th className="px-4 py-3 font-medium">Proof</th>
                <th className="px-4 py-3 font-medium text-right">Decision</th>
              </tr>
            </thead>
            <tbody>
              {rows.length === 0 ? (
                <tr>
                  <td className="px-4 py-6 text-center text-muted-foreground" colSpan={4}>
                    No pending claims.
                  </td>
                </tr>
              ) : (
                rows.map((c) => {
                  const item = c.itemType === "lost" ? getLostItem(c.itemId) : getFoundItem(c.itemId);
                  return (
                    <tr key={c.id} className="border-t">
                      <td className="px-4 py-3">
                        <div className="font-medium">{c.id}</div>
                        <div className="text-xs text-muted-foreground">{new Date(c.createdAt).toLocaleString()}</div>
                      </td>
                      <td className="px-4 py-3">
                        <div className="font-medium">{item?.itemName ?? "Item"}</div>
                        <div className="text-xs text-muted-foreground">
                          {c.itemType} • {c.itemId}
                        </div>
                      </td>
                      <td className="px-4 py-3">
                        <div className="max-w-lg whitespace-pre-wrap text-sm">{c.proofDetails}</div>
                      </td>
                      <td className="px-4 py-3 text-right">
                        <div className="flex justify-end gap-2">
                          <button
                            type="button"
                            className="inline-flex h-9 items-center justify-center rounded-md bg-primary px-3 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                            onClick={() => {
                              setError(null);
                              try {
                                decideClaim({ adminId: user.id, claimId: c.id, decision: "approve" });
                              } catch (err) {
                                setError(err instanceof Error ? err.message : "Failed.");
                              }
                            }}
                          >
                            Approve
                          </button>
                          <button
                            type="button"
                            className="inline-flex h-9 items-center justify-center rounded-md border bg-background px-3 text-sm hover:bg-accent"
                            onClick={() => {
                              setError(null);
                              try {
                                decideClaim({ adminId: user.id, claimId: c.id, decision: "reject" });
                              } catch (err) {
                                setError(err instanceof Error ? err.message : "Failed.");
                              }
                            }}
                          >
                            Reject
                          </button>
                        </div>
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
