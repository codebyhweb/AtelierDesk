import { Ionicons } from '@expo/vector-icons';
import { router, type Href } from 'expo-router';
import { ScrollView, StyleSheet, View } from 'react-native';

import { AppHeader, ListRow, Screen } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { useAuth } from '@/lib/session';

type IoniconName = React.ComponentProps<typeof Ionicons>['name'];

const PRIMARY_ROWS: { icon: IoniconName; label: string; route: Href }[] = [
  { icon: 'calendar-outline', label: 'Calendar', route: '/more/calendar' },
  { icon: 'albums-outline', label: 'Inventory', route: '/more/inventory' },
  { icon: 'bar-chart-outline', label: 'Reports', route: '/more/reports' },
  { icon: 'people-outline', label: 'Staff', route: '/more/staff' },
  { icon: 'notifications-outline', label: 'Notifications', route: '/more/notifications' },
];

export default function MoreScreen() {
  const { logout } = useAuth();

  const onLogout = async () => {
    await logout();
    router.replace('/');
  };

  return (
    <Screen>
      <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
        <AppHeader title="Settings" searchable={false} />

        <View style={styles.card}>
          {PRIMARY_ROWS.map((row, i) => (
            <ListRow
              key={row.label}
              icon={row.icon}
              label={row.label}
              onPress={() => router.push(row.route)}
              last={i === PRIMARY_ROWS.length - 1}
            />
          ))}
        </View>

        <View style={[styles.card, styles.cardGap]}>
          <ListRow
            icon="lock-closed-outline"
            label="Login settings"
            iconBg={Brand.paper}
            iconColor={Brand.slate}
            onPress={() => router.push('/more/login-settings')}
          />
          <ListRow
            icon="settings-outline"
            label="Settings"
            iconBg={Brand.paper}
            iconColor={Brand.slate}
            onPress={() => router.push('/more/settings')}
          />
          <ListRow
            icon="log-out-outline"
            label="Log out"
            iconBg={Brand.clay}
            iconColor={Brand.statusOverdue}
            labelColor={Brand.statusOverdue}
            last
            onPress={onLogout}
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
});
