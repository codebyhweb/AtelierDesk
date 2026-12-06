import { Ionicons } from '@expo/vector-icons';
import { router } from 'expo-router';
import { useEffect, useState } from 'react';
import { ScrollView, StyleSheet, Text, View } from 'react-native';

import { AppHeader, BackHeader, Button, ErrorView, LoadingView, Screen } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { fetchBilling, formatNaira, type BillingPlan } from '@/lib/data';

export default function PlansScreen() {
  const [plans, setPlans] = useState<BillingPlan[]>([]);
  const [currentPlanId, setCurrentPlanId] = useState<number | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    let active = true;
    fetchBilling()
      .then((res) => {
        if (!active) return;
        setPlans(res.plans ?? []);
        setCurrentPlanId(res.subscription?.plan_id ?? null);
      })
      .catch((e) => {
        if (active) setError(e instanceof Error ? e.message : 'Could not load plans.');
      })
      .finally(() => {
        if (active) setLoading(false);
      });
    return () => {
      active = false;
    };
  }, []);

  return (
    <Screen>
      <AppHeader
        title="Plans"
        searchable={false}
        left={<BackHeader label="Billing" onPress={() => router.back()} style={{ marginBottom: 0 }} />}
      />
      <Text style={styles.subtitle}>Pick a plan and choose how often you’d like to be billed.</Text>

      {loading ? <LoadingView label="Loading plans…" /> : null}
      {error ? <ErrorView message={error} onRetry={() => router.replace('/more/plans')} /> : null}

      {!loading && !error ? (
        <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
          {plans.map((plan) => {
            const isCurrent = plan.id === currentPlanId;
            const yearlySave = savingsPct(plan);
            return (
              <View key={plan.id} style={[styles.card, isCurrent && styles.cardCurrent]}>
                {isCurrent ? (
                  <View style={styles.currentChip}>
                    <Text style={styles.currentChipText}>Current</Text>
                  </View>
                ) : null}

                <Text style={styles.planName}>{plan.name}</Text>

                <View style={styles.prices}>
                  <View style={styles.priceBlock}>
                    <Text style={styles.priceValue}>
                      {plan.price > 0 ? formatNaira(plan.price) : 'Free'}
                      {plan.price > 0 ? <Text style={styles.pricePer}>/mo</Text> : null}
                    </Text>
                    <Text style={styles.priceLabel}>Monthly</Text>
                  </View>
                  <View style={styles.priceBlock}>
                    <Text style={[styles.priceValue, styles.yearlyValue]}>
                      {plan.price_yearly > 0 ? formatNaira(plan.price_yearly) : '—'}
                      {plan.price_yearly > 0 ? <Text style={styles.pricePer}>/yr</Text> : null}
                    </Text>
                    <Text style={styles.priceLabel}>
                      Yearly{yearlySave > 0 ? ` · save ${yearlySave}%` : ''}
                    </Text>
                  </View>
                </View>

                <View style={styles.features}>
                  {(plan.features ?? []).map((f, i) => (
                    <View key={i} style={styles.featureRow}>
                      <Ionicons name="checkmark-circle" size={16} color={Brand.iris} />
                      <Text style={styles.featureText}>{f}</Text>
                    </View>
                  ))}
                </View>

                {isCurrent ? (
                  <View style={styles.activeRow}>
                    <Text style={styles.activeText}>You’re on this plan</Text>
                  </View>
                ) : (
                  <Button
                    label="Choose plan"
                    onPress={() =>
                      router.push({ pathname: '/more/checkout', params: { planId: String(plan.id) } })
                    }
                    style={styles.chooseBtn}
                  />
                )}
              </View>
            );
          })}
        </ScrollView>
      ) : null}
    </Screen>
  );
}

function savingsPct(plan: BillingPlan): number {
  if (plan.price > 0 && plan.price_yearly > 0) {
    const annualMonthly = plan.price * 12;
    return Math.round(((annualMonthly - plan.price_yearly) / annualMonthly) * 100);
  }
  return 0;
}

const styles = StyleSheet.create({
  subtitle: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    marginBottom: 16,
    paddingHorizontal: 20,
    lineHeight: 19,
  },
  content: {
    paddingHorizontal: 20,
    paddingBottom: 40,
  },
  card: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 20,
    padding: 20,
    marginBottom: 16,
    position: 'relative',
  },
  cardCurrent: {
    borderColor: Brand.iris,
    borderWidth: 2,
  },
  currentChip: {
    position: 'absolute',
    top: 16,
    right: 16,
    backgroundColor: Brand.iris,
    borderRadius: 999,
    paddingHorizontal: 10,
    paddingVertical: 4,
  },
  currentChipText: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 10,
    color: Brand.white,
    textTransform: 'uppercase',
  },
  planName: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 22,
    color: Brand.ink,
  },
  prices: {
    flexDirection: 'row',
    gap: 12,
    marginTop: 14,
  },
  priceBlock: {
    flex: 1,
    backgroundColor: Brand.paper,
    borderRadius: 14,
    padding: 14,
  },
  priceValue: {
    fontFamily: FontFamily.groteskBold,
    fontSize: 22,
    color: Brand.ink,
  },
  yearlyValue: {
    color: Brand.irisDeep,
  },
  pricePer: {
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
  },
  priceLabel: {
    fontFamily: FontFamily.grotesk,
    fontSize: 11,
    color: Brand.slate,
    marginTop: 2,
  },
  features: {
    marginTop: 16,
    gap: 9,
  },
  featureRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
  },
  featureText: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    flex: 1,
  },
  chooseBtn: {
    marginTop: 18,
  },
  activeRow: {
    marginTop: 18,
    alignItems: 'center',
    paddingVertical: 12,
    borderRadius: 12,
    backgroundColor: Brand.mint,
  },
  activeText: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 13,
    color: Brand.irisDeep,
  },
});
