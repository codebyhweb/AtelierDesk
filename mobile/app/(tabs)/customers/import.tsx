import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useState } from 'react';
import { ScrollView, StyleSheet, Text, TextInput } from 'react-native';

import { AppHeader, BackHeader, Button, Screen, useToast } from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { importCustomers } from '@/lib/data';

export default function ImportCustomersScreen() {
  const toast = useToast();
  const [text, setText] = useState('');
  const [loading, setLoading] = useState(false);

  const parseRows = () =>
    text
      .split('\n')
      .map((line) => line.trim())
      .filter((line) => line !== '')
      .map((line) => {
        const parts = line.split(',').map((p) => p.trim());
        return {
          name: parts[0] ?? '',
          phone: parts[1] ?? '',
          email: parts[2] ?? '',
          address: parts[3] ?? '',
        };
      });

  const rows = parseRows();
  const validCount = rows.filter((r) => r.name !== '').length;

  const submit = async () => {
    if (loading) return;
    if (validCount === 0) {
      toast.error('Add at least one customer with a name.', 'Nothing to import');
      return;
    }
    setLoading(true);
    try {
      const result = await importCustomers(rows);
      toast.success(
        `${result.imported} customer${result.imported === 1 ? '' : 's'} imported.`,
        'Import complete',
      );
      router.back();
    } catch (e) {
      toast.error(
        e instanceof Error ? e.message : 'Could not import customers.',
        'Import failed',
      );
    } finally {
      setLoading(false);
    }
  };

  return (
    <Screen>
      <StatusBar style="dark" />

      <ScrollView
        contentContainerStyle={styles.content}
        showsVerticalScrollIndicator={false}
        keyboardShouldPersistTaps="handled">
        <AppHeader
          title="Import customers"
          searchable={false}
          left={
            <BackHeader
              variant="round"
              label="Customers"
              onPress={() => router.back()}
              style={{ marginBottom: 0 }}
            />
          }
        />

        <Text style={styles.subtitle}>
          Paste one customer per line, separated by commas: Name, Phone, Email, Address.
        </Text>

        <TextInput
          style={styles.input}
          value={text}
          onChangeText={setText}
          placeholder={
            'Name, Phone, Email, Address\nAisha Bello, +234 801 234 5678, aisha@example.com, Lagos'
          }
          placeholderTextColor={Brand.slateLight}
          multiline
          textAlignVertical="top"
          autoCapitalize="none"
          autoCorrect={false}
        />

        <Text style={styles.preview}>
          {rows.length === 0
            ? '0 rows ready'
            : `${rows.length} row${rows.length === 1 ? '' : 's'} ready · ${validCount} with a name`}
        </Text>

        <Button
          label={validCount ? `Import ${validCount}` : 'Import customers'}
          loading={loading}
          onPress={submit}
          style={styles.cta}
          disabled={validCount === 0}
        />
      </ScrollView>
    </Screen>
  );
}

const styles = StyleSheet.create({
  content: {
    paddingTop: 8,
    paddingHorizontal: 20,
    paddingBottom: 32,
  },
  subtitle: {
    fontSize: 14,
    lineHeight: 21,
    color: Brand.slate,
    marginBottom: 16,
    fontFamily: FontFamily.body,
  },
  input: {
    minHeight: 160,
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 14,
    padding: 14,
    fontSize: 14,
    lineHeight: 20,
    color: Brand.ink,
    fontFamily: FontFamily.body,
  },
  preview: {
    marginTop: 10,
    fontSize: 12,
    color: Brand.slateLight,
    fontFamily: FontFamily.body,
  },
  cta: {
    marginTop: 16,
  },
});

