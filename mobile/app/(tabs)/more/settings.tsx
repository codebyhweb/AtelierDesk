import { router, useFocusEffect } from 'expo-router';
import { useCallback, useState } from 'react';
import { ScrollView, StyleSheet, Text, View } from 'react-native';

import { AppHeader, BackHeader, ListRow, Screen } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { fetchNotifications } from '@/lib/data';

export default function SettingsScreen() {
  const [unread, setUnread] = useState(0);

  useFocusEffect(
    useCallback(() => {
      let active = true;
      fetchNotifications()
        .then((res) => {
          if (active) setUnread(res.unread ?? 0);
        })
        .catch(() => {});
      return () => {
        active = false;
      };
    }, []),
  );

  return (
    <Screen>
      <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
        <AppHeader
          title="Settings"
          searchable={false}
          left={
            <BackHeader label="Settings" onPress={() => router.back()} style={{ marginBottom: 0 }} />
          }
        />
        <Text style={styles.subtitle}>Studio, billing & notifications</Text>

        <View style={styles.card}>
          <ListRow
            icon="business-outline"
            label="Studio profile"
            onPress={() => router.push('/more/studio-profile')}
          />
          <ListRow icon="person-outline" label="Account" onPress={() => {}} />
          <ListRow
            icon="card-outline"
            label="Billing & plan"
            onPress={() => router.push('/more/billing')}
          />
          <ListRow
            icon="notifications-outline"
            label="Notifications"
            onPress={() => router.push('/more/notification-settings')}
            trailing={
              unread > 0 ? (
                <View style={styles.badge}>
                  <Text style={styles.badgeText}>{unread}</Text>
                </View>
              ) : null
            }
            last
          />
        </View>

        <View style={[styles.card, styles.cardGap]}>
          <ListRow
            icon="lock-closed-outline"
            label="Login settings"
            onPress={() => router.push('/more/login-settings')}
          />
          <ListRow
            icon="help-circle-outline"
            label="Help & support"
            iconBg={Brand.paper}
            iconColor={Brand.slate}
          />
          <ListRow
            icon="information-circle-outline"
            label="About AtelierDesk"
            iconBg={Brand.paper}
            iconColor={Brand.slate}
            last
            onPress={() => {}}
          />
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
  card: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
    overflow: 'hidden',
  },
  cardGap: {
    marginTop: 16,
  },
  badge: {
    minWidth: 22,
    height: 22,
    borderRadius: 11,
    backgroundColor: Brand.terracotta,
    alignItems: 'center',
    justifyContent: 'center',
    paddingHorizontal: 6,
  },
  badgeText: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 12,
    color: Brand.white,
  },
});
