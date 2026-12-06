/** Shared domain types for the AtelierDesk main app (mock + API-ready). */

export type OrderStatus = 'Ready' | 'Sewing' | 'Overdue' | 'Cutting' | 'Fitting' | 'Cancelled';

export interface Order {
  id: string;
  customer: string;
  item: string;
  due: string;
  /** Formatted naira amount, e.g. "₦88,000". */
  amount: string;
  status: OrderStatus;
}

export interface Customer {
  id: string;
  initials: string;
  name: string;
  meta: string;
  color: string;
}

export interface Transaction {
  id: string;
  label: string;
  sub: string;
  amount: string;
  kind: 'in' | 'out';
}

export interface ScheduleItem {
  id: string;
  time: string;
  title: string;
  sub: string;
  tone: 'iris' | 'overdue';
}

export type InventoryStatus = 'In stock' | 'Low' | 'Reorder';

export interface InventoryItem {
  id: string;
  name: string;
  qty: string;
  status: InventoryStatus;
}

export type StaffPctTone = 'green' | 'amber';

export interface StaffMember {
  id: string;
  initials: string;
  name: string;
  role: string;
  pct: string;
  pctTone: StaffPctTone;
  color: string;
}
