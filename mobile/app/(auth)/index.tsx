import { Redirect, router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { StyleSheet, Text, View } from 'react-native';

import { Button, LogoBadge, Screen } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { useAuth } from '@/lib/session';

export default function WelcomeScreen() {
  const { status, prefs } = useAuth();

  // Auto-login: skip the welcome/auth flow when a session is still valid.
  if (status === 'authed') {
    return <Redirect href="/(tabs)/home" />;
  }

  // Auto-login disabled: skip onboarding and go straight to sign in.
  if (status === 'guest' && !prefs.autoLogin) {
    return <Redirect href="/login" />;
  }

  return (
    <Screen bg={Brand.ink} style={styles.screen}>
      <StatusBar style="light" />

      <View style={styles.center}>
        <LogoBadge size={76} />
        <Text style={styles.title}>AtelierDesk</Text>
        <Text style={styles.tagline}>Run your fashion business smarter.</Text>
      </View>

      <View style={styles.actions}>
        <Button
          label="Get started"
          variant="primary"
          onPress={() => router.push('/signup')}
          style={styles.primaryBtn}
        />
        <Button
          label="I already have an account"
          variant="secondary"
          onPress={() => router.push('/login')}
        />
      </View>
    </Screen>
  );
}

const styles = StyleSheet.create({
  screen: {
    paddingHorizontal: 30,
    paddingTop: 56,
    paddingBottom: 34,
  },
  center: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
  },
  title: {
    marginTop: 24,
    marginBottom: 6,
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 30,
    color: Brand.paper,
  },
  tagline: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 19,
    lineHeight: 26,
    color: 'rgba(250,248,245,0.65)',
    textAlign: 'center',
    maxWidth: 220,
  },
  actions: {
    width: '100%',
  },
  primaryBtn: {
    marginBottom: 12,
  },
});
