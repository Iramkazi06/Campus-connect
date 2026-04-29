import { createFileRoute, Link } from "@tanstack/react-router";
import { listClaimsForUser, getLostItem, getFoundItem } from "@/lib/portalStore";
import { useCurrentUser } from "@/hooks/usePortal";
import { usePortalVersion } from "@/hooks/usePortalVersion";

export const Route = createFileRoute("/claims")({
  component: MyClaimsPage,
});

function badgeClass(status: string) {
  if (status === "Approved") return "bg-green-600 text-white";
  if (status === "Rejected") return "bg-red-600 text-white";
  if (status === "Pending") return "bg-yellow-500 text-black";
  return "bg-muted text-foreground";
}

function MyClaimsPage() {
  const user = useCurrentUser();
  usePortalVersion();
  if (!user) {
    return (
      <div className="rounded-lg border bg-card p-6">
        <div className="text-sm">Please login to view your claims.</div>
        <div className="mt-3">
          <Link to="/auth/login" className="underline underline-offset-4">
            Login
          </Link>
        </div>
      </div>
    );
  }

  const rows = listClaimsForUser(user.id);

  return (
    <div className="grid gap-4">
      <div className="flex items-center justify-between gap-3">
        <h1 className="text-xl font-semibold">My Claims</h1>
        <Link to="/search" className="inline-flex h-10 items-center justify-center rounded-md border bg-background px-4 text-sm hover:bg-accent">
          Search Items
        </Link>
      </div>

      <div className="overflow-hidden rounded-lg border bg-card">
        <div className="overflow-x-auto">
          <table className="w-full text-left text-sm">
            <thead className="bg-muted/40 text-muted-foreground">
              <tr>
                <th className="px-4 py-3 font-medium">Item</th>
                <th className="px-4 py-3 font-medium">Type</th>
                <th className="px-4 py-3 font-medium">Submitted</th>
                <th className="px-4 py-3 font-medium">Status</th>
                <th className="px-4 py-3 font-medium text-right">Open</th>
              </tr>
            </thead>
            <tbody>
              {rows.length === 0 ? (
                <tr>
                  <td className="px-4 py-6 text-center text-muted-foreground" colSpan={5}>
                    No claims yet.
                  </td>
                </tr>
              ) : (
                rows.map((c) => {
                  const item = c.itemType === "lost" ? getLostItem(c.itemId) : getFoundItem(c.itemId);
                  const title = item?.itemName ?? "Item";
                  return (
                    <tr key={c.id} className="border-t">
                      <td className="px-4 py-3">
                        <div className="font-medium">{title}</div>
                        <div className="text-xs text-muted-foreground">{c.id}</div>
                      </td>
                      <td className="px-4 py-3">{c.itemType}</td>
                      <td className="px-4 py-3">{new Date(c.createdAt).toLocaleString()}</td>
                      <td className="px-4 py-3">
                        <span className={`rounded-full px-2 py-0.5 text-xs ${badgeClass(c.status)}`}>{c.status}</span>
                      </td>
                      <td className="px-4 py-3 text-right">
                        {c.itemType === "lost" ? (
                          <Link to="/lost/$itemId" params={{ itemId: c.itemId }} className="underline underline-offset-4">
                            View
                          </Link>
                        ) : (
                          <Link to="/found/$itemId" params={{ itemId: c.itemId }} className="underline underline-offset-4">
                            View
                          </Link>
                        )}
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
