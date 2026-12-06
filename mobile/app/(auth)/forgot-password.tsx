import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useState } from 'react';
import { Pressable, StyleSheet, Text, View } from 'react-native';
import { Ionicons } from '@expo/vector-icons';

import { BackHeader, Button, Screen, TextField } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

export default function ForgotPasswordScreen() {
  const [email, setEmail] = useState('');
  const [sent, setSent] = useState(false);
  const [loading, setLoading] = useState(false);

  const submit = () => {
    setLoading(true);
    // TODO: POST /auth/forget on the website/ API.
    setTimeout(() => {
      setLoading(false);
      setSent(true);
    }, 600);
  };

  return (
    <Screen style={styles.screen} scroll>
      <StatusBar style="dark" />

      <BackHeader variant="round" label="Back" onPress={() => router.back()} style={styles.back} />

      <View style={styles.body}>
        {sent ? (
          <View style={styles.confirm}>
            <View style={styles.confirmIcon}>
              <Ionicons name="mail-outline" size={28} color={Brand.iris} />
            </View>
            <Text style={styles.title}>Check your email</Text>
            <Text style={styles.subtitle}>
              We sent a reset link to{' '}
              <Text style={styles.emphasised}>{email}</Text>. It expires in 30 minutes.
            </Text>
            <Button
              label="Back to sign in"
              variant="outline"
              onPress={() => router.replace('/login')}
              style={styles.cta}
            />
          </View>
        ) : (
          <>
            <Text style={styles.title}>Reset your password</Text>
            <Text style={styles.subtitle}>
              Enter the email for your studio and we'll send you a reset link.
            </Text>

            <TextField
              label="Email"
              placeholder="you@studio.com"
              value={email}
              onChangeText={setEmail}
              keyboardType="email-address"
              autoCapitalize="none"
              autoComplete="email"
              onSubmitEditing={submit}
            />

            <Pressable
              accessibilityRole="button"
              onPress={() => router.push('/login')}
              hitSlop={8}
              style={styles.login}>
              <Text style={styles.loginText}>Remember password?</Text>
            </Pressable>

            <Button
              label="Send reset link"
              loading={loading}
              onPress={submit}
              style={styles.cta}
            />
          </>
        )}
      </View>
    </Screen>
  );
}

const styles = StyleSheet.create({
  screen: {
    paddingHorizontal: 28,
  },
  back: {
    marginTop: 8,
  },
  body: {
    flex: 1,
    justifyContent: 'center',
  },
  title: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 22,
    color: Brand.ink,
    marginBottom: 6,
  },
  subtitle: {
    fontSize: 14,
    lineHeight: 21,
    color: Brand.slate,
    marginBottom: 22,
    fontFamily: FontFamily.body,
  },
  emphasised: {
    color: Brand.ink,
    fontFamily: FontFamily.bodySemiBold,
  },
  cta: {
    marginTop: 8,
  },
  login: {
    alignSelf: 'flex-end',
    marginBottom: 20,
  },
  loginText: {
    fontFamily: FontFamily.grotesk,
    fontSize: 13,
    color: Brand.iris,
  },
  confirm: {
    alignItems: 'center',
  },
  confirmIcon: {
    width: 60,
    height: 60,
    borderRadius: 18,
    backgroundColor: Brand.mint,
    alignItems: 'center',
    justifyContent: 'center',
    marginBottom: 18,
  },
});
