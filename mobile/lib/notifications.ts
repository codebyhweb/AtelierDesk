import * as Notifications from 'expo-notifications';
import { Platform } from 'react-native';

import { registerPushToken } from '@/lib/data';

// Show notifications as a banner + in the list while the app is open.
Notifications.setNotificationHandler({
  handleNotification: async () => ({
    shouldShowBanner: true,
    shouldShowList: true,
    shouldPlaySound: true,
    shouldSetBadge: true,
  }),
});

/**
 * Ask for permission, grab an Expo push token and register it with the API.
 * Best-effort: if permissions/token fail (e.g. no EAS project id in dev),
 * the in-app + email channels still work — this just quietly does nothing.
 */
export async function registerForPushNotifications(): Promise<void> {
  try {
    if (Platform.OS === 'web') {
      return;
    }
    const current = await Notifications.getPermissionsAsync();
    const permission =
      current.granted || (await Notifications.requestPermissionsAsync()).granted;
    if (!permission) {
      return;
    }
    const token = (await Notifications.getExpoPushTokenAsync()).data;
    const platform =
      Platform.OS === 'ios' ? 'ios' : Platform.OS === 'android' ? 'android' : 'unknown';
    await registerPushToken(token, platform);
  } catch {
    // Ignore — push is optional.
  }
}

/** Clear this device's push registration (called on logout). */
export async function unregisterPushNotifications(): Promise<void> {
  try {
    await registerPushToken('', 'unknown');
  } catch {
    // Ignore.
  }
}
