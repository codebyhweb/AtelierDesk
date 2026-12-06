import { router } from 'expo-router';
import { useMemo, useState } from 'react';
import { RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';

import {
  AppHeader,
  BackHeader,
  ErrorView,
  FilterChip,
  LoadingView,
  Screen,
  SectionHeader,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import { fetchCalendar, formatDue, type ApiScheduleRow } from '@/lib/data';
import { useApiData } from '@/lib/use-api-data';

const WEEKDAYS = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

type Cell = {
  key: string;
  day: string | null;
  date: string | null;
  isToday: boolean;
  isDue: boolean;
  isOverdue: boolean;
};

function pad(n: number): string {
  return String(n).padStart(2, '0');
}

function toYmd(d: Date): string {
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
}

function buildMonthGrid(now: Date, dueSet: Set<string>): Cell[] {
  const year = now.getFullYear();
  const month = now.getMonth();
  const daysInMonth = new Date(year, month + 1, 0).getDate();
  const firstWeekday = new Date(year, month, 1).getDay();
  const leading = (firstWeekday + 6) % 7;
  const todayStr = toYmd(now);
  const today = new Date();
  today.setHours(0, 0, 0, 0);

  const cells: Cell[] = [];
  for (let i = 0; i < leading; i++) {
    cells.push({ key: `blank-${i}`, day: null, date: null, isToday: false, isDue: false, isOverdue: false });
  }
  for (let d = 1; d <= daysInMonth; d++) {
    const date = `${year}-${pad(month + 1)}-${pad(d)}`;
    const cellDate = new Date(year, month, d);
    cells.push({
      key: date,
      day: String(d),
      date,
      isToday: date === todayStr,
      isDue: dueSet.has(date),
      isOverdue: cellDate.getTime() < today.getTime() && dueSet.has(date),
    });
  }
  return cells;
}

function DeliveryRow({ row }: { row: ApiScheduleRow }) {
  return (
    <View style={styles.delRow}>
      <Text style={styles.delDate}>{row.due ? formatDue(row.due) : '—'}</Text>
      <View style={styles.delBody}>
        <Text style={styles.delTitle}>{row.customer}</Text>
        <Text style={styles.delSub}>
          {row.item}
          {row.order_number ? ` · ${row.order_number}` : ''}
        </Text>
      </View>
    </View>
  );
}

function DeliverySection({ title, rows, tone }: { title: string; rows: ApiScheduleRow[]; tone?: 'overdue' }) {
  return (
    <>
      <SectionHeader title={title} />
      {rows.length > 0 ? (
        <View style={styles.card}>
          {rows.map((r, i) => (
            <View key={r.uuid} style={[i < rows.length - 1 && styles.divider]}>
              <DeliveryRow row={r} />
            </View>
          ))}
        </View>
      ) : (
        <Text style={styles.empty}>None.</Text>
      )}
    </>
  );
}

export default function CalendarScreen() {
  const { data, loading, error, refresh } = useApiData(fetchCalendar, []);
  const [staffFilter, setStaffFilter] = useState<number | null>(null);
  const [customerFilter, setCustomerFilter] = useState<string | null>(null);

  const now = new Date();
  const dueSet = new Set(Object.keys(data?.month ?? {}));
  const cells = buildMonthGrid(now, dueSet);
  const monthLabel = now.toLocaleDateString('en-GB', { month: 'long', year: 'numeric' });

  const weeks: Cell[][] = [];
  for (let i = 0; i < cells.length; i += 7) {
    weeks.push(cells.slice(i, i + 7));
  }

  const staff = data?.staff ?? [];
  const customers = useMemo(() => {
    const names = new Set<string>();
    for (const list of [data?.today ?? [], data?.tomorrow ?? [], data?.week ?? [], data?.overdue ?? []]) {
      for (const r of list as ApiScheduleRow[]) names.add(r.customer);
    }
    return Array.from(names).sort();
  }, [data]);

  const byCustomer = (rows: ApiScheduleRow[]) =>
    customerFilter ? rows.filter((r) => r.customer === customerFilter) : rows;

  const tasks = useMemo(() => {
    const list = data?.tasks ?? [];
    if (staffFilter == null) return list;
    const name = staff.find((s) => s.id === staffFilter)?.name ?? '';
    return name ? list.filter((t) => t.assignee === name) : list;
  }, [data, staff, staffFilter]);

  return (
    <Screen>
      <ScrollView
        contentContainerStyle={styles.content}
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={loading} onRefresh={refresh} tintColor={Brand.iris} />}>
        <AppHeader
          title="Calendar"
          searchable={false}
          left={
            <BackHeader label="Settings" onPress={() => router.back()} style={{ marginBottom: 0 }} />
          }
        />

        {loading && !data ? <LoadingView label="Loading calendar…" /> : null}
        {error && !data ? <ErrorView message={error} onRetry={refresh} /> : null}

        <Text style={styles.subtitle}>{monthLabel}</Text>

        <View style={styles.card}>
          <View style={styles.weekRow}>
            {WEEKDAYS.map((d) => (
              <Text key={d} style={styles.weekday}>
                {d}
              </Text>
            ))}
          </View>
          {weeks.map((week, wi) => (
            <View key={wi} style={styles.weekRow}>
              {week.map((cell) => (
                <View key={cell.key} style={styles.cell}>
                  {cell.day ? (
                    <View style={[styles.day, cell.isToday && styles.dayToday]}>
                      <Text style={[styles.dayText, cell.isToday && styles.dayTodayText]}>
                        {cell.day}
                      </Text>
                    </View>
                  ) : (
                    <View style={styles.day} />
                  )}
                  {cell.day && cell.isDue ? (
                    <View style={[styles.dot, cell.isOverdue && styles.dotOverdue]} />
                  ) : (
                    <View style={styles.dotSpace} />
                  )}
                </View>
              ))}
            </View>
          ))}
        </View>

        {customers.length > 1 ? (
          <ScrollView horizontal showsHorizontalScrollIndicator={false} contentContainerStyle={styles.filters}>
            <FilterChip label="All" selected={customerFilter == null} onPress={() => setCustomerFilter(null)} />
            {customers.map((c) => (
              <FilterChip key={c} label={c} selected={customerFilter === c} onPress={() => setCustomerFilter(c)} />
            ))}
          </ScrollView>
        ) : null}

        <DeliverySection title="Today's deliveries" rows={byCustomer(data?.today ?? [])} />
        <DeliverySection title="Tomorrow" rows={byCustomer(data?.tomorrow ?? [])} />
        <DeliverySection title="This week" rows={byCustomer(data?.week ?? [])} />
        <DeliverySection title="Overdue" rows={byCustomer(data?.overdue ?? [])} tone="overdue" />

        <SectionHeader title="Staff tasks" />
        {staff.length > 0 ? (
          <ScrollView horizontal showsHorizontalScrollIndicator={false} contentContainerStyle={styles.filters}>
            <FilterChip label="All" selected={staffFilter == null} onPress={() => setStaffFilter(null)} />
            {staff.map((s) => (
              <FilterChip
                key={s.id}
                label={s.name}
                selected={staffFilter === s.id}
                onPress={() => setStaffFilter(s.id)}
              />
            ))}
          </ScrollView>
        ) : null}

        {tasks.length === 0 ? (
          <Text style={styles.empty}>No tasks assigned.</Text>
        ) : (
          <View style={styles.card}>
            {tasks.map((t, i) => (
              <View key={t.id} style={[styles.taskRow, i < tasks.length - 1 && styles.divider]}>
                <View style={styles.taskIcon}>
                  <View style={[styles.taskDot, t.status === 'completed' && styles.taskDotDone]} />
                </View>
                <View style={styles.taskBody}>
                  <Text style={styles.taskTitle}>{t.title}</Text>
                  <Text style={styles.taskSub}>
                    {t.assignee}
                    {t.deadline ? ` · due ${formatDue(t.deadline)}` : ''}
                  </Text>
                </View>
              </View>
            ))}
          </View>
        )}
      </ScrollView>
    </Screen>
  );
}

const styles = StyleSheet.create({
  content: {
    paddingHorizontal: 20,
    paddingTop: 8,
    paddingBottom: 32,
  },
  subtitle: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    marginBottom: 12,
  },
  card: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
    padding: 16,
    marginBottom: 10,
  },
  weekRow: {
    flexDirection: 'row',
    gap: 4,
    marginBottom: 4,
  },
  weekday: {
    flex: 1,
    textAlign: 'center',
    fontFamily: FontFamily.grotesk,
    fontSize: 10,
    color: Brand.slate,
    marginBottom: 8,
  },
  cell: {
    flex: 1,
    alignItems: 'center',
    paddingVertical: 4,
  },
  day: {
    width: 30,
    height: 30,
    borderRadius: 15,
    alignItems: 'center',
    justifyContent: 'center',
  },
  dayToday: {
    backgroundColor: Brand.iris,
  },
  dayText: {
    fontFamily: FontFamily.grotesk,
    fontSize: 13,
    color: Brand.ink,
  },
  dayTodayText: {
    color: Brand.white,
    fontFamily: FontFamily.groteskSemiBold,
  },
  dot: {
    width: 5,
    height: 5,
    borderRadius: 2.5,
    backgroundColor: Brand.iris,
    marginTop: 1,
  },
  dotOverdue: {
    backgroundColor: Brand.statusOverdue,
  },
  dotSpace: {
    width: 5,
    height: 6,
    marginTop: 1,
  },
  filters: {
    gap: 8,
    paddingVertical: 4,
    marginBottom: 10,
  },
  delRow: {
    flexDirection: 'row',
    gap: 12,
    paddingVertical: 12,
  },
  divider: {
    borderBottomWidth: 1,
    borderBottomColor: '#F0ECE5',
  },
  delDate: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 13,
    color: Brand.iris,
    minWidth: 52,
  },
  delBody: {
    flex: 1,
  },
  delTitle: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
  delSub: {
    marginTop: 2,
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
  },
  empty: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    paddingVertical: 8,
  },
  taskRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 12,
    paddingVertical: 12,
  },
  taskIcon: {
    width: 30,
    alignItems: 'center',
  },
  taskDot: {
    width: 10,
    height: 10,
    borderRadius: 5,
    backgroundColor: Brand.statusDue,
  },
  taskDotDone: {
    backgroundColor: Brand.statusPaid,
  },
  taskBody: {
    flex: 1,
  },
  taskTitle: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
  taskSub: {
    marginTop: 2,
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
  },
});

