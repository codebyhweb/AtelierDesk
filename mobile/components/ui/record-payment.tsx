import { Ionicons } from '@expo/vector-icons';
import { useEffect, useState } from 'react';
import { Modal, Pressable, StyleSheet, Text, TextInput, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';

import { Button } from '@/components/ui/button';
import { useToast } from '@/components/ui/toast';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import {
  formatNaira,
  PAYMENT_METHODS,
  paymentMethodKey,
  recordPayment,
  type ApiPaymentOrder,
} from '@/lib/data';

type RecordPaymentModalProps = {
  order: ApiPaymentOrder | null;
  visible: boolean;
  onClose: () => void;
  onRecorded: () => void;
};

/** Bottom-sheet used to record a payment against an order. */
export function RecordPaymentModal({ order, visible, onClose, onRecorded }: RecordPaymentModalProps) {
  const insets = useSafeAreaInsets();
  const toast = useToast();
  const [amount, setAmount] = useState('');
  const [method, setMethod] = useState('cash');
  const [note, setNote] = useState('');
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    if (visible && order) {
      setAmount(order.outstanding > 0 ? String(order.outstanding) : '');
      setMethod('cash');
      setNote('');
    }
  }, [visible, order]);

  const submit = async () => {
    if (!order || saving) return;
    const value = parseFloat(amount);
    if (Number.isNaN(value) || value <= 0) {
      toast.error('Enter a valid amount.', 'Invalid amount');
      return;
    }
    if (value > order.outstanding + 0.01) {
      toast.error(`Outstanding balance is ${formatNaira(order.outstanding)}.`, 'Amount too high');
      return;
    }
    setSaving(true);
    try {
      const res = await recordPayment({
        order_uuid: order.uuid,
        amount: value,
        method,
        note: note.trim(),
      });
      toast.success(`Receipt ${res.payment.receipt_number} issued.`, 'Payment received');
      onRecorded();
      onClose();
    } catch (e) {
      toast.error(
        e instanceof Error ? e.message : 'Could not record the payment.',
        'Payment failed',
      );
    } finally {
      setSaving(false);
    }
  };

  return (
    <Modal visible={visible} transparent animationType="slide" onRequestClose={onClose}>
      <View style={styles.overlay}>
        <Pressable style={styles.backdrop} onPress={onClose} />

        <View style={[styles.sheet, { paddingBottom: Math.max(insets.bottom, 16) }]}>
          <View style={styles.grabber} />

          <View style={styles.header}>
            <Text style={styles.title}>Record payment</Text>
            <Pressable
              onPress={onClose}
              hitSlop={8}
              accessibilityLabel="Close"
              style={({ pressed }) => [styles.closeBtn, pressed && styles.pressed]}>
              <Ionicons name="close" size={20} color={Brand.ink} />
            </Pressable>
          </View>

          {order ? (
            <>
              <View style={styles.orderCard}>
                <Text style={styles.orderName}>{order.customer_name}</Text>
                <Text style={styles.orderSub}>
                  {order.item}
                  {order.order_number ? ` · ${order.order_number}` : ''}
                </Text>
                <View style={styles.orderRow}>
                  <View style={styles.orderStat}>
                    <Text style={styles.orderLabel}>Estimated</Text>
                    <Text style={styles.orderValue}>{formatNaira(order.estimated_cost)}</Text>
                  </View>
                  <View style={styles.orderStat}>
                    <Text style={styles.orderLabel}>Paid</Text>
                    <Text style={styles.orderValue}>{formatNaira(order.amount_paid)}</Text>
                  </View>
                  <View style={styles.orderStat}>
                    <Text style={styles.orderLabel}>Balance</Text>
                    <Text style={[styles.orderValue, { color: Brand.statusDue }]}>
                      {formatNaira(order.outstanding)}
                    </Text>
                  </View>
                </View>
              </View>

              <Text style={styles.label}>Amount</Text>
              <View style={styles.amountWrap}>
                <Text style={styles.currency}>₦</Text>
                <TextInput
                  style={styles.amountInput}
                  value={amount}
                  onChangeText={setAmount}
                  keyboardType="numeric"
                  placeholder="0.00"
                  placeholderTextColor={Brand.slateLight}
                />
              </View>

              <Text style={styles.label}>Payment method</Text>
              <View style={styles.methods}>
                {PAYMENT_METHODS.map((m) => {
                  const key = paymentMethodKey(m);
                  const selected = method === key;
                  return (
                    <Pressable
                      key={key}
                      onPress={() => setMethod(key)}
                      style={({ pressed }) => [
                        styles.chip,
                        selected && styles.chipSelected,
                        pressed && styles.pressed,
                      ]}>
                      <Text style={[styles.chipText, selected && styles.chipTextSelected]}>
                        {m}
                      </Text>
                    </Pressable>
                  );
                })}
              </View>

              <Text style={styles.label}>Note (optional)</Text>
              <TextInput
                style={styles.noteInput}
                value={note}
                onChangeText={setNote}
                placeholder="e.g. Bank transfer deposit"
                placeholderTextColor={Brand.slateLight}
              />

              <Button label="Confirm payment" loading={saving} onPress={submit} style={styles.cta} />
            </>
          ) : null}
        </View>
      </View>
    </Modal>
  );
}

const styles = StyleSheet.create({
  overlay: {
    flex: 1,
    justifyContent: 'flex-end',
  },
  backdrop: {
    ...StyleSheet.absoluteFillObject,
    backgroundColor: 'rgba(28,26,34,0.4)',
  },
  sheet: {
    backgroundColor: Brand.paper,
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
    paddingHorizontal: 20,
    paddingTop: 10,
    maxHeight: '92%',
  },
  grabber: {
    alignSelf: 'center',
    width: 40,
    height: 5,
    borderRadius: 3,
    backgroundColor: Brand.lineDark,
    marginBottom: 12,
  },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginBottom: 12,
  },
  title: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 17,
    color: Brand.ink,
  },
  closeBtn: {
    width: 32,
    height: 32,
    borderRadius: 16,
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    alignItems: 'center',
    justifyContent: 'center',
  },
  pressed: {
    opacity: 0.6,
  },
  orderCard: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 14,
    padding: 14,
    marginBottom: 14,
  },
  orderName: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 15,
    color: Brand.ink,
  },
  orderSub: {
    marginTop: 2,
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
  },
  orderRow: {
    flexDirection: 'row',
    marginTop: 12,
    gap: 8,
  },
  orderStat: {
    flex: 1,
    backgroundColor: Brand.paper,
    borderRadius: 10,
    paddingVertical: 8,
    paddingHorizontal: 10,
  },
  orderLabel: {
    fontFamily: FontFamily.body,
    fontSize: 10,
    color: Brand.slateLight,
  },
  orderValue: {
    marginTop: 2,
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 13,
    color: Brand.ink,
  },
  label: {
    fontFamily: FontFamily.grotesk,
    fontSize: 12,
    color: Brand.slate,
    marginBottom: 6,
    marginTop: 4,
  },
  amountWrap: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 12,
    paddingHorizontal: 14,
    marginBottom: 12,
  },
  currency: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 18,
    color: Brand.ink,
    marginRight: 8,
  },
  amountInput: {
    flex: 1,
    paddingVertical: 13,
    fontSize: 18,
    color: Brand.ink,
    fontFamily: FontFamily.groteskSemiBold,
  },
  methods: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
    marginBottom: 12,
  },
  chip: {
    paddingHorizontal: 14,
    paddingVertical: 9,
    borderRadius: 999,
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
  },
  chipSelected: {
    backgroundColor: Brand.iris,
    borderColor: Brand.iris,
  },
  chipText: {
    fontFamily: FontFamily.grotesk,
    fontSize: 12,
    color: Brand.ink,
  },
  chipTextSelected: {
    color: Brand.white,
    fontFamily: FontFamily.groteskSemiBold,
  },
  noteInput: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 12,
    paddingHorizontal: 14,
    paddingVertical: 12,
    fontSize: 14,
    color: Brand.ink,
    fontFamily: FontFamily.body,
    marginBottom: 14,
  },
  cta: {
    marginBottom: 4,
  },
});
