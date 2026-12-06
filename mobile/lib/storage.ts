import AsyncStorage from '@react-native-async-storage/async-storage';

const TOKEN_KEY = 'atelierdesk.auth.token';
const USER_KEY = 'atelierdesk.auth.user';
const AUTO_LOGIN_KEY = 'atelierdesk.auth.autoLogin';
const BIOMETRIC_KEY = 'atelierdesk.auth.biometric';

/** Load the persisted API token (or null). */
export async function getStoredToken(): Promise<string | null> {
  return AsyncStorage.getItem(TOKEN_KEY);
}

export async function setStoredToken(token: string): Promise<void> {
  await AsyncStorage.setItem(TOKEN_KEY, token);
}

export async function clearStoredToken(): Promise<void> {
  await AsyncStorage.multiRemove([TOKEN_KEY, USER_KEY]);
}

/** Cached copy of the logged-in user (for fast startup). */
export async function getStoredUser<T = Record<string, unknown>>(): Promise<T | null> {
  const raw = await AsyncStorage.getItem(USER_KEY);
  return raw ? (JSON.parse(raw) as T) : null;
}

export async function setStoredUser<T>(user: T): Promise<void> {
  await AsyncStorage.setItem(USER_KEY, JSON.stringify(user));
}

/** Keep the user signed in across app restarts (default: on, like the web app). */
export async function getAutoLogin(): Promise<boolean> {
  const value = await AsyncStorage.getItem(AUTO_LOGIN_KEY);
  return value === null ? true : value === '1';
}

export async function setAutoLogin(enabled: boolean): Promise<void> {
  await AsyncStorage.setItem(AUTO_LOGIN_KEY, enabled ? '1' : '0');
}

/** Allow signing in with Face ID / fingerprint (default: off). */
export async function getUseBiometric(): Promise<boolean> {
  const value = await AsyncStorage.getItem(BIOMETRIC_KEY);
  return value === '1';
}

export async function setUseBiometric(enabled: boolean): Promise<void> {
  await AsyncStorage.setItem(BIOMETRIC_KEY, enabled ? '1' : '0');
}
