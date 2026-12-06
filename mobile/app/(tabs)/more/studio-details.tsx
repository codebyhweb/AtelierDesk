import { router } from 'expo-router';
import { useEffect, useState } from 'react';
import { ScrollView, StyleSheet, Text, View } from 'react-native';

import {
  AppHeader,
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

export default function StudioDetailsScreen() {
  const toast = useToast();
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);

  const [name, setName] = useState('');
  const [phone, setPhone] = useState('');
  const [whatsapp, setWhatsapp] = useState('');
  const [email, setEmail] = useState('');
  const [address, setAddress] = useState('');
  const [country, setCountry] = useState('Nigeria');
  const [state, setState] = useState('');
  const [currency, setCurrency] = useState('NGN');
  const [timezone, setTimezone] = useState('');
  const [locations, setLocations] = useState<{
    countries: { id: number; name: string; code: string }[];
    states: { id: number; name: string; country_id: number }[];
  }>({ countries: [], states: [] });

  // Load current studio details + locations.
  useEffect(() => {
    let active = true;
    Promise.all([fetchSetup(), fetchLocations()])
      .then(([setup, locs]) => {
        if (!active) return;
        const s = setup.studio;
        if (s) {
          if (s.name) setName(s.name);
          if (s.phone) setPhone(s.phone);
          if (s.whatsapp) setWhatsapp(s.whatsapp);
          if (s.email) setEmail(s.email);
          if (s.address) setAddress(s.address);
          if (s.country) setCountry(s.country);
          if (s.state) setState(s.state);
          if (s.currency) setCurrency(s.currency);
          if (s.timezone) setTimezone(s.timezone);
        }
        setLocations({
          countries: locs.countries,
          states: locs.states.map((st) => ({ id: st.id, name: st.name, country_id: st.country_id })),
        });
      })
      .catch(() => {})
      .finally(() => {
        if (active) setLoading(false);
      });
    return () => {
      active = false;
    };
  }, []);

  const selectedCountryId = locations.countries.find((c) => c.name === country)?.id ?? null;
  const stateOptions =
    selectedCountryId == null
      ? locations.states
      : locations.states.filter((s) => s.country_id === selectedCountryId);

  const save = async () => {
    if (!name.trim()) {
      toast.error('Business name is required.', 'Missing name');
      return;
    }
    setSaving(true);
    const payload: SetupPayload = {
      name: name.trim(),
      phone,
      whatsapp,
      email,
      address,
      country,
      state,
      currency,
      timezone,
    };
    try {
      await saveSetup(payload);
      toast.success('Business details updated.', 'Saved');
      router.back();
    } catch (e) {
      toast.error(e instanceof Error ? e.message : 'Could not save your studio.', 'Save failed');
    } finally {
      setSaving(false);
    }
  };

  return (
    <Screen>
      <ScrollView contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
        <AppHeader
          title="Business details"
          searchable={false}
          left={
            <BackHeader label="Studio" onPress={() => router.back()} style={{ marginBottom: 0 }} />
          }
        />
        <Text style={styles.subtitle}>Your studio’s contact & location info.</Text>

        {loading ? null : (
          <>
            <TextField
              label="Business name"
              value={name}
              onChangeText={setName}
              autoComplete="organization"
            />
            <TextField
              label="Phone"
              value={phone}
              onChangeText={setPhone}
              keyboardType="phone-pad"
              autoComplete="tel"
            />
            <TextField
              label="WhatsApp"
              value={whatsapp}
              onChangeText={setWhatsapp}
              keyboardType="phone-pad"
            />
            <TextField
              label="Email"
              value={email}
              onChangeText={setEmail}
              keyboardType="email-address"
              autoCapitalize="none"
              autoComplete="email"
            />
            <TextField
              label="Address"
              value={address}
              onChangeText={setAddress}
              autoComplete="street-address"
            />
            <TextField label="Country" value={country} onChangeText={setCountry} editable={false} />
            <SearchSelect
              label="State"
              value={state}
              options={stateOptions.map((s) => ({ id: s.id, name: s.name }))}
              onChange={(option) => setState(option.name)}
              placeholder="Select your state…"
            />
            <TextField label="Currency" value={currency} onChangeText={setCurrency} />
            <TextField
              label="Time zone"
              value={timezone}
              onChangeText={setTimezone}
              placeholder="Africa/Lagos"
            />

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
  submit: {
    marginTop: 24,
  },
});
