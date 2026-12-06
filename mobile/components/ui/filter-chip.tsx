import { Pressable, StyleSheet, Text } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

type FilterChipProps = {
  label: string;
  selected?: boolean;
  onPress?: () => void;
};

/** Pill filter chip — selected is Ink, unselected is outlined white. */
export function FilterChip({ label, selected = false, onPress }: FilterChipProps) {
  return (
    <Pressable
      onPress={onPress}
      style={[
        styles.chip,
        selected ? styles.selected : styles.unselected,
      ]}>
      <Text style={[styles.label, { color: selected ? Brand.paper : '#3A3740' }]}>
        {label}
      </Text>
    </Pressable>
  );
}

const styles = StyleSheet.create({
  chip: {
    paddingHorizontal: 14,
    paddingVertical: 7,
    borderRadius: 999,
  },
  selected: {
    backgroundColor: Brand.ink,
  },
  unselected: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
  },
  label: {
    fontFamily: FontFamily.grotesk,
    fontSize: 12,
  },
});
