import { router } from 'expo-router';
import { ScrollView, StyleSheet, Text, View } from 'react-native';

import { AppHeader, BackHeader, Screen, StatCard, StatusChip, type StatusTone } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { INVENTORY } from '@/lib/mock-data';
import type { InventoryStatus } from '@/lib/types';

const STATUS_TONE: Record<InventoryStatus, StatusTone> = {
  'In stock': 'ready',
  Low: 'overdue',
  Reorder: 'due',
};

export default function InventoryScreen() {
  return (
    <Screen>
      <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
        <AppHeader
          title="Inventory"
          searchable={false}
          left={
            <BackHeader label="Settings" onPress={() => router.back()} style={{ marginBottom: 0 }} />
          }
        />
        <Text style={styles.subtitle}>128 items · 4 low on stock</Text>

        <View style={styles.grid}>
          <StatCard label="Fabrics" value="62" sub="rolls" />
          <StatCard label="Zippers" value="18" sub="low" valueColor={Brand.statusOverdue} />
        </View>

        <View style={styles.card}>
          {INVENTORY.map((item, i) => (
            <View
              key={item.id}
              style={[styles.row, i < INVENTORY.length - 1 && styles.divider]}>
              <View style={styles.rowLeft}>
                <Text style={styles.name}>{item.name}</Text>
                <Text style={styles.qty}>{item.qty}</Text>
              </View>
              <StatusChip label={item.status} tone={STATUS_TONE[item.status]} />
            </View>
          ))}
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
  card: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 14,
    paddingHorizontal: 16,
    paddingVertical: 4,
  },
  row: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingVertical: 13,
  },
  divider: {
    borderBottomWidth: 1,
    borderBottomColor: '#F0ECE5',
  },
  rowLeft: {
    flex: 1,
    marginRight: 10,
  },
  name: {
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 13,
    color: Brand.ink,
  },
  qty: {
    marginTop: 1,
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
  },
});
