import { createFileRoute, Link } from "@tanstack/react-router";
import { useState } from "react";
import { listCategories, searchItems } from "@/lib/portalStore";
import { usePortalVersion } from "@/hooks/usePortalVersion";

export const Route = createFileRoute("/search")({
  component: SearchPage,
});

function SearchPage() {
  usePortalVersion();
  const categories = listCategories();
  const [q, setQ] = useState("");
  const [type, setType] = useState<"all" | "lost" | "found">("all");
  const [categoryId, setCategoryId] = useState("");
  const [location, setLocation] = useState("");
  const [dateFrom, setDateFrom] = useState("");
  const [dateTo, setDateTo] = useState("");

  const results = searchItems({ q, type, categoryId: categoryId || undefined, location, dateFrom, dateTo });
  const catById = new Map(categories.map((c) => [c.id, c.name] as const));

  return (
    <div className="grid gap-4 lg:grid-cols-3">
      <aside className="rounded-lg border bg-card p-5">
        <h1 className="text-lg font-semibold">Search</h1>
        <p className="mt-1 text-sm text-muted-foreground">Filter by keyword, category, date, and location.</p>

        <div className="mt-4 grid gap-3">
          <label className="grid gap-1 text-sm">
            <span className="text-muted-foreground">Keyword</span>
            <input className="h-10 rounded-md border bg-background px-3 text-sm" value={q} onChange={(e) => setQ(e.target.value)} placeholder="phone, wallet..." />
          </label>

          <label className="grid gap-1 text-sm">
            <span className="text-muted-foreground">Type</span>
            <select className="h-10 rounded-md border bg-background px-3 text-sm" value={type} onChange={(e) => setType(e.target.value as any)}>
              <option value="all">All</option>
              <option value="lost">Lost</option>
              <option value="found">Found</option>
            </select>
          </label>

          <label className="grid gap-1 text-sm">
            <span className="text-muted-foreground">Category</span>
            <select className="h-10 rounded-md border bg-background px-3 text-sm" value={categoryId} onChange={(e) => setCategoryId(e.target.value)}>
              <option value="">All</option>
              {categories.map((c) => (
                <option key={c.id} value={c.id}>
                  {c.name}
                </option>
              ))}
            </select>
          </label>

          <label className="grid gap-1 text-sm">
            <span className="text-muted-foreground">Location</span>
            <input className="h-10 rounded-md border bg-background px-3 text-sm" value={location} onChange={(e) => setLocation(e.target.value)} placeholder="Library..." />
          </label>

          <div className="grid grid-cols-2 gap-2">
            <label className="grid gap-1 text-sm">
              <span className="text-muted-foreground">From</span>
              <input className="h-10 rounded-md border bg-background px-3 text-sm" type="date" value={dateFrom} onChange={(e) => setDateFrom(e.target.value)} />
            </label>
            <label className="grid gap-1 text-sm">
              <span className="text-muted-foreground">To</span>
              <input className="h-10 rounded-md border bg-background px-3 text-sm" type="date" value={dateTo} onChange={(e) => setDateTo(e.target.value)} />
            </label>
          </div>
        </div>
      </aside>

      <section className="rounded-lg border bg-card lg:col-span-2">
        <div className="border-b p-4">
          <div className="text-sm text-muted-foreground">
            Showing <span className="text-foreground font-medium">{results.length}</span> results
          </div>
        </div>
        <div className="overflow-x-auto">
          <table className="w-full text-left text-sm">
            <thead className="bg-muted/40 text-muted-foreground">
              <tr>
                <th className="px-4 py-3 font-medium">Item</th>
                <th className="px-4 py-3 font-medium">Type</th>
                <th className="px-4 py-3 font-medium">Category</th>
                <th className="px-4 py-3 font-medium">Date</th>
                <th className="px-4 py-3 font-medium">Location</th>
                <th className="px-4 py-3 font-medium text-right">Open</th>
              </tr>
            </thead>
            <tbody>
              {results.length === 0 ? (
                <tr>
                  <td className="px-4 py-6 text-center text-muted-foreground" colSpan={6}>
                    No results.
                  </td>
                </tr>
              ) : (
                results.map((r) => (
                  <tr key={r.id} className="border-t">
                    <td className="px-4 py-3">
                      <div className="flex items-center gap-3">
                        <div className="h-10 w-10 overflow-hidden rounded-md border bg-background">
                          {r.imageDataUrl ? <img src={r.imageDataUrl} alt="" className="h-full w-full object-cover" /> : null}
                        </div>
                        <div className="font-medium">{r.itemName}</div>
                      </div>
                    </td>
                    <td className="px-4 py-3">
                      <span className="rounded-full border px-2 py-0.5 text-xs">{r.itemType === "lost" ? "Lost" : "Found"}</span>
                    </td>
                    <td className="px-4 py-3">{catById.get(r.categoryId) ?? "—"}</td>
                    <td className="px-4 py-3">{r.date}</td>
                    <td className="px-4 py-3">{r.location}</td>
                    <td className="px-4 py-3 text-right">
                      {r.itemType === "lost" ? (
                        <Link to="/lost/$itemId" params={{ itemId: r.id }} className="underline underline-offset-4">
                          View
                        </Link>
                      ) : (
                        <Link to="/found/$itemId" params={{ itemId: r.id }} className="underline underline-offset-4">
                          View
                        </Link>
                      )}
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </section>
    </div>
  );
}
