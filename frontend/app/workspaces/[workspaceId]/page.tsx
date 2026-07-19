"use client";

import Link from "next/link";
import { useParams } from "next/navigation";
import { useEffect, useState } from "react";

import { ApiError, getWorkspace, Workspace } from "@/lib/api";

type WorkspaceLoadState =
  | "loading"
  | "ready"
  | "unauthorized"
  | "not-found"
  | "unavailable";

type WorkspaceStateProps = {
  message: string;
  title: string;
  actionHref?: string;
  actionLabel?: string;
};

function WorkspaceState({
  message,
  title,
  actionHref,
  actionLabel,
}: WorkspaceStateProps) {
  return (
    <main className="flex min-h-screen items-center justify-center bg-zinc-50 p-6 font-sans">
      <section className="w-full max-w-lg rounded-2xl bg-white p-8 shadow-sm ring-1 ring-zinc-200">
        <p className="text-sm font-medium uppercase tracking-wide text-zinc-500">
          Current Workspace
        </p>
        <h1 className="mt-3 text-2xl font-semibold text-zinc-900">{title}</h1>
        <p className="mt-3 text-zinc-600">{message}</p>
        {actionHref && actionLabel && (
          <Link
            className="mt-6 inline-flex rounded-lg bg-zinc-900 px-4 py-2 font-medium text-white transition hover:bg-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-900 focus:ring-offset-2"
            href={actionHref}
          >
            {actionLabel}
          </Link>
        )}
      </section>
    </main>
  );
}

export default function CurrentWorkspacePage() {
  const params = useParams<{ workspaceId: string }>();
  const workspaceId = params.workspaceId;
  const [workspace, setWorkspace] = useState<Workspace | null>(null);
  const [loadState, setLoadState] = useState<WorkspaceLoadState>(
    workspaceId ? "loading" : "unavailable",
  );
  const [loadedWorkspaceId, setLoadedWorkspaceId] = useState<string | null>(
    null,
  );

  useEffect(() => {
    let isCurrentRequest = true;

    if (!workspaceId) {
      return () => {
        isCurrentRequest = false;
      };
    }

    getWorkspace(workspaceId)
      .then((loadedWorkspace) => {
        if (!isCurrentRequest) {
          return;
        }

        setWorkspace(loadedWorkspace);
        setLoadedWorkspaceId(workspaceId);
        setLoadState("ready");
      })
      .catch((error: unknown) => {
        if (!isCurrentRequest) {
          return;
        }

        if (error instanceof ApiError && error.status === 401) {
          setLoadState("unauthorized");
        } else if (error instanceof ApiError && error.status === 404) {
          setLoadState("not-found");
        } else {
          setLoadState("unavailable");
        }

        setLoadedWorkspaceId(workspaceId);
      });

    return () => {
      isCurrentRequest = false;
    };
  }, [workspaceId]);

  const isLoading = Boolean(workspaceId) && loadedWorkspaceId !== workspaceId;

  if (isLoading || loadState === "loading") {
    return (
      <WorkspaceState
        title="Loading Workspace..."
        message="We are loading the Workspace available at this address."
      />
    );
  }

  if (loadState === "unauthorized") {
    return (
      <WorkspaceState
        title="Sign in to continue"
        message="Your session is not authorized to open this Workspace."
        actionHref="/"
        actionLabel="Go to sign in"
      />
    );
  }

  if (loadState === "not-found") {
    return (
      <WorkspaceState
        title="Workspace unavailable"
        message="This Workspace does not exist or you no longer have access to it."
        actionHref="/dashboard"
        actionLabel="Back to Workspaces"
      />
    );
  }

  if (loadState === "unavailable" || !workspace) {
    return (
      <WorkspaceState
        title="Unable to load Workspace"
        message="We could not load this Workspace right now. Please try again or return to your Workspaces."
        actionHref="/dashboard"
        actionLabel="Back to Workspaces"
      />
    );
  }

  return (
    <main className="min-h-screen bg-zinc-50 p-6 font-sans">
      <section className="mx-auto max-w-3xl rounded-2xl bg-white p-8 shadow-sm ring-1 ring-zinc-200">
        <Link
          className="text-sm font-medium text-zinc-600 underline hover:text-zinc-900"
          href="/dashboard"
        >
          Back to Workspaces
        </Link>
        <p className="mt-8 text-sm font-medium uppercase tracking-wide text-zinc-500">
          Current Workspace
        </p>
        <h1 className="mt-2 text-3xl font-semibold text-zinc-900">
          {workspace.name}
        </h1>
        <div className="mt-8 grid gap-4 sm:grid-cols-2">
          <div className="rounded-xl bg-zinc-50 p-4">
            <p className="text-sm text-zinc-500">Workspace ID</p>
            <p className="mt-1 font-medium text-zinc-900">{workspace.id}</p>
          </div>
          <div className="rounded-xl bg-zinc-50 p-4">
            <p className="text-sm text-zinc-500">Your role</p>
            <p className="mt-1 font-medium capitalize text-zinc-900">
              {workspace.role}
            </p>
          </div>
        </div>
      </section>
    </main>
  );
}
