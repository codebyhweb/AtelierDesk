import { ActivityIndicator, Pressable, StyleSheet, Text, View } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

/** Centered loading indicator used while API data is being fetched. */
export function LoadingView({ label = 'Loading…' }: { label?: string }) {
  return (
    <View style={styles.center}>
      <ActivityIndicator color={Brand.iris} />
      <Text style={styles.label}>{label}</Text>
    </View>
  );
}

/** Centered error state with an optional retry action. */
export function ErrorView({
  message,
  onRetry,
}: {
  message: string;
  onRetry?: () => void;
}) {
  return (
    <View style={styles.center}>
      <Text style={styles.error}>{message}</Text>
      {onRetry ? (
        <Pressable accessibilityRole="button" onPress={onRetry} hitSlop={8} style={styles.retry}>
          <Text style={styles.retryText}>Try again</Text>
        </Pressable>
      ) : null}
    </View>
  );
}

const styles = StyleSheet.create({
  center: {
    paddingVertical: 48,
    alignItems: 'center',
    gap: 10,
  },
  label: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
  },
  error: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.statusOverdue,
    textAlign: 'center',
    paddingHorizontal: 20,
  },
  retry: {
    marginTop: 4,
  },
  retryText: {
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 13,
    color: Brand.iris,
  },
});
