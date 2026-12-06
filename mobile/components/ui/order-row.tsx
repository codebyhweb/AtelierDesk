import { Pressable, StyleSheet, Text, View } from 'react-native';

import { StatusChip, type StatusTone } from '@/components/ui/status-chip';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import type { Order, OrderStatus } from '@/lib/types';

const STATUS_TONE: Record<OrderStatus, StatusTone> = {
  Ready: 'ready',
  Sewing: 'sewing',
  Overdue: 'overdue',
  Cutting: 'cutting',
  Fitting: 'sewing',
  Cancelled: 'due',
};

type OrderRowProps = {
  order: Order;
  onPress?: () => void;
};

/** Order card — customer/item/due on the left, amount + status on the right. */
export function OrderRow({ order, onPress }: OrderRowProps) {
  return (
    <Pressable
      accessibilityRole="button"
      onPress={onPress}
      style={({ pressed }) => [styles.row, pressed && styles.pressed]}>
      <View style={styles.left}>
        <Text style={styles.name}>{order.customer}</Text>
        <Text style={styles.meta}>
          {order.item} · due {order.due}
        </Text>
      </View>
      <View style={styles.right}>
        <Text style={styles.amount}>{order.amount}</Text>
        <StatusChip label={order.status} tone={STATUS_TONE[order.status]} />
      </View>
    </Pressable>
  );
}

const styles = StyleSheet.create({
  row: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 14,
    padding: 14,
    marginBottom: 10,
  },
  pressed: {
    opacity: 0.75,
  },
  left: {
    flex: 1,
    marginRight: 10,
  },
  name: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
  meta: {
    marginTop: 2,
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
  },
  right: {
    alignItems: 'flex-end',
    gap: 4,
  },
  amount: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
});
