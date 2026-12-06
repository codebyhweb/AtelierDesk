import { Ionicons } from '@expo/vector-icons';
import { Pressable, StyleSheet, Text, type StyleProp, type ViewStyle } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

type BackHeaderProps = {
  label?: string;
  onPress?: () => void;
  /** `round` = circular arrow button, `text` = "← Label" text link. */
  variant?: 'round' | 'text';
  style?: StyleProp<ViewStyle>;
};

export function BackHeader({
  label = 'Back',
  onPress,
  variant = 'round',
  style,
}: BackHeaderProps) {
  if (variant === 'text') {
    return (
      <Pressable
        accessibilityRole="button"
        accessibilityLabel={`Go back to ${label}`}
        onPress={onPress}
        hitSlop={8}
        style={[styles.textHeader, style]}>
        <Text style={styles.text}>← {label}</Text>
      </Pressable>
    );
  }

  return (
    <Pressable
      accessibilityRole="button"
      accessibilityLabel={`Go back to ${label}`}
      onPress={onPress}
      hitSlop={8}
      style={({ pressed }) => [styles.button, pressed && styles.pressed, style]}>
      <Ionicons name="arrow-back" size={16} color={Brand.ink} />
    </Pressable>
  );
}

const styles = StyleSheet.create({
  textHeader: {
    alignSelf: 'flex-start',
    marginBottom: 12,
  },
  text: {
    fontFamily: FontFamily.grotesk,
    fontSize: 13,
    color: Brand.slate,
  },
  button: {
    alignSelf: 'flex-start',
    width: 28,
    height: 28,
    borderRadius: 9,
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    alignItems: 'center',
    justifyContent: 'center',
    marginBottom: 12,
  },
  pressed: {
    opacity: 0.7,
  },
});
