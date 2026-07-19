"use client";

import { useEffect, useState } from "react";

import { getGoogleLoginUrl } from "@/lib/api";

export default function LoginPage() {
  const [errorMessage] = useState<string | null>(() =>
    typeof window !== "undefined" &&
    new URLSearchParams(window.location.search).get("error") ===
      "google-authentication-failed"
      ? "Google sign-in failed. Please try again."
      : null,
  );

  useEffect(() => {
    const error = new URLSearchParams(window.location.search).get("error");

    if (error === "google-authentication-failed") {
      window.history.replaceState({}, "", window.location.pathname);
    }
  }, []);

  return (
    <main className="flex min-h-screen items-center justify-center bg-zinc-50 p-6 font-sans">
      <section className="w-full max-w-md rounded-2xl bg-white p-8 shadow-sm ring-1 ring-zinc-200">
        <h1 className="text-2xl font-semibold text-zinc-900">
          Sign in to your workspace
        </h1>
        <p className="mt-2 text-sm text-zinc-600">
          Use your Google Identity to continue.
        </p>

        <a
          className="mt-8 block w-full rounded-lg bg-zinc-900 px-4 py-2 text-center font-medium text-white transition hover:bg-zinc-700"
          href={getGoogleLoginUrl()}
        >
          Continue with Google
        </a>

        {errorMessage && (
          <p
            className="mt-6 rounded-lg bg-red-50 p-3 text-sm text-red-700"
            role="alert"
          >
            {errorMessage}
          </p>
        )}
      </section>
    </main>
  );
}
