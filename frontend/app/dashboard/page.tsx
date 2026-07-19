"use client";

import { FormEvent, useEffect, useState } from "react";
import Link from "next/link";
import { useRouter } from "next/navigation";

import {
  ApiValidationError,
  AuthenticatedUser,
  createWorkspace,
  getAuthenticatedUser,
  getWorkspaces,
  logout,
  Workspace,
} from "@/lib/api";

export default function DashboardPage() {
  const router = useRouter();
  const [user, setUser] = useState<AuthenticatedUser | null>(null);
  const [workspaces, setWorkspaces] = useState<Workspace[]>([]);
  const [workspaceName, setWorkspaceName] = useState("");
  const [workspaceNameError, setWorkspaceNameError] = useState<string | null>(
    null,
  );
  const [workspaceFormError, setWorkspaceFormError] = useState<string | null>(
    null,
  );
  const [isLoading, setIsLoading] = useState(true);
  const [isLoggingOut, setIsLoggingOut] = useState(false);
  const [isCreatingWorkspace, setIsCreatingWorkspace] = useState(false);

  useEffect(() => {
    Promise.all([getAuthenticatedUser(), getWorkspaces()])
      .then(([authenticatedUser, userWorkspaces]) => {
        setUser(authenticatedUser);
        setWorkspaces(userWorkspaces);
      })
      .catch(() => router.replace("/"))
      .finally(() => setIsLoading(false));
  }, [router]);

  async function handleCreateWorkspace(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    setWorkspaceNameError(null);
    setWorkspaceFormError(null);
    setIsCreatingWorkspace(true);

    try {
      const workspace = await createWorkspace(workspaceName);
      setWorkspaces((currentWorkspaces) => [...currentWorkspaces, workspace]);
      setWorkspaceName("");
    } catch (error) {
      if (error instanceof ApiValidationError) {
        setWorkspaceNameError(error.errors.name?.[0] ?? error.message);
      } else {
        setWorkspaceFormError(
          error instanceof Error
            ? error.message
            : "Unable to create workspace.",
        );
      }
    } finally {
      setIsCreatingWorkspace(false);
    }
  }

  async function handleLogout() {
    setIsLoggingOut(true);
    await logout();
    router.replace("/");
  }

  if (isLoading || !user) {
    return (
      <main className="flex min-h-screen items-center justify-center bg-zinc-50 p-6 font-sans">
        <p className="text-zinc-600">Loading dashboard...</p>
      </main>
    );
  }

  return (
    <main className="min-h-screen bg-zinc-50 p-6 font-sans">
      <section className="mx-auto max-w-3xl rounded-2xl bg-white p-8 shadow-sm ring-1 ring-zinc-200">
        <div className="flex items-start justify-between gap-4">
          <div>
            <p className="text-sm text-zinc-500">Dashboard</p>
            <h1 className="mt-1 text-2xl font-semibold text-zinc-900">
              Hello, {user.name}
            </h1>
            <p className="mt-3 text-zinc-600">{user.email}</p>
          </div>

          <button
            className="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100 disabled:opacity-60"
            type="button"
            onClick={handleLogout}
            disabled={isLoggingOut}
          >
            {isLoggingOut ? "Logging out..." : "Log out"}
          </button>
        </div>

        <div className="mt-10 border-t border-zinc-200 pt-8">
          <div>
            <p className="text-sm text-zinc-500">Team environments</p>
            <h2 className="mt-1 text-xl font-semibold text-zinc-900">
              Your Workspaces
            </h2>
          </div>

          {workspaces.length === 0 ? (
            <p className="mt-4 text-sm text-zinc-600">
              You do not belong to a Workspace yet. Create your first one
              below.
            </p>
          ) : (
            <ul className="mt-5 grid gap-3 sm:grid-cols-2">
              {workspaces.map((workspace) => (
                <li className="rounded-xl border border-zinc-200" key={workspace.id}>
                  <Link
                    className="block rounded-xl p-4 transition hover:bg-zinc-50 focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2"
                    href={`/workspaces/${workspace.id}`}
                  >
                    <p className="font-medium text-zinc-900">{workspace.name}</p>
                    <p className="mt-1 text-sm capitalize text-zinc-500">
                      {workspace.role}
                    </p>
                  </Link>
                </li>
              ))}
            </ul>
          )}

          <form
            className="mt-8 rounded-xl bg-zinc-50 p-5"
            onSubmit={handleCreateWorkspace}
          >
            <label className="block text-sm font-medium text-zinc-700">
              Workspace name
              <input
                className="mt-2 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-zinc-900 outline-none focus:border-zinc-900"
                type="text"
                value={workspaceName}
                required={true}
                maxLength={255}
                onChange={(event) => setWorkspaceName(event.target.value)}
                aria-invalid={workspaceNameError ? true : undefined}
                aria-describedby={
                  workspaceNameError ? "workspace-name-error" : undefined
                }
                autoComplete="organization"
              />
            </label>

            {workspaceNameError && (
              <p
                className="mt-2 text-sm text-red-700"
                id="workspace-name-error"
                role="alert"
              >
                {workspaceNameError}
              </p>
            )}

            {workspaceFormError && (
              <p
                className="mt-3 rounded-lg bg-red-50 p-3 text-sm text-red-700"
                role="alert"
              >
                {workspaceFormError}
              </p>
            )}

            <button
              className="mt-4 rounded-lg bg-zinc-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-zinc-700 disabled:cursor-not-allowed disabled:opacity-60"
              type="submit"
              disabled={isCreatingWorkspace}
            >
              {isCreatingWorkspace ? "Creating workspace..." : "Create workspace"}
            </button>
          </form>
        </div>
      </section>
    </main>
  );
}
