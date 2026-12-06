/** Order creation + lifecycle constants. */

export const GARMENT_TYPES = [
  'Suit',
  'Senator',
  'Agbada',
  'Kaftan',
  'Dress',
  'Wedding Gown',
  'Uniform',
  'Shirt',
  'Trouser',
  'Skirt',
];

export const PRIORITIES = ['Low', 'Normal', 'High', 'Urgent'];

/** Order lifecycle stages, in order. */
export const ORDER_LIFECYCLE = [
  'draft',
  'measurements_taken',
  'fabric_received',
  'cutting',
  'sewing',
  'first_fitting',
  'alterations',
  'quality_check',
  'ready_for_pickup',
  'delivered',
  'completed',
];

export const LIFECYCLE_LABELS: Record<string, string> = {
  draft: 'Draft',
  measurements_taken: 'Measurements',
  fabric_received: 'Fabric',
  cutting: 'Cutting',
  sewing: 'Sewing',
  first_fitting: '1st Fitting',
  alterations: 'Alterations',
  quality_check: 'QC',
  ready_for_pickup: 'Ready',
  delivered: 'Delivered',
  completed: 'Completed',
  cancelled: 'Cancelled',
  overdue: 'Overdue',
};

export function lifecycleLabel(key: string): string {
  return LIFECYCLE_LABELS[key] ?? key;
}
