import { Link, createFileRoute } from "@tanstack/react-router";

export const Route = createFileRoute("/about")({
  component: About,
});

function About() {
  return (
    <div className="mx-auto max-w-3xl rounded-lg border bg-card p-6">
      <h1 className="text-xl font-semibold">About</h1>
      <p className="mt-2 text-sm text-muted-foreground">
        This is a mini project portal where students can report lost and found items, search matches, submit claims,
        and admins can approve or reject claims.
      </p>

      <div className="mt-4 rounded-md border bg-background p-4 text-sm">
        <div className="font-medium">Demo Accounts</div>
        <div className="mt-2 text-muted-foreground">
          Admin: <span className="text-foreground">admin@campus.local</span> / <span className="text-foreground">Admin@123</span>
        </div>
        <div className="text-muted-foreground">
          Students: <span className="text-foreground">asha@student.local</span> or <span className="text-foreground">ravi@student.local</span> /{" "}
          <span className="text-foreground">Student@123</span>
        </div>
      </div>

      <div className="mt-5 flex flex-wrap gap-2">
        <Link to="/" className="inline-flex h-10 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">
          Home
        </Link>
        <Link to="/search" className="inline-flex h-10 items-center justify-center rounded-md border bg-background px-4 text-sm hover:bg-accent">
          Search
        </Link>
      </div>
    </div>
  );
}
