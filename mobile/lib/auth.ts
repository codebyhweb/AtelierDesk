import { api } from '@/lib/api';
import { clearStoredToken, getStoredToken, getStoredUser, setStoredToken, setStoredUser } from '@/lib/storage';

export interface AuthUser {
  id: number;
  uuid: string;
  email: string;
  username: string;
  first_name?: string;
  last_name?: string;
  phone?: string | null;
  role?: string | null;
}

export interface Studio {
  id: number;
  uuid: string;
  name: string;
  email?: string | null;
  phone?: string | null;
  currency?: string | null;
  setup_completed?: number;
}

export interface AuthSession {
  token: string;
  user: AuthUser;
  studio: Studio | null;
}

export interface SignupResult {
  token?: string;
  user: AuthUser;
  studio: Studio | null;
  requires_verification?: boolean;
  /** Dev convenience — the code before email delivery is confirmed. */
  verify_code?: string;
}

interface SignupPayload {
  full_name?: string;
  first_name?: string;
  last_name?: string;
  username?: string;
  phone?: string;
  email: string;
  password: string;
  business_name?: string;
}

/** Register a new account (+ studio). A token is only issued after verification. */
export async function signup(payload: SignupPayload): Promise<SignupResult> {
  const data = await api.post<SignupResult>('/api/auth/signup', payload);
  await setStoredUser(data.user);
  if (data.token) {
    await setStoredToken(data.token);
  }
  return data;
}

/** Log in and persist the session token. */
export async function login(email: string, password: string): Promise<AuthSession> {
  const data = await api.post<AuthSession>('/api/auth/login', { email, password });
  await setStoredToken(data.token);
  await setStoredUser(data.user);
  return data;
}

/** Confirm the verification code sent to the user's email. */
export async function verifyEmail(email: string, code: string): Promise<AuthSession> {
  const data = await api.post<AuthSession>('/api/auth/verify', { email, code });
  await setStoredToken(data.token);
  await setStoredUser(data.user);
  return data;
}

/** Resend the verification code for a pending account. */
export async function resendVerification(email: string): Promise<void> {
  await api.post('/api/auth/resend-verification', { email });
}

/** Change the password for the signed-in user (requires the current password). */
export async function changePassword(
  currentPassword: string,
  newPassword: string,
): Promise<void> {
  await api.post('/api/auth/change-password', {
    current_password: currentPassword,
    new_password: newPassword,
  });
}

/** Log out — revoke the token on the server and clear local state. */
export async function logout(): Promise<void> {
  try {
    await api.post('/api/auth/logout');
  } catch {
    // Ignore network errors — always clear locally.
  }
  await clearStoredToken();
}

/** Fetch the current user from the API (null when not authenticated). */
export async function me(): Promise<AuthUser | null> {
  const token = await getStoredToken();
  if (!token) return null;
  try {
    const data = await api.get<{ user: AuthUser }>('/api/auth/me');
    await setStoredUser(data.user);
    return data.user;
  } catch {
    return null;
  }
}

/** Cached user for instant startup (no network). */
export async function getCachedUser(): Promise<AuthUser | null> {
  return getStoredUser<AuthUser>();
}

/**
 * Where to send the user after auth: the setup wizard when their studio
 * hasn't been configured yet, otherwise the main app.
 */
export function nextRouteAfterAuth(session: AuthSession): '/setup' | '/(tabs)/home' {
  return session.studio && !session.studio.setup_completed ? '/setup' : '/(tabs)/home';
}
