import { Tabs } from 'expo-router';

import { TabBar } from '@/components/ui';

/** Main app tab bar — Home · Orders · Clients · Pay · Settings (custom prototype bar). */
export default function TabLayout() {
  return (
    <Tabs
      // Custom clean tab bar from the prototype — replaces the RN default.
      tabBar={(props) => <TabBar {...props} />}
      screenOptions={{
        headerShown: false,
      }}>
      <Tabs.Screen name="home" options={{ title: 'Home' }} />
      <Tabs.Screen name="orders" options={{ title: 'Orders' }} />
      <Tabs.Screen name="customers" options={{ title: 'Clients' }} />
      <Tabs.Screen name="payments" options={{ title: 'Pay' }} />
      <Tabs.Screen name="more" options={{ title: 'Settings' }} />
    </Tabs>
  );
}
