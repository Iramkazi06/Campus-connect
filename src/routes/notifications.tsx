import { createFileRoute, Link } from "@tanstack/react-router";
import { listNotifications, markNotificationsRead } from "@/lib/portalStore";
import { useEffect } from "react";
import { useCurrentUser } from "@/hooks/usePortal";
import { usePortalVersion } from "@/hooks/usePortalVersion";

export const Route = createFileRoute("/notifications")({
  component: NotificationsPage,
});

function NotificationsPage() {
  const user = useCurrentUser();
  usePortalVersion();

  useEffect(() => {
    if (user) markNotificationsRead(user.id);
  }, [user]);

  if (!user) {
    return (
      <div className="rounded-lg border bg-card p-6">
        <div className="text-sm">Please login to view notifications.</div>
        <div className="mt-3">
          <Link to="/auth/login" className="underline underline-offset-4">
            Login
          </Link>
        </div>
      </div>
    );
  }

  const rows = listNotifications(user.id);

  return (
    <div className="grid gap-4">
      <div className="flex items-center justify-between gap-3">
        <h1 className="text-xl font-semibold">Notifications</h1>
        <Link to="/" className="inline-flex h-10 items-center justify-center rounded-md border bg-background px-4 text-sm hover:bg-accent">
          Back
        </Link>
      </div>

      <div className="overflow-hidden rounded-lg border bg-card">
        <div className="overflow-x-auto">
          <table className="w-full text-left text-sm">
            <thead className="bg-muted/40 text-muted-foreground">
              <tr>
                <th className="px-4 py-3 font-medium">Message</th>
                <th className="px-4 py-3 font-medium">Date</th>
                <th className="px-4 py-3 font-medium">Status</th>
              </tr>
            </thead>
            <tbody>
              {rows.length === 0 ? (
                <tr>
                  <td className="px-4 py-6 text-center text-muted-foreground" colSpan={3}>
                    No notifications.
                  </td>
                </tr>
              ) : (
                rows.map((n) => (
                  <tr key={n.id} className="border-t">
                    <td className="px-4 py-3">{n.message}</td>
                    <td className="px-4 py-3">{new Date(n.createdAt).toLocaleString()}</td>
                    <td className="px-4 py-3">
                      <span className="rounded-full border px-2 py-0.5 text-xs">{n.isRead ? "Read" : "New"}</span>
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
