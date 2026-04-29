import { createFileRoute, Link } from "@tanstack/react-router";

export const Route = createFileRoute("/setup/reset")({
  component: ResetPage,
});

function ResetPage() {
  return (
    <div className="mx-auto w-full max-w-lg rounded-lg border bg-card p-6">
      <h1 className="text-xl font-semibold">Reset Demo Data</h1>
      <p className="mt-2 text-sm text-muted-foreground">
        Clears the local demo database stored in your browser. Use this if the portal got into a bad state.
      </p>
      <div className="mt-4 flex flex-wrap gap-2">
        <button
          type="button"
          className="inline-flex h-10 items-center justify-center rounded-md bg-destructive px-4 text-sm font-medium text-destructive-foreground hover:opacity-90"
          onClick={() => {
            localStorage.removeItem("lf_portal_db_v1");
            window.location.href = "/";
          }}
        >
          Clear & Reload
        </button>
        <Link to="/" className="inline-flex h-10 items-center justify-center rounded-md border bg-background px-4 text-sm hover:bg-accent">
          Cancel
        </Link>
      </div>
    </div>
  );
}

