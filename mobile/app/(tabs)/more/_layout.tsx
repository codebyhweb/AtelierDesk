import { Stack } from 'expo-router';

/** Nested stack for the Settings tab — sub-screens hide the tab bar. */
export default function MoreLayout() {
  return (
    <Stack screenOptions={{ headerShown: false, animation: 'slide_from_right' }}>
      <Stack.Screen name="index" />
      <Stack.Screen name="calendar" />
      <Stack.Screen name="inventory" />
      <Stack.Screen name="reports" />
      <Stack.Screen name="staff" />
      <Stack.Screen name="notifications" />
      <Stack.Screen name="settings" />
      <Stack.Screen name="login-settings" />
      <Stack.Screen name="change-password" />
    </Stack>
  );
}
