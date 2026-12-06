import { Stack } from 'expo-router';

/** Customers tab stack — list, add, import and profile sub-screens. */
export default function CustomersLayout() {
  return (
    <Stack screenOptions={{ headerShown: false, animation: 'slide_from_right' }}>
      <Stack.Screen name="index" />
      <Stack.Screen name="add" />
      <Stack.Screen name="import" />
      <Stack.Screen name="[uuid]" />
      <Stack.Screen name="measurements/[uuid]" />
      <Stack.Screen name="measurements/form" />
    </Stack>
  );
}
