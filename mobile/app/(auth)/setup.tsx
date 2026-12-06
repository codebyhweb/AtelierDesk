import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useEffect, useState } from 'react';
import { StyleSheet, Text, View } from 'react-native';

import {
  BackHeader,
  Button,
  Screen,
  SearchSelect,
  TextField,
  useToast,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { fetchLocations, fetchSetup, saveSetup, type SetupPayload } from '@/lib/data';

// Sensible defaults saved for details not collected up-front; all are editable
// later from Settings → Studio profile.
const DEFAULT_SETTINGS = {
  timezone: 'Africa/Lagos',
  businessType: ['Fashion Designer'],
  measurement: 'Inches',
  workingDays: 'Monday–Saturday',
  deliveryPeriod: '7 days',
  workingHours: '9:00 AM – 6:00 PM',
  reminder: '2 days before',
} as const;

export default function SetupScreen() {
  const toast = useToast();
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const [name, setName] = useState('');
  const [phone, setPhone] = useState('');
  const [whatsapp, setWhatsapp] = useState('');
  const [email, setEmail] = useState('');
  const [address, setAddress] = useState('');
  const [country, setCountry] = useState('Nigeria');
  const [state, setState] = useState('');
  const [locations, setLocations] = useState<{
    countries: { id: number; name: string; code: string }[];
    states: { id: number; name: string; country_id: number }[];
  }>({ countries: [], states: [] });
  const [currency, setCurrency] = useState('NGN');
  const [timezone, setTimezone] = useState('');
  const [businessTypes, setBusinessTypes] = useState<string[]>([]);
  const [measurement, setMeasurement] = useState('Inches');
  const [workingDays, setWorkingDays] = useState('Monday–Friday');
  const [deliveryPeriod, setDeliveryPeriod] = useState('7 days');
  const [workingHours, setWorkingHours] = useState('9:00 AM – 6:00 PM');
  const [reminder, setReminder] = useState('2 days before');

  // Pre-fill from any existing setup data (e.g. re-entering the wizard).
  useEffect(() => {
    let active = true;
    fetchSetup()
      .then((res) => {
        if (!active || !res.studio) return;
        const s = res.studio;
        if (s.name) setName(s.name);
        if (s.phone) setPhone(s.phone);
        if (s.whatsapp) setWhatsapp(s.whatsapp);
        if (s.email) setEmail(s.email);
        if (s.address) setAddress(s.address);
        if (s.country) setCountry(s.country);
        if (s.state) setState(s.state);
        if (s.currency) setCurrency(s.currency);
        if (s.timezone) setTimezone(s.timezone);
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

  // Load countries/states for the location selects.
  useEffect(() => {
    let active = true;
    fetchLocations()
      .then((res) => {
        if (!active) return;
        setLocations({
          countries: res.countries,
          states: res.states.map((s) => ({ id: s.id, name: s.name, country_id: s.country_id })),
        });
        // Lock country to the first (Nigeria) and default to it.
        if (res.countries.length > 0) setCountry(res.countries[0].name);
      })
      .catch(() => {});
    return () => {
      active = false;
    };
  }, []);

  // States scoped to the currently selected country (same rule as the web app).
  const selectedCountryId =
    locations.countries.find((c) => c.name === country)?.id ?? null;
  const stateOptions =
    selectedCountryId == null
      ? locations.states
      : locations.states.filter((s) => s.country_id === selectedCountryId);

  const back = () => {
    if (saving) return;
    router.back();
  };

  const save = async () => {
    if (name.trim().length === 0) {
      setError('Please enter your business name to continue.');
      return;
    }
    setSaving(true);
    setError(null);
    const payload: SetupPayload = {
      name: name.trim(),
      phone,
      whatsapp,
      email,
      address,
      country,
      state,
      currency,
      timezone: timezone || DEFAULT_SETTINGS.timezone,
      business_type: businessTypes.length > 0 ? businessTypes : [...DEFAULT_SETTINGS.businessType],
      measurement_system: measurement || DEFAULT_SETTINGS.measurement,
      working_days: workingDays || DEFAULT_SETTINGS.workingDays,
      default_delivery_period: deliveryPeriod || DEFAULT_SETTINGS.deliveryPeriod,
      working_hours: workingHours || DEFAULT_SETTINGS.workingHours,
      reminder_schedule: reminder || DEFAULT_SETTINGS.reminder,
    };
    try {
      await saveSetup(payload);
      toast.success('Your studio is ready!', 'Setup complete');
      router.replace('/(tabs)/home');
    } catch (e) {
      setError(e instanceof Error ? e.message : 'Could not save your setup.');
    } finally {
      setSaving(false);
    }
  };

  return (
    <Screen style={styles.screen} scroll>
      <StatusBar style="dark" />

      <BackHeader variant="round" label="Back" onPress={back} style={styles.back} />

      <Text style={styles.title}>Set up your studio</Text>
      <Text style={styles.subtitle}>
        A few quick details to get you started. Everything else can be changed later in
        Settings.
      </Text>

      {loading ? null : (
        <>
          <TextField
            label="Business name"
            placeholder="Amara's Atelier"
            value={name}
            onChangeText={setName}
            autoComplete="organization"
          />
          <TextField
            label="Phone"
            placeholder="+234 801 234 5678"
            value={phone}
            onChangeText={setPhone}
            keyboardType="phone-pad"
            autoComplete="tel"
          />
          <TextField
            label="Address"
            placeholder="Lagos, Nigeria"
            value={address}
            onChangeText={setAddress}
            autoComplete="street-address"
          />
          <TextField
            label="Country"
            placeholder="Nigeria"
            value={country}
            onChangeText={setCountry}
            editable={false}
          />
          <SearchSelect
            label="State"
            value={state}
            options={stateOptions.map((s) => ({ id: s.id, name: s.name }))}
            onChange={(option) => setState(option.name)}
            placeholder="Select your state…"
          />
          <TextField
            label="Currency"
            placeholder="NGN"
            value={currency}
            onChangeText={setCurrency}
          />

          {error ? <Text style={styles.error}>{error}</Text> : null}

          <Button label="Finish setup" loading={saving} onPress={save} style={styles.submit} />
        </>
      )}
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
  title: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 24,
    color: Brand.ink,
    marginBottom: 6,
  },
  subtitle: {
    fontSize: 14,
    lineHeight: 21,
    color: Brand.slate,
    marginBottom: 18,
    fontFamily: FontFamily.body,
  },
  error: {
    marginTop: 12,
    textAlign: 'center',
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.statusOverdue,
  },
  submit: {
    marginTop: 22,
  },
});

