import {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useMemo,
  useState,
  type ReactNode,
} from 'react';

import {
  getCachedUser,
  login as apiLogin,
  logout as apiLogout,
  type AuthSession,
  type AuthUser,
} from '@/lib/auth';
import {
  registerForPushNotifications,
  unregisterPushNotifications,
} from '@/lib/notifications';
import {
  getAutoLogin,
  getStoredToken,
  getUseBiometric,
  setAutoLogin,
  setUseBiometric,
} from '@/lib/storage';

type AuthStatus = 'loading' | 'authed' | 'guest';

export type AuthPrefs = {
  /** Keep the user signed in across app restarts (like the web app). */
  autoLogin: boolean;
  /** Allow Face ID / fingerprint sign-in (only relevant when auto-login is off). */
  useBiometric: boolean;
};

type AuthContextValue = {
  status: AuthStatus;
  user: AuthUser | null;
  prefs: AuthPrefs;
  /** Sign in with email + password and persist the session. */
  login: (email: string, password: string) => Promise<AuthSession>;
  /** Clear the stored session and return to the welcome screen. */
  logout: () => Promise<void>;
  /** Restore a previously stored session (used by biometric sign-in). */
  restore: () => Promise<boolean>;
  setAutoLogin: (enabled: boolean) => Promise<void>;
  setUseBiometric: (enabled: boolean) => Promise<void>;
};

const AuthContext = createContext<AuthContextValue | null>(null);

export function useAuth(): AuthContextValue {
  const ctx = useContext(AuthContext);
  if (!ctx) {
    throw new Error('useAuth must be used within an <AuthProvider>.');
  }
  return ctx;
}

/**
 * Owns the persisted session + login preferences.
 *
 * On startup it reads the stored token, user and preferences. When a session
 * exists AND auto-login is enabled the user is taken straight into the app;
 * otherwise they land on the welcome/login screens.
 */
export function AuthProvider({ children }: { children: ReactNode }) {
  const [status, setStatus] = useState<AuthStatus>('loading');
  const [user, setUser] = useState<AuthUser | null>(null);
  const [prefs, setPrefs] = useState<AuthPrefs>({ autoLogin: true, useBiometric: false });

  // Restore the stored session + preferences once on mount.
  useEffect(() => {
    (async () => {
      try {
        const [autoLogin, useBiometric, token, cachedUser] = await Promise.all([
          getAutoLogin(),
          getUseBiometric(),
          getStoredToken(),
          getCachedUser(),
        ]);
        setPrefs({ autoLogin, useBiometric });

        if (token && autoLogin) {
          setUser(cachedUser);
          setStatus('authed');
        } else {
          setStatus('guest');
        }
      } catch {
        setStatus('guest');
      }
    })();
  }, []);

  // Register the device for push notifications whenever a session is active
  // (covers login, restore/auto-login and biometric sign-in).
  useEffect(() => {
    if (status === 'authed') {
      registerForPushNotifications();
    }
  }, [status]);

  const login = useCallback(async (email: string, password: string) => {
    const session = await apiLogin(email, password);
    setUser(session.user);
    setStatus('authed');
    return session;
  }, []);

  const logout = useCallback(async () => {
    await unregisterPushNotifications();
    await apiLogout();
    setUser(null);
    setStatus('guest');
  }, []);

  const restore = useCallback(async () => {
    const token = await getStoredToken();
    if (!token) return false;
    const cachedUser = await getCachedUser();
    setUser(cachedUser);
    setStatus('authed');
    return true;
  }, []);

  const handleSetAutoLogin = useCallback(async (enabled: boolean) => {
    await setAutoLogin(enabled);
    setPrefs((p) => ({ ...p, autoLogin: enabled }));
  }, []);

  const handleSetUseBiometric = useCallback(async (enabled: boolean) => {
    await setUseBiometric(enabled);
    setPrefs((p) => ({ ...p, useBiometric: enabled }));
  }, []);

  const value = useMemo<AuthContextValue>(
    () => ({
      status,
      user,
      prefs,
      login,
      logout,
      restore,
      setAutoLogin: handleSetAutoLogin,
      setUseBiometric: handleSetUseBiometric,
    }),
    [status, user, prefs, login, logout, restore, handleSetAutoLogin, handleSetUseBiometric],
  );

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}
