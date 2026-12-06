import { useState } from 'react';
import {
  Pressable,
  StyleSheet,
  Text,
  TextInput,
  View,
  type TextInputProps,
  type StyleProp,
  type ViewStyle,
} from 'react-native';
import { Ionicons } from '@expo/vector-icons';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

type TextFieldProps = TextInputProps & {
  label?: string;
  error?: string;
  hint?: string;
  containerStyle?: StyleProp<ViewStyle>;
};

/** AtelierDesk labelled text field with a password visibility toggle. */
export function TextField({
  label,
  error,
  hint,
  containerStyle,
  secureTextEntry,
  style,
  ...rest
}: TextFieldProps) {
  const [focused, setFocused] = useState(false);
  const [hidden, setHidden] = useState(!!secureTextEntry);
  const masked = secureTextEntry && hidden;

  return (
    <View style={[styles.container, containerStyle]}>
      {label ? <Text style={styles.label}>{label}</Text> : null}
      <View
        style={[
          styles.field,
          focused && styles.fieldFocused,
          error ? styles.fieldError : null,
        ]}>
        <TextInput
          {...rest}
          style={[styles.input, style]}
          placeholderTextColor={Brand.slateLight}
          secureTextEntry={masked}
          onFocus={(e) => {
            setFocused(true);
            rest.onFocus?.(e);
          }}
          onBlur={(e) => {
            setFocused(false);
            rest.onBlur?.(e);
          }}
        />
        {secureTextEntry ? (
          <Pressable
            accessibilityRole="button"
            accessibilityLabel={hidden ? 'Show password' : 'Hide password'}
            onPress={() => setHidden((h) => !h)}
            hitSlop={8}
            style={styles.eye}>
            <Ionicons
              name={hidden ? 'eye-outline' : 'eye-off-outline'}
              size={20}
              color={Brand.slate}
            />
          </Pressable>
        ) : null}
      </View>
      {error ? <Text style={styles.error}>{error}</Text> : null}
      {!error && hint ? <Text style={styles.hint}>{hint}</Text> : null}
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
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 12,
    paddingHorizontal: 14,
  },
  fieldFocused: {
    borderColor: Brand.iris,
  },
  fieldError: {
    borderColor: Brand.statusOverdue,
  },
  input: {
    flex: 1,
    paddingVertical: 14,
    fontSize: 14,
    color: Brand.ink,
    fontFamily: FontFamily.body,
  },
  eye: {
    paddingLeft: 10,
  },
  error: {
    marginTop: 6,
    fontSize: 12,
    color: Brand.statusOverdue,
    fontFamily: FontFamily.body,
  },
  hint: {
    marginTop: 6,
    fontSize: 12,
    color: Brand.slateLight,
    fontFamily: FontFamily.body,
  },
});
