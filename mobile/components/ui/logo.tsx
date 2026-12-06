import { StyleSheet, Text, View, type StyleProp, type ViewStyle } from 'react-native';

import { LogoBadge } from '@/components/ui/stitch-mark';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

type LogoProps = {
  /** Mark/badge size in px. */
  size?: number;
  /** `light` for dark backgrounds, `dark` for light backgrounds. */
  tone?: 'light' | 'dark';
  /** Show the "Run your fashion business smarter." tagline. */
  tagline?: boolean;
  style?: StyleProp<ViewStyle>;
};

/**
 * AtelierDesk wordmark lockup: badge + "Stitch" + "Flow" (accent colour).
 */
export function Logo({ size = 44, tone = 'dark', tagline = false, style }: LogoProps) {
  const onDark = tone === 'light';
  const wordmarkColor = onDark ? Brand.paper : Brand.ink;
  const accentColor = onDark ? Brand.terracotta : Brand.iris;

  return (
    <View style={[styles.container, style]}>
      <View style={styles.row}>
        <LogoBadge size={size} markColor="#FFFFFF" />
        <Text style={[styles.wordmark, { color: wordmarkColor, fontSize: size * 0.56 }]}>
          Stitch<Text style={{ color: accentColor }}>Flow</Text>
        </Text>
      </View>
      {tagline ? (
        <Text
          style={[
            styles.tagline,
            { color: onDark ? 'rgba(250,248,245,0.65)' : Brand.slate },
          ]}>
          Run your fashion business smarter.
        </Text>
      ) : null}
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    alignItems: 'center',
  },
  row: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
  },
  wordmark: {
    fontFamily: FontFamily.groteskSemiBold,
    letterSpacing: -0.5,
  },
  tagline: {
    marginTop: 12,
    textAlign: 'center',
    maxWidth: 240,
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 19,
    lineHeight: 26,
  },
});
