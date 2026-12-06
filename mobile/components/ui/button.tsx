import {
  ActivityIndicator,
  Pressable,
  StyleSheet,
  Text,
  type StyleProp,
  type ViewStyle,
} from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

export type ButtonVariant = 'primary' | 'secondary' | 'outline' | 'ghost';
export type ButtonSize = 'sm' | 'md' | 'lg';

type ButtonProps = {
  label: string;
  onPress?: () => void;
  variant?: ButtonVariant;
  size?: ButtonSize;
  loading?: boolean;
  disabled?: boolean;
  fullWidth?: boolean;
  style?: StyleProp<ViewStyle>;
  accessibilityLabel?: string;
};

/** AtelierDesk button — variants from the brand book. */
export function Button({
  label,
  onPress,
  variant = 'primary',
  size = 'lg',
  loading = false,
  disabled = false,
  fullWidth = true,
  style,
  accessibilityLabel,
}: ButtonProps) {
  const isDisabled = disabled || loading;

  const palette = {
    primary: {
      bg: Brand.iris,
      fg: Brand.white,
      border: 'transparent',
      pressed: Brand.irisDeep,
    },
    secondary: {
      bg: 'rgba(250,248,245,0.08)',
      fg: Brand.paper,
      border: 'rgba(250,248,245,0.16)',
      pressed: 'rgba(250,248,245,0.16)',
    },
    outline: {
      bg: 'transparent',
      fg: Brand.iris,
      border: Brand.iris,
      pressed: Brand.mint,
    },
    ghost: {
      bg: 'transparent',
      fg: Brand.iris,
      border: 'transparent',
      pressed: Brand.mint,
    },
  }[variant];

  const heights = { sm: 40, md: 48, lg: 54 }[size];
  const fontSize = { sm: 13, md: 15, lg: 15 }[size];

  return (
    <Pressable
      accessibilityRole="button"
      accessibilityLabel={accessibilityLabel ?? label}
      disabled={isDisabled}
      onPress={onPress}
      style={({ pressed }) => [
        styles.base,
        {
          height: heights,
          borderRadius: size === 'sm' ? 11 : 14,
          backgroundColor: palette.bg,
          borderWidth: variant === 'primary' || variant === 'ghost' ? 0 : 1,
          borderColor: palette.border,
          opacity: isDisabled ? 0.5 : 1,
          transform: [{ scale: pressed ? 0.985 : 1 }],
        },
        pressed && !isDisabled ? { backgroundColor: palette.pressed } : null,
        fullWidth ? styles.fullWidth : null,
        style,
      ]}>
      {loading ? (
        <ActivityIndicator color={palette.fg} />
      ) : (
        <Text
          style={[
            styles.label,
            { color: palette.fg, fontSize, fontFamily: FontFamily.groteskSemiBold },
          ]}>
          {label}
        </Text>
      )}
    </Pressable>
  );
}

const styles = StyleSheet.create({
  base: {
    alignItems: 'center',
    justifyContent: 'center',
    paddingHorizontal: 20,
  },
  fullWidth: {
    width: '100%',
  },
  label: {
    textAlign: 'center',
  },
});
