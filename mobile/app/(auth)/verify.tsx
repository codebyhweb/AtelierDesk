import { useLocalSearchParams, router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useState } from 'react';
import { StyleSheet, Text, View } from 'react-native';

import { BackHeader, Button, Logo, Screen, TextField, useToast } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { nextRouteAfterAuth, resendVerification, verifyEmail } from '@/lib/auth';

export default function VerifyScreen() {
  const toast = useToast();
  const { email, code } = useLocalSearchParams<{ email?: string; code?: string }>();
  const [codeValue, setCodeValue] = useState(
    Array.isArray(code) ? code[0] : (code ?? ''),
  );
  const [loading, setLoading] = useState(false);

  const accountEmail = Array.isArray(email) ? email[0] : (email ?? '');
  const devCode = Array.isArray(code) ? code[0] : (code ?? '');

  const submit = async () => {
    if (loading) return;
    setLoading(true);
    try {
      const session = await verifyEmail(accountEmail, codeValue.trim());
      toast.success('Account verified', 'Welcome to AtelierDesk!');
      router.replace(nextRouteAfterAuth(session));
    } catch (e) {
      toast.error(
        e instanceof Error ? e.message : 'Verification failed. Please try again.',
        'Verification failed',
      );
    } finally {
      setLoading(false);
    }
  };

  const resend = async () => {
    if (!accountEmail) return;
    try {
      await resendVerification(accountEmail);
      toast.success('A new code has been sent to your email.', 'Code resent');
      setCodeValue('');
    } catch (e) {
      toast.error(
        e instanceof Error ? e.message : 'Could not resend the code.',
        'Resend failed',
      );
    }
  };

  return (
    <Screen style={styles.screen} scroll>
      <StatusBar style="dark" />

      <BackHeader variant="round" label="Back" onPress={() => router.back()} style={styles.back} />

      <View style={styles.body}>
        <Logo size={40} tone="dark" style={styles.logo} />

        <Text style={styles.title}>Check your email</Text>
        <Text style={styles.subtitle}>
          Enter the 6-digit code we sent to{' '}
          <Text style={styles.emphasised}>{accountEmail || 'your email'}</Text> to verify your
          account.
        </Text>

        <TextField
          label="Verification code"
          placeholder="000000"
          value={codeValue}
          onChangeText={setCodeValue}
          keyboardType="number-pad"
          maxLength={6}
          onSubmitEditing={submit}
        />

        {devCode ? (
          <Text style={styles.devHint}>Didn't get the email? Your code is {devCode}</Text>
        ) : null}

        <Button label="Verify" loading={loading} onPress={submit} style={styles.cta} />

        <Text style={styles.resend}>
          Didn't get it?{' '}
          <Text style={styles.resendLink} onPress={resend}>
            Resend code
          </Text>
        </Text>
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
  logo: {
    alignSelf: 'flex-start',
    marginBottom: 28,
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
  devHint: {
    marginTop: 10,
    fontSize: 12,
    lineHeight: 17,
    color: Brand.slateLight,
    fontFamily: FontFamily.body,
  },
  resend: {
    marginTop: 18,
    textAlign: 'center',
    fontSize: 13,
    color: Brand.slate,
    fontFamily: FontFamily.body,
  },
  resendLink: {
    color: Brand.iris,
    fontFamily: FontFamily.bodySemiBold,
  },
});
