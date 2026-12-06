import { Pressable, StyleSheet, Text, View } from 'react-native';

import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';

const WEEK_LABELS = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

export type DueDay = { date: string; count: number };

type WeekDay = {
  key: string;
  date: string;
  day: string;
  label: string;
  isToday: boolean;
  isDue: boolean;
  isOverdue: boolean;
};

function pad(n: number): string {
  return String(n).padStart(2, '0');
}

function startOfWeek(date: Date): Date {
  const d = new Date(date);
  const offset = (d.getDay() + 6) % 7; // Monday-first
  d.setDate(d.getDate() - offset);
  d.setHours(0, 0, 0, 0);
  return d;
}

function buildWeek(now: Date, dueMap: Map<string, number>): WeekDay[] {
  const start = startOfWeek(now);
  const today = new Date();
  today.setHours(0, 0, 0, 0);
  const todayStr = `${today.getFullYear()}-${pad(today.getMonth() + 1)}-${pad(today.getDate())}`;

  const days: WeekDay[] = [];
  for (let i = 0; i < 7; i++) {
    const d = new Date(start);
    d.setDate(start.getDate() + i);
    const dateStr = `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    days.push({
      key: dateStr,
      date: dateStr,
      day: String(d.getDate()),
      label: WEEK_LABELS[i],
      isToday: dateStr === todayStr,
      isDue: dueMap.has(dateStr),
      isOverdue: d.getTime() < today.getTime() && dueMap.has(dateStr),
    });
  }
  return days;
}

type MiniCalendarProps = {
  /** Dates (YYYY-MM-DD) that have orders due. */
  dueDates?: DueDay[];
  /** Currently selected date (YYYY-MM-DD). */
  selectedDate?: string | null;
  /** Called when a day is tapped. */
  onSelectDay?: (date: string) => void;
};

/** Compact current-week calendar with due-date dots, for the dashboard. */
export function MiniCalendar({
  dueDates = [],
  selectedDate = null,
  onSelectDay,
}: MiniCalendarProps) {
  const now = new Date();
  const dueMap = new Map<string, number>();
  for (const d of dueDates) {
    if (d.date) dueMap.set(d.date, d.count);
  }
  const days = buildWeek(now, dueMap);

  const monthLabel = now.toLocaleDateString('en-GB', { month: 'long', year: 'numeric' });

  return (
    <View style={styles.card}>
      <View style={styles.header}>
        <Text style={styles.month}>{monthLabel}</Text>
        <View style={styles.legend}>
          <View style={styles.legendItem}>
            <View style={[styles.legendDot, { backgroundColor: Brand.iris }]} />
            <Text style={styles.legendText}>Due</Text>
          </View>
          <View style={styles.legendItem}>
            <View style={[styles.legendDot, { backgroundColor: Brand.statusOverdue }]} />
            <Text style={styles.legendText}>Overdue</Text>
          </View>
        </View>
      </View>

      <View style={styles.weekRow}>
        {days.map((d) => (
          <View key={d.key} style={styles.cell}>
            <Text style={styles.weekLabel}>{d.label}</Text>
            <Pressable
              accessibilityRole="button"
              accessibilityLabel={`Select ${d.date}`}
              onPress={() => onSelectDay?.(d.date)}
              style={({ pressed }) => [styles.press, pressed && styles.pressed]}>
              <View
                style={[
                  styles.dayWrap,
                  d.isToday && styles.todayWrap,
                  d.date === selectedDate && styles.selectedWrap,
                ]}>
                <Text
                  style={[styles.day, (d.isToday || d.date === selectedDate) && styles.todayText]}>
                  {d.day}
                </Text>
              </View>
              {d.isDue ? (
                <View style={[styles.dot, d.isOverdue && styles.dotOverdue]} />
              ) : (
                <View style={styles.dotSpace} />
              )}
            </Pressable>
          </View>
        ))}
      </View>
    </View>
  );
}

const styles = StyleSheet.create({
  card: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
    padding: 14,
  },
  header: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 12,
  },
  month: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
  legend: {
    flexDirection: 'row',
    gap: 12,
  },
  legendItem: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 4,
  },
  legendDot: {
    width: 6,
    height: 6,
    borderRadius: 3,
  },
  legendText: {
    fontFamily: FontFamily.body,
    fontSize: 11,
    color: Brand.slate,
  },
  weekRow: {
    flexDirection: 'row',
  },
  cell: {
    flex: 1,
    alignItems: 'center',
    gap: 4,
  },
  weekLabel: {
    fontFamily: FontFamily.grotesk,
    fontSize: 10,
    color: Brand.slateLight,
  },
  press: {
    alignItems: 'center',
    justifyContent: 'center',
    minHeight: 40,
  },
  pressed: {
    opacity: 0.6,
  },
  dayWrap: {
    width: 30,
    height: 30,
    borderRadius: 15,
    alignItems: 'center',
    justifyContent: 'center',
  },
  todayWrap: {
    backgroundColor: Brand.iris,
  },
  selectedWrap: {
    backgroundColor: Brand.iris,
    borderWidth: 2,
    borderColor: Brand.irisDeep,
  },
  day: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.ink,
  },
  todayText: {
    color: Brand.white,
    fontFamily: FontFamily.bodySemiBold,
  },
  dot: {
    width: 5,
    height: 5,
    borderRadius: 2.5,
    backgroundColor: Brand.iris,
  },
  dotOverdue: {
    backgroundColor: Brand.statusOverdue,
  },
  dotSpace: {
    width: 5,
    height: 5,
  },
});

