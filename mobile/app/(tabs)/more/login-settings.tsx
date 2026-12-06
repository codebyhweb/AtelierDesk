import { router } from 'expo-router';
import { ScrollView, StyleSheet, Switch, Text, View } from 'react-native';

import { AppHeader, BackHeader, ListRow, Screen } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { useAuth } from '@/lib/session';

export default function LoginSettingsScreen() {
  const { prefs, setAutoLogin, setUseBiometric } = useAuth();

  return (
    <Screen>
      <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
        <AppHeader
          title="Login settings"
          searchable={false}
          left={
            <BackHeader
              label="Settings"
              onPress={() => router.back()}
              style={{ marginBottom: 0 }}
            />
          }
        />
        <Text style={styles.subtitle}>Password, automatic sign-in & biometrics.</Text>

        <View style={styles.card}>
          <ListRow
            icon="key-outline"
            label="Change password"
            onPress={() => router.push('/more/change-password')}
          />
          <ListRow
            icon="log-in-outline"
            label="Auto-login"
            onPress={() => setAutoLogin(!prefs.autoLogin)}
            trailing={
              <Switch
                value={prefs.autoLogin}
                onValueChange={setAutoLogin}
                trackColor={{ false: Brand.lineDark, true: Brand.iris }}
                thumbColor={Brand.white}
                ios_backgroundColor={Brand.lineDark}
              />
            }
            last
          />
        </View>

        <Text style={styles.note}>
          Auto-login keeps you signed in when you open the app, just like the web app.
        </Text>

        {!prefs.autoLogin ? (
          <>
            <View style={[styles.card, styles.cardGap]}>
              <ListRow
                icon="finger-print-outline"
                label="Use biometric"
                onPress={() => setUseBiometric(!prefs.useBiometric)}
                trailing={
                  <Switch
                    value={prefs.useBiometric}
                    onValueChange={setUseBiometric}
                    trackColor={{ false: Brand.lineDark, true: Brand.iris }}
                    thumbColor={Brand.white}
                    ios_backgroundColor={Brand.lineDark}
                  />
                }
                last
              />
            </View>
            <Text style={styles.note}>
              With auto-login off, you can sign in with Face ID or fingerprint instead of your
              password.
            </Text>
          </>
        ) : null}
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
  note: {
    marginTop: 12,
    fontFamily: FontFamily.body,
    fontSize: 12,
    lineHeight: 18,
    color: Brand.slateLight,
  },
});
