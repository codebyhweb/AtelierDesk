import { StyleSheet, Text, View, type StyleProp, type ViewStyle } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

type StatCardProps = {
  label: string;
  value: string;
  sub?: string;
  variant?: 'filled' | 'outline';
  /** Fill background when `variant="filled"` (defaults to Brand.iris). */
  bg?: string;
  valueColor?: string;
  subColor?: string;
  style?: StyleProp<ViewStyle>;
};

/** Summary tile — filled (Iris) or outlined (white) as in the prototype. */
export function StatCard({
  label,
  value,
  sub,
  variant = 'outline',
  bg,
  valueColor,
  subColor,
  style,
}: StatCardProps) {
  const filled = variant === 'filled';
  return (
    <View
      style={[
        styles.card,
        filled ? styles.filled : styles.outline,
        filled && bg ? { backgroundColor: bg } : null,
        style,
      ]}>
      <Text style={[styles.label, { color: filled ? 'rgba(255,255,255,0.85)' : Brand.slate }]}>
        {label}
      </Text>
      <Text
        style={[
          styles.value,
          { color: valueColor ?? (filled ? Brand.white : Brand.ink) },
        ]}>
        {value}
      </Text>
      {sub ? (
        <Text
          style={[
            styles.sub,
            { color: filled ? 'rgba(255,255,255,0.85)' : subColor ?? Brand.slateLight },
          ]}>
          {sub}
        </Text>
      ) : null}
    </View>
  );
}

const styles = StyleSheet.create({
  card: {
    borderRadius: 16,
    padding: 16,
    flex: 1,
  },
  filled: {
    backgroundColor: Brand.iris,
  },
  outline: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
  },
  label: {
    fontFamily: FontFamily.grotesk,
    fontSize: 11,
    marginBottom: 4,
  },
  value: {
    fontFamily: FontFamily.groteskBold,
    fontSize: 28,
    letterSpacing: -0.5,
  },
  sub: {
    fontFamily: FontFamily.body,
    fontSize: 11,
    marginTop: 2,
  },
});
