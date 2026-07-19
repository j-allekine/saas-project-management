const backendUrl =
  process.env.NEXT_PUBLIC_BACKEND_URL ?? "http://localhost:8000";

export function getGoogleLoginUrl(): string {
  return backendUrl + "/auth/google";
}

export type AuthenticatedUser = {
  name: string;
  email: string;
};

export type GoogleAccountConfirmation = {
  name: string;
  email: string;
};

const googleAuthenticationFailureMessage =
  "Google sign-in failed. Please try again.";

export type Workspace = {
  id: number;
  name: string;
  role: "owner" | "member";
};

type ValidationErrorResponse = {
  errors?: Record<string, string[]>;
  message?: string;
};

export class ApiError extends Error {
  constructor(
    message: string,
    public readonly status: number,
  ) {
    super(message);
    this.name = "ApiError";
  }
}

export class ApiValidationError extends ApiError {
  constructor(
    message: string,
    public readonly errors: Record<string, string[]>,
    status: number,
  ) {
    super(message, status);
    this.name = "ApiValidationError";
  }
}

function getCookie(name: string): string | null {
  const cookie = document.cookie
    .split("; ")
    .find((currentCookie) => currentCookie.startsWith(name + "="));

  return cookie ? cookie.slice(name.length + 1) : null;
}

async function getCsrfCookie(): Promise<void> {
  const response = await fetch(backendUrl + "/sanctum/csrf-cookie", {
    credentials: "include",
    headers: {
      Accept: "application/json",
    },
  });

  if (!response.ok) {
    throw new Error("Unable to initialize login security.");
  }
}

async function getResponseError(
  response: Response,
): Promise<ApiError> {
  const body = (await response.json().catch(() => null)) as
    | ValidationErrorResponse
    | null;
  const errors = body?.errors ?? {};
  const validationMessage = Object.values(errors).flat()[0];

  if (Object.keys(errors).length > 0) {
    return new ApiValidationError(
      validationMessage ?? body?.message ?? "Request failed.",
      errors,
      response.status,
    );
  }

  return new ApiError(body?.message ?? "Request failed.", response.status);
}

async function postJson(
  path: string,
  body: Record<string, string>,
): Promise<Response> {
  await getCsrfCookie();

  const csrfToken = getCookie("XSRF-TOKEN");

  return fetch(backendUrl + path, {
    method: "POST",
    credentials: "include",
    headers: {
      Accept: "application/json",
      "Content-Type": "application/json",
      ...(csrfToken ? { "X-XSRF-TOKEN": decodeURIComponent(csrfToken) } : {}),
    },
    body: JSON.stringify(body),
  });
}

export async function getGoogleAccountConfirmation(): Promise<GoogleAccountConfirmation> {
  const response = await fetch(backendUrl + "/api/auth/google/confirmation", {
    credentials: "include",
    headers: {
      Accept: "application/json",
    },
  });

  if (!response.ok) {
    if (response.status === 404) {
      throw new Error(googleAuthenticationFailureMessage);
    }

    throw await getResponseError(response);
  }

  return (await response.json()) as GoogleAccountConfirmation;
}

export async function confirmGoogleAccount(): Promise<void> {
  const response = await postJson("/api/auth/google/confirmation", {});

  if (!response.ok) {
    if (response.status === 404) {
      throw new Error(googleAuthenticationFailureMessage);
    }

    throw await getResponseError(response);
  }
}

export async function cancelGoogleAccountConfirmation(): Promise<void> {
  const response = await postJson("/api/auth/google/confirmation/cancel", {});

  if (!response.ok) {
    throw await getResponseError(response);
  }
}

export async function getAuthenticatedUser(): Promise<AuthenticatedUser> {
  const response = await fetch(backendUrl + "/api/user", {
    credentials: "include",
    headers: {
      Accept: "application/json",
    },
  });

  if (!response.ok) {
    throw new Error("You are not authenticated.");
  }

  return (await response.json()) as AuthenticatedUser;
}

export async function getWorkspaces(): Promise<Workspace[]> {
  const response = await fetch(backendUrl + "/api/workspaces", {
    credentials: "include",
    headers: {
      Accept: "application/json",
    },
  });

  if (!response.ok) {
    throw new Error("Unable to load your workspaces.");
  }

  return (await response.json()) as Workspace[];
}

export async function getWorkspace(workspaceId: string): Promise<Workspace> {
  const response = await fetch(
    backendUrl + "/api/workspaces/" + encodeURIComponent(workspaceId),
    {
      credentials: "include",
      headers: {
        Accept: "application/json",
      },
    },
  );

  if (!response.ok) {
    throw await getResponseError(response);
  }

  return (await response.json()) as Workspace;
}

export async function createWorkspace(name: string): Promise<Workspace> {
  const response = await postJson("/api/workspaces", { name });

  if (!response.ok) {
    throw await getResponseError(response);
  }

  return (await response.json()) as Workspace;
}

export async function logout(): Promise<void> {
  const csrfToken = getCookie("XSRF-TOKEN");
  const response = await fetch(backendUrl + "/api/logout", {
    method: "POST",
    credentials: "include",
    headers: {
      Accept: "application/json",
      ...(csrfToken ? { "X-XSRF-TOKEN": decodeURIComponent(csrfToken) } : {}),
    },
  });

  if (!response.ok) {
    throw await getResponseError(response);
  }
}
