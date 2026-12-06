import { Ionicons } from '@expo/vector-icons';
import { useCallback, useEffect, useMemo, useState } from 'react';
import {
  ActivityIndicator,
  FlatList,
  Modal,
  Pressable,
  StyleSheet,
  Text,
  TextInput,
  View,
} from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';

import { Avatar } from '@/components/ui/avatar';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { ensureContactsPermission, loadContacts, type PickedContact } from '@/lib/contacts';

type ContactPickerModalProps = {
  visible: boolean;
  onClose: () => void;
  onSelect: (contact: PickedContact) => void;
};

/** Bottom-sheet contact picker used by the Add Customer form. */
export function ContactPickerModal({ visible, onClose, onSelect }: ContactPickerModalProps) {
  const insets = useSafeAreaInsets();
  const [contacts, setContacts] = useState<PickedContact[]>([]);
  const [query, setQuery] = useState('');
  const [loading, setLoading] = useState(false);
  const [denied, setDenied] = useState(false);

  const open = useCallback(async () => {
    setQuery('');
    setDenied(false);
    setLoading(true);
    const granted = await ensureContactsPermission();
    if (!granted) {
      setDenied(true);
      setLoading(false);
      return;
    }
    const list = await loadContacts();
    setContacts(list);
    setLoading(false);
  }, []);

  useEffect(() => {
    if (visible) open();
  }, [visible, open]);

  const q = query.trim().toLowerCase();
  const visibleContacts = useMemo(
    () =>
      q
        ? contacts.filter(
            (c) => c.name.toLowerCase().includes(q) || c.phone.toLowerCase().includes(q),
          )
        : contacts,
    [contacts, q],
  );

  const initials = (name: string) =>
    name
      .split(/\s+/)
      .map((p) => p[0])
      .filter(Boolean)
      .slice(0, 2)
      .join('')
      .toUpperCase();

  return (
    <Modal visible={visible} transparent animationType="slide" onRequestClose={onClose}>
      <View style={styles.overlay}>
        <Pressable style={styles.backdrop} onPress={onClose} />

        <View style={[styles.sheet, { paddingBottom: Math.max(insets.bottom, 16) }]}>
          <View style={styles.grabber} />

          <View style={styles.header}>
            <Text style={styles.title}>Choose contact</Text>
            <Pressable
              onPress={onClose}
              hitSlop={8}
              accessibilityLabel="Close"
              style={({ pressed }) => [styles.closeBtn, pressed && styles.pressed]}>
              <Ionicons name="close" size={20} color={Brand.ink} />
            </Pressable>
          </View>

          <View style={styles.search}>
            <Ionicons name="search-outline" size={16} color={Brand.slate} />
            <TextInput
              style={styles.searchInput}
              value={query}
              onChangeText={setQuery}
              placeholder="Search contacts"
              placeholderTextColor={Brand.slateLight}
              autoCorrect={false}
            />
          </View>

          {loading ? (
            <View style={styles.state}>
              <ActivityIndicator color={Brand.iris} />
              <Text style={styles.stateText}>Loading contacts…</Text>
            </View>
          ) : denied ? (
            <View style={styles.state}>
              <Ionicons name="lock-closed-outline" size={26} color={Brand.slateLight} />
              <Text style={styles.stateTitle}>Contacts access needed</Text>
              <Text style={styles.stateText}>
                Allow contacts access in your phone settings to pick a customer.
              </Text>
            </View>
          ) : visibleContacts.length === 0 ? (
            <View style={styles.state}>
              <Text style={styles.stateText}>
                {q ? 'No contacts match your search.' : 'No contacts found on this device.'}
              </Text>
            </View>
          ) : (
            <FlatList
              data={visibleContacts}
              keyExtractor={(item, i) => `${item.name}-${i}`}
              keyboardShouldPersistTaps="handled"
              contentContainerStyle={styles.list}
              renderItem={({ item }) => (
                <Pressable
                  style={({ pressed }) => [styles.row, pressed && styles.pressed]}
                  onPress={() => onSelect(item)}>
                  <Avatar initials={initials(item.name)} color={Brand.iris} size={40} />
                  <View style={styles.rowBody}>
                    <Text style={styles.rowName}>{item.name}</Text>
                    {item.phone ? <Text style={styles.rowSub}>{item.phone}</Text> : null}
                  </View>
                  <Ionicons name="chevron-forward" size={18} color={Brand.lineDark} />
                </Pressable>
              )}
            />
          )}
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
    maxHeight: '85%',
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
  search: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 12,
    paddingHorizontal: 12,
    marginBottom: 8,
  },
  searchInput: {
    flex: 1,
    paddingVertical: 11,
    fontSize: 14,
    color: Brand.ink,
    fontFamily: FontFamily.body,
  },
  state: {
    alignItems: 'center',
    paddingVertical: 40,
    gap: 6,
    paddingHorizontal: 16,
  },
  stateTitle: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 15,
    color: Brand.ink,
    marginTop: 4,
  },
  stateText: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    textAlign: 'center',
  },
  list: {
    paddingBottom: 8,
  },
  row: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    paddingVertical: 10,
    paddingHorizontal: 4,
  },
  rowBody: {
    flex: 1,
  },
  rowName: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
  rowSub: {
    marginTop: 2,
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
  },
});
