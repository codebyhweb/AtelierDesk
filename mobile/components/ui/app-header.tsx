import { Ionicons } from '@expo/vector-icons';
import { Pressable, StyleSheet, Text, View } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

type AppHeaderProps = {
  title: string;
  /** Optional element on the left (e.g. a back button). Defaults to a spacer. */
  left?: React.ReactNode;
  /** Optional element on the right (e.g. an action button). Overrides the search button. */
  right?: React.ReactNode;
  onSearch?: () => void;
  /** Show the circular search button on the right (default true). */
  searchable?: boolean;
};

/**
 * Navigation-bar style header: centered title with a circular search
 * button on the right (per the updated prototype).
 */
export function AppHeader({ title, left, right, onSearch, searchable = true }: AppHeaderProps) {
  return (
    <View style={styles.header}>
      <View style={styles.side}>{left ?? null}</View>
      <Text style={styles.title} numberOfLines={1}>
        {title}
      </Text>
      <View style={styles.side}>
        {right ??
          (searchable ? (
            <Pressable
              accessibilityRole="button"
              accessibilityLabel={`Search ${title}`}
              onPress={onSearch}
              hitSlop={6}
              style={({ pressed }) => [styles.search, pressed && styles.pressed]}>
              <Ionicons name="search-outline" size={17} color={Brand.ink} />
            </Pressable>
          ) : null)}
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
    marginBottom: 14,
  },
  side: {
    width: 42,
    flexShrink: 0,
    alignItems: 'center',
    justifyContent: 'center',
  },
  title: {
    flex: 1,
    textAlign: 'center',
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 16,
    color: Brand.ink,
  },
  search: {
    width: 36,
    height: 36,
    borderRadius: 18,
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    alignItems: 'center',
    justifyContent: 'center',
  },
  pressed: {
    opacity: 0.7,
  },
});
