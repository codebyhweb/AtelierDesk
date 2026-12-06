import { Ionicons } from '@expo/vector-icons';
import { Pressable, StyleSheet, Text, View } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

type ListRowProps = {
  icon: React.ComponentProps<typeof Ionicons>['name'];
  label: string;
  onPress?: () => void;
  iconBg?: string;
  iconColor?: string;
  labelColor?: string;
  showChevron?: boolean;
  /** Optional element rendered on the right (e.g. a Switch). Overrides the chevron. */
  trailing?: React.ReactNode;
  last?: boolean;
};

/** Menu row — icon tile + label + chevron (used on More & Settings). */
export function ListRow({
  icon,
  label,
  onPress,
  iconBg = Brand.mint,
  iconColor = Brand.iris,
  labelColor = Brand.ink,
  showChevron = true,
  trailing,
  last = false,
}: ListRowProps) {
  return (
    <Pressable
      accessibilityRole="button"
      onPress={onPress}
      style={({ pressed }) => [
        styles.row,
        !last && styles.divider,
        pressed && styles.pressed,
      ]}>
      <View style={[styles.iconTile, { backgroundColor: iconBg }]}>
        <Ionicons name={icon} size={20} color={iconColor} />
      </View>
      <Text style={[styles.label, { color: labelColor }]}>{label}</Text>
      {trailing ??
        (showChevron ? <Ionicons name="chevron-forward" size={18} color={Brand.lineDark} /> : null)}
    </Pressable>
  );
}

const styles = StyleSheet.create({
  row: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 14,
    padding: 16,
  },
  divider: {
    borderBottomWidth: 1,
    borderBottomColor: '#F0ECE5',
  },
  pressed: {
    opacity: 0.7,
  },
  iconTile: {
    width: 38,
    height: 38,
    borderRadius: 11,
    alignItems: 'center',
    justifyContent: 'center',
  },
  label: {
    flex: 1,
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
  },
});
