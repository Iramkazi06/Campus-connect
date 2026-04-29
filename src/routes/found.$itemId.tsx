import { createFileRoute, Link } from "@tanstack/react-router";
import { getFoundItem, listCategories } from "@/lib/portalStore";
import { useCurrentUser } from "@/hooks/usePortal";
import { usePortalVersion } from "@/hooks/usePortalVersion";

export const Route = createFileRoute("/found/$itemId")({
  component: FoundViewPage,
});

function FoundViewPage() {
  usePortalVersion();
  const { itemId } = Route.useParams();
  const user = useCurrentUser();
  const item = getFoundItem(itemId);
  const catById = new Map(listCategories().map((c) => [c.id, c.name] as const));

  if (!item) {
    return (
      <div className="rounded-lg border bg-card p-6">
        <div className="text-sm text-muted-foreground">Found item not found.</div>
      </div>
    );
  }

  return (
    <div className="grid gap-4 lg:grid-cols-3">
      <section className="rounded-lg border bg-card p-5 lg:col-span-2">
        <div className="flex items-start justify-between gap-3">
          <div>
            <h1 className="text-xl font-semibold">{item.itemName}</h1>
            <div className="mt-1 text-sm text-muted-foreground">{catById.get(item.categoryId) ?? "—"}</div>
          </div>
          <span className="rounded-full border px-2 py-0.5 text-xs">{item.status}</span>
        </div>

        <div className="mt-4 grid gap-3 sm:grid-cols-2">
          <div>
            <div className="text-xs text-muted-foreground">Date</div>
            <div className="text-sm">{item.date}</div>
          </div>
          <div>
            <div className="text-xs text-muted-foreground">Location</div>
            <div className="text-sm">{item.location}</div>
          </div>
          <div className="sm:col-span-2">
            <div className="text-xs text-muted-foreground">Description</div>
            <div className="text-sm whitespace-pre-wrap">{item.description}</div>
          </div>
        </div>

        <div className="mt-5 flex flex-wrap gap-2">
          <Link to="/found" className="inline-flex h-10 items-center justify-center rounded-md border bg-background px-4 text-sm hover:bg-accent">
            Back
          </Link>
          <Link
            to="/claim"
            search={{ type: "found", id: item.id }}
            className="inline-flex h-10 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90"
          >
            Claim This Item
          </Link>
        </div>
        {!user ? <div className="mt-3 text-xs text-muted-foreground">Login is required to submit a claim.</div> : null}
      </section>

      <aside className="rounded-lg border bg-card p-5">
        <div className="text-sm font-medium">Photo</div>
        <div className="mt-3 overflow-hidden rounded-md border bg-background">
          {item.imageDataUrl ? (
            <img src={item.imageDataUrl} alt="" className="h-56 w-full object-cover" />
          ) : (
            <div className="flex h-56 items-center justify-center text-sm text-muted-foreground">No image</div>
          )}
        </div>
      </aside>
    </div>
  );
}
