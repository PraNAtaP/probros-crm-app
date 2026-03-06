// User
export interface User {
  id: number;
  name: string;
  email: string;
  role?: string;
  created_at?: string;
  updated_at?: string;
}

// Company & Area
export interface Area {
  id: number;
  name: string;
}

export interface Company {
  id: number;
  area_id?: number;
  area?: Area;
  name: string;
  address?: string;
  industry?: string;
  phone?: string;
  contacts_count?: number;
  created_at?: string;
  updated_at?: string;
}

// Contact
export interface Contact {
  id: number;
  company_id: number;
  company?: { id: number; name: string };
  name: string;
  email?: string;
  phone?: string;
  position?: string;
  deals_count?: number;
  created_at?: string;
  updated_at?: string;
}

// Commission
export interface Commission {
  id: number;
  deal_id: number;
  deal?: {
    id: number;
    title: string;
    value: number;
    company?: string;
  };
  user?: { id: number; name: string } | null;
  amount: number;
  calculation_date?: string;
  status: 'pending' | 'paid';
  created_at?: string;
}

export interface CommissionSummary {
  monthly_total: number;
  pending_total: number;
  paid_total: number;
  month: number;
  year: number;
}

// Activity Log
export type ActivityType = 'call' | 'email' | 'meeting' | 'status_change' | 'note';
export type MeetingType = 'Online' | 'Offline';

export interface ActivityLog {
  id: number;
  deal_id?: number | null;
  contact_id?: number | null;
  company_id?: number | null;
  user_id: number;
  user?: { id: number; name: string };
  deal?: { id: number; title: string } | null;
  contact?: { id: number; name: string; email?: string; phone?: string } | null;
  company?: { id: number; name: string; address?: string } | null;
  activity_type: ActivityType;
  meeting_type?: MeetingType | null;
  start_time?: string | null;
  duration?: number | null;
  notes?: string;
  created_at?: string;
}

// Reports
export interface ReportStats {
  total_calls: number;
  total_meetings: number;
  total_emails: number;
  new_active_customers: number;
  total_revenue: number;
  total_profit: number;
}

export interface TrendDataPoint {
  period_label: string;
  calls: number;
  meetings: number;
  emails: number;
  total: number;
}

export interface ReportData {
  period: string;
  start_date: string;
  end_date: string;
  stats: ReportStats;
  trend: TrendDataPoint[];
  recent_activities: ActivityLog[];
}

// Deal
export type DealStatus =
  | 'lead'
  | 'contacted'
  | 'qualified'
  | 'quotes_sent'
  | 'trial_order'
  | 'active_customer'
  | 'retained_growing'
  | 'lost_customer';

export interface Deal {
  id: number;
  title: string;
  value: number;
  status: DealStatus;
  color?: string;
  description?: string;
  company?: string;
  owner?: string;
  contact?: { id: number; name: string };
  commission?: Commission;
  activity_logs?: ActivityLog[];
  created_at?: string;
  updated_at?: string;
}

// Dashboard Stats
export interface DashboardStats {
  total_active_deals: number;
  monthly_commission: number;
  total_paid_commission: number;
  total_pending_commission: number;
  total_sales_revenue: number;
  total_won_value: number;
  deals_per_stage: Record<DealStatus, number>;
  month: number;
  year: number;
}

// Kanban
export interface KanbanColumnDef {
  id: DealStatus;
  label: string;
}

// Auth
export interface LoginResponse {
  token: string;
  user: User;
}

export interface AuthContextType {
  user: User | null;
  token: string | null;
  isAuthenticated: boolean;
  loading: boolean;
  error: string | null;
  login: (email: string, password: string) => Promise<boolean>;
  logout: () => Promise<void>;
  clearError: () => void;
}

// API Pagination
export interface PaginatedResponse<T> {
  data: T[];
  meta?: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
}
