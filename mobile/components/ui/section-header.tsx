import { StyleSheet, Text } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

type SectionHeaderProps = {
  title: string;
  marginTop?: number;
  marginBottom?: number;
};

/** Small Space Grotesk section title (e.g. "Today's schedule"). */
export function SectionHeader({
  title,
  marginTop = 20,
  marginBottom = 12,
}: SectionHeaderProps) {
  return (
    <Text style={[styles.title, { marginTop, marginBottom }]}>{title}</Text>
  );
}

const styles = StyleSheet.create({
  title: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 15,
    color: Brand.ink,
  },
});
