import { Ionicons } from '@expo/vector-icons';
import { Pressable, StyleSheet, Text, View, type StyleProp, type ViewStyle } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

type IoniconName = React.ComponentProps<typeof Ionicons>['name'];

export type QuickActionItem = {
  icon: IoniconName;
  label: string;
  /** Circle background colour (defaults to mint). */
  bg?: string;
  onPress?: () => void;
};

type QuickActionsProps = {
  actions: QuickActionItem[];
  /** Applied to the row container (e.g. to remove default margins). */
  style?: StyleProp<ViewStyle>;
};

/** Horizontal row of circular quick actions, as shown on the dashboard. */
export function QuickActions({ actions, style }: QuickActionsProps) {
  return (
    <View style={[styles.row, style]}>
      {actions.map((action) => (
        <QuickAction key={action.label} {...action} />
      ))}
    </View>
  );
}

function QuickAction({ icon, label, bg = Brand.mint, onPress }: QuickActionItem) {
  return (
    <Pressable
      accessibilityRole="button"
      accessibilityLabel={label}
      onPress={onPress}
      style={({ pressed }) => [styles.wrap, pressed && styles.pressed]}>
      <View style={[styles.circle, { backgroundColor: bg }]}>
        <Ionicons name={icon} size={22} color={Brand.iris} />
      </View>
      <Text style={styles.label} numberOfLines={1}>
        {label}
      </Text>
    </Pressable>
  );
}

const styles = StyleSheet.create({
  row: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    marginBottom: 20,
  },
  wrap: {
    flex: 1,
    alignItems: 'center',
    gap: 8,
  },
  pressed: {
    opacity: 0.7,
  },
  circle: {
    width: 52,
    height: 52,
    borderRadius: 26,
    alignItems: 'center',
    justifyContent: 'center',
  },
  label: {
    fontFamily: FontFamily.grotesk,
    fontSize: 12,
    color: Brand.ink,
    textAlign: 'center',
  },
});
