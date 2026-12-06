import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useState } from 'react';
import { KeyboardAvoidingView, Platform, StyleSheet, Text, View } from 'react-native';

import { BackHeader, Button, Screen, TextField, useToast } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { changePassword } from '@/lib/auth';

export default function ChangePasswordScreen() {
  const toast = useToast();
  const [current, setCurrent] = useState('');
  const [next, setNext] = useState('');
  const [confirm, setConfirm] = useState('');
  const [loading, setLoading] = useState(false);

  const submit = async () => {
    if (loading) return;
    if (next.length < 8) {
      toast.error('New password must be at least 8 characters.', 'Weak password');
      return;
    }
    if (next !== confirm) {
      toast.error('The new passwords do not match.', 'Try again');
      return;
    }
    setLoading(true);
    try {
      await changePassword(current, next);
      toast.success('Your password has been updated.', 'Password changed');
      router.back();
    } catch (e) {
      toast.error(
        e instanceof Error ? e.message : 'Could not update your password. Please try again.',
        'Change failed',
      );
    } finally {
      setLoading(false);
    }
  };

  return (
    <Screen style={styles.screen}>
      <StatusBar style="dark" />

      <BackHeader variant="round" label="Settings" onPress={() => router.back()} style={styles.back} />

      <KeyboardAvoidingView
        behavior={Platform.OS === 'ios' ? 'padding' : undefined}
        style={styles.body}>
        <Text style={styles.title}>Change password</Text>
        <Text style={styles.subtitle}>Choose a new password to keep your studio secure.</Text>

        <TextField
          label="Current password"
          placeholder="Current password"
          value={current}
          onChangeText={setCurrent}
          secureTextEntry
          autoComplete="current-password"
        />
        <TextField
          label="New password"
          placeholder="At least 8 characters"
          value={next}
          onChangeText={setNext}
          secureTextEntry
          autoComplete="new-password"
        />
        <TextField
          label="Confirm new password"
          placeholder="Repeat new password"
          value={confirm}
          onChangeText={setConfirm}
          secureTextEntry
          autoComplete="new-password"
          onSubmitEditing={submit}
        />

        <Button label="Update password" loading={loading} onPress={submit} style={styles.cta} />
      </KeyboardAvoidingView>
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
  cta: {
    marginTop: 8,
  },
});
