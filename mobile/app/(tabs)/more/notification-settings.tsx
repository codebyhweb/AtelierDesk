import { router } from 'expo-router';
import { useCallback, useEffect, useState } from 'react';
import { ScrollView, StyleSheet, Switch, Text, View } from 'react-native';

import { AppHeader, BackHeader, Button, ListRow, Screen, useToast } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import {
  fetchNotificationPreferences,
  saveNotificationPreferences,
  sendTestNotification,
  type NotificationPreference,
} from '@/lib/data';

export default function NotificationSettingsScreen() {
  const toast = useToast();
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [events, setEvents] = useState<Record<string, { label: string }>>({});
  const [prefs, setPrefs] = useState<Record<string, NotificationPreference>>({});

  useEffect(() => {
    let active = true;
    fetchNotificationPreferences()
      .then((res) => {
        if (!active) return;
        setEvents(res.events);
        setPrefs(res.preferences);
      })
      .catch((e) => {
        if (active) {
          toast.error(e instanceof Error ? e.message : 'Could not load preferences.', 'Failed');
        }
      })
      .finally(() => {
        if (active) setLoading(false);
      });
    return () => {
      active = false;
    };
  }, []);

  const toggle = useCallback((event: string, channel: 'email' | 'push') => {
    setPrefs((prev) => ({
      ...prev,
      [event]: { ...(prev[event] ?? {}), [channel]: !prev[event]?.[channel] },
    }));
  }, []);

  const save = async () => {
    setSaving(true);
    try {
      await saveNotificationPreferences(prefs);
      toast.success('Notification preferences saved.', 'Saved');
      router.back();
    } catch (e) {
      toast.error(e instanceof Error ? e.message : 'Could not save preferences.', 'Save failed');
    } finally {
      setSaving(false);
    }
  };

  const sendTest = async () => {
    try {
      await sendTestNotification();
      toast.success('Test alert sent to your channels.', 'Sent');
    } catch (e) {
      toast.error(e instanceof Error ? e.message : 'Could not send a test.', 'Failed');
    }
  };

  return (
    <Screen>
      <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
        <AppHeader
          title="Notifications"
          searchable={false}
          left={
            <BackHeader label="Settings" onPress={() => router.back()} style={{ marginBottom: 0 }} />
          }
        />
        <Text style={styles.subtitle}>
          Choose which alerts you get and how. In-app notifications are always on; toggle email &
          push per event.
        </Text>

        {loading ? null : (
          <>
            {Object.entries(events).map(([event, def]) => {
              const p = prefs[event] ?? { in_app: true, email: false, push: false };
              return (
                <View key={event} style={styles.card}>
                  <View style={styles.cardHeader}>
                    <Text style={styles.cardTitle}>{def.label}</Text>
                    <Text style={styles.cardBadge}>In-app</Text>
                  </View>
                  <ListRow
                    icon="mail-outline"
                    label="Email alert"
                    onPress={() => toggle(event, 'email')}
                    trailing={
                      <Switch
                        value={p.email}
                        onValueChange={() => toggle(event, 'email')}
                        trackColor={{ false: Brand.lineDark, true: Brand.iris }}
                        thumbColor={Brand.white}
                        ios_backgroundColor={Brand.lineDark}
                      />
                    }
                  />
                  <ListRow
                    icon="notifications-outline"
                    label="Push alert"
                    onPress={() => toggle(event, 'push')}
                    trailing={
                      <Switch
                        value={p.push}
                        onValueChange={() => toggle(event, 'push')}
                        trackColor={{ false: Brand.lineDark, true: Brand.iris }}
                        thumbColor={Brand.white}
                        ios_backgroundColor={Brand.lineDark}
                      />
                    }
                    last
                  />
                </View>
              );
            })}

            <View style={styles.actions}>
              <Button label="Save changes" loading={saving} onPress={save} />
              <Button label="Send test alert" variant="outline" onPress={sendTest} />
            </View>
          </>
        )}
      </ScrollView>
    </Screen>
  );
}

const styles = StyleSheet.create({
  content: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 40,
  },
  subtitle: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    marginBottom: 18,
    lineHeight: 19,
  },
  card: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
    overflow: 'hidden',
    marginBottom: 14,
  },
  cardHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 16,
    paddingTop: 14,
    paddingBottom: 6,
  },
  cardTitle: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 15,
    color: Brand.ink,
  },
  cardBadge: {
    fontFamily: FontFamily.grotesk,
    fontSize: 11,
    color: Brand.irisDeep,
    backgroundColor: Brand.mint,
    paddingHorizontal: 8,
    paddingVertical: 3,
    borderRadius: 999,
    overflow: 'hidden',
  },
  actions: {
    marginTop: 6,
    gap: 10,
  },
});
