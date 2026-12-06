import { Ionicons } from '@expo/vector-icons';
import { Pressable, StyleSheet, type StyleProp, type ViewStyle } from 'react-native';

import { Brand } from '@/constants/theme';

type FabProps = {
  onPress?: () => void;
  style?: StyleProp<ViewStyle>;
  accessibilityLabel?: string;
};

/** Floating action button — the "+" that sits above the tab bar. */
export function Fab({ onPress, style, accessibilityLabel = 'Add' }: FabProps) {
  return (
    <Pressable
      accessibilityRole="button"
      accessibilityLabel={accessibilityLabel}
      onPress={onPress}
      style={({ pressed }) => [styles.fab, pressed && styles.pressed, style]}>
      <Ionicons name="add" size={26} color={Brand.white} />
    </Pressable>
  );
}

const styles = StyleSheet.create({
  fab: {
    position: 'absolute',
    right: 20,
    bottom: 20,
    width: 54,
    height: 54,
    borderRadius: 18,
    backgroundColor: Brand.iris,
    alignItems: 'center',
    justifyContent: 'center',
    shadowColor: Brand.iris,
    shadowOpacity: 0.4,
    shadowRadius: 12,
    shadowOffset: { width: 0, height: 6 },
    elevation: 6,
  },
  pressed: {
    backgroundColor: Brand.irisDeep,
  },
});
