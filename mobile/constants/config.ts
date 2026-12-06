import Constants from 'expo-constants';

/**
 * AtelierDesk app configuration.
 *
 * The backend lives in the `website/` folder (NexaPHP). The API is served
 * from the PHP dev server on port 7272 by default (see `website/config.php`
 * → `app_url`).
 */

const DEFAULT_API_PORT = 7272;

/**
 * When running via Expo Go / a dev build, `Constants.expoConfig.hostUri`
 * holds the dev machine's LAN address (e.g. `192.168.1.10:8081`). We reuse
 * that host so a physical device or emulator can reach the PHP backend on
 * the same machine, just with the API port swapped in.
 */
function resolveDevHost(): string | null {
  const hostUri = Constants.expoConfig?.hostUri;
  if (!hostUri) return null;
  return hostUri.split(':')[0];
}

/**
 * Resolution order:
 *   1. `EXPO_PUBLIC_API_URL` env var (inlined at build time)
 *   2. `app.json` → `expo.extra.apiUrl`
 *   3. Dev host derived from Expo (works on device/emulator)
 *   4. Fallback: `https://atelierdesk.hwebtechnologies.com`
 */
function resolveApiUrl(): string {
  const fromEnv = process.env.EXPO_PUBLIC_API_URL;
  if (fromEnv) return fromEnv;

  const extra = Constants.expoConfig?.extra as { apiUrl?: string } | undefined;
  if (extra?.apiUrl) return extra.apiUrl;

  const host = resolveDevHost();
  if (host) return `http://${host}:${DEFAULT_API_PORT}`;

  return 'https://atelierdesk.hwebtechnologies.com';
}

export const API_BASE_URL = resolveApiUrl();

export const APP_NAME = 'AtelierDesk';
export const API_PORT = DEFAULT_API_PORT;
