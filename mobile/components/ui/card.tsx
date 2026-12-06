import { StyleSheet, View, type StyleProp, type ViewStyle } from 'react-native';

import { Brand } from '@/constants/theme';

type CardProps = {
  children: React.ReactNode;
  style?: StyleProp<ViewStyle>;
  padded?: boolean;
};

/** Standard surface card — white, hairline border, rounded. */
export function Card({ children, style, padded = true }: CardProps) {
  return (
    <View style={[styles.card, padded ? styles.padded : null, style]}>{children}</View>
  );
}

const styles = StyleSheet.create({
  card: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
  },
  padded: {
    padding: 16,
  },
});
