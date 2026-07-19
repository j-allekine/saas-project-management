"use client";

import { useEffect, useState } from "react";
import { useRouter } from "next/navigation";

import {
  cancelGoogleAccountConfirmation,
  confirmGoogleAccount,
  getGoogleAccountConfirmation,
  GoogleAccountConfirmation,
  getGoogleLoginUrl,
} from "@/lib/api";

export default function GoogleAccountConfirmationPage() {
  const router = useRouter();
  const [confirmation, setConfirmation] =
    useState<GoogleAccountConfirmation | null>(null);
  const [errorMessage, setErrorMessage] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);
  const [isSubmitting, setIsSubmitting] = useState(false);

  useEffect(() => {
    getGoogleAccountConfirmation()
      .then(setConfirmation)
      .catch((error) => {
        setErrorMessage(
          error instanceof Error
            ? error.message
            : "This Google account confirmation has expired.",
        );
      })
      .finally(() => setIsLoading(false));
  }, []);

  async function handleCreateAccount() {
    setErrorMessage(null);
    setIsSubmitting(true);

    try {
      await confirmGoogleAccount();
      router.replace("/dashboard");
    } catch (error) {
      setErrorMessage(
        error instanceof Error ? error.message : "Unable to create account.",
      );
    } finally {
      setIsSubmitting(false);
    }
  }

  async function handleCancel() {
    setErrorMessage(null);
    setIsSubmitting(true);

    try {
      await cancelGoogleAccountConfirmation();
      router.replace("/");
    } catch (error) {
      setErrorMessage(
        error instanceof Error ? error.message : "Unable to cancel account creation.",
      );
      setIsSubmitting(false);
    }
  }

  if (isLoading) {
    return (
      <main className="flex min-h-screen items-center justify-center bg-zinc-50 p-6 font-sans">
        <p className="text-zinc-600">Loading Google account details...</p>
      </main>
    );
  }

  return (
    <main className="flex min-h-screen items-center justify-center bg-zinc-50 p-6 font-sans">
      <section className="w-full max-w-md rounded-2xl bg-white p-8 shadow-sm ring-1 ring-zinc-200">
        <h1 className="text-2xl font-semibold text-zinc-900">
          Create your account?
        </h1>
        <p className="mt-2 text-sm text-zinc-600">
          Google verified this identity. Review the details before creating your product account.
        </p>

        {confirmation ? (
          <div className="mt-8 space-y-5">
            <label className="block text-sm font-medium text-zinc-700">
              Name
              <input
                className="mt-2 w-full rounded-lg border border-zinc-300 bg-zinc-50 px-3 py-2 text-zinc-900"
                type="text"
                value={confirmation.name}
                readOnly
              />
            </label>

            <label className="block text-sm font-medium text-zinc-700">
              Email
              <input
                className="mt-2 w-full rounded-lg border border-zinc-300 bg-zinc-50 px-3 py-2 text-zinc-900"
                type="email"
                value={confirmation.email}
                readOnly
              />
            </label>

            {errorMessage && (
              <p className="rounded-lg bg-red-50 p-3 text-sm text-red-700" role="alert">
                {errorMessage}
              </p>
            )}

            <div className="flex gap-3">
              <button
                className="flex-1 rounded-lg bg-zinc-900 px-4 py-2 font-medium text-white transition hover:bg-zinc-700 disabled:cursor-not-allowed disabled:opacity-60"
                type="button"
                onClick={handleCreateAccount}
                disabled={isSubmitting}
              >
                {isSubmitting ? "Creating account..." : "Create account"}
              </button>
              <button
                className="rounded-lg border border-zinc-300 px-4 py-2 font-medium text-zinc-700 transition hover:bg-zinc-100 disabled:cursor-not-allowed disabled:opacity-60"
                type="button"
                onClick={handleCancel}
                disabled={isSubmitting}
              >
                Cancel
              </button>
            </div>
          </div>
        ) : (
          <div className="mt-8">
            <p className="rounded-lg bg-red-50 p-3 text-sm text-red-700" role="alert">
              {errorMessage}
            </p>
            <a
              className="mt-5 block text-center font-medium text-zinc-900 underline"
              href={getGoogleLoginUrl()}
            >
              Start Google sign-in again
            </a>
          </div>
        )}
      </section>
    </main>
  );
}
