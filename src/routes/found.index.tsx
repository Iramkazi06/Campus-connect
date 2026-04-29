import { createFileRoute, Link } from "@tanstack/react-router";
import { listCategories, listFoundItems } from "@/lib/portalStore";
import { usePortalVersion } from "@/hooks/usePortalVersion";

export const Route = createFileRoute("/found/")({
  component: FoundListPage,
});

function FoundListPage() {
  usePortalVersion();
  const categories = listCategories();
  const catById = new Map(categories.map((c) => [c.id, c.name] as const));
  const rows = listFoundItems();

  return (
    <div className="grid gap-4">
      <div className="flex items-center justify-between gap-3">
        <h1 className="text-xl font-semibold">Found Items</h1>
        <Link
          to="/found/new"
          className="inline-flex h-10 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90"
        >
          Add Found Item
        </Link>
      </div>

      <div className="overflow-hidden rounded-lg border bg-card">
        <div className="overflow-x-auto">
          <table className="w-full text-left text-sm">
            <thead className="bg-muted/40 text-muted-foreground">
              <tr>
                <th className="px-4 py-3 font-medium">Item</th>
                <th className="px-4 py-3 font-medium">Category</th>
                <th className="px-4 py-3 font-medium">Date</th>
                <th className="px-4 py-3 font-medium">Location</th>
                <th className="px-4 py-3 font-medium">Status</th>
                <th className="px-4 py-3 font-medium text-right">Action</th>
              </tr>
            </thead>
            <tbody>
              {rows.length === 0 ? (
                <tr>
                  <td className="px-4 py-6 text-center text-muted-foreground" colSpan={6}>
                    No found items yet.
                  </td>
                </tr>
              ) : (
                rows.map((r) => (
                  <tr key={r.id} className="border-t">
                    <td className="px-4 py-3">
                      <div className="flex items-center gap-3">
                        <div className="h-10 w-10 overflow-hidden rounded-md border bg-background">
                          {r.imageDataUrl ? (
                            <img src={r.imageDataUrl} alt="" className="h-full w-full object-cover" />
                          ) : null}
                        </div>
                        <div className="font-medium">{r.itemName}</div>
                      </div>
                    </td>
                    <td className="px-4 py-3">{catById.get(r.categoryId) ?? "—"}</td>
                    <td className="px-4 py-3">{r.date}</td>
                    <td className="px-4 py-3">{r.location}</td>
                    <td className="px-4 py-3">
                      <span className="rounded-full border px-2 py-0.5 text-xs">{r.status}</span>
                    </td>
                    <td className="px-4 py-3 text-right">
                      <Link to="/found/$itemId" params={{ itemId: r.id }} className="underline underline-offset-4">
                        View
                      </Link>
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

