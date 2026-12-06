import { router } from 'expo-router';
import { ScrollView, StyleSheet, Text, View } from 'react-native';

import { AppHeader, BackHeader, Screen, StatCard } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { SALES_BARS } from '@/lib/mock-data';

export default function ReportsScreen() {
  return (
    <Screen>
      <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
        <AppHeader
          title="Reports"
          searchable={false}
          left={
            <BackHeader label="Settings" onPress={() => router.back()} style={{ marginBottom: 0 }} />
          }
        />
        <Text style={styles.subtitle}>Last 6 months</Text>

        <View style={styles.grid}>
          <StatCard label="Sales" value="₦4.82M" />
          <StatCard variant="filled" label="Net profit" value="₦3.19M" />
        </View>

        <View style={styles.chartCard}>
          <Text style={styles.chartTitle}>Monthly sales</Text>
          <View style={styles.bars}>
            {SALES_BARS.map((bar) => (
              <View key={bar.label} style={styles.barCol}>
                <View
                  style={[
                    styles.bar,
                    {
                      height: bar.height,
                      backgroundColor: bar.accent ? Brand.iris : Brand.mint,
                    },
                  ]}
                />
                <Text style={styles.barLabel}>{bar.label}</Text>
              </View>
            ))}
          </View>
        </View>

        <View style={styles.aiBox}>
          <Text style={styles.aiText}>
            💡 AI: Bridal orders drive 44% of profit — consider a premium bridal package.
          </Text>
        </View>
      </ScrollView>
    </Screen>
  );
}

const styles = StyleSheet.create({
  content: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 32,
  },
  subtitle: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    marginBottom: 16,
  },
  grid: {
    flexDirection: 'row',
    gap: 10,
    marginBottom: 14,
  },
  chartCard: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
    padding: 18,
    marginBottom: 14,
  },
  chartTitle: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
    marginBottom: 16,
  },
  bars: {
    flexDirection: 'row',
    alignItems: 'flex-end',
    gap: 10,
    height: 120,
  },
  barCol: {
    flex: 1,
    flexDirection: 'column',
    alignItems: 'center',
    justifyContent: 'flex-end',
    height: '100%',
  },
  bar: {
    width: '100%',
    borderTopLeftRadius: 6,
    borderTopRightRadius: 6,
  },
  barLabel: {
    marginTop: 6,
    fontFamily: FontFamily.grotesk,
    fontSize: 10,
    color: Brand.slate,
  },
  aiBox: {
    backgroundColor: Brand.mint,
    borderRadius: 12,
    padding: 14,
  },
  aiText: {
    fontFamily: FontFamily.body,
    fontSize: 12,
    lineHeight: 18,
    color: Brand.iris,
  },
});
