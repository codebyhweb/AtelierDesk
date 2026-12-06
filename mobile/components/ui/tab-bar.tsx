import { Ionicons } from '@expo/vector-icons';
import type { BottomTabBarProps } from '@react-navigation/bottom-tabs';
import { Pressable, StyleSheet, Text, View } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

type IoniconName = React.ComponentProps<typeof Ionicons>['name'];

/** Tabs in the order they appear in the prototype's bottom bar. */
const TABS: { name: string; label: string; icon: IoniconName }[] = [
  { name: 'home', label: 'Home', icon: 'home-outline' },
  { name: 'orders', label: 'Orders', icon: 'document-text-outline' },
  { name: 'customers', label: 'Clients', icon: 'person-outline' },
  { name: 'payments', label: 'Pay', icon: 'card-outline' },
  { name: 'more', label: 'Settings', icon: 'settings-outline' },
];

/**
 * Clean bottom tab bar from the AtelierDesk prototype — custom rendered
 * instead of the React Navigation default. White bar with a hairline top
 * border, outline icons and Space Grotesk labels; the active tab is Iris.
 */
export function TabBar({ state, navigation, insets }: BottomTabBarProps) {
  // Hide the bar on nested sub-screens (e.g. Settings > Studio profile,
  // Customers > Add). Only the top-level tab screens keep the tab bar.
  const nestedIndex = state.routes[state.index]?.state?.index ?? 0;
  if (nestedIndex > 0) {
    return null;
  }

  return (
    <View style={[styles.bar, { paddingBottom: Math.max(insets.bottom, 22) }]}>
      {state.routes.map((route, index) => {
        const tab = TABS.find((t) => t.name === route.name);
        const isFocused = state.index === index;
        const color = isFocused ? Brand.iris : Brand.slateLight;

        const onPress = () => {
          const event = navigation.emit({
            type: 'tabPress',
            target: route.key,
            canPreventDefault: true,
          });

          if (!isFocused && !event.defaultPrevented) {
            navigation.navigate(route.name);
          }
        };

        return (
          <Pressable
            key={route.key}
            accessibilityRole="tab"
            accessibilityState={isFocused ? { selected: true } : {}}
            accessibilityLabel={tab?.label}
            onPress={onPress}
            hitSlop={6}
            style={styles.tab}>
            <Ionicons name={tab?.icon ?? 'ellipsis-horizontal'} size={22} color={color} />
            <Text style={[styles.label, { color }]}>{tab?.label ?? route.name}</Text>
          </Pressable>
        );
      })}
    </View>
  );
}

const styles = StyleSheet.create({
  bar: {
    flexDirection: 'row',
    justifyContent: 'space-around',
    alignItems: 'flex-start',
    backgroundColor: Brand.white,
    borderTopWidth: 1,
    borderTopColor: Brand.line,
    paddingTop: 8,
    paddingHorizontal: 12,
  },
  tab: {
    alignItems: 'center',
    gap: 3,
    paddingVertical: 4,
    paddingHorizontal: 10,
  },
  label: {
    fontFamily: FontFamily.grotesk,
    fontSize: 10,
  },
});
