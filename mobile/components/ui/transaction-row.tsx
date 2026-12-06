import { StyleSheet, Text, View } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import type { Transaction } from '@/lib/types';

type TransactionRowProps = {
  transaction: Transaction;
  last?: boolean;
};

/** Payment transaction line — label/sub left, coloured amount right. */
export function TransactionRow({ transaction, last = false }: TransactionRowProps) {
  const incoming = transaction.kind === 'in';
  return (
    <View style={[styles.row, !last && styles.divider]}>
      <View style={styles.left}>
        <Text style={styles.label}>{transaction.label}</Text>
        <Text style={styles.sub}>{transaction.sub}</Text>
      </View>
      <Text
        style={[
          styles.amount,
          { color: incoming ? Brand.statusPaid : Brand.statusOverdue },
        ]}>
        {transaction.amount}
      </Text>
    </View>
  );
}

const styles = StyleSheet.create({
  row: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingVertical: 12,
  },
  divider: {
    borderBottomWidth: 1,
    borderBottomColor: '#F0ECE5',
  },
  left: {
    flex: 1,
    marginRight: 10,
  },
  label: {
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 13,
    color: Brand.ink,
  },
  sub: {
    marginTop: 1,
    fontFamily: FontFamily.body,
    fontSize: 11,
    color: Brand.slate,
  },
  amount: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
  },
});
