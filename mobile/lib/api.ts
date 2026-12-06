import { API_BASE_URL } from '@/constants/config';
import { getStoredToken } from '@/lib/storage';

/**
 * Minimal typed fetch client for the AtelierDesk backend (`website/`).
 *
 * The PHP API currently exposes web routes; JSON endpoints are being built
 * in the `website/` project. This client is the shared contract the app
 * will use once those endpoints exist.
 */

type Query = Record<string, string | number | boolean | undefined | null>;

export class ApiError extends Error {
  constructor(
    public status: number,
    message: string,
    public body?: unknown,
  ) {
    super(message);
    this.name = 'ApiError';
  }
}

function buildUrl(path: string, query?: Query): string {
  const url = `${API_BASE_URL}${path.startsWith('/') ? path : `/${path}`}`;
  if (!query) return url;

  const params = new URLSearchParams();
  for (const [key, value] of Object.entries(query)) {
    if (value !== undefined && value !== null) params.append(key, String(value));
  }

  const qs = params.toString();
  return qs ? `${url}?${qs}` : url;
}

async function request<T>(
  path: string,
  options: RequestInit = {},
  query?: Query,
): Promise<T> {
  // Attach the persisted bearer token when available.
  const token = await getStoredToken();
  const headers: Record<string, string> = {
    Accept: 'application/json',
    'Content-Type': 'application/json',
    ...((options.headers as Record<string, string> | undefined) ?? {}),
  };
  if (token) {
    headers.Authorization = `Bearer ${token}`;
  }

  let res: Response;
  try {
    res = await fetch(buildUrl(path, query), {
      ...options,
      headers,
    });
  } catch (e) {
    throw new ApiError(
      0,
      `Can't reach the server at ${API_BASE_URL}. Check your connection and that the API is running.`,
      e,
    );
  }

  if (!res.ok) {
    let body: unknown;
    try {
      body = await res.json();
    } catch {
      body = await res.text();
    }
    const message =
      (body as { message?: string } | null)?.message ??
      `Request failed with status ${res.status}`;
    throw new ApiError(res.status, message, body);
  }

  const json = (await res.json()) as unknown;

  // Unwrap the standard `{ success, message, data }` envelope used by the API.
  const body = json as { success?: unknown; data?: unknown } | null;
  if (body && typeof body === 'object' && 'success' in body && 'data' in body) {
    return body.data as T;
  }

  return json as T;
}

export const api = {
  get: <T>(path: string, query?: Query) =>
    request<T>(path, { method: 'GET' }, query),

  post: <T>(path: string, body?: unknown) =>
    request<T>(path, {
      method: 'POST',
      body: body === undefined ? undefined : JSON.stringify(body),
    }),

  put: <T>(path: string, body?: unknown) =>
    request<T>(path, {
      method: 'PUT',
      body: body === undefined ? undefined : JSON.stringify(body),
    }),

  patch: <T>(path: string, body?: unknown) =>
    request<T>(path, {
      method: 'PATCH',
      body: body === undefined ? undefined : JSON.stringify(body),
    }),

  delete: <T>(path: string) => request<T>(path, { method: 'DELETE' }),
};

export { API_BASE_URL };
