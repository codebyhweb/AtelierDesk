import { router } from 'expo-router';
import { useEffect, useState } from 'react';
import { ScrollView, StyleSheet, Text, View } from 'react-native';

import {
  AppHeader,
  BackHeader,
  Button,
  FilterChip,
  Screen,
  TextField,
  useToast,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { fetchSetup, saveSetup, type SetupPayload } from '@/lib/data';

const BUSINESS_TYPES = [
  'Fashion Designer',
  'Tailor',
  'Bridal Designer',
  'Uniform Maker',
  'Fashion Academy',
  'Bespoke Clothing Brand',
];
const MEASUREMENT_OPTIONS = ['Inches', 'Centimeters'];
const WORKING_DAYS_OPTIONS = ['Monday–Friday', 'Monday–Saturday', 'Every day'];
const DELIVERY_PERIODS = ['3 days', '5 days', '7 days', '14 days'];
const REMINDER_OPTIONS = ['1 day before', '2 days before', '3 days before'];

function OptionGroup({
  options,
  selected,
  onSelect,
  multi = false,
  onToggle,
}: {
  options: string[];
  selected: string | string[];
  onSelect?: (value: string) => void;
  multi?: boolean;
  onToggle?: (value: string) => void;
}) {
  const isSelected = (opt: string) =>
    Array.isArray(selected) ? selected.includes(opt) : selected === opt;
  return (
    <View style={styles.options}>
      {options.map((opt) => (
        <FilterChip
          key={opt}
          label={opt}
          selected={isSelected(opt)}
          onPress={() => (multi ? onToggle?.(opt) : onSelect?.(opt))}
        />
      ))}
    </View>
  );
}

export default function StudioPreferencesScreen() {
  const toast = useToast();
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);

  const [businessTypes, setBusinessTypes] = useState<string[]>([]);
  const [measurement, setMeasurement] = useState('Inches');
  const [workingDays, setWorkingDays] = useState('Monday–Saturday');
  const [deliveryPeriod, setDeliveryPeriod] = useState('7 days');
  const [workingHours, setWorkingHours] = useState('9:00 AM – 6:00 PM');
  const [reminder, setReminder] = useState('2 days before');

  // Load current studio preferences.
  useEffect(() => {
    let active = true;
    fetchSetup()
      .then((res) => {
        if (!active || !res.studio) return;
        const s = res.studio;
        if (s.business_type) setBusinessTypes(s.business_type);
        if (s.measurement_system) setMeasurement(s.measurement_system);
        if (s.working_days) setWorkingDays(s.working_days);
        if (s.default_delivery_period) setDeliveryPeriod(s.default_delivery_period);
        if (s.working_hours) setWorkingHours(s.working_hours);
        if (s.reminder_schedule) setReminder(s.reminder_schedule);
      })
      .catch(() => {})
      .finally(() => {
        if (active) setLoading(false);
      });
    return () => {
      active = false;
    };
  }, []);

  const toggleBusinessType = (value: string) => {
    setBusinessTypes((prev) =>
      prev.includes(value) ? prev.filter((v) => v !== value) : [...prev, value],
    );
  };

  const save = async () => {
    setSaving(true);
    const payload: SetupPayload = {
      business_type: businessTypes,
      measurement_system: measurement,
      working_days: workingDays,
      default_delivery_period: deliveryPeriod,
      working_hours: workingHours,
      reminder_schedule: reminder,
    };
    try {
      await saveSetup(payload);
      toast.success('Preferences updated.', 'Saved');
      router.back();
    } catch (e) {
      toast.error(e instanceof Error ? e.message : 'Could not save your preferences.', 'Save failed');
    } finally {
      setSaving(false);
    }
  };

  return (
    <Screen>
      <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
        <AppHeader
          title="Preferences"
          searchable={false}
          left={
            <BackHeader label="Studio" onPress={() => router.back()} style={{ marginBottom: 0 }} />
          }
        />
        <Text style={styles.subtitle}>How your studio works day to day.</Text>

        {loading ? null : (
          <>
            <Text style={styles.fieldLabel}>Business type</Text>
            <OptionGroup
              multi
              selected={businessTypes}
              options={BUSINESS_TYPES}
              onToggle={toggleBusinessType}
            />
            <Text style={styles.fieldLabel}>Measurement system</Text>
            <OptionGroup selected={measurement} options={MEASUREMENT_OPTIONS} onSelect={setMeasurement} />
            <Text style={styles.fieldLabel}>Working days</Text>
            <OptionGroup selected={workingDays} options={WORKING_DAYS_OPTIONS} onSelect={setWorkingDays} />
            <Text style={styles.fieldLabel}>Default delivery period</Text>
            <OptionGroup selected={deliveryPeriod} options={DELIVERY_PERIODS} onSelect={setDeliveryPeriod} />
            <TextField
              label="Working hours"
              value={workingHours}
              onChangeText={setWorkingHours}
              placeholder="9:00 AM – 6:00 PM"
              containerStyle={styles.fieldInput}
            />
            <Text style={styles.fieldLabel}>Reminder schedule</Text>
            <OptionGroup selected={reminder} options={REMINDER_OPTIONS} onSelect={setReminder} />

            <Button label="Save changes" loading={saving} onPress={save} style={styles.submit} />
          </>
        )}
      </ScrollView>
    </Screen>
  );
}

const styles = StyleSheet.create({
  content: {
    paddingTop: 8,
    paddingHorizontal: 20,
    paddingBottom: 40,
  },
  subtitle: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    marginBottom: 18,
  },
  fieldLabel: {
    fontFamily: FontFamily.grotesk,
    fontSize: 12,
    color: Brand.slate,
    marginTop: 18,
    marginBottom: 8,
  },
  options: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
    marginBottom: 4,
  },
  fieldInput: {
    marginTop: 8,
  },
  submit: {
    marginTop: 24,
  },
});
