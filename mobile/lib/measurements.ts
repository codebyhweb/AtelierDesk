/** Measurement templates (display order) and standard body fields. */
export const MEASUREMENT_TEMPLATES = ['Male', 'Female', 'Child', 'Custom'];

export const MEASUREMENT_FIELDS = [
  'Neck',
  'Chest',
  'Bust',
  'Waist',
  'Hip',
  'Shoulder',
  'Sleeve',
  'Armhole',
  'Trouser Length',
  'Thigh',
  'Knee',
  'Ankle',
  'Dress Length',
  'Skirt Length',
];

export type MeasurementTemplateKey = 'male' | 'female' | 'child' | 'custom';

export function templateToKey(label: string): MeasurementTemplateKey {
  return label.toLowerCase() as MeasurementTemplateKey;
}

export function templateLabel(key: string): string {
  const k = key.toLowerCase();
  if (k === 'male') return 'Male';
  if (k === 'female') return 'Female';
  if (k === 'child') return 'Child';
  return 'Custom';
}
