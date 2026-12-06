import { useState } from 'react';
import { Pressable, RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';

import {
  AppHeader,
  ErrorView,
  LoadingView,
  RecordPaymentModal,
  Screen,
  SectionHeader,
  StatCard,
  TransactionRow,
  useToast,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import {
  fetchPayments,
  formatNaira,
  formatNairaCompact,
  toDisplayTransaction,
  type ApiPaymentOrder,
} from '@/lib/data';
import { useApiData } from '@/lib/use-api-data';

export default function PaymentsScreen() {
  const { data, loading, error, refresh } = useApiData(fetchPayments, []);
  const toast = useToast();
  const [payingOrder, setPayingOrder] = useState<ApiPaymentOrder | null>(null);

  if (loading && !data) {
    return (
      <Screen>
        <LoadingView label="Loading payments…" />
      </Screen>
    );
  }

  if (error && !data) {
    return (
      <Screen>
        <ErrorView message={error} onRetry={refresh} />
      </Screen>
    );
  }

  const stats = data?.stats;
  const orders = data?.orders ?? [];
  const transactions = data?.payments ?? [];

  return (
    <Screen>
      <ScrollView
        contentContainerStyle={styles.content}
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={loading} onRefresh={refresh} tintColor={Brand.iris} />}>
        <AppHeader title="Payments" searchable={false} />

        <StatCard
          variant="filled"
          label="Collected · August"
          value={formatNaira(stats?.collected_month ?? 0)}
          style={styles.hero}
        />

        <View style={styles.grid}>
          <StatCard
            label="Outstanding"
            value={formatNairaCompact(stats?.outstanding ?? 0)}
            valueColor={Brand.statusDue}
          />
          <StatCard label="Deposits" value={formatNairaCompact(stats?.deposits ?? 0)} />
        </View>

        <SectionHeader title="Outstanding orders" />

        {orders.length === 0 ? (
          <StatCard label="No outstanding orders" value="—" variant="outline" />
        ) : (
          orders.map((order) => (
            <View key={order.uuid} style={styles.orderCard}>
              <View style={styles.orderTop}>
                <View style={styles.orderInfo}>
                  <Text style={styles.orderName}>{order.customer_name}</Text>
                  <Text style={styles.orderItem}>
                    {order.item}
                    {order.order_number ? ` · ${order.order_number}` : ''}
                  </Text>
                </View>
                <Text style={styles.orderBalance}>{formatNaira(order.outstanding)}</Text>
              </View>

              <View style={styles.amountRow}>
                <View style={styles.amountStat}>
                  <Text style={styles.amountLabel}>Estimated</Text>
                  <Text style={styles.amountValue}>{formatNaira(order.estimated_cost)}</Text>
                </View>
                <View style={styles.amountStat}>
                  <Text style={styles.amountLabel}>Paid</Text>
                  <Text style={styles.amountValue}>{formatNaira(order.amount_paid)}</Text>
                </View>
                {order.discount > 0.01 ? (
                  <View style={styles.amountStat}>
                    <Text style={styles.amountLabel}>Discount</Text>
                    <Text style={styles.amountValue}>−{formatNaira(order.discount)}</Text>
                  </View>
                ) : null}
              </View>

              <Pressable
                accessibilityRole="button"
                onPress={() => setPayingOrder(order)}
                style={({ pressed }) => [styles.payBtn, pressed && styles.pressed]}>
                <Text style={styles.payBtnText}>Record payment</Text>
              </Pressable>
            </View>
          ))
        )}

        <SectionHeader title="Recent transactions" />

        {transactions.length === 0 ? (
          <StatCard label="No payments yet" value="—" variant="outline" />
        ) : (
          <View style={styles.card}>
            {transactions.map((t, i) => (
              <TransactionRow
                key={t.id}
                transaction={toDisplayTransaction(t)}
                last={i === transactions.length - 1}
              />
            ))}
          </View>
        )}
      </ScrollView>

      <RecordPaymentModal
        order={payingOrder}
        visible={payingOrder !== null}
        onClose={() => setPayingOrder(null)}
        onRecorded={() => {
          toast.success('Balance updated.', 'Done');
          refresh();
        }}
      />
    </Screen>
  );
}

const styles = StyleSheet.create({
  content: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 32,
  },
  hero: {
    marginBottom: 10,
  },
  grid: {
    flexDirection: 'row',
    gap: 10,
    marginBottom: 6,
  },
  orderCard: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 14,
    padding: 14,
    marginBottom: 10,
  },
  orderTop: {
    flexDirection: 'row',
    alignItems: 'center',
  },
  orderInfo: {
    flex: 1,
  },
  orderName: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 15,
    color: Brand.ink,
  },
  orderItem: {
    marginTop: 2,
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
  },
  orderBalance: {
    fontFamily: FontFamily.groteskBold,
    fontSize: 16,
    color: Brand.statusDue,
  },
  amountRow: {
    flexDirection: 'row',
    gap: 8,
    marginTop: 12,
    marginBottom: 12,
  },
  amountStat: {
    flex: 1,
    backgroundColor: Brand.paper,
    borderRadius: 10,
    paddingVertical: 8,
    paddingHorizontal: 10,
  },
  amountLabel: {
    fontFamily: FontFamily.body,
    fontSize: 10,
    color: Brand.slateLight,
  },
  amountValue: {
    marginTop: 2,
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 13,
    color: Brand.ink,
  },
  payBtn: {
    backgroundColor: Brand.mint,
    borderRadius: 11,
    paddingVertical: 12,
    alignItems: 'center',
  },
  payBtnText: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 13,
    color: Brand.iris,
  },
  pressed: {
    opacity: 0.7,
  },
  card: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 14,
    paddingHorizontal: 16,
    paddingVertical: 4,
  },
});

