import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useState } from 'react';
import { StyleSheet, Text, View } from 'react-native';

import { BackHeader, Button, Logo, Screen, TextField, useToast } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { signup } from '@/lib/auth';

export default function SignupScreen() {
  const toast = useToast();
  const [fullName, setFullName] = useState('');
  const [business, setBusiness] = useState('');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [loading, setLoading] = useState(false);

  const submit = async () => {
    if (loading) return;
    setLoading(true);
    try {
      const result = await signup({
        full_name: fullName.trim(),
        business_name: business.trim(),
        email: email.trim(),
        password,
      });
      toast.success('Check your email', 'Account created');
      router.push({
        pathname: '/verify',
        params: { email: email.trim(), code: result.verify_code ?? '' },
      });
    } catch (e) {
      toast.error(
        e instanceof Error ? e.message : 'Something went wrong. Please try again.',
        'Sign up failed',
      );
    } finally {
      setLoading(false);
    }
  };

  return (
    <Screen style={styles.screen} scroll>
      <StatusBar style="dark" />

      <View style={styles.body}>
        <Logo size={40} tone="dark" style={styles.logo} />

        <Text style={styles.title}>Create your studio</Text>
        <Text style={styles.subtitle}>Create your account to get started</Text>

        <TextField
          label="Full name"
          placeholder="Amara Okafor"
          value={fullName}
          onChangeText={setFullName}
          autoComplete="name"
        />
        <TextField
          label="Business name"
          placeholder="Amara's Atelier"
          value={business}
          onChangeText={setBusiness}
          autoComplete="organization"
        />
        <TextField
          label="Email"
          placeholder="you@studio.com"
          value={email}
          onChangeText={setEmail}
          keyboardType="email-address"
          autoCapitalize="none"
          autoComplete="email"
        />
        <TextField
          label="Password"
          placeholder="Choose a password"
          value={password}
          onChangeText={setPassword}
          secureTextEntry
          autoComplete="new-password"
          onSubmitEditing={submit}
        />

        <Button label="Create account" loading={loading} onPress={submit} style={styles.cta} />

        <Text style={styles.terms}>
          By continuing you agree to AtelierDesk's Terms &amp; Privacy Policy.
        </Text>
      </View>

      <View style={styles.footer}>
        <Text style={styles.footerText}>
          Already have an account?{' '}
          <Text
            style={styles.footerLink}
            onPress={() => router.replace('/login')}>
            Log in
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
    fontSize: 30,
    color: Brand.ink,
    marginBottom: 6,
  },
  subtitle: {
    fontSize: 14,
    color: Brand.slate,
    marginBottom: 22,
    fontFamily: FontFamily.body,
  },
  cta: {
    marginTop: 8,
  },
  terms: {
    marginTop: 14,
    fontSize: 11,
    lineHeight: 16,
    color: Brand.slateLight,
    textAlign: 'center',
    fontFamily: FontFamily.body,
  },
  footer: {
    paddingBottom: 24,
    alignItems: 'center',
  },
  footerText: {
    fontSize: 13,
    color: Brand.slate,
    fontFamily: FontFamily.body,
  },
  footerLink: {
    color: Brand.iris,
    fontFamily: FontFamily.bodySemiBold,
  },
});
