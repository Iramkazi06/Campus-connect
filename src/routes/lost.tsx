import { Outlet, createFileRoute } from "@tanstack/react-router";

export const Route = createFileRoute("/lost")({
  component: LostLayout,
});

function LostLayout() {
  return <Outlet />;
}

