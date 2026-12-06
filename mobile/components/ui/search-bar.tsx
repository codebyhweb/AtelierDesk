import { Ionicons } from '@expo/vector-icons';
import { StyleSheet, TextInput, View, type TextInputProps } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

type SearchBarProps = TextInputProps & {
  placeholder?: string;
  /** Ref to the underlying TextInput (e.g. to focus it). */
  inputRef?: React.Ref<TextInput>;
};

/** Rounded search field used on list screens. */
export function SearchBar({ placeholder = 'Search', inputRef, ...rest }: SearchBarProps) {
  return (
    <View style={styles.field}>
      <Ionicons name="search-outline" size={17} color={Brand.slateLight} />
      <TextInput
        ref={inputRef}
        {...rest}
        style={styles.input}
        placeholder={placeholder}
        placeholderTextColor={Brand.slateLight}
      />
    </View>
  );
}

const styles = StyleSheet.create({
  field: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 12,
    paddingHorizontal: 14,
    paddingVertical: 11,
    marginBottom: 16,
  },
  input: {
    flex: 1,
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.ink,
    padding: 0,
  },
});
