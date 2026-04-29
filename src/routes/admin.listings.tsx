import { createFileRoute, Link } from "@tanstack/react-router";
import { deleteListing, listCategories, listFoundItems, listLostItems } from "@/lib/portalStore";
import { useState } from "react";
import { useCurrentUser } from "@/hooks/usePortal";
import { usePortalVersion } from "@/hooks/usePortalVersion";

export const Route = createFileRoute("/admin/listings")({
  component: AdminListingsPage,
});

function AdminListingsPage() {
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

  const categories = listCategories();
  const catById = new Map(categories.map((c) => [c.id, c.name] as const));
  const lost = listLostItems().map((i) => ({ ...i, itemType: "lost" as const }));
  const found = listFoundItems().map((i) => ({ ...i, itemType: "found" as const }));
  const rows = [...lost, ...found].sort((a, b) => (a.createdAt < b.createdAt ? 1 : -1));

  return (
    <div className="grid gap-4">
      <div className="flex items-center justify-between gap-3">
        <h1 className="text-xl font-semibold">Listings</h1>
      </div>
      {error ? <div className="rounded-md border border-destructive/30 bg-destructive/10 p-3 text-sm">{error}</div> : null}

      <div className="overflow-hidden rounded-lg border bg-card">
        <div className="overflow-x-auto">
          <table className="w-full text-left text-sm">
            <thead className="bg-muted/40 text-muted-foreground">
              <tr>
                <th className="px-4 py-3 font-medium">Item</th>
                <th className="px-4 py-3 font-medium">Type</th>
                <th className="px-4 py-3 font-medium">Category</th>
                <th className="px-4 py-3 font-medium">Status</th>
                <th className="px-4 py-3 font-medium text-right">Action</th>
              </tr>
            </thead>
            <tbody>
              {rows.length === 0 ? (
                <tr>
                  <td className="px-4 py-6 text-center text-muted-foreground" colSpan={5}>
                    No listings.
                  </td>
                </tr>
              ) : (
                rows.map((r) => (
                  <tr key={`${r.itemType}:${r.id}`} className="border-t">
                    <td className="px-4 py-3">
                      <div className="flex items-center gap-3">
                        <div className="h-10 w-10 overflow-hidden rounded-md border bg-background">
                          {r.imageDataUrl ? <img src={r.imageDataUrl} alt="" className="h-full w-full object-cover" /> : null}
                        </div>
                        <div className="font-medium">{r.itemName}</div>
                      </div>
                    </td>
                    <td className="px-4 py-3">{r.itemType}</td>
                    <td className="px-4 py-3">{catById.get(r.categoryId) ?? "—"}</td>
                    <td className="px-4 py-3">{r.status}</td>
                    <td className="px-4 py-3 text-right">
                      <div className="flex justify-end gap-3">
                        <Link
                          to={r.itemType === "lost" ? "/lost/$itemId" : "/found/$itemId"}
                          params={{ itemId: r.id }}
                          className="underline underline-offset-4"
                        >
                          View
                        </Link>
                        <button
                          type="button"
                          className="text-sm text-destructive underline underline-offset-4"
                          onClick={() => {
                            setError(null);
                            try {
                              deleteListing({ adminId: user.id, itemType: r.itemType, itemId: r.id });
                            } catch (err) {
                              setError(err instanceof Error ? err.message : "Failed.");
                            }
                          }}
                        >
                          Delete
                        </button>
                      </div>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
