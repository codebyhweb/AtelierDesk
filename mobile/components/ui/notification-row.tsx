import { StyleSheet, Text, View } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { formatRelativeTime } from '@/lib/data';

type NotificationRowProps = {
  title: string;
  message: string;
  isRead?: boolean;
  created: string | null;
  last?: boolean;
};

/** Single dashboard notification line with unread dot + relative time. */
export function NotificationRow({
  title,
  message,
  isRead = false,
  created,
  last = false,
}: NotificationRowProps) {
  return (
    <View style={[styles.row, !last && styles.divider]}>
      <View style={[styles.dot, !isRead && styles.dotUnread]} />
      <View style={styles.body}>
        <View style={styles.topLine}>
          <Text style={[styles.title, !isRead && styles.titleUnread]} numberOfLines={1}>
            {title}
          </Text>
          {created ? <Text style={styles.time}>{formatRelativeTime(created)}</Text> : null}
        </View>
        <Text style={styles.message} numberOfLines={2}>
          {message}
        </Text>
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  row: {
    flexDirection: 'row',
    gap: 10,
    paddingVertical: 11,
    paddingHorizontal: 14,
  },
  divider: {
    borderBottomWidth: 1,
    borderBottomColor: '#F0ECE5',
  },
  dot: {
    width: 8,
    height: 8,
    borderRadius: 4,
    marginTop: 5,
    backgroundColor: Brand.lineDark,
  },
  dotUnread: {
    backgroundColor: Brand.iris,
  },
  body: {
    flex: 1,
  },
  topLine: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    gap: 8,
  },
  title: {
    flex: 1,
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 13,
    color: Brand.ink,
  },
  titleUnread: {
    fontFamily: FontFamily.bodyBold,
  },
  time: {
    fontFamily: FontFamily.body,
    fontSize: 11,
    color: Brand.slateLight,
  },
  message: {
    fontFamily: FontFamily.body,
    fontSize: 12,
    lineHeight: 17,
    color: Brand.slate,
    marginTop: 1,
  },
});
