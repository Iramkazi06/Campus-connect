import { Outlet, createFileRoute } from "@tanstack/react-router";

export const Route = createFileRoute("/found")({
  component: FoundLayout,
});

function FoundLayout() {
  return <Outlet />;
}

