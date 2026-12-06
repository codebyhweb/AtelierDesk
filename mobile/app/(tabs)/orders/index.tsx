import { router } from 'expo-router';
import { useState } from 'react';
import { RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';

import { AppHeader, ErrorView, Fab, FilterChip, LoadingView, OrderRow, Screen, SearchBar } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { fetchOrders, toDisplayOrder } from '@/lib/data';
import type { OrderStatus } from '@/lib/types';
import { useApiData, useDebouncedValue } from '@/lib/use-api-data';

type OrderFilter = 'All' | OrderStatus;

const FILTERS: OrderFilter[] = ['All', 'Sewing', 'Ready', 'Overdue'];

export default function OrdersScreen() {
  const [filter, setFilter] = useState<OrderFilter>('All');
  const [query, setQuery] = useState('');
  const [searchOpen, setSearchOpen] = useState(false);

  const debouncedQuery = useDebouncedValue(query.trim(), 300);

  const { data, loading, error, refresh } = useApiData(
    () =>
      fetchOrders({
        status: filter === 'All' ? undefined : filter,
        q: debouncedQuery.length > 0 ? debouncedQuery : undefined,
      }),
    [filter, debouncedQuery],
  );

  const subtitle = data
    ? `${data.counts.active} active · ${data.counts.overdue} overdue`
    : 'Loading orders…';

  return (
    <Screen>
      <ScrollView
        contentContainerStyle={styles.content}
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={loading} onRefresh={refresh} tintColor={Brand.iris} />}>
        <AppHeader title="Orders" onSearch={() => setSearchOpen((v) => !v)} />

        {searchOpen ? (
          <SearchBar
            placeholder="Search orders"
            value={query}
            onChangeText={setQuery}
            autoFocus
            autoCorrect={false}
          />
        ) : null}

        <Text style={styles.subtitle}>{subtitle}</Text>

        <ScrollView horizontal showsHorizontalScrollIndicator={false} style={styles.chips}>
          <View style={styles.chipRow}>
            {FILTERS.map((chip) => (
              <FilterChip
                key={chip}
                label={chip}
                selected={filter === chip}
                onPress={() => setFilter(chip)}
              />
            ))}
          </View>
        </ScrollView>

        {loading && !data ? <LoadingView label="Loading orders…" /> : null}
        {error && !data ? <ErrorView message={error} onRetry={refresh} /> : null}

        {data && data.orders.length === 0 ? (
          <Text style={styles.empty}>No orders match this view.</Text>
        ) : (
          data?.orders.map((order) => (
            <OrderRow
              key={order.id}
              order={toDisplayOrder(order)}
              onPress={() =>
                router.push({ pathname: '/orders/[uuid]', params: { uuid: order.id } })
              }
            />
          ))
        )}
      </ScrollView>

      <Fab onPress={() => router.push('/orders/create')} />
    </Screen>
  );
}

const styles = StyleSheet.create({
  content: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 96,
  },
  subtitle: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    marginBottom: 16,
  },
  chips: {
    flexGrow: 0,
    marginBottom: 14,
  },
  chipRow: {
    flexDirection: 'row',
    gap: 8,
    paddingRight: 20,
  },
  empty: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    textAlign: 'center',
    paddingVertical: 32,
  },
});
