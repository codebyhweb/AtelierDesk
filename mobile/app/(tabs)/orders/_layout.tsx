import { Stack } from 'expo-router';

/** Orders tab stack — list, create and order detail sub-screens. */
export default function OrdersLayout() {
  return (
    <Stack screenOptions={{ headerShown: false, animation: 'slide_from_right' }}>
      <Stack.Screen name="index" />
      <Stack.Screen name="create" />
      <Stack.Screen name="[uuid]" />
    </Stack>
  );
}
