import { Ionicons } from '@expo/vector-icons';
import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useEffect, useState } from 'react';
import { Pressable, StyleSheet, Text, View } from 'react-native';

import { BackHeader, Button, Logo, Screen, TextField, useToast } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { authenticateBiometric, isBiometricAvailable } from '@/lib/biometric';
import { nextRouteAfterAuth } from '@/lib/auth';
import { useAuth } from '@/lib/session';

export default function LoginScreen() {
  const toast = useToast();
  const { login, prefs, restore } = useAuth();
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [loading, setLoading] = useState(false);
  const [biometricReady, setBiometricReady] = useState(false);

  useEffect(() => {
    if (!prefs.useBiometric) {
      setBiometricReady(false);
      return;
    }
    let active = true;
    isBiometricAvailable().then((ok) => {
      if (active) setBiometricReady(ok);
    });
    return () => {
      active = false;
    };
  }, [prefs.useBiometric]);

  const submit = async () => {
    if (loading) return;
    setLoading(true);
    try {
      const session = await login(email.trim(), password);
      toast.success('Welcome back!', 'Logged in');
      router.replace(nextRouteAfterAuth(session));
    } catch (e) {
      toast.error(
        e instanceof Error ? e.message : 'Something went wrong. Please try again.',
        'Login failed',
      );
    } finally {
      setLoading(false);
    }
  };

  const biometric = async () => {
    if (!prefs.useBiometric) {
      toast.info('Enable biometric login in Settings → Login settings.');
      return;
    }
    const ok = await authenticateBiometric('Sign in to AtelierDesk');
    if (!ok) return;
    const restored = await restore();
    if (restored) {
      toast.success('Welcome back!', 'Signed in');
      router.replace('/(tabs)/home');
    } else {
      toast.error('No saved session was found. Please log in.', 'Biometric sign-in failed');
    }
  };

  return (
    <Screen style={styles.screen} scroll>
      <StatusBar style="dark" />

      <View style={styles.body}>
        <Logo size={40} tone="dark" style={styles.logo} />

        <Text style={styles.title}>Welcome back</Text>
        <Text style={styles.subtitle}>Sign in to your studio</Text>

        <TextField
          label="Email"
          placeholder="you@studio.com"
          value={email}
          onChangeText={setEmail}
          keyboardType="email-address"
          autoCapitalize="none"
          autoComplete="email"
          containerStyle={styles.field}
        />
        <TextField
          label="Password"
          placeholder="••••••••••"
          value={password}
          onChangeText={setPassword}
          secureTextEntry
          onSubmitEditing={submit}
          containerStyle={styles.field}
        />

        <Pressable
          accessibilityRole="button"
          onPress={() => router.push('/forgot-password')}
          hitSlop={8}
          style={styles.forgot}>
          <Text style={styles.forgotText}>Forgot password?</Text>
        </Pressable>

        <Button label="Log in" loading={loading} onPress={submit} style={styles.cta} />

        {prefs.useBiometric && biometricReady ? (
          <Pressable
            accessibilityRole="button"
            accessibilityLabel="Sign in with Face ID or fingerprint"
            onPress={biometric}
            style={({ pressed }) => [styles.biometric, pressed && styles.biometricPressed]}>
            <Ionicons name="finger-print-outline" size={28} color={Brand.iris} />
          </Pressable>
        ) : null}
      </View>

      <View style={styles.footer}>
        <Text style={styles.footerText}>
          New here?{' '}
          <Text style={styles.footerLink} onPress={() => router.push('/signup')}>
            Create account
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
  },
  subtitle: {
    marginTop: 6,
    marginBottom: 24,
    fontSize: 14,
    color: Brand.slate,
    fontFamily: FontFamily.body,
  },
  field: {
    marginBottom: 14,
  },
  forgot: {
    alignSelf: 'flex-end',
    marginBottom: 20,
  },
  forgotText: {
    fontFamily: FontFamily.grotesk,
    fontSize: 13,
    color: Brand.iris,
  },
  cta: {
    marginTop: 4,
  },
  biometric: {
    alignSelf: 'center',
    width: 52,
    height: 52,
    borderRadius: 26,
    backgroundColor: Brand.mint,
    alignItems: 'center',
    justifyContent: 'center',
    marginTop: 18,
  },
  biometricPressed: {
    opacity: 0.6,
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
