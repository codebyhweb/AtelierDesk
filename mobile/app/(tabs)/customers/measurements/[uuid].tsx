import { Ionicons } from '@expo/vector-icons';
import { router, useLocalSearchParams } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useState } from 'react';
import { Alert, Modal, Pressable, RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';

import {
  AppHeader,
  BackHeader,
  Button,
  ErrorView,
  Fab,
  LoadingView,
  Screen,
  StatusChip,
  useToast,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import {
  deleteMeasurement,
  duplicateMeasurement,
  fetchMeasurements,
  fetchMeasurementTemplates,
  fieldDisplay,
  formatRelativeTime,
  type MeasurementSet,
} from '@/lib/data';
import { MEASUREMENT_FIELDS, templateLabel } from '@/lib/measurements';
import { useApiData } from '@/lib/use-api-data';

type IoniconName = React.ComponentProps<typeof Ionicons>['name'];

export default function MeasurementsScreen() {
  const toast = useToast();
  const { uuid } = useLocalSearchParams<{ uuid: string }>();
  const customerUuid = Array.isArray(uuid) ? uuid[0] : (uuid ?? '');

  const { data, loading, error, refresh } = useApiData(
    () => fetchMeasurements(customerUuid),
    [customerUuid],
  );
  const { data: templatesData } = useApiData(fetchMeasurementTemplates, []);
  const templates = templatesData?.templates ?? [];

  const [compareMode, setCompareMode] = useState(false);
  const [selected, setSelected] = useState<string[]>([]);
  const [busy, setBusy] = useState<string | null>(null);
  const [sheetOpen, setSheetOpen] = useState(false);

  const measurements = data?.measurements ?? [];

  const toggleSelect = (id: string) => {
    setSelected((prev) => {
      if (prev.includes(id)) return prev.filter((x) => x !== id);
      if (prev.length >= 2) return [prev[1], id];
      return [...prev, id];
    });
  };

  const exitCompare = () => {
    setCompareMode(false);
    setSelected([]);
  };

  const confirmDelete = (m: MeasurementSet) => {
    Alert.alert('Delete measurement', `Delete "${m.profile_name}"? This cannot be undone.`, [
      { text: 'Cancel', style: 'cancel' },
      {
        text: 'Delete',
        style: 'destructive',
        onPress: async () => {
          setBusy(m.id);
          try {
            await deleteMeasurement(customerUuid, m.id);
            toast.success('Measurement deleted.', 'Done');
            setSelected((p) => p.filter((x) => x !== m.id));
            refresh();
          } catch (e) {
            toast.error(e instanceof Error ? e.message : 'Could not delete.', 'Delete failed');
          } finally {
            setBusy(null);
          }
        },
      },
    ]);
  };

  const doDuplicate = async (m: MeasurementSet) => {
    setBusy(m.id);
    try {
      await duplicateMeasurement(customerUuid, m.id);
      toast.success('Measurement duplicated.', 'Done');
      refresh();
    } catch (e) {
      toast.error(e instanceof Error ? e.message : 'Could not duplicate.', 'Failed');
    } finally {
      setBusy(null);
    }
  };

  const a = selected[0] ? measurements.find((m) => m.id === selected[0]) : null;
  const b = selected[1] ? measurements.find((m) => m.id === selected[1]) : null;

  return (
    <Screen>
      <StatusBar style="dark" />
      <View style={styles.headerPad}>
        <AppHeader
          title="Measurements"
          searchable={false}
          left={
            <BackHeader
              variant="round"
              label="Customer"
              onPress={() => router.back()}
              style={{ marginBottom: 0 }}
            />
          }
        />
      </View>

      {loading && !data ? (
        <View style={styles.stateWrap}>
          <LoadingView label="Loading measurements…" />
        </View>
      ) : error && !data ? (
        <View style={styles.stateWrap}>
          <ErrorView message={error} onRetry={refresh} />
        </View>
      ) : (
        <ScrollView
          contentContainerStyle={styles.content}
          showsVerticalScrollIndicator={false}
          refreshControl={<RefreshControl refreshing={loading} onRefresh={refresh} tintColor={Brand.iris} />}>
          {compareMode ? (
            <Text style={styles.compareHint}>
              {selected.length === 2 ? 'Two profiles selected.' : 'Tap two profiles to compare.'}
            </Text>
          ) : null}

          {measurements.length === 0 ? (
            <Text style={styles.empty}>
              No measurements yet. Add the first profile to start tracking.
            </Text>
          ) : (
            measurements.map((m) => (
              <MeasurementCard
                key={m.id}
                m={m}
                compareMode={compareMode}
                selected={selected.includes(m.id)}
                busy={busy === m.id}
                onSelect={() => toggleSelect(m.id)}
                onEdit={() =>
                  router.push({
                    pathname: '/customers/measurements/form',
                    params: { customerUuid, mUuid: m.id },
                  })
                }
                onDuplicate={() => doDuplicate(m)}
                onDelete={() => confirmDelete(m)}
              />
            ))
          )}

          {compareMode && a && b ? <ComparePanel a={a} b={b} /> : null}

          {compareMode ? (
            <Button label="Done comparing" variant="outline" onPress={exitCompare} style={styles.doneBtn} />
          ) : null}
        </ScrollView>
      )}

      <Fab onPress={() => setSheetOpen(true)} />

      <Modal
        visible={sheetOpen}
        transparent
        animationType="slide"
        onRequestClose={() => setSheetOpen(false)}>
        <View style={styles.sheetOverlay}>
          <Pressable style={styles.sheetBackdrop} onPress={() => setSheetOpen(false)} />
          <View style={styles.sheet}>
            <View style={styles.sheetHandle} />
            <Text style={styles.sheetTitle}>Choose template</Text>
            <View style={styles.sheetGrid}>
              {templates.map((t) => (
                <Pressable
                  key={t.id}
                  accessibilityRole="button"
                  onPress={() => {
                    setSheetOpen(false);
                    router.push({
                      pathname: '/customers/measurements/form',
                      params: { customerUuid, template: t.key },
                    });
                  }}
                  style={({ pressed }) => [styles.sheetTile, pressed && styles.sheetTilePressed]}>
                  <Text style={styles.sheetTileLabel}>{t.name}</Text>
                </Pressable>
              ))}
            </View>
          </View>
        </View>
      </Modal>
    </Screen>
  );
}

function MeasurementCard({
  m,
  compareMode,
  selected,
  busy,
  onSelect,
  onEdit,
  onDuplicate,
  onDelete,
}: {
  m: MeasurementSet;
  compareMode: boolean;
  selected: boolean;
  busy: boolean;
  onSelect: () => void;
  onEdit: () => void;
  onDuplicate: () => void;
  onDelete: () => void;
}) {
  if (compareMode) {
    return (
      <Pressable
        accessibilityRole="button"
        onPress={onSelect}
        style={[styles.card, selected && styles.cardSelected]}>
        <View style={styles.cardTop}>
          <View style={styles.cardTitleWrap}>
            <Text style={styles.profileName}>{m.profile_name}</Text>
            <StatusChip label={templateLabel(m.template)} tone="cutting" />
          </View>
          {selected ? (
            <Ionicons name="checkmark-circle" size={22} color={Brand.iris} />
          ) : null}
        </View>
        <Text style={styles.cardDate}>
          Updated {formatRelativeTime(m.updated_at ?? m.created_at)}
        </Text>
      </Pressable>
    );
  }

  return (
    <View style={styles.card}>
      <View style={styles.cardTitleWrap}>
        <Text style={styles.profileName}>{m.profile_name}</Text>
        <StatusChip label={templateLabel(m.template)} tone="cutting" />
      </View>
      <Text style={styles.cardDate}>Updated {formatRelativeTime(m.updated_at ?? m.created_at)}</Text>
      <View style={styles.actions}>
        <CardAction icon="create-outline" label="Edit" onPress={onEdit} />
        <CardAction icon="copy-outline" label="Duplicate" onPress={onDuplicate} busy={busy} />
        <CardAction icon="trash-outline" label="Delete" onPress={onDelete} danger />
      </View>
    </View>
  );
}

function CardAction({
  icon,
  label,
  onPress,
  danger,
  busy,
}: {
  icon: IoniconName;
  label: string;
  onPress: () => void;
  danger?: boolean;
  busy?: boolean;
}) {
  return (
    <Pressable
      accessibilityRole="button"
      onPress={onPress}
      disabled={busy}
      style={({ pressed }) => [styles.action, pressed && styles.actionPressed]}>
      <Ionicons name={icon} size={18} color={danger ? Brand.statusOverdue : Brand.iris} />
      <Text style={[styles.actionLabel, danger && styles.actionLabelDanger]}>
        {busy ? '…' : label}
      </Text>
    </Pressable>
  );
}

function ComparePanel({ a, b }: { a: MeasurementSet; b: MeasurementSet }) {
  const keys = Array.from(
    new Set([...Object.keys(a.measurements), ...Object.keys(b.measurements)]),
  );
  const ordered = MEASUREMENT_FIELDS.filter((f) => keys.includes(f)).concat(
    keys.filter((k) => !MEASUREMENT_FIELDS.includes(k)),
  );

  return (
    <View style={styles.compareCard}>
      <Text style={styles.compareTitle}>Compare</Text>
      <View style={styles.compareRow}>
        <Text style={styles.compareField} />
        <Text style={styles.compareValue} numberOfLines={1}>
          {a.profile_name}
        </Text>
        <Text style={styles.compareValue} numberOfLines={1}>
          {b.profile_name}
        </Text>
      </View>
      {ordered.length === 0 ? (
        <Text style={styles.muted}>No measurements recorded on these profiles.</Text>
      ) : (
        ordered.map((k) => {
          const va = fieldDisplay(a.measurements[k]);
          const vb = fieldDisplay(b.measurements[k]);
          const diff = va !== vb;
          return (
            <View key={k} style={styles.compareRow}>
              <Text style={styles.compareField}>{k}</Text>
              <Text style={[styles.compareValue, diff && styles.compareDiff]}>{va}</Text>
              <Text style={[styles.compareValue, diff && styles.compareDiff]}>{vb}</Text>
            </View>
          );
        })
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  stateWrap: {
    flex: 1,
    justifyContent: 'center',
  },
  headerPad: {
    paddingHorizontal: 20,
    paddingTop: 8,
  },
  content: {
    paddingTop: 8,
    paddingHorizontal: 20,
    paddingBottom: 96,
  },
  compareHint: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    marginBottom: 14,
  },
  empty: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    textAlign: 'center',
    paddingVertical: 32,
  },
  card: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
    padding: 16,
    marginBottom: 10,
  },
  cardSelected: {
    borderColor: Brand.iris,
    borderWidth: 2,
  },
  cardTop: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  cardTitleWrap: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
  },
  profileName: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 16,
    color: Brand.ink,
    flexShrink: 1,
  },
  cardDate: {
    fontFamily: FontFamily.body,
    fontSize: 12,
    color: Brand.slate,
    marginTop: 4,
  },
  actions: {
    flexDirection: 'row',
    gap: 22,
    marginTop: 14,
    borderTopWidth: 1,
    borderTopColor: '#F0ECE5',
    paddingTop: 12,
  },
  action: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
  },
  actionPressed: {
    opacity: 0.6,
  },
  actionLabel: {
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 13,
    color: Brand.iris,
  },
  actionLabelDanger: {
    color: Brand.statusOverdue,
  },
  compareCard: {
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 16,
    padding: 16,
    marginTop: 6,
  },
  compareTitle: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 15,
    color: Brand.ink,
    marginBottom: 10,
  },
  compareRow: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingVertical: 7,
    borderBottomWidth: 1,
    borderBottomColor: '#F0ECE5',
  },
  compareField: {
    flex: 1.4,
    fontFamily: FontFamily.bodyMedium,
    fontSize: 13,
    color: Brand.slate,
  },
  compareValue: {
    flex: 1,
    fontFamily: FontFamily.bodySemiBold,
    fontSize: 13,
    color: Brand.ink,
    textAlign: 'center',
  },
  compareDiff: {
    color: Brand.statusOverdue,
    fontFamily: FontFamily.bodyBold,
  },
  muted: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
    paddingVertical: 12,
  },
  doneBtn: {
    marginTop: 14,
  },
  sheetOverlay: {
    flex: 1,
    justifyContent: 'flex-end',
  },
  sheetBackdrop: {
    ...StyleSheet.absoluteFillObject,
    backgroundColor: 'rgba(28, 26, 34, 0.4)',
  },
  sheet: {
    backgroundColor: Brand.paper,
    borderTopLeftRadius: 24,
    borderTopRightRadius: 24,
    paddingHorizontal: 20,
    paddingTop: 12,
    paddingBottom: 28,
  },
  sheetHandle: {
    width: 38,
    height: 4,
    borderRadius: 2,
    backgroundColor: Brand.lineDark,
    alignSelf: 'center',
    marginBottom: 16,
  },
  sheetTitle: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 15,
    color: Brand.ink,
    marginBottom: 14,
  },
  sheetGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 10,
  },
  sheetTile: {
    width: '48%',
    backgroundColor: Brand.white,
    borderWidth: 1,
    borderColor: Brand.line,
    borderRadius: 14,
    paddingVertical: 18,
    alignItems: 'center',
  },
  sheetTilePressed: {
    opacity: 0.7,
  },
  sheetTileLabel: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 14,
    color: Brand.ink,
  },
});
