import { Ionicons } from '@expo/vector-icons';
import { router } from 'expo-router';
import { useState } from 'react';
import { Pressable, RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';

import {
  ErrorView,
  Fab,
  LoadingView,
  MiniCalendar,
  NotificationRow,
  OrderRow,
  QuickActionsSheet,
  type QuickActionItem,
  Screen,
  SectionHeader,
  StatCard,
  useToast,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { fetchDashboard, formatDue, formatNairaCompact, toDisplayOrder } from '@/lib/data';
import { useApiData } from '@/lib/use-api-data';

function greeting(): string {
  const hour = new Date().getHours();
  if (hour < 12) return 'Good morning';
  if (hour < 17) return 'Good afternoon';
  return 'Good evening';
}

export default function HomeScreen() {
  const { data, loading, error, refresh } = useApiData(fetchDashboard, []);
  const toast = useToast();
  const [selectedDate, setSelectedDate] = useState<string | null>(null);
  const [sheetOpen, setSheetOpen] = useState(false);

  const actions: QuickActionItem[] = [
    {
      icon: 'document-text-outline',
      label: 'New order',
      onPress: () => router.push('/orders/create'),
    },
    {
      icon: 'person-add-outline',
      label: 'New customer',
      onPress: () => router.push('/customers/add'),
    },
    {
      icon: 'cut-outline',
      label: 'Measurements',
      onPress: () => router.push('/customers'),
    },
    {
      icon: 'camera-outline',
      label: 'Snap a design',
      onPress: () => router.push('/more'),
    },
  ];

  if (loading && !data) {
    return (
      <Screen>
        <LoadingView label="Loading your studio…" />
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
  const firstName = data?.user.first_name?.trim() || 'there';
  const notifications = data?.notifications ?? [];
  const unread = notifications.filter((n) => !n.is_read).length;
  const dueOrders = data?.due_orders ?? [];
  const selectedOrders = selectedDate
    ? dueOrders.filter((o) => o.due === selectedDate)
    : [];

  return (
    <Screen>
      <ScrollView
        contentContainerStyle={styles.content}
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={loading} onRefresh={refresh} tintColor={Brand.iris} />}>
        <View style={styles.header}>
          <View style={styles.avatar}>
            <Text style={styles.avatarText}>
              {firstName.slice(0, 2).toUpperCase() || 'AO'}
            </Text>
          </View>
          <View style={styles.headerText}>
            <Text style={styles.date}>{greeting()}</Text>
            <Text
              style={styles.greeting}
              numberOfLines={1}
              adjustsFontSizeToFit
              minimumFontScale={0.6}>
              {firstName} ☀️
            </Text>
          </View>
          <Pressable
            accessibilityRole="button"
            accessibilityLabel="Notifications"
            onPress={() =>
              toast.info(
                `${unread} unread notification${unread === 1 ? '' : 's'}.`,
                'Notifications',
              )
            }
            hitSlop={8}
            style={({ pressed }) => [styles.bell, pressed && styles.bellPressed]}>
            <Ionicons name="notifications-outline" size={22} color={Brand.ink} />
            {unread > 0 ? (
              <View style={styles.badge}>
                <Text style={styles.badgeText}>{unread > 9 ? '9+' : unread}</Text>
              </View>
            ) : null}
          </Pressable>
        </View>

        <View style={[styles.grid, styles.gridFirst]}>
          <StatCard
            variant="filled"
            label="Today's orders"
            value={String(stats?.today_orders ?? 0)}
          />
          <StatCard label="Pending deliveries" value={String(stats?.pending_deliveries ?? 0)} />
        </View>

        <View style={styles.grid}>
          <StatCard
            variant="filled"
            bg={Brand.terracotta}
            label="Revenue This Month"
            value={formatNairaCompact(stats?.revenue_month ?? 0)}
            sub={`▲ ${stats?.revenue_change_pct ?? 0}% vs last month`}
          />
          <StatCard
            label="Outstanding Payments"
            value={formatNairaCompact(stats?.outstanding_balance ?? 0)}
            sub="Total pending collection"
            valueColor={Brand.statusDue}
          />
        </View>

        <SectionHeader title="Calendar" />

        <MiniCalendar
          dueDates={data?.calendar ?? []}
          selectedDate={selectedDate}
          onSelectDay={setSelectedDate}
        />

        <View style={styles.calendarLinkRow}>
          <Text
            style={styles.calendarLink}
            onPress={() => router.push('/more/calendar')}>
            View full calendar ›
          </Text>
        </View>

        {selectedOrders.length > 0 ? (
          <View style={styles.dayBlock}>
            <Text style={styles.dayTitle}>
              {selectedDate ? formatDue(selectedDate) : ''}
            </Text>
            {selectedOrders.map((order) => (
              <OrderRow key={order.id} order={toDisplayOrder(order)} />
            ))}
          </View>
        ) : null}

        <SectionHeader title="Notifications" />

        {notifications.length > 0 ? (
          <View style={styles.card}>
            {notifications.map((n, i) => (
              <NotificationRow
                key={n.id}
                title={n.title}
                message={n.message}
                isRead={n.is_read}
                created={n.created_at}
                last={i === notifications.length - 1}
              />
            ))}
          </View>
        ) : (
          <Text style={styles.empty}>You're all caught up.</Text>
        )}
      </ScrollView>

      <Fab onPress={() => setSheetOpen(true)} />

      <QuickActionsSheet
        visible={sheetOpen}
        onClose={() => setSheetOpen(false)}
        actions={actions}
      />
    </Screen>
  );
}

const styles = StyleSheet.create({
  content: {
    paddingHorizontal: 20,
    paddingTop: 24,
    paddingBottom: 96,
  },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 14,
    marginBottom: 20,
  },
  headerText: {
    flex: 1,
  },
  date: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
  },
  greeting: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 26,
    lineHeight: 30,
    color: Brand.ink,
  },
  bell: {
    width: 42,
    height: 42,
    borderRadius: 21,
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    alignItems: 'center',
    justifyContent: 'center',
  },
  bellPressed: {
    opacity: 0.7,
  },
  badge: {
    position: 'absolute',
    top: -2,
    right: -2,
    minWidth: 18,
    height: 18,
    borderRadius: 9,
    backgroundColor: Brand.statusOverdue,
    alignItems: 'center',
    justifyContent: 'center',
    paddingHorizontal: 4,
  },
  badgeText: {
    fontFamily: FontFamily.groteskBold,
    fontSize: 10,
    color: Brand.white,
  },
  avatar: {
    width: 42,
    height: 42,
    borderRadius: 21,
    backgroundColor: Brand.iris,
    alignItems: 'center',
    justifyContent: 'center',
  },
  avatarText: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.white,
  },
  grid: {
    flexDirection: 'row',
    gap: 10,
    marginBottom: 14,
  },
  gridFirst: {
    marginTop: 10,
  },
  card: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
    paddingHorizontal: 16,
    paddingVertical: 4,
  },
  empty: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    paddingVertical: 18,
    textAlign: 'center',
  },
  calendarLinkRow: {
    alignItems: 'flex-end',
    marginTop: 8,
  },
  calendarLink: {
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 13,
    color: Brand.iris,
  },
  dayBlock: {
    marginTop: 12,
  },
  dayTitle: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 13,
    color: Brand.slate,
    marginBottom: 8,
  },
});

