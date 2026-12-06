import { Ionicons } from '@expo/vector-icons';
import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useState } from 'react';
import { Pressable, RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';

import {
  AppHeader,
  BackHeader,
  ErrorView,
  LoadingView,
  Screen,
  useToast,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import {
  fetchNotifications,
  formatRelativeTime,
  markAllNotificationsRead,
  markNotificationRead,
  type ApiNotification,
} from '@/lib/data';
import { useApiData } from '@/lib/use-api-data';

type IoniconName = React.ComponentProps<typeof Ionicons>['name'];

function metaForType(type: string): { name: IoniconName; bg: string; color: string } {
  switch (type) {
    case 'order_created':
    case 'order_overdue':
    case 'delivery_reminder':
      return { name: 'file-tray-full-outline', bg: Brand.mint, color: Brand.iris };
    case 'payment_received':
      return { name: 'card-outline', bg: '#F4E7DC', color: Brand.terracotta };
    case 'customer_new':
    case 'customers_imported':
      return { name: 'person-add-outline', bg: Brand.paperWarm, color: Brand.slate };
    case 'inventory_low':
      return { name: 'cube-outline', bg: '#F7E8E4', color: Brand.statusOverdue };
    default:
      return { name: 'notifications-outline', bg: Brand.paper, color: Brand.slate };
  }
}

export default function NotificationsScreen() {
  const { data, loading, error, refresh } = useApiData(fetchNotifications, []);
  const toast = useToast();
  const [busy, setBusy] = useState(false);

  const notifications = data?.notifications ?? [];

  const openNotification = async (n: ApiNotification) => {
    if (busy) return;
    setBusy(true);
    try {
      if (!n.is_read) {
        await markNotificationRead(n.id);
        await refresh();
      }
      const type = n.data?.entity_type;
      const uuid = n.data?.entity_uuid;
      if (type === 'order' && uuid) {
        router.push({ pathname: '/orders/[uuid]', params: { uuid } });
      } else if (type === 'customer' && uuid) {
        router.push({ pathname: '/customers/[uuid]', params: { uuid } });
      }
    } catch {
      // Ignore — still mark locally next refresh.
    } finally {
      setBusy(false);
    }
  };

  const markAll = async () => {
    if (busy) return;
    setBusy(true);
    try {
      await markAllNotificationsRead();
      toast.success('All notifications marked as read.', 'Done');
      await refresh();
    } catch (e) {
      toast.error(e instanceof Error ? e.message : 'Could not update notifications.', 'Failed');
    } finally {
      setBusy(false);
    }
  };

  const hasUnread = notifications.some((n) => !n.is_read);

  return (
    <Screen>
      <StatusBar style="dark" />

      <AppHeader
        title="Notifications"
        searchable={false}
        left={
          <BackHeader
            variant="round"
            label="Settings"
            onPress={() => router.back()}
            style={{ marginBottom: 0 }}
          />
        }
        right={
          hasUnread ? (
            <Pressable
              accessibilityRole="button"
              accessibilityLabel="Mark all as read"
              onPress={markAll}
              hitSlop={6}
              style={({ pressed }) => [styles.action, pressed && styles.pressed]}>
              <Ionicons name="checkmark-done" size={17} color={Brand.iris} />
            </Pressable>
          ) : null
        }
      />

      {loading && !data ? <LoadingView label="Loading notifications…" /> : null}
      {error && !data ? <ErrorView message={error} onRetry={refresh} /> : null}

      {data && notifications.length === 0 ? (
        <View style={styles.emptyWrap}>
          <Ionicons name="notifications-off-outline" size={28} color={Brand.slateLight} />
          <Text style={styles.emptyTitle}>All caught up</Text>
          <Text style={styles.emptyText}>
            Notifications for new customers, orders, payments and deliveries will show here.
          </Text>
        </View>
      ) : (
        <ScrollView
          contentContainerStyle={styles.content}
          showsVerticalScrollIndicator={false}
          refreshControl={
            <RefreshControl refreshing={loading} onRefresh={refresh} tintColor={Brand.iris} />
          }>
          <View style={styles.card}>
            {notifications.map((n, i) => {
              const meta = metaForType(n.type);
              return (
                <Pressable
                  key={n.id}
                  onPress={() => openNotification(n)}
                  style={({ pressed }) => [
                    styles.row,
                    i < notifications.length - 1 && styles.divider,
                    !n.is_read && styles.unreadBg,
                    pressed && styles.pressed,
                  ]}>
                  <View style={[styles.iconWrap, { backgroundColor: meta.bg }]}>
                    <Ionicons name={meta.name} size={16} color={meta.color} />
                  </View>
                  <View style={styles.rowBody}>
                    <View style={styles.titleRow}>
                      {!n.is_read ? <View style={styles.unreadDot} /> : null}
                      <Text style={[styles.title, !n.is_read && styles.titleUnread]}>{n.title}</Text>
                    </View>
                    <Text style={styles.message}>{n.message}</Text>
                    <Text style={styles.time}>{formatRelativeTime(n.created_at)}</Text>
                  </View>
                </Pressable>
              );
            })}
          </View>
        </ScrollView>
      )}
    </Screen>
  );
}

const styles = StyleSheet.create({
  content: {
    paddingHorizontal: 20,
    paddingTop: 4,
    paddingBottom: 32,
  },
  action: {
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
  card: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
    overflow: 'hidden',
  },
  row: {
    flexDirection: 'row',
    gap: 12,
    padding: 14,
  },
  divider: {
    borderBottomWidth: 1,
    borderBottomColor: '#F0ECE5',
  },
  unreadBg: {
    backgroundColor: Brand.mint,
  },
  iconWrap: {
    width: 34,
    height: 34,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
  },
  rowBody: {
    flex: 1,
  },
  titleRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
  },
  unreadDot: {
    width: 7,
    height: 7,
    borderRadius: 4,
    backgroundColor: Brand.iris,
  },
  title: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
  titleUnread: {
    color: Brand.irisDeep,
  },
  message: {
    marginTop: 2,
    fontFamily: FontFamily.body,
    fontSize: 13,
    lineHeight: 18,
    color: Brand.slate,
  },
  time: {
    marginTop: 4,
    fontFamily: FontFamily.body,
    fontSize: 11,
    color: Brand.slateLight,
  },
  emptyWrap: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    paddingHorizontal: 32,
    gap: 6,
  },
  emptyTitle: {
    marginTop: 8,
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 17,
    color: Brand.ink,
  },
  emptyText: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    lineHeight: 19,
    color: Brand.slate,
    textAlign: 'center',
  },
});
