import { Ionicons } from '@expo/vector-icons';
import { Pressable, StyleSheet, Text, View } from 'react-native';

import { Avatar } from '@/components/ui/avatar';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import type { Customer } from '@/lib/types';

type CustomerRowProps = {
  customer: Customer;
  onPress?: () => void;
};

/** Customer card — initials avatar, name/meta, chevron. */
export function CustomerRow({ customer, onPress }: CustomerRowProps) {
  return (
    <Pressable
      accessibilityRole="button"
      onPress={onPress}
      style={({ pressed }) => [styles.row, pressed && styles.pressed]}>
      <Avatar initials={customer.initials} color={customer.color} size={40} />
      <View style={styles.middle}>
        <Text style={styles.name}>{customer.name}</Text>
        <Text style={styles.meta}>{customer.meta}</Text>
      </View>
      <Ionicons name="chevron-forward" size={18} color={Brand.lineDark} />
    </Pressable>
  );
}

const styles = StyleSheet.create({
  row: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 14,
    padding: 12,
    paddingHorizontal: 14,
    marginBottom: 10,
  },
  pressed: {
    opacity: 0.75,
  },
  middle: {
    flex: 1,
  },
  name: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
  meta: {
    marginTop: 2,
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
  },
});
