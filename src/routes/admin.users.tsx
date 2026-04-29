import { createFileRoute } from "@tanstack/react-router";
import { listUsers, setUserStatus } from "@/lib/portalStore";
import { useState } from "react";
import { useCurrentUser } from "@/hooks/usePortal";

export const Route = createFileRoute("/admin/users")({
  component: AdminUsersPage,
});

function AdminUsersPage() {
  const user = useCurrentUser();
  const [error, setError] = useState<string | null>(null);

  if (!user || user.role !== "admin") {
    return (
      <div className="rounded-lg border bg-card p-6">
        <div className="text-sm">Forbidden.</div>
      </div>
    );
  }

  const rows = listUsers();

  return (
    <div className="grid gap-4">
      <h1 className="text-xl font-semibold">Users</h1>
      {error ? <div className="rounded-md border border-destructive/30 bg-destructive/10 p-3 text-sm">{error}</div> : null}

      <div className="overflow-hidden rounded-lg border bg-card">
        <div className="overflow-x-auto">
          <table className="w-full text-left text-sm">
            <thead className="bg-muted/40 text-muted-foreground">
              <tr>
                <th className="px-4 py-3 font-medium">User</th>
                <th className="px-4 py-3 font-medium">Role</th>
                <th className="px-4 py-3 font-medium">Status</th>
                <th className="px-4 py-3 font-medium text-right">Action</th>
              </tr>
            </thead>
            <tbody>
              {rows.map((u) => (
                <tr key={u.id} className="border-t">
                  <td className="px-4 py-3">
                    <div className="font-medium">{u.name}</div>
                    <div className="text-xs text-muted-foreground">{u.email}</div>
                  </td>
                  <td className="px-4 py-3">{u.role}</td>
                  <td className="px-4 py-3">{u.status}</td>
                  <td className="px-4 py-3 text-right">
                    {u.role === "admin" ? (
                      <span className="text-xs text-muted-foreground">—</span>
                    ) : (
                      <button
                        type="button"
                        className="inline-flex h-9 items-center justify-center rounded-md border bg-background px-3 text-sm hover:bg-accent"
                        onClick={() => {
                          setError(null);
                          try {
                            setUserStatus({ adminId: user.id, userId: u.id, status: u.status === "active" ? "disabled" : "active" });
                          } catch (err) {
                            setError(err instanceof Error ? err.message : "Failed.");
                          }
                        }}
                      >
                        {u.status === "active" ? "Disable" : "Enable"}
                      </button>
                    )}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
