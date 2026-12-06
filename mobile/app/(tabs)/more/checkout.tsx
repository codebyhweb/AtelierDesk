import { router, useLocalSearchParams } from 'expo-router';
import { useEffect, useState } from 'react';
import { ScrollView, StyleSheet, Text, View } from 'react-native';

import {
  AppHeader,
  BackHeader,
  Button,
  ErrorView,
  FilterChip,
  LoadingView,
  Screen,
  useToast,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import {
  fetchBilling,
  formatNaira,
  quoteBilling,
  subscribeToPlan,
  type BillingPlan,
  type BillingQuote,
} from '@/lib/data';

const MONTH_OPTIONS = [1, 3, 6, 12];

export default function CheckoutScreen() {
  const toast = useToast();
  const { planId } = useLocalSearchParams<{ planId?: string }>();
  const id = Array.isArray(planId) ? planId[0] : (planId ?? '');

  const [plan, setPlan] = useState<BillingPlan | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [cycle, setCycle] = useState<'monthly' | 'yearly'>('monthly');
  const [months, setMonths] = useState(1);
  const [quote, setQuote] = useState<BillingQuote | null>(null);
  const [busy, setBusy] = useState(false);

  // Load the plan.
  useEffect(() => {
    let active = true;
    fetchBilling()
      .then((res) => {
        if (!active) return;
        const found = (res.plans ?? []).find((p) => String(p.id) === id) ?? null;
        if (!found) setError('Plan not found.');
        setPlan(found);
      })
      .catch((e) => {
        if (active) setError(e instanceof Error ? e.message : 'Could not load the plan.');
      })
      .finally(() => {
        if (active) setLoading(false);
      });
    return () => {
      active = false;
    };
  }, [id]);

  // Fetch the prorated quote whenever the selection changes.
  useEffect(() => {
    if (!plan) return;
    let active = true;
    quoteBilling(plan.id, cycle, months)
      .then((res) => {
        if (active) setQuote(res.quote);
      })
      .catch(() => {});
    return () => {
      active = false;
    };
  }, [plan, cycle, months]);

  const newCost = quote?.new_cost ?? (plan ? (cycle === 'yearly' ? plan.price_yearly : plan.price * months) : 0);
  const credit = quote?.credit ?? 0;
  const charge = quote?.charge ?? newCost;

  const confirm = async () => {
    if (!plan || busy) return;
    setBusy(true);
    try {
      const res = await subscribeToPlan(plan.id, cycle, months);
      const paid = res.quote?.charge ?? newCost;
      if (paid > 0) {
        toast.success(`You’re now on ${res.subscription.plan_name}.`, `${formatNaira(paid)} charged`);
      } else if (credit > 0) {
        toast.success(
          `You’re now on ${res.subscription.plan_name}.`,
          `Credit applied — no payment due`,
        );
      } else {
        toast.success(`You’re now on ${res.subscription.plan_name}.`, 'Plan active');
      }
      router.replace('/more/billing');
    } catch (e) {
      toast.error(e instanceof Error ? e.message : 'Could not complete your subscription.', 'Failed');
    } finally {
      setBusy(false);
    }
  };

  return (
    <Screen>
      <AppHeader
        title="Checkout"
        searchable={false}
        left={<BackHeader label="Plans" onPress={() => router.back()} style={{ marginBottom: 0 }} />}
      />

      {loading ? <LoadingView label="Loading…" /> : null}
      {error ? <ErrorView message={error} onRetry={() => router.replace('/more/plans')} /> : null}

      {!loading && !error && plan ? (
        <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
          {/* Summary */}
          <View style={styles.summary}>
            <View style={styles.summaryRow}>
              <Text style={styles.summaryLabel}>Plan</Text>
              <Text style={styles.summaryValue}>{plan.name}</Text>
            </View>
            <View style={styles.summaryRow}>
              <Text style={styles.summaryLabel}>Billing cycle</Text>
              <Text style={styles.summaryValue}>
                {cycle === 'yearly' ? 'Yearly (12 months)' : `${months} month${months > 1 ? 's' : ''}`}
              </Text>
            </View>
            <View style={styles.summaryRow}>
              <Text style={styles.summaryLabel}>Plan total</Text>
              <Text style={styles.summaryValue}>{formatNaira(newCost)}</Text>
            </View>
            {credit > 0 ? (
              <View style={styles.summaryRow}>
                <Text style={styles.summaryLabel}>Credit from current plan</Text>
                <Text style={styles.creditValue}>−{formatNaira(credit)}</Text>
              </View>
            ) : null}
            <View style={[styles.summaryRow, styles.summaryTotal]}>
              <Text style={styles.summaryLabel}>Amount due</Text>
              <Text style={styles.totalValue}>{formatNaira(charge)}</Text>
            </View>
            {credit > 0 ? (
              <Text style={styles.creditHint}>
                Unused time on your current plan is credited toward this one.
              </Text>
            ) : null}
          </View>

          {/* Billing cycle */}
          <Text style={styles.section}>Billing cycle</Text>
          <View style={styles.chips}>
            <FilterChip label="Monthly" selected={cycle === 'monthly'} onPress={() => setCycle('monthly')} />
            <FilterChip label="Yearly" selected={cycle === 'yearly'} onPress={() => setCycle('yearly')} />
          </View>
          {cycle === 'yearly' && plan.price_yearly > 0 ? (
            <Text style={styles.hint}>
              {formatNaira(plan.price_yearly)} for 12 months —{' '}
              {formatNaira(plan.price * 12 - plan.price_yearly)} off.
            </Text>
          ) : null}

          {/* Months (monthly only) */}
          {cycle === 'monthly' ? (
            <>
              <Text style={styles.section}>Months</Text>
              <View style={styles.chips}>
                {MONTH_OPTIONS.map((m) => (
                  <FilterChip
                    key={m}
                    label={m === 1 ? '1 month' : `${m} months`}
                    selected={months === m}
                    onPress={() => setMonths(m)}
                  />
                ))}
              </View>
            </>
          ) : null}

          <Button
            label={
              charge > 0
                ? `Confirm payment · ${formatNaira(charge)}`
                : credit > 0
                  ? 'Confirm — credit covers it'
                  : `Confirm · ${formatNaira(0)}`
            }
            loading={busy}
            onPress={confirm}
            style={styles.confirm}
          />
        </ScrollView>
      ) : null}
    </Screen>
  );
}

const styles = StyleSheet.create({
  content: {
    paddingHorizontal: 20,
    paddingBottom: 40,
  },
  summary: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
    padding: 18,
    marginBottom: 18,
  },
  summaryRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingVertical: 8,
  },
  summaryTotal: {
    borderTopWidth: 1,
    borderTopColor: '#F0ECE5',
    marginTop: 8,
    paddingTop: 14,
  },
  summaryLabel: {
    fontFamily: FontFamily.grotesk,
    fontSize: 13,
    color: Brand.slate,
    flex: 1,
    paddingRight: 10,
  },
  summaryValue: {
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
  creditValue: {
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 14,
    color: Brand.statusPaid,
  },
  totalValue: {
    fontFamily: FontFamily.groteskBold,
    fontSize: 20,
    color: Brand.irisDeep,
  },
  creditHint: {
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
    marginTop: 10,
    lineHeight: 17,
  },
  section: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 15,
    color: Brand.ink,
    marginBottom: 10,
  },
  chips: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
    marginBottom: 18,
  },
  hint: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    marginTop: -10,
    marginBottom: 18,
    lineHeight: 19,
  },
  confirm: {
    marginTop: 8,
  },
});
