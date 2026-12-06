import { router, useLocalSearchParams } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useState } from 'react';
import { Pressable, ScrollView, StyleSheet, Text, View } from 'react-native';

import {
  AppHeader,
  BackHeader,
  ErrorView,
  LoadingView,
  Screen,
  StatusChip,
  useToast,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { fetchOrder, formatDue, formatNaira, updateOrderStatus } from '@/lib/data';
import { ORDER_LIFECYCLE, lifecycleLabel } from '@/lib/orders';
import { useApiData } from '@/lib/use-api-data';

export default function OrderDetailScreen() {
  const toast = useToast();
  const { uuid } = useLocalSearchParams<{ uuid: string }>();
  const orderId = Array.isArray(uuid) ? uuid[0] : (uuid ?? '');

  const { data, loading, error, refresh } = useApiData(
    () => fetchOrder(orderId),
    [orderId],
  );
  const [saving, setSaving] = useState(false);

  const order = data?.order;
  const current = order?.lifecycle ?? 'draft';
  const currentIndex = ORDER_LIFECYCLE.indexOf(current);

  const setStage = async (stage: string) => {
    if (stage === current) return;
    setSaving(true);
    try {
      await updateOrderStatus(orderId, stage);
      toast.success(`Moved to ${lifecycleLabel(stage)}`, 'Updated');
      refresh();
    } catch (e) {
      toast.error(e instanceof Error ? e.message : 'Could not update the order.', 'Failed');
    } finally {
      setSaving(false);
    }
  };

  return (
    <Screen>
      <StatusBar style="dark" />
      <View style={styles.headerPad}>
        <AppHeader
          title={order?.order_number ?? 'Order'}
          searchable={false}
          left={
            <BackHeader
              variant="round"
              label="Orders"
              onPress={() => router.back()}
              style={{ marginBottom: 0 }}
            />
          }
        />
      </View>

      {loading && !data ? (
        <View style={styles.stateWrap}>
          <LoadingView label="Loading order…" />
        </View>
      ) : error && !data ? (
        <View style={styles.stateWrap}>
          <ErrorView message={error} onRetry={refresh} />
        </View>
      ) : !order ? (
        <View style={styles.stateWrap}>
          <ErrorView message="Order not found." onRetry={refresh} />
        </View>
      ) : (
        <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
          <View style={styles.headRow}>
            <View>
              <Text style={styles.customer}>{order.customer}</Text>
              <Text style={styles.item}>
                {order.item}
                {order.quantity > 1 ? ` × ${order.quantity}` : ''}
              </Text>
            </View>
            <StatusChip label={order.status} tone="sewing" />
          </View>

          <View style={styles.summary}>
            <SummaryRow label="Garment" value={order.garment_type ?? order.item} />
            <SummaryRow label="Due" value={order.due ? formatDue(order.due) : '—'} />
            <SummaryRow label="Priority" value={order.priority ?? 'normal'} />
            {order.assigned_staff ? (
              <SummaryRow label="Staff" value={order.assigned_staff} />
            ) : null}
            <SummaryRow label="Estimated" value={formatNaira(order.total_amount)} />
            <SummaryRow label="Deposit paid" value={formatNaira(order.amount_paid)} />
            <SummaryRow label="Balance" value={formatNaira(order.balance)} accent={order.balance > 0} />
            {order.customer_phone ? (
              <SummaryRow label="Customer phone" value={order.customer_phone} />
            ) : null}
          </View>

          {order.special_instructions ? (
            <View style={styles.notes}>
              <Text style={styles.notesLabel}>Special instructions</Text>
              <Text style={styles.notesText}>{order.special_instructions}</Text>
            </View>
          ) : null}

          <Text style={styles.sectionTitle}>Order lifecycle</Text>
          <ScrollView
            horizontal
            showsHorizontalScrollIndicator={false}
            contentContainerStyle={styles.lifecycleRow}>
            {ORDER_LIFECYCLE.map((stage, i) => {
              const isCurrent = stage === current;
              const isDone = currentIndex >= 0 && i < currentIndex;
              return (
                <Pressable
                  key={stage}
                  accessibilityRole="button"
                  disabled={saving}
                  onPress={() => setStage(stage)}
                  style={[styles.stage, isCurrent && styles.stageCurrent, isDone && styles.stageDone]}>
                  <Text
                    style={[
                      styles.stageText,
                      isCurrent && styles.stageTextCurrent,
                      isDone && styles.stageTextDone,
                    ]}>
                    {isDone ? '✓ ' : ''}
                    {lifecycleLabel(stage)}
                  </Text>
                </Pressable>
              );
            })}
          </ScrollView>

          <Text style={styles.tapHint}>Tap a stage to move the order to it.</Text>
        </ScrollView>
      )}
    </Screen>
  );
}

function SummaryRow({
  label,
  value,
  accent,
}: {
  label: string;
  value: string;
  accent?: boolean;
}) {
  return (
    <View style={styles.sumRow}>
      <Text style={styles.sumLabel}>{label}</Text>
      <Text style={[styles.sumValue, accent && styles.sumAccent]}>{value}</Text>
    </View>
  );
}

const styles = StyleSheet.create({
  stateWrap: {
    flex: 1,
    justifyContent: 'center',
  },
  headerPad: {
    paddingHorizontal: 20,
    paddingTop: 8,
  },
  content: {
    paddingTop: 4,
    paddingHorizontal: 20,
    paddingBottom: 32,
  },
  headRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 14,
  },
  customer: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 22,
    color: Brand.ink,
  },
  item: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    marginTop: 2,
  },
  summary: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
    paddingHorizontal: 16,
    marginBottom: 12,
  },
  sumRow: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 12,
    borderBottomWidth: 1,
    borderBottomColor: '#F0ECE5',
  },
  sumLabel: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
  },
  sumValue: {
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 13,
    color: Brand.ink,
  },
  sumAccent: {
    color: Brand.statusDue,
  },
  notes: {
    backgroundColor: Brand.sand,
    borderRadius: 16,
    padding: 16,
    marginBottom: 8,
  },
  notesLabel: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 13,
    color: Brand.ink,
    marginBottom: 6,
  },
  notesText: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    lineHeight: 19,
    color: Brand.ink,
  },
  sectionTitle: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 15,
    color: Brand.ink,
    marginTop: 18,
    marginBottom: 12,
  },
  lifecycleRow: {
    gap: 8,
    paddingRight: 20,
  },
  stage: {
    paddingHorizontal: 14,
    paddingVertical: 9,
    borderRadius: 999,
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
  },
  stageCurrent: {
    backgroundColor: Brand.iris,
    borderColor: Brand.iris,
  },
  stageDone: {
    backgroundColor: Brand.mint,
    borderColor: Brand.mint,
  },
  stageText: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 12,
    color: Brand.slate,
  },
  stageTextCurrent: {
    color: Brand.white,
  },
  stageTextDone: {
    color: Brand.iris,
  },
  tapHint: {
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slateLight,
    marginTop: 10,
    textAlign: 'center',
  },
});
