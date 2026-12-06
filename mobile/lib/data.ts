import { api } from '@/lib/api';
import type { Customer, Order, ScheduleItem, Transaction, OrderStatus } from '@/lib/types';

/**
 * Typed client for the AtelierDesk data API (`website/`).
 * Fetch helpers return the unwrapped `data` envelope already.
 */

// ---- API response types ----
export interface ApiOrder {
  id: string;
  customer: string;
  customer_id: number;
  item: string;
  garment_type: string | null;
  quantity: number;
  due: string | null;
  total_amount: number;
  amount_paid: number;
  balance: number;
  status: OrderStatus;
  priority: string;
  order_number: string | null;
}

export interface ApiCustomer {
  id: string;
  initials: string;
  name: string;
  phone: string | null;
  email: string | null;
  address: string | null;
  country: string | null;
  state: string | null;
  color: string;
  order_count: number;
  balance: number;
  is_archived: boolean;
}

export interface ApiTransaction {
  id: string;
  label: string;
  sub: string;
  amount: number;
  kind: 'in' | 'out';
  method?: string | null;
  receipt_number?: string | null;
  created_at?: string | null;
}

export interface ApiNotification {
  id: string;
  title: string;
  message: string;
  type: string;
  is_read: boolean;
  created_at: string | null;
  data?: {
    key?: string;
    entity_type?: string;
    entity_uuid?: string;
  } | null;
}

export interface DashboardStats {
  today_orders: number;
  pending_deliveries: number;
  completed_orders: number;
  customers_count: number;
  revenue_month: number;
  revenue_last_month: number;
  revenue_change_pct: number;
  outstanding_balance: number;
  outstanding_clients: number;
  due_this_week: number;
  overdue: number;
  active_orders: number;
}

export interface DashboardData {
  user: { first_name: string };
  studio: { id: number; uuid: string; name: string; currency?: string | null } | null;
  stats: DashboardStats;
  recent_orders: ApiOrder[];
  schedule: ScheduleItem[];
  recent_payments: ApiTransaction[];
  calendar: { date: string; count: number }[];
  notifications: ApiNotification[];
  /** All active orders (for per-day calendar details). */
  due_orders: ApiOrder[];
}

export interface OrdersResponse {
  orders: ApiOrder[];
  counts: { active: number; overdue: number };
}

export interface OrderDetail extends ApiOrder {
  lifecycle?: string;
  customer_phone?: string | null;
  assigned_staff?: string | null;
  special_instructions?: string | null;
}

export interface OrderInput {
  customer_id: string;
  garment_type: string;
  quantity?: number;
  description?: string;
  due_date?: string;
  priority?: string;
  assigned_staff?: string;
  estimated_price?: number;
  deposit?: number;
  special_instructions?: string;
}

export interface CustomersResponse {
  customers: ApiCustomer[];
}

export interface CustomerInput {
  name: string;
  phone?: string;
  email?: string;
  address?: string;
  country?: string;
  state?: string;
}

export interface CustomerDetailResponse {
  customer: ApiCustomer;
}

export interface ImportCustomersResponse {
  imported: number;
  skipped: number;
}

export interface PaymentsResponse {
  payments: ApiTransaction[];
  orders: ApiPaymentOrder[];
  stats: { collected_month: number; outstanding: number; deposits: number };
}

export interface ApiPaymentOrder {
  uuid: string;
  customer_name: string;
  item: string;
  order_number: string | null;
  estimated_cost: number;
  amount_paid: number;
  discount: number;
  balance: number;
  outstanding: number;
  status: string;
}

export interface PaymentRecordResponse {
  payment: {
    receipt_number: string;
    amount: number;
    method: string;
    order_uuid: string;
    customer_name: string;
    created_at: string;
  };
  order: { uuid: string; amount_paid: number; balance: number };
}

export interface ApiScheduleRow {
  uuid: string;
  customer: string;
  item: string;
  order_number: string | null;
  due: string | null;
  status: string;
}

export interface CalendarResponse {
  today: ApiScheduleRow[];
  tomorrow: ApiScheduleRow[];
  week: ApiScheduleRow[];
  month: Record<string, number>;
  overdue: ApiScheduleRow[];
  tasks: { id: string; title: string; status: string; deadline: string | null; assignee: string }[];
  staff: { id: number; name: string }[];
}

export interface NotificationsResponse {
  notifications: ApiNotification[];
  unread: number;
}

/** Payment methods the studio accepts. */
export const PAYMENT_METHODS = [
  'Cash',
  'Bank Transfer',
  'POS',
  'Card',
  'Mobile Money',
  'Wallet',
] as const;

export function paymentMethodKey(label: string): string {
  return label.toLowerCase().replace(/ /g, '_');
}

export interface StudioSetup {
  id: number;
  uuid: string;
  name: string;
  logo_path?: string | null;
  phone?: string | null;
  whatsapp?: string | null;
  email?: string | null;
  address?: string | null;
  country?: string | null;
  state?: string | null;
  currency?: string | null;
  timezone?: string | null;
  business_type?: string[] | null;
  measurement_system?: string | null;
  working_days?: string | null;
  default_delivery_period?: string | null;
  working_hours?: string | null;
  reminder_schedule?: string | null;
  setup_completed?: number;
}

export interface SetupResponse {
  studio: StudioSetup | null;
  setup_completed: boolean;
}

export interface SetupPayload {
  name?: string;
  phone?: string;
  whatsapp?: string;
  email?: string;
  address?: string;
  country?: string;
  state?: string;
  currency?: string;
  timezone?: string;
  business_type?: string[];
  measurement_system?: string;
  working_days?: string;
  default_delivery_period?: string;
  working_hours?: string;
  reminder_schedule?: string;
}

export type MeasurementTemplate = 'male' | 'female' | 'child' | 'custom';

export interface MeasurementValue {
  value: string;
  unit?: string;
}

export type MeasurementEntry = string | MeasurementValue;

export interface MeasurementSet {
  id: string;
  profile_name: string;
  template: string;
  measurements: Record<string, MeasurementEntry>;
  created_at: string | null;
  updated_at: string | null;
}

export interface MeasurementInput {
  profile_name?: string;
  template?: string;
  measurements?: Record<string, MeasurementEntry>;
  custom_keys?: string[];
  custom_values?: string[];
  custom_units?: string[];
}

export interface MeasurementsResponse {
  measurements: MeasurementSet[];
}

export interface MeasurementTemplateDef {
  id: string;
  key: string;
  name: string;
  fields: string[];
}

export interface MeasurementTemplatesResponse {
  templates: MeasurementTemplateDef[];
}

/** The seeded measurement templates (Male/Female/Child/Custom + their fields). */
export function fetchMeasurementTemplates(): Promise<MeasurementTemplatesResponse> {
  return api.get<MeasurementTemplatesResponse>('/api/measurement-templates');
}

// ---- Fetch helpers ----
export function fetchDashboard(): Promise<DashboardData> {
  return api.get<DashboardData>('/api/dashboard');
}

export function fetchOrders(params?: { status?: string; q?: string }): Promise<OrdersResponse> {
  return api.get<OrdersResponse>('/api/orders', params);
}

/** Create an order (server generates the order number). */
export function createOrder(input: OrderInput): Promise<{ order: OrderDetail }> {
  return api.post<{ order: OrderDetail }>('/api/orders', input);
}

/** Order detail incl. lifecycle stage + customer info. */
export function fetchOrder(uuid: string): Promise<{ order: OrderDetail }> {
  return api.get<{ order: OrderDetail }>(`/api/orders/${uuid}`);
}

/** Advance / update an order's lifecycle stage. */
export function updateOrderStatus(
  uuid: string,
  status: string,
): Promise<{ order: OrderDetail }> {
  return api.post<{ order: OrderDetail }>(`/api/orders/${uuid}/status`, { status });
}

export function fetchCustomers(): Promise<CustomersResponse> {
  return api.get<CustomersResponse>('/api/customers');
}

export function fetchCustomer(uuid: string): Promise<CustomerDetailResponse> {
  return api.get<CustomerDetailResponse>(`/api/customers/${uuid}`);
}

export function createCustomer(input: CustomerInput): Promise<CustomerDetailResponse> {
  return api.post<CustomerDetailResponse>('/api/customers', input);
}

export function updateCustomer(
  uuid: string,
  input: CustomerInput,
): Promise<CustomerDetailResponse> {
  return api.put<CustomerDetailResponse>(`/api/customers/${uuid}`, input);
}

export function archiveCustomer(uuid: string): Promise<void> {
  return api.post<undefined>(`/api/customers/${uuid}/archive`);
}

export function importCustomers(
  customers: CustomerInput[],
): Promise<ImportCustomersResponse> {
  return api.post<ImportCustomersResponse>('/api/customers/import', { customers });
}

export function fetchPayments(): Promise<PaymentsResponse> {
  return api.get<PaymentsResponse>('/api/payments');
}

export function recordPayment(input: {
  order_uuid: string;
  amount: number;
  method: string;
  note?: string;
}): Promise<PaymentRecordResponse> {
  return api.post<PaymentRecordResponse>('/api/payments', input);
}

export function fetchCalendar(): Promise<CalendarResponse> {
  return api.get<CalendarResponse>('/api/calendar');
}

export function fetchNotifications(): Promise<NotificationsResponse> {
  return api.get<NotificationsResponse>('/api/notifications');
}

export function markNotificationRead(uuid: string): Promise<unknown> {
  return api.post<undefined>(`/api/notifications/${uuid}/read`);
}

export interface NotificationPreference {
  in_app: boolean;
  email: boolean;
  push: boolean;
}

export interface NotificationPreferencesResponse {
  events: Record<string, { label: string; defaults: NotificationPreference }>;
  preferences: Record<string, NotificationPreference>;
}

/** Per-event channel preferences for this studio. */
export function fetchNotificationPreferences(): Promise<NotificationPreferencesResponse> {
  return api.get<NotificationPreferencesResponse>('/api/notification-preferences');
}

/** Save per-event channel preferences (in-app / email / push). */
export function saveNotificationPreferences(
  preferences: Record<string, NotificationPreference>,
): Promise<{ preferences: Record<string, NotificationPreference> }> {
  return api.post('/api/notification-preferences', { preferences });
}

/** Register (token) or clear (empty token) this device for push. */
export function registerPushToken(token: string, platform: string): Promise<unknown> {
  return api.post('/api/push-token', { token, platform });
}

/** Send a test alert through the currently-enabled channels. */
export function sendTestNotification(): Promise<unknown> {
  return api.post('/api/notifications/test');
}

// ---- Billing & plans ----

export interface BillingPlan {
  id: number;
  name: string;
  price: number;
  price_yearly: number;
  features: string[];
  features_json: { orders_limit?: number; ai?: boolean; reports?: boolean; staff?: boolean } | null;
}

export interface BillingSubscription {
  plan_id: number;
  plan_name: string;
  price: number;
  price_yearly: number;
  features: string[];
  features_json: { orders_limit?: number; ai?: boolean; reports?: boolean; staff?: boolean } | null;
  status: string;
  auto_renew: boolean;
  billing_cycle: string;
  billing_amount: number;
  start_date: string | null;
  end_date: string | null;
}

export interface BillingInvoice {
  id: string;
  amount: number;
  status: string;
  due_date: string | null;
  paid_at: string | null;
  created_at: string | null;
}

export interface BillingResponse {
  subscription: BillingSubscription | null;
  plans: BillingPlan[];
  billing_details: { address: string; tax_id: string } | null;
  /** The studio's business details (used as the billing details). */
  business: { name: string; email: string; phone: string; address: string } | null;
  invoices: BillingInvoice[];
}

/** Current subscription, available plans, billing details and invoices. */
export function fetchBilling(): Promise<BillingResponse> {
  return api.get<BillingResponse>('/api/billing');
}

/** Switch the studio's plan (creates a paid invoice for paid plans). */
export function changePlan(planId: number): Promise<{ subscription: BillingSubscription }> {
  return api.post('/api/billing/plan', { plan_id: planId });
}

export interface BillingQuote {
  new_cost: number;
  credit: number;
  charge: number;
}

/** Checkout: subscribe to a plan for a billing cycle (monthly × months, or yearly). */
export function subscribeToPlan(
  planId: number,
  billingCycle: 'monthly' | 'yearly',
  months = 1,
): Promise<{ subscription: BillingSubscription; quote?: BillingQuote }> {
  return api.post('/api/billing/subscribe', { plan_id: planId, billing_cycle: billingCycle, months });
}

/** Prorated quote (new cost, credit from current plan, amount due) for the checkout. */
export function quoteBilling(
  planId: number,
  billingCycle: 'monthly' | 'yearly',
  months = 1,
): Promise<{ quote: BillingQuote }> {
  return api.post('/api/billing/quote', { plan_id: planId, billing_cycle: billingCycle, months });
}

/** Toggle automatic renewal on the current subscription. */
export function toggleAutoRenew(autoRenew: boolean): Promise<{ auto_renew: boolean }> {
  return api.post('/api/billing/renew', { auto_renew: autoRenew });
}

/** Save billing address + tax id. */
export function updateBillingDetails(
  address: string,
  taxId: string,
): Promise<{ billing_details: { address: string; tax_id: string } }> {
  return api.post('/api/billing/details', { address, tax_id: taxId });
}

export function markAllNotificationsRead(): Promise<unknown> {
  return api.post<undefined>('/api/notifications/read-all');
}

/** Current setup state (for pre-filling the wizard). */
export interface LocationCountry {
  id: number;
  name: string;
  code: string;
}

export interface LocationState {
  id: number;
  name: string;
  code: string | null;
  country_id: number;
}

export interface LocationsResponse {
  countries: LocationCountry[];
  states: LocationState[];
}

/** Countries + states (used for the setup wizard country/state selects). */
export function fetchLocations(): Promise<LocationsResponse> {
  return api.get<LocationsResponse>('/api/locations');
}

export function fetchSetup(): Promise<SetupResponse> {
  return api.get<SetupResponse>('/api/setup');
}

/** Save the business setup wizard and mark setup complete. */
export function saveSetup(payload: SetupPayload): Promise<SetupResponse> {
  return api.post<SetupResponse>('/api/setup', payload);
}

// ---- Measurements ----

/** Full measurement history for a customer (newest first). */
export function fetchMeasurements(customerUuid: string): Promise<MeasurementsResponse> {
  return api.get<MeasurementsResponse>(`/api/customers/${customerUuid}/measurements`);
}

/** Create a measurement profile for a customer. */
export function createMeasurement(
  customerUuid: string,
  input: MeasurementInput,
): Promise<{ measurement: MeasurementSet }> {
  return api.post<{ measurement: MeasurementSet }>(
    `/api/customers/${customerUuid}/measurements`,
    input,
  );
}

/** Update an existing measurement profile (history is preserved). */
export function updateMeasurement(
  customerUuid: string,
  mUuid: string,
  input: MeasurementInput,
): Promise<{ measurement: MeasurementSet }> {
  return api.post<{ measurement: MeasurementSet }>(
    `/api/customers/${customerUuid}/measurements/${mUuid}/update`,
    input,
  );
}

/** Duplicate an existing measurement profile. */
export function duplicateMeasurement(
  customerUuid: string,
  mUuid: string,
): Promise<{ measurement: MeasurementSet }> {
  return api.post<{ measurement: MeasurementSet }>(
    `/api/customers/${customerUuid}/measurements/${mUuid}/duplicate`,
  );
}

/** Delete a measurement profile. */
export function deleteMeasurement(customerUuid: string, mUuid: string): Promise<void> {
  return api.delete<void>(`/api/customers/${customerUuid}/measurements/${mUuid}`);
}

// ---- Formatting ----
const NAIRA = '₦';

/** Full naira, e.g. 842000 -> "₦842,000". */
export function formatNaira(amount: number): string {
  return NAIRA + Math.round(amount).toLocaleString('en-NG');
}

/** Compact naira, e.g. 842000 -> "₦842k", 318000 -> "₦318k". */
export function formatNairaCompact(amount: number): string {
  if (amount >= 1_000_000) {
    const m = amount / 1_000_000;
    return `${NAIRA}${m.toFixed(m < 10 ? 1 : 0).replace(/\.0$/, '')}m`;
  }
  if (amount >= 1_000) {
    return `${NAIRA}${Math.round(amount / 1_000)}k`;
  }
  return NAIRA + Math.round(amount).toString();
}

/** "2026-08-23" -> "23 Aug" (falls back to raw when unparseable). */
export function formatDue(date: string | null): string {
  if (!date) return '—';
  const d = new Date(`${date}T00:00:00`);
  if (Number.isNaN(d.getTime())) return date;
  return d.toLocaleDateString('en-GB', { day: 'numeric', month: 'short' });
}

/** ISO timestamp -> "Just now" / "5m ago" / "3h ago" / "2d ago" / "12 Aug". */
export function formatRelativeTime(date: string | null): string {
  if (!date) return '';
  const then = new Date(date);
  if (Number.isNaN(then.getTime())) return '';
  const mins = Math.floor((Date.now() - then.getTime()) / 60000);
  if (mins < 1) return 'Just now';
  if (mins < 60) return `${mins}m ago`;
  const hours = Math.floor(mins / 60);
  if (hours < 24) return `${hours}h ago`;
  const days = Math.floor(hours / 24);
  if (days < 7) return `${days}d ago`;
  return then.toLocaleDateString('en-GB', { day: 'numeric', month: 'short' });
}

/** Render a measurement value (+ unit) for display. */
export function fieldDisplay(entry: MeasurementEntry | undefined): string {
  if (!entry) return '—';
  if (typeof entry === 'string') return entry;
  return entry.unit ? `${entry.value} ${entry.unit}` : entry.value;
}

// ---- Mappers (API -> display components) ----
export function toDisplayOrder(o: ApiOrder): Order {
  return {
    id: o.id,
    customer: o.customer,
    item: o.item,
    due: formatDue(o.due),
    amount: formatNaira(o.total_amount),
    status: o.status,
  };
}

export function toDisplayCustomer(c: ApiCustomer): Customer {
  const orders = c.order_count;
  const suffix = orders === 1 ? 'order' : 'orders';
  const meta =
    c.balance > 0.01
      ? `${orders} ${suffix} · ${formatNairaCompact(c.balance)} balance`
      : `${orders} ${suffix} · paid`;
  return { id: c.id, initials: c.initials, name: c.name, meta, color: c.color };
}

export function toDisplayTransaction(t: ApiTransaction): Transaction {
  return {
    id: t.id,
    label: t.label,
    sub: t.sub,
    amount: `${t.kind === 'in' ? '+' : '−'}${formatNaira(t.amount)}`,
    kind: t.kind,
  };
}
