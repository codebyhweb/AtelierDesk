import { Ionicons } from '@expo/vector-icons';
import { router, useLocalSearchParams } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useEffect, useState } from 'react';
import { Pressable, ScrollView, StyleSheet, Text, TextInput, View } from 'react-native';

import {
  AppHeader,
  BackHeader,
  Button,
  ContactPickerModal,
  Screen,
  SearchSelect,
  TextField,
  useToast,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { createCustomer, fetchCustomer, fetchLocations, updateCustomer } from '@/lib/data';
import type { PickedContact } from '@/lib/contacts';

export default function AddCustomerScreen() {
  const toast = useToast();
  const { uuid } = useLocalSearchParams<{ uuid?: string }>();
  const customerId = Array.isArray(uuid) ? uuid[0] : (uuid ?? undefined);
  const isEdit = !!customerId;

  const [name, setName] = useState('');
  const [phone, setPhone] = useState('');
  const [email, setEmail] = useState('');
  const [address, setAddress] = useState('');
  const [country, setCountry] = useState('Nigeria');
  const [state, setState] = useState('');
  const [locations, setLocations] = useState<{
    countries: { id: number; name: string; code: string }[];
    states: { id: number; name: string; country_id: number }[];
  }>({ countries: [], states: [] });
  const [loading, setLoading] = useState(false);
  const [saving, setSaving] = useState(false);
  const [pickerOpen, setPickerOpen] = useState(false);

  // Prefill when editing an existing customer.
  useEffect(() => {
    if (!customerId) return;
    let active = true;
    (async () => {
      setLoading(true);
      try {
        const { customer } = await fetchCustomer(customerId);
        if (!active) return;
        setName(customer.name ?? '');
        setPhone(customer.phone ?? '');
        setEmail(customer.email ?? '');
        setAddress(customer.address ?? '');
        setCountry(customer.country ?? 'Nigeria');
        setState(customer.state ?? '');
      } catch (e) {
        if (active) {
          toast.error(
            e instanceof Error ? e.message : 'Could not load the customer.',
            'Load failed',
          );
        }
      } finally {
        if (active) setLoading(false);
      }
    })();
    return () => {
      active = false;
    };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [customerId]);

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
        if (res.countries.length > 0) setCountry(res.countries[0].name);
      })
      .catch(() => {});
    return () => {
      active = false;
    };
  }, []);

  // States scoped to the currently selected country.
  const selectedCountryId = locations.countries.find((c) => c.name === country)?.id ?? null;
  const stateOptions =
    selectedCountryId == null
      ? locations.states
      : locations.states.filter((s) => s.country_id === selectedCountryId);

  const submit = async () => {
    if (saving) return;
    if (!name.trim()) {
      toast.error('Customer name is required.', 'Missing name');
      return;
    }
    setSaving(true);
    try {
      const input = {
        name: name.trim(),
        phone: phone.trim(),
        email: email.trim(),
        address: address.trim(),
        country: country.trim(),
        state: state.trim(),
      };
      if (isEdit && customerId) {
        await updateCustomer(customerId, input);
        toast.success('Customer details updated.', 'Saved');
      } else {
        await createCustomer(input);
        toast.success('Customer added to your studio.', 'Added');
      }
      router.back();
    } catch (e) {
      toast.error(
        e instanceof Error ? e.message : 'Something went wrong. Please try again.',
        isEdit ? 'Update failed' : 'Add failed',
      );
    } finally {
      setSaving(false);
    }
  };

  const applyContact = (contact: PickedContact) => {
    if (contact.name) setName(contact.name);
    if (contact.phone) setPhone(contact.phone);
    if (contact.email) setEmail(contact.email);
    if (contact.address) setAddress(contact.address);
    setPickerOpen(false);
    toast.success('Contact added', 'Details filled in');
  };

  return (
    <Screen>
      <StatusBar style="dark" />

      <ScrollView
        contentContainerStyle={styles.content}
        showsVerticalScrollIndicator={false}
        keyboardShouldPersistTaps="handled">
        <AppHeader
          title={isEdit ? 'Edit customer' : 'New customer'}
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

        <TextField
          label="Full name"
          placeholder="e.g. Chidinma Adeyemi"
          value={name}
          onChangeText={setName}
          autoComplete="name"
        />

        <Text style={styles.label}>Phone</Text>
        <View style={styles.phoneRow}>
          <View style={styles.phoneInput}>
            <TextInput
              style={styles.phoneText}
              value={phone}
              onChangeText={setPhone}
              placeholder="+234 …"
              placeholderTextColor={Brand.slateLight}
              keyboardType="phone-pad"
              autoComplete="tel"
            />
          </View>
          <Pressable
            accessibilityRole="button"
            accessibilityLabel="Pick a contact"
            onPress={() => setPickerOpen(true)}
            style={({ pressed }) => [styles.phoneIcon, pressed && styles.pressed]}>
            <Ionicons name="people-outline" size={20} color={Brand.iris} />
          </Pressable>
        </View>
        <Text style={styles.hint}>Tap to pick a contact from your phone</Text>

        <TextField
          label="Email"
          placeholder="name@example.com"
          value={email}
          onChangeText={setEmail}
          keyboardType="email-address"
          autoCapitalize="none"
          autoComplete="email"
        />
        <TextField
          label="Address"
          placeholder="Area, city"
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
          containerStyle={styles.lastField}
        />

        <Button
          label={isEdit ? 'Save changes' : 'Save customer'}
          loading={saving}
          onPress={submit}
        />
      </ScrollView>

      <ContactPickerModal
        visible={pickerOpen}
        onClose={() => setPickerOpen(false)}
        onSelect={applyContact}
      />
    </Screen>
  );
}

const styles = StyleSheet.create({
  content: {
    paddingTop: 8,
    paddingHorizontal: 20,
    paddingBottom: 32,
  },
  label: {
    fontFamily: FontFamily.grotesk,
    fontSize: 12,
    color: Brand.slate,
    marginBottom: 6,
  },
  phoneRow: {
    flexDirection: 'row',
    gap: 8,
    marginBottom: 6,
  },
  phoneInput: {
    flex: 1,
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 12,
    paddingHorizontal: 14,
    justifyContent: 'center',
  },
  phoneText: {
    paddingVertical: 14,
    fontSize: 14,
    color: Brand.ink,
    fontFamily: FontFamily.body,
  },
  phoneIcon: {
    width: 52,
    backgroundColor: Brand.mint,
    borderRadius: 12,
    alignItems: 'center',
    justifyContent: 'center',
  },
  pressed: {
    opacity: 0.7,
  },
  hint: {
    fontSize: 11,
    color: Brand.slateLight,
    marginBottom: 14,
    fontFamily: FontFamily.body,
  },
  lastField: {
    marginBottom: 20,
  },
});

