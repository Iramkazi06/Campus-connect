import { createFileRoute, useNavigate } from "@tanstack/react-router";
import { useState } from "react";
import { addFoundItem, listCategories } from "@/lib/portalStore";
import { useCurrentUser } from "@/hooks/usePortal";
import { usePortalVersion } from "@/hooks/usePortalVersion";

export const Route = createFileRoute("/found/new")({
  component: FoundCreatePage,
});

async function fileToDataUrl(file: File) {
  const buf = await file.arrayBuffer();
  const bytes = new Uint8Array(buf);
  let binary = "";
  for (let i = 0; i < bytes.length; i++) binary += String.fromCharCode(bytes[i]);
  return `data:${file.type};base64,${btoa(binary)}`;
}

function FoundCreatePage() {
  const navigate = useNavigate();
  const user = useCurrentUser();
  usePortalVersion();
  const categories = listCategories();

  const [itemName, setItemName] = useState("");
  const [categoryId, setCategoryId] = useState("");
  const [date, setDate] = useState("");
  const [location, setLocation] = useState("");
  const [description, setDescription] = useState("");
  const [imageDataUrl, setImageDataUrl] = useState<string | undefined>(undefined);
  const [error, setError] = useState<string | null>(null);

  if (!user) {
    return (
      <div className="rounded-lg border bg-card p-6 text-sm">
        Please login to add a found item.
      </div>
    );
  }

  return (
    <div className="mx-auto w-full max-w-2xl">
      <div className="rounded-lg border bg-card p-6">
        <h1 className="text-xl font-semibold">Report Found Item</h1>
        <p className="mt-1 text-sm text-muted-foreground">Add details so the owner can identify it.</p>

        {error ? <div className="mt-4 rounded-md border border-destructive/30 bg-destructive/10 p-3 text-sm">{error}</div> : null}

        <form
          className="mt-4 grid gap-3"
          onSubmit={(e) => {
            e.preventDefault();
            setError(null);
            try {
              if (!itemName || !categoryId || !date || !location || !description) {
                throw new Error("Please fill all required fields.");
              }
              const id = addFoundItem({ itemName, categoryId, date, location, description, imageDataUrl }, user.id);
              console.log("[FoundNew] saved item id", id);
              navigate({ to: "/found/$itemId", params: { itemId: id } });
            } catch (err) {
              console.error("[FoundNew] submit failed", err);
              setError(err instanceof Error ? err.message : "Could not save.");
            }
          }}
        >
          <div className="grid gap-1">
            <label className="text-sm text-muted-foreground">Item Name</label>
            <input className="h-10 rounded-md border bg-background px-3 text-sm" value={itemName} onChange={(e) => setItemName(e.target.value)} />
          </div>

          <div className="grid gap-1">
            <label className="text-sm text-muted-foreground">Category</label>
            <select className="h-10 rounded-md border bg-background px-3 text-sm" value={categoryId} onChange={(e) => setCategoryId(e.target.value)}>
              <option value="">Select</option>
              {categories.map((c) => (
                <option key={c.id} value={c.id}>
                  {c.name}
                </option>
              ))}
            </select>
          </div>

          <div className="grid gap-3 sm:grid-cols-2">
            <div className="grid gap-1">
              <label className="text-sm text-muted-foreground">Date</label>
              <input className="h-10 rounded-md border bg-background px-3 text-sm" type="date" value={date} onChange={(e) => setDate(e.target.value)} />
            </div>
            <div className="grid gap-1">
              <label className="text-sm text-muted-foreground">Location</label>
              <input className="h-10 rounded-md border bg-background px-3 text-sm" value={location} onChange={(e) => setLocation(e.target.value)} />
            </div>
          </div>

          <div className="grid gap-1">
            <label className="text-sm text-muted-foreground">Description</label>
            <textarea className="min-h-24 rounded-md border bg-background px-3 py-2 text-sm" value={description} onChange={(e) => setDescription(e.target.value)} />
          </div>

          <div className="grid gap-2">
            <label className="text-sm text-muted-foreground">Image (optional)</label>
            <input
              className="text-sm"
              type="file"
              accept="image/*"
              onChange={async (e) => {
                const f = e.target.files?.[0];
                if (!f) return;
                const url = await fileToDataUrl(f);
                setImageDataUrl(url);
              }}
            />
            {imageDataUrl ? <img src={imageDataUrl} alt="" className="h-40 w-full rounded-md border object-cover" /> : null}
          </div>

          <button className="inline-flex h-10 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90" type="submit">
            Submit
          </button>
        </form>
      </div>
    </div>
  );
}
