import { createFileRoute, Link, useNavigate } from "@tanstack/react-router";
import { useState } from "react";
import { createClaim, getFoundItem, getLostItem, listCategories } from "@/lib/portalStore";
import { useCurrentUser } from "@/hooks/usePortal";
import { usePortalVersion } from "@/hooks/usePortalVersion";

export const Route = createFileRoute("/claim")({
  component: ClaimCreatePage,
  validateSearch: (search: Record<string, unknown>) => {
    const type = (search.type as string) ?? "";
    const id = (search.id as string) ?? "";
    return { type, id };
  },
});

function ClaimCreatePage() {
  const navigate = useNavigate();
  const { type, id } = Route.useSearch();
  const user = useCurrentUser();
  usePortalVersion();
  const categories = listCategories();
  const catById = new Map(categories.map((c) => [c.id, c.name] as const));

  const itemType = type === "lost" || type === "found" ? type : null;
  const item = itemType === "lost" ? getLostItem(id) : itemType === "found" ? getFoundItem(id) : undefined;

  const [proofDetails, setProofDetails] = useState("");
  const [error, setError] = useState<string | null>(null);
  const [busy, setBusy] = useState(false);

  if (!itemType || !item) {
    return (
      <div className="rounded-lg border bg-card p-6">
        <div className="text-sm text-muted-foreground">Invalid claim link.</div>
        <div className="mt-3">
          <Link to="/search" className="underline underline-offset-4">
            Go to Search
          </Link>
        </div>
      </div>
    );
  }

  if (!user) {
    return (
      <div className="rounded-lg border bg-card p-6">
        <div className="text-sm">Please login to submit a claim.</div>
        <div className="mt-3 flex gap-2">
          <Link to="/auth/login" className="inline-flex h-10 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">
            Login
          </Link>
          <Link to="/auth/register" className="inline-flex h-10 items-center justify-center rounded-md border bg-background px-4 text-sm hover:bg-accent">
            Register
          </Link>
        </div>
      </div>
    );
  }

  return (
    <div className="mx-auto w-full max-w-3xl">
      <div className="rounded-lg border bg-card p-6">
        <div className="flex items-center justify-between gap-3">
          <div>
            <h1 className="text-xl font-semibold">Claim Item</h1>
            <div className="mt-1 text-sm text-muted-foreground">
              {itemType === "lost" ? "Lost" : "Found"} • {catById.get(item.categoryId) ?? "—"}
            </div>
          </div>
          <Link
            to={itemType === "lost" ? "/lost/$itemId" : "/found/$itemId"}
            params={{ itemId: item.id }}
            className="inline-flex h-10 items-center justify-center rounded-md border bg-background px-4 text-sm hover:bg-accent"
          >
            Back
          </Link>
        </div>

        {error ? <div className="mt-4 rounded-md border border-destructive/30 bg-destructive/10 p-3 text-sm">{error}</div> : null}

        <div className="mt-4 grid gap-3 rounded-md border bg-background p-4 sm:grid-cols-3">
          <div className="sm:col-span-2">
            <div className="text-sm font-medium">{item.itemName}</div>
            <div className="mt-1 text-sm text-muted-foreground">
              {item.date} • {item.location} • Status: {item.status}
            </div>
          </div>
          <div className="sm:col-span-1">
            <div className="h-20 overflow-hidden rounded-md border bg-card">
              {item.imageDataUrl ? <img src={item.imageDataUrl} alt="" className="h-full w-full object-cover" /> : null}
            </div>
          </div>
        </div>

        <form
          className="mt-4 grid gap-3"
          onSubmit={(e) => {
            e.preventDefault();
            setError(null);
            setBusy(true);
            try {
              createClaim({ userId: user.id, itemType, itemId: item.id, proofDetails });
              navigate({ to: "/claims" });
            } catch (err) {
              setError(err instanceof Error ? err.message : "Could not submit claim.");
            } finally {
              setBusy(false);
            }
          }}
        >
          <label className="grid gap-1 text-sm">
            <span className="text-muted-foreground">Proof details</span>
            <textarea
              className="min-h-32 rounded-md border bg-background px-3 py-2 text-sm"
              value={proofDetails}
              onChange={(e) => setProofDetails(e.target.value)}
              placeholder="Mention unique marks, contents, serial number, purchase details, etc."
              required
            />
          </label>
          <button
            className="inline-flex h-10 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:opacity-50"
            disabled={busy}
            type="submit"
          >
            {busy ? "Submitting..." : "Submit Claim"}
          </button>
        </form>
      </div>
    </div>
  );
}
