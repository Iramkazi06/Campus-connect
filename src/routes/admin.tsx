import { createFileRoute, Link } from "@tanstack/react-router";
import { listFoundItems, listLostItems, listPendingClaims, listUsers } from "@/lib/portalStore";
import { useCurrentUser } from "@/hooks/usePortal";

export const Route = createFileRoute("/admin")({
  component: AdminDashboard,
});

function AdminDashboard() {
  const user = useCurrentUser();
  if (!user || user.role !== "admin") {
    return (
      <div className="rounded-lg border bg-card p-6">
        <div className="text-sm">Forbidden.</div>
      </div>
    );
  }

  const stats = {
    users: listUsers().length,
    lost: listLostItems().length,
    found: listFoundItems().length,
    pendingClaims: listPendingClaims().length,
  };

  return (
    <div className="grid gap-4">
      <div className="flex items-center justify-between gap-3">
        <h1 className="text-xl font-semibold">Admin Dashboard</h1>
        <div className="flex flex-wrap gap-2">
          <Link to="/admin/claims" className="inline-flex h-10 items-center justify-center rounded-md border bg-background px-4 text-sm hover:bg-accent">
            Review Claims
          </Link>
          <Link to="/admin/listings" className="inline-flex h-10 items-center justify-center rounded-md border bg-background px-4 text-sm hover:bg-accent">
            Manage Listings
          </Link>
          <Link to="/admin/users" className="inline-flex h-10 items-center justify-center rounded-md border bg-background px-4 text-sm hover:bg-accent">
            Manage Users
          </Link>
        </div>
      </div>

      <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <StatCard label="Users" value={stats.users} />
        <StatCard label="Lost Listings" value={stats.lost} />
        <StatCard label="Found Listings" value={stats.found} />
        <StatCard label="Pending Claims" value={stats.pendingClaims} />
      </div>
    </div>
  );
}

function StatCard({ label, value }: { label: string; value: number }) {
  return (
    <div className="rounded-lg border bg-card p-5">
      <div className="text-xs text-muted-foreground">{label}</div>
      <div className="mt-2 text-2xl font-semibold">{value}</div>
    </div>
  );
}
