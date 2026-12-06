import { router } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useState } from 'react';
import { Modal, Pressable, ScrollView, StyleSheet, Text, View } from 'react-native';

import {
  AppHeader,
  Avatar,
  BackHeader,
  Button,
  FilterChip,
  Screen,
  TextField,
  useToast,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { createOrder, fetchCustomers, type ApiCustomer } from '@/lib/data';
import { GARMENT_TYPES, PRIORITIES } from '@/lib/orders';
import { useApiData } from '@/lib/use-api-data';

export default function CreateOrderScreen() {
  const toast = useToast();
  const { data: customersData } = useApiData(fetchCustomers, []);
  const customers = customersData?.customers ?? [];

  const [pickerOpen, setPickerOpen] = useState(false);
  const [customer, setCustomer] = useState<ApiCustomer | null>(null);
  const [garment, setGarment] = useState('');
  const [quantity, setQuantity] = useState('1');
  const [description, setDescription] = useState('');
  const [dueDate, setDueDate] = useState('');
  const [priority, setPriority] = useState('Normal');
  const [staff, setStaff] = useState('');
  const [price, setPrice] = useState('');
  const [deposit, setDeposit] = useState('');
  const [instructions, setInstructions] = useState('');
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const save = async () => {
    if (!customer) {
      setError('Choose a customer.');
      return;
    }
    if (!garment) {
      setError('Select a garment type.');
      return;
    }
    setSaving(true);
    setError(null);
    try {
      await createOrder({
        customer_id: customer.id,
        garment_type: garment,
        quantity: parseInt(quantity, 10) || 1,
        description: description.trim(),
        due_date: dueDate.trim() || undefined,
        priority: priority.toLowerCase(),
        assigned_staff: staff.trim(),
        estimated_price: parseFloat(price) || 0,
        deposit: parseFloat(deposit) || 0,
        special_instructions: instructions.trim(),
      });
      toast.success('Order created.', 'Saved');
      router.back();
    } catch (e) {
      setError(e instanceof Error ? e.message : 'Could not create the order.');
    } finally {
      setSaving(false);
    }
  };

  return (
    <Screen style={styles.screen} scroll>
      <StatusBar style="dark" />

      <AppHeader
        title="New order"
        searchable={false}
        left={
          <BackHeader variant="round" onPress={() => router.back()} style={{ marginBottom: 0 }} />
        }
      />

      <Text style={styles.label}>Customer</Text>
      <Pressable
        accessibilityRole="button"
        onPress={() => setPickerOpen(true)}
        style={({ pressed }) => [styles.picker, pressed && styles.pickerPressed]}>
        {customer ? (
          <View style={styles.pickerRow}>
            <Avatar initials={customer.initials} color={customer.color} size={28} />
            <Text style={styles.pickerText}>{customer.name}</Text>
          </View>
        ) : (
          <Text style={styles.pickerPlaceholder}>Choose customer</Text>
        )}
      </Pressable>

      <Text style={styles.label}>Garment type</Text>
      <View style={styles.chips}>
        {GARMENT_TYPES.map((g) => (
          <FilterChip key={g} label={g} selected={garment === g} onPress={() => setGarment(g)} />
        ))}
      </View>

      <TextField
        label="Quantity"
        value={quantity}
        onChangeText={setQuantity}
        keyboardType="number-pad"
      />

      <TextField
        label="Description (optional)"
        placeholder="e.g. Aso-ebi x4, matching gele"
        value={description}
        onChangeText={setDescription}
      />

      <TextField
        label="Delivery date"
        placeholder="2026-08-20"
        value={dueDate}
        onChangeText={setDueDate}
        autoCapitalize="none"
      />

      <Text style={styles.label}>Priority</Text>
      <View style={styles.chips}>
        {PRIORITIES.map((p) => (
          <FilterChip key={p} label={p} selected={priority === p} onPress={() => setPriority(p)} />
        ))}
      </View>

      <TextField
        label="Assigned staff (optional)"
        placeholder="e.g. Sade Musa"
        value={staff}
        onChangeText={setStaff}
      />

      <View style={styles.row}>
        <TextField
          label="Estimated price (₦)"
          value={price}
          onChangeText={setPrice}
          keyboardType="numbers-and-punctuation"
          containerStyle={styles.rowField}
        />
        <TextField
          label="Deposit (₦)"
          value={deposit}
          onChangeText={setDeposit}
          keyboardType="numbers-and-punctuation"
          containerStyle={styles.rowField}
        />
      </View>

      <TextField
        label="Special instructions"
        value={instructions}
        onChangeText={setInstructions}
        multiline
        numberOfLines={3}
        placeholder="Fitting notes, fabric preferences…"
      />

      {error ? <Text style={styles.error}>{error}</Text> : null}

      <Button label="Save order" loading={saving} onPress={save} style={styles.saveBtn} />

      <Modal
        visible={pickerOpen}
        transparent
        animationType="slide"
        onRequestClose={() => setPickerOpen(false)}>
        <View style={styles.modalOverlay}>
          <Pressable style={styles.modalBackdrop} onPress={() => setPickerOpen(false)} />
          <View style={styles.modalSheet}>
            <View style={styles.modalHandle} />
            <Text style={styles.modalTitle}>Choose customer</Text>
            <ScrollView style={styles.modalList} keyboardShouldPersistTaps="handled">
              {customers.length === 0 ? (
                <Text style={styles.muted}>No customers yet.</Text>
              ) : null}
              {customers.map((c) => (
                <Pressable
                  key={c.id}
                  onPress={() => {
                    setCustomer(c);
                    setPickerOpen(false);
                  }}
                  style={({ pressed }) => [styles.customerRow, pressed && styles.rowPressed]}>
                  <Avatar initials={c.initials} color={c.color} size={34} />
                  <View style={styles.customerBody}>
                    <Text style={styles.customerName}>{c.name}</Text>
                    <Text style={styles.customerMeta}>{c.order_count} orders</Text>
                  </View>
                </Pressable>
              ))}
            </ScrollView>
          </View>
        </View>
      </Modal>
    </Screen>
  );
}

const styles = StyleSheet.create({
  screen: {
    paddingHorizontal: 20,
  },
  label: {
    fontFamily: FontFamily.grotesk,
    fontSize: 12,
    color: Brand.slate,
    marginBottom: 8,
    marginTop: 4,
  },
  picker: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 12,
    paddingHorizontal: 14,
    paddingVertical: 13,
    marginBottom: 14,
  },
  pickerPressed: {
    opacity: 0.7,
  },
  pickerRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
  },
  pickerText: {
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
  pickerPlaceholder: {
    fontFamily: FontFamily.body,
    fontSize: 14,
    color: Brand.slateLight,
  },
  chips: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
    marginBottom: 14,
  },
  row: {
    flexDirection: 'row',
    gap: 10,
  },
  rowField: {
    flex: 1,
  },
  error: {
    marginTop: 12,
    textAlign: 'center',
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.statusOverdue,
  },
  saveBtn: {
    marginTop: 16,
    marginBottom: 20,
  },
  modalOverlay: {
    flex: 1,
    justifyContent: 'flex-end',
  },
  modalBackdrop: {
    ...StyleSheet.absoluteFillObject,
    backgroundColor: 'rgba(28, 26, 34, 0.4)',
  },
  modalSheet: {
    backgroundColor: Brand.paper,
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
    paddingHorizontal: 20,
    paddingTop: 12,
    paddingBottom: 28,
    maxHeight: '70%',
  },
  modalHandle: {
    width: 38,
    height: 4,
    borderRadius: 2,
    backgroundColor: Brand.lineDark,
    alignSelf: 'center',
    marginBottom: 14,
  },
  modalTitle: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 15,
    color: Brand.ink,
    marginBottom: 12,
  },
  modalList: {
    flexGrow: 0,
  },
  customerRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    paddingVertical: 10,
    borderBottomWidth: 1,
    borderBottomColor: '#F0ECE5',
  },
  rowPressed: {
    opacity: 0.6,
  },
  customerBody: {
    flex: 1,
  },
  customerName: {
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
  customerMeta: {
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
    marginTop: 1,
  },
  muted: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    paddingVertical: 12,
  },
});
