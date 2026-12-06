import { Ionicons } from '@expo/vector-icons';
import { router } from 'expo-router';
import { useEffect, useState } from 'react';
import { RefreshControl, ScrollView, StyleSheet, Switch, Text, View } from 'react-native';

import { AppHeader, BackHeader, Button, ErrorView, LoadingView, Screen, useToast } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import {
  fetchBilling,
  formatNaira,
  toggleAutoRenew,
  type BillingInvoice,
  type BillingResponse,
  type BillingSubscription,
} from '@/lib/data';

function subPriceLabel(sub: BillingSubscription | null): string {
  if (!sub || sub.price <= 0) return 'Free forever';
  if (sub.billing_cycle === 'yearly' && sub.price_yearly > 0) {
    return `${formatNaira(sub.price_yearly)}/yr`;
  }
  return `${formatNaira(sub.price)}/mo`;
}

export default function BillingScreen() {
  const toast = useToast();
  const [data, setData] = useState<BillingResponse | null>(null);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [error, setError] = useState<string | null>(null);
  const [busy, setBusy] = useState(false);

  const load = async (isRefresh = false) => {
    if (isRefresh) setRefreshing(true);
    else setLoading(true);
    setError(null);
    try {
      setData(await fetchBilling());
    } catch (e) {
      setError(e instanceof Error ? e.message : 'Could not load billing.');
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  };

  useEffect(() => {
    load();
  }, []);

  const renew = async (value: boolean) => {
    setBusy(true);
    try {
      await toggleAutoRenew(value);
      setData((d) =>
        d
          ? { ...d, subscription: d.subscription ? { ...d.subscription, auto_renew: value } : d.subscription }
          : d,
      );
      toast.success('Auto-renew updated.', 'Saved');
    } catch (e) {
      toast.error(e instanceof Error ? e.message : 'Could not update auto-renew.', 'Failed');
    } finally {
      setBusy(false);
    }
  };

  const sub = data?.subscription ?? null;

  return (
    <Screen>
      <AppHeader
        title="Billing & plan"
        searchable={false}
        left={
          <BackHeader label="Settings" onPress={() => router.back()} style={{ marginBottom: 0 }} />
        }
      />

      {loading && !data ? <LoadingView label="Loading billing…" /> : null}
      {error && !data ? <ErrorView message={error} onRetry={() => load()} /> : null}

      {data ? (
        <ScrollView
          contentContainerStyle={styles.content}
          showsVerticalScrollIndicator={false}
          refreshControl={
            <RefreshControl refreshing={refreshing} onRefresh={() => load(true)} tintColor={Brand.iris} />
          }>
          {/* Current plan */}
          <View style={[styles.card, styles.currentCard]}>
            <View style={styles.currentHeader}>
              <View>
                <Text style={styles.currentLabel}>Current plan</Text>
                <Text style={styles.currentName}>{sub?.plan_name ?? 'Free'}</Text>
              </View>
              <View style={styles.activeBadge}>
                <Text style={styles.activeBadgeText}>
                  {sub?.billing_cycle === 'yearly' ? 'Yearly' : 'Active'}
                </Text>
              </View>
            </View>
            <Text style={styles.currentPrice}>{subPriceLabel(sub)}</Text>

            {sub ? (
              <View style={styles.period}>
                <View style={styles.periodRow}>
                  <Text style={styles.periodLabel}>Start date</Text>
                  <Text style={styles.periodValue}>{formatDate(sub.start_date)}</Text>
                </View>
                <View style={styles.periodRow}>
                  <Text style={styles.periodLabel}>End date</Text>
                  <Text style={styles.periodValue}>{formatDate(sub.end_date)}</Text>
                </View>
              </View>
            ) : null}

            {sub ? (
              <View style={styles.renewRow}>
                <View style={styles.renewTextWrap}>
                  <Text style={styles.renewLabel}>Auto-renew</Text>
                  <Text style={styles.renewHint}>
                    {sub.auto_renew
                      ? sub.end_date
                        ? `Next billing ${formatDate(sub.end_date)}`
                        : 'Renews automatically each cycle'
                      : 'Auto-renew is off'}
                  </Text>
                </View>
                <Switch
                  value={sub.auto_renew}
                  onValueChange={renew}
                  trackColor={{ false: Brand.lineDark, true: Brand.iris }}
                  thumbColor={Brand.white}
                  ios_backgroundColor={Brand.lineDark}
                />
              </View>
            ) : null}

            <Button
              label="View plans & upgrade"
              onPress={() => router.push('/more/plans')}
              style={styles.plansBtn}
            />
          </View>

          {/* Payment history */}
          <Text style={styles.sectionTitle}>Payment history</Text>
          <View style={styles.card}>
            {(data.invoices ?? []).length === 0 ? (
              <Text style={styles.emptyText}>No payments yet.</Text>
            ) : (
              (data.invoices ?? []).map((inv, i) => (
                <InvoiceRow key={inv.id} inv={inv} last={i === (data.invoices?.length ?? 0) - 1} />
              ))
            )}
          </View>
        </ScrollView>
      ) : null}
    </Screen>
  );
}

function InvoiceRow({ inv, last }: { inv: BillingInvoice; last: boolean }) {
  return (
    <View style={[styles.invoiceRow, !last && styles.divider]}>
      <View style={styles.invoiceLeft}>
        <Text style={styles.invoiceDate}>{formatDate(inv.created_at ?? inv.due_date)}</Text>
        <Text style={styles.invoiceStatus}>{inv.status}</Text>
      </View>
      <Text style={styles.invoiceAmount}>{formatNaira(inv.amount)}</Text>
    </View>
  );
}

function formatDate(value: string | null): string {
  if (!value) return '—';
  const d = new Date(value.replace(' ', 'T'));
  if (Number.isNaN(d.getTime())) return value;
  return d.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
}

const styles = StyleSheet.create({
  content: {
    paddingHorizontal: 20,
    paddingTop: 4,
    paddingBottom: 40,
  },
  card: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
    marginBottom: 14,
  },
  currentCard: {
    padding: 18,
  },
  currentHeader: {
    flexDirection: 'row',
    alignItems: 'flex-start',
    justifyContent: 'space-between',
  },
  currentLabel: {
    fontFamily: FontFamily.grotesk,
    fontSize: 12,
    color: Brand.slate,
    marginBottom: 2,
  },
  currentName: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 22,
    color: Brand.ink,
  },
  activeBadge: {
    backgroundColor: Brand.mint,
    borderRadius: 999,
    paddingHorizontal: 10,
    paddingVertical: 4,
  },
  activeBadgeText: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 11,
    color: Brand.irisDeep,
  },
  currentPrice: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 16,
    color: Brand.slate,
    marginTop: 6,
  },
  period: {
    marginTop: 16,
    paddingTop: 12,
    borderTopWidth: 1,
    borderTopColor: '#F0ECE5',
    gap: 8,
  },
  periodRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  periodLabel: {
    fontFamily: FontFamily.grotesk,
    fontSize: 12,
    color: Brand.slate,
  },
  periodValue: {
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 13,
    color: Brand.ink,
  },
  renewRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginTop: 16,
    paddingTop: 14,
    borderTopWidth: 1,
    borderTopColor: '#F0ECE5',
  },
  renewTextWrap: {
    flex: 1,
    paddingRight: 10,
  },
  renewLabel: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
  renewHint: {
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
    marginTop: 2,
  },
  plansBtn: {
    marginTop: 16,
  },
  sectionTitle: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 16,
    color: Brand.ink,
    marginTop: 18,
    marginBottom: 12,
  },
  divider: {
    borderBottomWidth: 1,
    borderBottomColor: '#F0ECE5',
  },
  emptyText: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    padding: 18,
  },
  invoiceRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 18,
    paddingVertical: 14,
  },
  invoiceLeft: {
    gap: 2,
  },
  invoiceDate: {
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 13,
    color: Brand.ink,
  },
  invoiceStatus: {
    fontFamily: FontFamily.grotesk,
    fontSize: 11,
    color: Brand.slate,
    textTransform: 'capitalize',
  },
  invoiceAmount: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 15,
    color: Brand.ink,
  },
});
