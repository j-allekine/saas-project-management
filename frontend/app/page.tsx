"use client";

import { useEffect, useState } from "react";

import { getGoogleLoginUrl } from "@/lib/api";

export default function LoginPage() {
  const [errorMessage, setErrorMessage] = useState<string | null>(null);

  useEffect(() => {
    const timeoutId = window.setTimeout(() => {
      const url = new URL(window.location.href);

      if (url.searchParams.get("error") === "google-authentication-failed") {
        setErrorMessage("Google sign-in failed. Please try again.");
        url.searchParams.delete("error");
        window.history.replaceState(
          window.history.state,
          "",
          url.pathname + url.search + url.hash,
        );
      }
    }, 0);

    return () => window.clearTimeout(timeoutId);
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
