import { StyleSheet, Text } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

export type StatusTone = 'ready' | 'sewing' | 'overdue' | 'cutting' | 'paid' | 'due';

const TONES: Record<StatusTone, { bg: string; fg: string }> = {
  ready: { bg: Brand.mint, fg: Brand.iris },
  sewing: { bg: Brand.sand, fg: Brand.statusDue },
  overdue: { bg: Brand.clay, fg: Brand.statusOverdue },
  cutting: { bg: Brand.lavender, fg: Brand.iris },
  paid: { bg: Brand.mint, fg: Brand.iris },
  due: { bg: Brand.sand, fg: Brand.statusDue },
};

type StatusChipProps = {
  label: string;
  tone?: StatusTone;
};

/** Small pill used for order / payment statuses. */
export function StatusChip({ label, tone = 'ready' }: StatusChipProps) {
  const { bg, fg } = TONES[tone];
  return (
    <Text style={[styles.chip, { backgroundColor: bg, color: fg }]}>{label}</Text>
  );
}

const styles = StyleSheet.create({
  chip: {
    alignSelf: 'flex-start',
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: 999,
    fontSize: 11,
    fontFamily: FontFamily.groteskSemiBold,
    overflow: 'hidden',
  },
});
