import { StyleSheet, Text, View } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

type ScreenHeaderProps = {
  title: string;
  subtitle?: string;
  /** Margin below the header block. */
  marginBottom?: number;
};

/** Screen title + optional muted subtitle (Space Grotesk SemiBold). */
export function ScreenHeader({ title, subtitle, marginBottom = 16 }: ScreenHeaderProps) {
  return (
    <View style={{ marginBottom }}>
      <Text style={styles.title}>{title}</Text>
      {subtitle ? <Text style={styles.subtitle}>{subtitle}</Text> : null}
    </View>
  );
}

const styles = StyleSheet.create({
  title: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 28,
    color: Brand.ink,
  },
  subtitle: {
    marginTop: 4,
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
  },
});
