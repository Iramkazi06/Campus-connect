import { createFileRoute, Link, useNavigate } from "@tanstack/react-router";
import { useState } from "react";
import { loginUser } from "@/lib/portalStore";

export const Route = createFileRoute("/auth/login")({
  component: LoginPage,
});

function LoginPage() {
  const navigate = useNavigate();
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState<string | null>(null);
  const [busy, setBusy] = useState(false);

  return (
    <div className="mx-auto w-full max-w-md">
      <div className="rounded-lg border bg-card p-6">
        <h1 className="text-xl font-semibold">Login</h1>
        <p className="mt-1 text-sm text-muted-foreground">Use your email and password to continue.</p>

        {error ? <div className="mt-4 rounded-md border border-destructive/30 bg-destructive/10 p-3 text-sm">{error}</div> : null}

        <form
          className="mt-4 grid gap-3"
          onSubmit={async (e) => {
            e.preventDefault();
            setError(null);
            setBusy(true);
            try {
              await loginUser({ email, password });
              navigate({ to: "/" });
            } catch (err) {
              setError(err instanceof Error ? err.message : "Login failed.");
            } finally {
              setBusy(false);
            }
          }}
        >
          <label className="grid gap-1 text-sm">
            <span className="text-muted-foreground">Email</span>
            <input
              className="h-10 rounded-md border bg-background px-3 text-sm outline-none focus:ring-2 focus:ring-ring"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              type="email"
              autoComplete="email"
              required
            />
          </label>
          <label className="grid gap-1 text-sm">
            <span className="text-muted-foreground">Password</span>
            <input
              className="h-10 rounded-md border bg-background px-3 text-sm outline-none focus:ring-2 focus:ring-ring"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              type="password"
              autoComplete="current-password"
              required
            />
          </label>
          <button
            className="mt-1 inline-flex h-10 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:opacity-50"
            disabled={busy}
            type="submit"
          >
            {busy ? "Signing in..." : "Login"}
          </button>
        </form>

        <div className="mt-4 text-center text-sm text-muted-foreground">
          New here?{" "}
          <Link className="underline underline-offset-4" to="/auth/register">
            Create an account
          </Link>
        </div>
      </div>
    </div>
  );
}
