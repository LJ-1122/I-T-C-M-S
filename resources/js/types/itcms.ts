import type { SupportedLocale } from '@/i18n';

export type WorkspaceRole = 'company_admin' | 'follow_up' | 'technician';

export type LocalizedText = Record<SupportedLocale, string>;

export type WorkOrderStatus =
    | 'assigned'
    | 'in_progress'
    | 'pending_review'
    | 'approved'
    | 'revision_requested'
    | 'completed';

export type WorkOrderPriority = 'critical' | 'high' | 'normal';

export type WorkOrderCategory = 'fiber' | 'ran' | 'power' | 'civil';

export type EmployeeStatus = 'active' | 'on_leave' | 'pending_clearance';

export type TechnicianAvailability =
    | 'available'
    | 'dispatched'
    | 'on_site'
    | 'off_duty';

export interface CompanyProfile {
    id: string;
    name: LocalizedText;
    legalName: LocalizedText;
    registrationNumber: string;
    telecomLicense: string;
    classification: LocalizedText;
    region: LocalizedText;
    email: string;
    phone: string;
    complianceStatus: 'verified' | 'review';
    hseScore: number;
    insuranceValidUntil: string;
    activeContractSince: string;
}

export interface EmployeeRecord {
    id: string;
    name: LocalizedText;
    roleTitle: LocalizedText;
    department: LocalizedText;
    email: string;
    phone: string;
    region: LocalizedText;
    status: EmployeeStatus;
    activeAssignments: number;
    clearanceValidUntil: string;
}

export interface TechnicianRecord {
    id: string;
    name: LocalizedText;
    specialty: LocalizedText;
    region: LocalizedText;
    phone: string;
    availability: TechnicianAvailability;
    safetyCertified: boolean;
    activeOrders: number;
    completedOrders: number;
    slaScore: number;
}

export interface WorkOrderChecklistItem {
    id: string;
    label: LocalizedText;
    completed: boolean;
}

export interface WorkOrderRecord {
    id: string;
    code: string;
    title: LocalizedText;
    description: LocalizedText;
    category: WorkOrderCategory;
    siteCode: string;
    siteLocation: LocalizedText;
    region: LocalizedText;
    priority: WorkOrderPriority;
    status: WorkOrderStatus;
    progress: number;
    dueDate: string;
    assignedTechnicianId: string;
    assignedTechnicianName: LocalizedText;
    supervisorName: LocalizedText;
    slaHoursRemaining: number;
    checklist: WorkOrderChecklistItem[];
    lastUpdated: LocalizedText;
    fieldNotes: LocalizedText;
}

export interface PendingApprovalItem {
    id: string;
    workOrderCode: string;
    title: LocalizedText;
    technicianName: LocalizedText;
    siteCode: string;
    submittedAt: LocalizedText;
    evidencePhotos: number;
    testReading: LocalizedText;
    checklistScore: string;
    status: 'pending' | 'approved' | 'rejected';
    reviewerNote?: LocalizedText;
}

export interface OperationalActivityItem {
    id: string;
    timestamp: LocalizedText;
    actor: LocalizedText;
    role: WorkspaceRole;
    action: LocalizedText;
    targetCode: string;
    tone: 'info' | 'success' | 'warning';
}

export interface ReportRecord {
    id: string;
    code: string;
    title: LocalizedText;
    period: LocalizedText;
    category: LocalizedText;
    complianceRate: string;
    totalOrders: number;
    onTimeRate: string;
    status: 'published' | 'draft';
    summary: LocalizedText;
}

export interface TechnicianSubmissionRecord {
    id: string;
    workOrderCode: string;
    title: LocalizedText;
    siteCode: string;
    submittedDate: string;
    completionNote: LocalizedText;
    evidenceCount: number;
    reviewStatus: 'approved' | 'pending_review' | 'revision_requested';
}
