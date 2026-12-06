import { Brand } from '@/constants/theme';
import type {
  Customer,
  InventoryItem,
  Order,
  ScheduleItem,
  StaffMember,
  Transaction,
} from '@/lib/types';

/**
 * Seed data mirroring the AtelierDesk mobile prototype.
 * Swap these for real data from the website/ API once endpoints exist.
 */

export const ORDERS: Order[] = [
  { id: 'o1', customer: 'Chidinma A.', item: 'Aso-ebi ×4', due: '23 Aug', amount: '₦88,000', status: 'Ready' },
  { id: 'o2', customer: 'Tunde B.', item: 'Agbada set', due: '25 Aug', amount: '₦120,000', status: 'Sewing' },
  { id: 'o3', customer: 'Ngozi E.', item: 'Wedding gown', due: '20 Aug', amount: '₦250,000', status: 'Overdue' },
  { id: 'o4', customer: 'Kemi F.', item: 'Ankara gown', due: '23 Aug', amount: '₦45,000', status: 'Ready' },
  { id: 'o5', customer: 'Bisi O.', item: 'Bridal train', due: '02 Sep', amount: '₦340,000', status: 'Cutting' },
];

export const CUSTOMERS: Customer[] = [
  { id: 'c1', initials: 'CA', name: 'Chidinma A.', meta: '4 orders · ₦38k balance', color: Brand.iris },
  { id: 'c2', initials: 'TB', name: 'Tunde B.', meta: '2 orders · paid', color: Brand.terracotta },
  { id: 'c3', initials: 'NE', name: 'Ngozi E.', meta: '1 order · ₦125k balance', color: Brand.irisSoft },
  { id: 'c4', initials: 'KF', name: 'Kemi F.', meta: '6 orders · paid', color: Brand.slate },
  { id: 'c5', initials: 'UN', name: 'Uche N.', meta: '3 orders · ₦170k balance', color: Brand.iris },
];

export const TRANSACTIONS: Transaction[] = [
  { id: 't1', label: 'Chidinma A.', sub: 'Deposit · Aso-ebi', amount: '+₦50,000', kind: 'in' },
  { id: 't2', label: 'Kemi F.', sub: 'Full · Ankara gown', amount: '+₦45,000', kind: 'in' },
  { id: 't3', label: 'Fabric — Balogun', sub: 'Expense · lace', amount: '−₦62,000', kind: 'out' },
];

export const SCHEDULE: ScheduleItem[] = [
  { id: 's1', time: '10:00', title: 'Fitting — Chidinma', sub: 'Aso-ebi, final adjustment', tone: 'iris' },
  { id: 's2', time: '13:30', title: 'Pickup — Kemi', sub: 'Balance ₦20,000', tone: 'iris' },
  { id: 's3', time: '16:00', title: 'Consult — Bisi', sub: 'Bridal, measurements', tone: 'iris' },
];

export const INVENTORY: InventoryItem[] = [
  { id: 'i1', name: 'French lace · ivory', qty: '8 rolls', status: 'In stock' },
  { id: 'i2', name: 'Ankara · assorted', qty: '24 rolls', status: 'In stock' },
  { id: 'i3', name: 'Invisible zippers · 22"', qty: '18 pcs', status: 'Low' },
  { id: 'i4', name: 'Gold beads · pack', qty: '6 packs', status: 'Reorder' },
];

export const STAFF: StaffMember[] = [
  { id: 'm1', initials: 'AO', name: 'Amara Okafor', role: 'Owner · Admin', pct: '100%', pctTone: 'green', color: Brand.iris },
  { id: 'm2', initials: 'SM', name: 'Sade Musa', role: 'Senior tailor · 8 jobs', pct: '94%', pctTone: 'green', color: Brand.terracotta },
  { id: 'm3', initials: 'EB', name: 'Emeka Bello', role: 'Tailor · 6 jobs', pct: '88%', pctTone: 'amber', color: Brand.irisSoft },
  { id: 'm4', initials: 'FA', name: 'Fatima Aliyu', role: 'Finishing · 5 jobs', pct: '97%', pctTone: 'green', color: Brand.slate },
];

/** Calendar days for August 2026 as rendered in the prototype. */
export type CalendarDay = { day: string; state: 'muted' | 'normal' | 'today' | 'dot-amber' | 'dot-overdue' | 'dot-iris' };

export const CALENDAR_DAYS: CalendarDay[][] = [
  [
    { day: '28', state: 'muted' }, { day: '29', state: 'muted' }, { day: '30', state: 'muted' },
    { day: '31', state: 'muted' }, { day: '1', state: 'normal' }, { day: '2', state: 'normal' },
    { day: '3', state: 'normal' },
  ],
  [
    { day: '4', state: 'normal' }, { day: '5', state: 'normal' }, { day: '6', state: 'normal' },
    { day: '7', state: 'normal' }, { day: '8', state: 'today' }, { day: '9', state: 'normal' },
    { day: '10', state: 'muted' },
  ],
  [
    { day: '11', state: 'normal' }, { day: '12', state: 'normal' }, { day: '13', state: 'dot-amber' },
    { day: '14', state: 'normal' }, { day: '15', state: 'normal' }, { day: '16', state: 'normal' },
    { day: '17', state: 'muted' },
  ],
  [
    { day: '18', state: 'normal' }, { day: '19', state: 'normal' }, { day: '20', state: 'dot-overdue' },
    { day: '21', state: 'normal' }, { day: '22', state: 'normal' }, { day: '23', state: 'dot-iris' },
    { day: '24', state: 'muted' },
  ],
];

/** Monthly-sales bar chart for the Reports screen (heights in px). */
export const SALES_BARS: { label: string; height: number; accent?: boolean }[] = [
  { label: 'Mar', height: 60 },
  { label: 'Apr', height: 72 },
  { label: 'May', height: 92, accent: true },
  { label: 'Jun', height: 80 },
  { label: 'Jul', height: 104, accent: true },
];

export const ORDERS_HEADER = '32 active · 3 overdue';
export const CUSTOMERS_HEADER = 'Search 248 customers';
