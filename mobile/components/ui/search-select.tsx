import { Ionicons } from '@expo/vector-icons';
import { useMemo, useState } from 'react';
import {
  FlatList,
  Modal,
  Pressable,
  StyleSheet,
  Text,
  TextInput,
  View,
  type StyleProp,
  type ViewStyle,
} from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

export interface SelectOption {
  id: string | number;
  name: string;
}

type SearchSelectProps = {
  label: string;
  /** Selected option id (or name string). */
  value: string | number | null;
  options: SelectOption[];
  onChange: (option: SelectOption) => void;
  placeholder?: string;
  containerStyle?: StyleProp<ViewStyle>;
};

/** Searchable dropdown select (opens a bottom sheet with a search box). */
export function SearchSelect({
  label,
  value,
  options,
  onChange,
  placeholder = 'Select…',
  containerStyle,
}: SearchSelectProps) {
  const insets = useSafeAreaInsets();
  const [open, setOpen] = useState(false);
  const [query, setQuery] = useState('');

  const visible = useMemo(() => {
    const q = query.trim().toLowerCase();
    return q ? options.filter((o) => o.name.toLowerCase().includes(q)) : options;
  }, [options, query]);

  const selected = options.find((o) => String(o.id) === String(value)) ?? null;

  return (
    <View style={[styles.container, containerStyle]}>
      <Text style={styles.label}>{label}</Text>
      <Pressable
        accessibilityRole="button"
        onPress={() => {
          setQuery('');
          setOpen(true);
        }}
        style={({ pressed }) => [styles.field, pressed && styles.pressed]}>
        <Text style={[styles.fieldText, !selected && styles.placeholder]}>
          {selected ? selected.name : placeholder}
        </Text>
        <Ionicons name="chevron-down" size={18} color={Brand.slate} />
      </Pressable>

      <Modal visible={open} transparent animationType="slide" onRequestClose={() => setOpen(false)}>
        <View style={styles.overlay}>
          <Pressable style={styles.backdrop} onPress={() => setOpen(false)} />

          <View style={[styles.sheet, { paddingBottom: Math.max(insets.bottom, 16) }]}>
            <View style={styles.grabber} />

            <View style={styles.header}>
              <Text style={styles.title}>Select {label.toLowerCase()}</Text>
              <Pressable
                onPress={() => setOpen(false)}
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
                placeholder={`Search ${label.toLowerCase()}…`}
                placeholderTextColor={Brand.slateLight}
                autoCorrect={false}
              />
            </View>

            {visible.length === 0 ? (
              <Text style={styles.empty}>No {label.toLowerCase()} found.</Text>
            ) : (
              <FlatList
                data={visible}
                keyExtractor={(o) => String(o.id)}
                keyboardShouldPersistTaps="handled"
                style={styles.list}
                renderItem={({ item }) => {
                  const isSelected = String(item.id) === String(value);
                  return (
                    <Pressable
                      onPress={() => {
                        onChange(item);
                        setOpen(false);
                      }}
                      style={({ pressed }) => [
                        styles.option,
                        pressed && styles.pressed,
                        isSelected && styles.optionSelected,
                      ]}>
                      <Text style={[styles.optionText, isSelected && styles.optionTextSelected]}>
                        {item.name}
                      </Text>
                      {isSelected ? <Ionicons name="checkmark" size={18} color={Brand.iris} /> : null}
                    </Pressable>
                  );
                }}
              />
            )}
          </View>
        </View>
      </Modal>
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    marginBottom: 14,
  },
  label: {
    fontFamily: FontFamily.grotesk,
    fontSize: 12,
    color: Brand.slate,
    marginBottom: 6,
  },
  field: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 12,
    paddingHorizontal: 14,
    paddingVertical: 14,
  },
  fieldText: {
    fontSize: 14,
    color: Brand.ink,
    fontFamily: FontFamily.body,
  },
  placeholder: {
    color: Brand.slateLight,
  },
  pressed: {
    opacity: 0.6,
  },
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
    maxHeight: '75%',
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
  list: {
    flexGrow: 0,
  },
  option: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingVertical: 13,
    paddingHorizontal: 4,
    borderBottomWidth: 1,
    borderBottomColor: '#F0ECE5',
  },
  optionSelected: {
    backgroundColor: Brand.mint,
    borderRadius: 10,
  },
  optionText: {
    fontFamily: FontFamily.body,
    fontSize: 14,
    color: Brand.ink,
  },
  optionTextSelected: {
    fontFamily: FontFamily.bodySemiBold,
    color: Brand.irisDeep,
  },
  empty: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    textAlign: 'center',
    paddingVertical: 24,
  },
});
