import { Ionicons } from '@expo/vector-icons';
import { router, useLocalSearchParams } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useEffect, useState } from 'react';
import { Pressable, StyleSheet, Text, View } from 'react-native';

import {
  AppHeader,
  BackHeader,
  Button,
  FilterChip,
  Screen,
  TextField,
  useToast,
} from '@/components/ui';
import { Brand } from '@/constants/theme';
import { FontFamily } from '@/constants/typography';
import {
  createMeasurement,
  fetchMeasurements,
  fetchMeasurementTemplates,
  updateMeasurement,
  type MeasurementEntry,
} from '@/lib/data';
import {
  MEASUREMENT_FIELDS,
  MEASUREMENT_TEMPLATES,
  templateLabel,
  templateToKey,
} from '@/lib/measurements';
import { useApiData } from '@/lib/use-api-data';

type FieldValue = { value: string; unit: string };

function norm(entry: MeasurementEntry | undefined): FieldValue {
  if (!entry) return { value: '', unit: '' };
  if (typeof entry === 'string') return { value: entry, unit: '' };
  return { value: entry.value ?? '', unit: entry.unit ?? '' };
}

function UnitToggle({ unit, onChange }: { unit: string; onChange: (u: string) => void }) {
  return (
    <View style={styles.unitRow}>
      <Text style={styles.unitLabel}>Unit</Text>
      <View style={styles.unitChips}>
        <FilterChip label="in" selected={unit === 'in'} onPress={() => onChange('in')} />
        <FilterChip label="cm" selected={unit === 'cm'} onPress={() => onChange('cm')} />
      </View>
    </View>
  );
}

export default function MeasurementFormScreen() {
  const toast = useToast();
  const { customerUuid, mUuid, template } = useLocalSearchParams<{
    customerUuid?: string;
    mUuid?: string;
    template?: string;
  }>();
  const customer = Array.isArray(customerUuid) ? customerUuid[0] : (customerUuid ?? '');
  const measurementId = Array.isArray(mUuid) ? mUuid[0] : (mUuid ?? null);
  const presetTemplate = Array.isArray(template) ? template[0] : (template ?? null);

  const [loading, setLoading] = useState(!!measurementId);
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const [profileName, setProfileName] = useState('');
  const [selectedTemplate, setSelectedTemplate] = useState(
    presetTemplate ? templateLabel(presetTemplate) : 'Custom',
  );
  const [fields, setFields] = useState<Record<string, FieldValue>>({});
  const [customRows, setCustomRows] = useState<{ key: string; value: string; unit: string }[]>([]);

  const { data: templatesData } = useApiData(fetchMeasurementTemplates, []);
  const templates = templatesData?.templates ?? [];
  const templateOptions: { key: string; name: string; fields: string[] }[] =
    templates.length > 0
      ? templates
      : MEASUREMENT_TEMPLATES.map((n) => ({
          key: templateToKey(n),
          name: n,
          fields: MEASUREMENT_FIELDS,
        }));
  const activeTemplate =
    templateOptions.find((t) => templateToKey(selectedTemplate) === t.key) ??
    templateOptions.find((t) => t.key === 'custom');
  const activeFields = activeTemplate?.fields ?? MEASUREMENT_FIELDS;

  // Pre-fill when editing an existing set.
  useEffect(() => {
    if (!measurementId || !customer) return;
    let active = true;
    setLoading(true);
    fetchMeasurements(customer)
      .then((res) => {
        if (!active) return;
        const set = res.measurements.find((m) => m.id === measurementId);
        if (!set) return;
        setProfileName(set.profile_name);
        setSelectedTemplate(templateLabel(set.template));
        const tpl = templates.find((t) => t.key === set.template);
        const standard = new Set(tpl && tpl.fields.length ? tpl.fields : MEASUREMENT_FIELDS);
        const nextFields: Record<string, FieldValue> = {};
        const custom: { key: string; value: string; unit: string }[] = [];
        for (const [k, v] of Object.entries(set.measurements)) {
          const fv = norm(v);
          if (standard.has(k)) {
            nextFields[k] = fv;
          } else {
            custom.push({ key: k, value: fv.value, unit: fv.unit });
          }
        }
        setFields(nextFields);
        setCustomRows(custom);
      })
      .catch(() => {})
      .finally(() => {
        if (active) setLoading(false);
      });
    return () => {
      active = false;
    };
  }, [measurementId, customer, templates]);

  const setField = (name: string, value?: string, unit?: string) =>
    setFields((p) => ({
      ...p,
      [name]: {
        value: value ?? p[name]?.value ?? '',
        unit: unit ?? p[name]?.unit ?? 'in',
      },
    }));

  const addCustomRow = () => setCustomRows((p) => [...p, { key: '', value: '', unit: 'in' }]);
  const setCustomRow = (
    index: number,
    key: 'key' | 'value' | 'unit',
    value: string,
  ) => setCustomRows((p) => p.map((r, i) => (i === index ? { ...r, [key]: value } : r)));
  const removeCustomRow = (index: number) => setCustomRows((p) => p.filter((_, i) => i !== index));

  const save = async () => {
    if (!customer) return;
    if (!profileName.trim()) {
      setError('Give this measurement a name (e.g. "2026", "Wedding", "John").');
      return;
    }
    setSaving(true);
    setError(null);

    const measurements: Record<string, { value: string; unit: string }> = {};
    for (const [k, v] of Object.entries(fields)) {
      if (v.value.trim() !== '') measurements[k] = { value: v.value.trim(), unit: v.unit };
    }

    const input = {
      profile_name: profileName.trim(),
      template: templateToKey(selectedTemplate),
      measurements,
      custom_keys: customRows.map((r) => r.key.trim()),
      custom_values: customRows.map((r) => r.value.trim()),
      custom_units: customRows.map((r) => r.unit),
    };

    try {
      if (measurementId) {
        await updateMeasurement(customer, measurementId, input);
        toast.success('Measurement updated.', 'Saved');
      } else {
        await createMeasurement(customer, input);
        toast.success('Measurement saved.', 'Added');
      }
      router.back();
    } catch (e) {
      setError(e instanceof Error ? e.message : 'Could not save the measurement.');
    } finally {
      setSaving(false);
    }
  };

  return (
    <Screen style={styles.screen} scroll>
      <StatusBar style="dark" />

      <AppHeader
        title={measurementId ? 'Edit measurement' : 'New measurement'}
        searchable={false}
        left={
          <BackHeader variant="round" onPress={() => router.back()} style={{ marginBottom: 0 }} />
        }
      />

      {loading ? (
        <View style={styles.center}>
          <Text style={styles.muted}>Loading…</Text>
        </View>
      ) : (
        <>
          <TextField
            label="Profile name"
            placeholder="e.g. 2026, Wedding, John"
            value={profileName}
            onChangeText={setProfileName}
          />

          <Text style={styles.fieldLabel}>Template</Text>
          <View style={styles.chips}>
            {templateOptions.map((t) => (
              <FilterChip
                key={t.key}
                label={t.name}
                selected={selectedTemplate === t.name}
                onPress={() => setSelectedTemplate(t.name)}
              />
            ))}
          </View>

          <Text style={styles.section}>Measurements</Text>
          {activeFields.map((f) => (
            <View key={f} style={styles.measureField}>
              <TextField
                label={f}
                value={fields[f]?.value ?? ''}
                onChangeText={(v) => setField(f, v)}
                keyboardType="numbers-and-punctuation"
                placeholder="—"
              />
              <UnitToggle unit={fields[f]?.unit ?? 'in'} onChange={(u) => setField(f, undefined, u)} />
            </View>
          ))}

          {customRows.length > 0 ? (
            <>
              <Text style={styles.section}>Custom fields</Text>
              {customRows.map((row, i) => (
                <View key={i} style={styles.customRow}>
                  <View style={styles.customInputs}>
                    <TextField
                      label="Name"
                      value={row.key}
                      onChangeText={(v) => setCustomRow(i, 'key', v)}
                      containerStyle={styles.customField}
                    />
                    <TextField
                      label="Value"
                      value={row.value}
                      onChangeText={(v) => setCustomRow(i, 'value', v)}
                      containerStyle={styles.customField}
                    />
                  </View>
                  <View style={styles.customActions}>
                    <UnitToggle unit={row.unit} onChange={(u) => setCustomRow(i, 'unit', u)} />
                    <Pressable
                      accessibilityRole="button"
                      accessibilityLabel="Remove custom field"
                      onPress={() => removeCustomRow(i)}
                      hitSlop={8}
                      style={styles.removeIcon}>
                      <Ionicons name="close-circle-outline" size={22} color={Brand.statusOverdue} />
                    </Pressable>
                  </View>
                </View>
              ))}
            </>
          ) : null}

          <Button
            label="+ Add custom field"
            variant="outline"
            onPress={addCustomRow}
            style={styles.addBtn}
          />

          {error ? <Text style={styles.error}>{error}</Text> : null}

          <Button
            label={measurementId ? 'Update' : 'Save'}
            loading={saving}
            onPress={save}
            style={styles.saveBtn}
          />
        </>
      )}
    </Screen>
  );
}

const styles = StyleSheet.create({
  screen: {
    paddingHorizontal: 20,
  },
  center: {
    paddingVertical: 48,
    alignItems: 'center',
  },
  muted: {
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.slate,
  },
  fieldLabel: {
    fontFamily: FontFamily.grotesk,
    fontSize: 12,
    color: Brand.slate,
    marginBottom: 8,
    marginTop: 4,
  },
  chips: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  section: {
    fontFamily: FontFamily.groteskSemiBold,
    fontSize: 15,
    color: Brand.ink,
    marginTop: 20,
    marginBottom: 12,
  },
  measureField: {
    marginBottom: 2,
  },
  unitRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    marginBottom: 10,
  },
  unitLabel: {
    fontFamily: FontFamily.grotesk,
    fontSize: 11,
    color: Brand.slateLight,
  },
  unitChips: {
    flexDirection: 'row',
    gap: 6,
  },
  customRow: {
    marginBottom: 8,
  },
  customInputs: {
    flexDirection: 'row',
    gap: 8,
  },
  customField: {
    flex: 1,
  },
  customActions: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  removeIcon: {
    paddingHorizontal: 8,
  },
  addBtn: {
    marginTop: 12,
  },
  error: {
    marginTop: 12,
    textAlign: 'center',
    fontFamily: FontFamily.body,
    fontSize: 13,
    color: Brand.statusOverdue,
  },
  saveBtn: {
    marginTop: 16,
    marginBottom: 20,
  },
});

