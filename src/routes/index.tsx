import { Link, createFileRoute } from "@tanstack/react-router";
import { listFoundItems, listLostItems, listPendingClaims } from "@/lib/portalStore";
import { useCurrentUser } from "@/hooks/usePortal";
import { usePortalVersion } from "@/hooks/usePortalVersion";

export const Route = createFileRoute("/")({
  component: Index,
});

function Index() {
  const user = useCurrentUser();
  usePortalVersion();
  const lostOpen = listLostItems().filter((i) => i.status === "Open").length;
  const foundOpen = listFoundItems().filter((i) => i.status === "Open").length;
  const pendingClaims = listPendingClaims().length;

  return (
    <div className="grid gap-4 lg:grid-cols-3">
      <section className="rounded-lg border bg-card p-5 lg:col-span-2">
        <h1 className="text-2xl font-semibold tracking-tight">Lost &amp; Found Campus Portal</h1>
        <p className="mt-2 text-sm text-muted-foreground">
          Report lost and found items, search matches, and submit claims for admin approval.
        </p>
        <div className="mt-4 flex flex-wrap gap-2">
          <Link
            to="/lost/new"
            className="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
          >
            Report Lost Item
          </Link>
          <Link
            to="/found/new"
            className="inline-flex items-center justify-center rounded-md bg-secondary px-4 py-2 text-sm font-medium text-secondary-foreground transition-colors hover:bg-secondary/80"
          >
            Report Found Item
          </Link>
          <Link
            to="/search"
            className="inline-flex items-center justify-center rounded-md border border-input bg-background px-4 py-2 text-sm font-medium text-foreground transition-colors hover:bg-accent"
          >
            Search Items
          </Link>
        </div>

        <div className="mt-5 text-sm text-muted-foreground">
          {user ? (
            <span>
              Logged in as <span className="text-foreground">{user.name}</span>.
            </span>
          ) : (
            <span>
              Start by{" "}
              <Link to="/auth/register" className="underline underline-offset-4">
                creating an account
              </Link>
              . Demo admin: <span className="text-foreground">admin@campus.local</span> /{" "}
              <span className="text-foreground">Admin@123</span>
            </span>
          )}
        </div>
      </section>

      <aside className="rounded-lg border bg-card p-5">
        <h2 className="text-sm font-medium text-muted-foreground">Quick Stats</h2>
        <div className="mt-4 grid gap-3">
          <div className="flex items-center justify-between">
            <span className="text-sm">Lost (Open)</span>
            <span className="text-sm font-semibold">{lostOpen}</span>
          </div>
          <div className="flex items-center justify-between">
            <span className="text-sm">Found (Open)</span>
            <span className="text-sm font-semibold">{foundOpen}</span>
          </div>
          <div className="flex items-center justify-between">
            <span className="text-sm">Claims (Pending)</span>
            <span className="text-sm font-semibold">{pendingClaims}</span>
          </div>
        </div>
      </aside>
    </div>
  );
}
