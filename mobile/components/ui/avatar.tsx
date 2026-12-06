import { StyleSheet, Text, View, type StyleProp, type ViewStyle } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

type AvatarProps = {
  initials: string;
  color?: string;
  size?: number;
  style?: StyleProp<ViewStyle>;
};

/** Initials avatar used in customer/order rows. */
export function Avatar({
  initials,
  color = Brand.iris,
  size = 40,
  style,
}: AvatarProps) {
  return (
    <View
      style={[
        styles.avatar,
        { width: size, height: size, borderRadius: size / 2, backgroundColor: color },
        style,
      ]}>
      <Text
        style={[
          styles.initials,
          { fontSize: size * 0.36, fontFamily: FontFamily.groteskSemiBold },
        ]}>
        {initials}
      </Text>
    </View>
  );
}

const styles = StyleSheet.create({
  avatar: {
    alignItems: 'center',
    justifyContent: 'center',
  },
  initials: {
    color: Brand.white,
  },
});
