import { Ionicons } from '@expo/vector-icons';
import { router, useFocusEffect } from 'expo-router';
import { useCallback, useRef, useState } from 'react';
import { Pressable, RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';

import {
  AppHeader,
  CustomerRow,
  ErrorView,
  Fab,
  FilterChip,
  LoadingView,
  Screen,
  SearchBar,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { fetchCustomers, toDisplayCustomer } from '@/lib/data';
import { useApiData } from '@/lib/use-api-data';

type Filter = 'all' | 'balance' | 'paid';

const FILTERS: { key: Filter; label: string }[] = [
  { key: 'all', label: 'All' },
  { key: 'balance', label: 'With balance' },
  { key: 'paid', label: 'Paid up' },
];

export default function CustomersScreen() {
  const { data, loading, error, refresh } = useApiData(fetchCustomers, []);
  const [query, setQuery] = useState('');
  const [filter, setFilter] = useState<Filter>('all');
  const focusedOnce = useRef(false);

  // Refresh when returning from add / import / profile (skip the initial focus,
  // which useApiData already handles).
  useFocusEffect(
    useCallback(() => {
      if (focusedOnce.current) {
        refresh();
      } else {
        focusedOnce.current = true;
      }
    }, [refresh]),
  );

  const q = query.trim().toLowerCase();
  const customers = data?.customers ?? [];
  const visible = customers
    .filter((c) => c.name.toLowerCase().includes(q))
    .filter((c) => {
      if (filter === 'balance') return c.balance > 0.01;
      if (filter === 'paid') return c.balance <= 0.01;
      return true;
    });

  const placeholder = customers.length
    ? `Search ${customers.length} customers`
    : 'Search customers';

  return (
    <Screen>
      <ScrollView
        contentContainerStyle={styles.content}
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={loading} onRefresh={refresh} tintColor={Brand.iris} />}>
        <AppHeader
          title="Customers"
          searchable={false}
          right={
            <Pressable
              accessibilityRole="button"
              accessibilityLabel="Import customers"
              onPress={() => router.push('/customers/import')}
              hitSlop={6}
              style={({ pressed }) => [styles.headerAction, pressed && styles.pressed]}>
              <Ionicons name="download-outline" size={17} color={Brand.ink} />
            </Pressable>
          }
        />

        <SearchBar
          placeholder={placeholder}
          value={query}
          onChangeText={setQuery}
          autoCorrect={false}
        />

        <View style={styles.filterRow}>
          {FILTERS.map((f) => (
            <FilterChip
              key={f.key}
              label={f.label}
              selected={filter === f.key}
              onPress={() => setFilter(f.key)}
            />
          ))}
        </View>

        {loading && !data ? <LoadingView label="Loading customers…" /> : null}
        {error && !data ? <ErrorView message={error} onRetry={refresh} /> : null}

        {data && visible.length === 0 ? (
          <Text style={styles.empty}>
            {q || filter !== 'all'
              ? 'No customers match your search.'
              : 'No customers yet. Tap + to add one.'}
          </Text>
        ) : (
          visible.map((customer) => (
            <CustomerRow
              key={customer.id}
              customer={toDisplayCustomer(customer)}
              onPress={() =>
                router.push({ pathname: '/customers/[uuid]', params: { uuid: customer.id } })
              }
            />
          ))
        )}
      </ScrollView>

      <Fab accessibilityLabel="Add customer" onPress={() => router.push('/customers/add')} />
    </Screen>
  );
}

const styles = StyleSheet.create({
  content: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 96,
  },
  headerAction: {
    width: 36,
    height: 36,
    borderRadius: 18,
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    alignItems: 'center',
    justifyContent: 'center',
  },
  pressed: {
    opacity: 0.7,
  },
  filterRow: {
    flexDirection: 'row',
    gap: 8,
    marginBottom: 16,
    marginTop: 2,
  },
  empty: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    textAlign: 'center',
    paddingVertical: 32,
  },
});
