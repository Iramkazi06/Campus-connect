import { createFileRoute, useNavigate } from "@tanstack/react-router";
import { useEffect } from "react";
import { logoutUser } from "@/lib/portalStore";

export const Route = createFileRoute("/auth/logout")({
  component: LogoutPage,
});

function LogoutPage() {
  const navigate = useNavigate();
  useEffect(() => {
    logoutUser();
    navigate({ to: "/" });
  }, [navigate]);

  return (
    <div className="text-sm text-muted-foreground">Logging out...</div>
  );
}

