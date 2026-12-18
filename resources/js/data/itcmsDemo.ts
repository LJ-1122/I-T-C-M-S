import type {
    CompanyProfile,
    EmployeeRecord,
    LocalizedText,
    OperationalActivityItem,
    PendingApprovalItem,
    ReportRecord,
    TechnicianRecord,
    TechnicianSubmissionRecord,
    WorkOrderRecord,
    WorkspaceRole,
} from '@/types/itcms';
import type { SupportedLocale } from '@/i18n';

/**
 * Isolated ITCMS Frontend MVP Demo Dataset.
 * Replace these defaults with Inertia server props once backend endpoints are connected.
 */

export function pickText(text: LocalizedText, locale: SupportedLocale): string {
    return text[locale] ?? text.en;
}

export const DEMO_PERSONAS: Record<
    WorkspaceRole,
    { name: LocalizedText; email: string; title: LocalizedText }
> = {
    company_admin: {
        name: {
            en: 'Tariq Al-Mansoor',
            ar: 'طارق المنصور',
        },
        email: 't.almansoor@horizon-telecom.demo',
        title: {
            en: 'Company Admin',
            ar: 'مدير الشركة المقاولة',
        },
    },
    follow_up: {
        name: {
            en: 'Laila Al-Harbi',
            ar: 'ليلى الحربي',
        },
        email: 'l.alharbi@horizon-telecom.demo',
        title: {
            en: 'Follow-up Coordinator',
            ar: 'منسق المتابعة الميدانية',
        },
    },
    technician: {
        name: {
            en: 'Omar Al-Zahrani',
            ar: 'عمر الزهراني',
        },
        email: 'o.alzahrani@horizon-telecom.demo',
        title: {
            en: 'Senior Field Technician',
            ar: 'فني ميداني أول',
        },
    },
};

export const DEMO_COMPANY_PROFILE: CompanyProfile = {
    id: 'TEN-HTC-014',
    name: {
        en: 'Horizon Telecom Contracting Co.',
        ar: 'شركة الأفق لمقاولات الاتصالات',
    },
    legalName: {
        en: 'Horizon National Telecom Civil & RF Services LLC',
        ar: 'شركة الأفق الوطنية للأعمال المدنية والترددات اللاسلكية ذ.م.م',
    },
    registrationNumber: 'CR-1010849271',
    telecomLicense: 'CST-OPS-2026-4419',
    classification: {
        en: 'Tier-1 Fiber & 5G RAN Infrastructure Contractor',
        ar: 'مقاول فئة أولى — الألياف الضوئية وشبكات الجيل الخامس',
    },
    region: {
        en: 'Central & Eastern Operational Zones',
        ar: 'المنطقة الوسطى والشرقية التشغيلية',
    },
    email: 'operations@horizon-telecom.demo',
    phone: '+966 11 482 9100',
    complianceStatus: 'verified',
    hseScore: 97.4,
    insuranceValidUntil: '2027-08-31',
    activeContractSince: '2023-03-15',
};

export const DEMO_EMPLOYEES: EmployeeRecord[] = [
    {
        id: 'EMP-101',
        name: { en: 'Tariq Al-Mansoor', ar: 'طارق المنصور' },
        roleTitle: { en: 'Company Administrator', ar: 'مدير حساب الشركة' },
        department: {
            en: 'Executive Operations',
            ar: 'إدارة العمليات التنفيذية',
        },
        email: 't.almansoor@horizon-telecom.demo',
        phone: '+966 50 411 2201',
        region: { en: 'Central Zone', ar: 'المنطقة الوسطى' },
        status: 'active',
        activeAssignments: 0,
        clearanceValidUntil: '2027-11-30',
    },
    {
        id: 'EMP-102',
        name: { en: 'Laila Al-Harbi', ar: 'ليلى الحربي' },
        roleTitle: {
            en: 'Follow-up Coordinator',
            ar: 'منسقة المتابعة والاعتماد',
        },
        department: {
            en: 'SLA & Dispatch Control',
            ar: 'مراقبة التوجيه ومستوى الخدمة',
        },
        email: 'l.alharbi@horizon-telecom.demo',
        phone: '+966 55 832 4910',
        region: { en: 'Central & North', ar: 'الوسطى والشمالية' },
        status: 'active',
        activeAssignments: 14,
        clearanceValidUntil: '2027-09-15',
    },
    {
        id: 'EMP-103',
        name: { en: 'Faisal Al-Qahtani', ar: 'فيصل القحطاني' },
        roleTitle: { en: 'HSE Compliance Lead', ar: 'مسؤول السلامة والامتثال' },
        department: { en: 'Quality & Safety', ar: 'الجودة والسلامة المهنية' },
        email: 'f.alqahtani@horizon-telecom.demo',
        phone: '+966 54 319 7782',
        region: { en: 'All Zones', ar: 'جميع المناطق' },
        status: 'active',
        activeAssignments: 6,
        clearanceValidUntil: '2027-12-20',
    },
    {
        id: 'EMP-104',
        name: { en: 'Omar Al-Zahrani', ar: 'عمر الزهراني' },
        roleTitle: { en: 'Senior Fiber Technician', ar: 'فني ألياف ضوئية أول' },
        department: {
            en: 'Field Optical Rollout',
            ar: 'فرق تنفيذ الألياف الضوئية',
        },
        email: 'o.alzahrani@horizon-telecom.demo',
        phone: '+966 56 204 8815',
        region: { en: 'Central Zone', ar: 'المنطقة الوسطى' },
        status: 'active',
        activeAssignments: 4,
        clearanceValidUntil: '2027-06-18',
    },
    {
        id: 'EMP-105',
        name: { en: 'Nasser Al-Otaibi', ar: 'ناصر العتيبي' },
        roleTitle: {
            en: 'RF Rigging Specialist',
            ar: 'أخصائي أبراج وترددات لاسلكية',
        },
        department: { en: 'RAN Deployment', ar: 'نشر الشبكات اللاسلكية' },
        email: 'n.alotaibi@horizon-telecom.demo',
        phone: '+966 53 771 3904',
        region: { en: 'Eastern Zone', ar: 'المنطقة الشرقية' },
        status: 'on_leave',
        activeAssignments: 1,
        clearanceValidUntil: '2027-04-10',
    },
    {
        id: 'EMP-106',
        name: { en: 'Sara Al-Dosari', ar: 'سارة الدوسري' },
        roleTitle: { en: 'Power Systems Engineer', ar: 'مهندسة أنظمة الطاقة' },
        department: {
            en: 'Site Power & Cooling',
            ar: 'الطاقة والتبريد للمواقع',
        },
        email: 's.aldosari@horizon-telecom.demo',
        phone: '+966 50 918 6540',
        region: { en: 'Central Zone', ar: 'المنطقة الوسطى' },
        status: 'pending_clearance',
        activeAssignments: 2,
        clearanceValidUntil: '2027-02-28',
    },
];

export const DEMO_TECHNICIANS: TechnicianRecord[] = [
    {
        id: 'TECH-01',
        name: { en: 'Omar Al-Zahrani', ar: 'عمر الزهراني' },
        specialty: {
            en: 'FTTH & Metro Fiber Splicing',
            ar: 'لحام واختبار الألياف الضوئية',
        },
        region: { en: 'Riyadh North — Zone B', ar: 'شمال الرياض — المنطقة ب' },
        phone: '+966 56 204 8815',
        availability: 'on_site',
        safetyCertified: true,
        activeOrders: 3,
        completedOrders: 47,
        slaScore: 98.8,
    },
    {
        id: 'TECH-02',
        name: { en: 'Khalid Al-Shammari', ar: 'خالد الشمري' },
        specialty: {
            en: '5G Macro RAN & Antenna Alignment',
            ar: 'تركيب ومعايرة أبراج 5G',
        },
        region: {
            en: 'Riyadh Central — Sector 14',
            ar: 'وسط الرياض — القطاع 14',
        },
        phone: '+966 55 112 3490',
        availability: 'dispatched',
        safetyCertified: true,
        activeOrders: 2,
        completedOrders: 39,
        slaScore: 96.5,
    },
    {
        id: 'TECH-03',
        name: { en: 'Mahmoud Al-Ghamdi', ar: 'محمود الغامدي' },
        specialty: {
            en: 'DC Rectifiers & Hybrid Power',
            ar: 'مقومات التيار وأنظمة الطاقة',
        },
        region: {
            en: 'Eastern Hub — Dammam 07',
            ar: 'المحور الشرقي — الدمام 07',
        },
        phone: '+966 50 644 1928',
        availability: 'available',
        safetyCertified: true,
        activeOrders: 1,
        completedOrders: 52,
        slaScore: 99.1,
    },
    {
        id: 'TECH-04',
        name: { en: 'Nasser Al-Otaibi', ar: 'ناصر العتيبي' },
        specialty: {
            en: 'Tower Civil & Grounding Audit',
            ar: 'الأعمال المدنية والتأريض للأبراج',
        },
        region: { en: 'Eastern Zone — Jubail', ar: 'المنطقة الشرقية — الجبيل' },
        phone: '+966 53 771 3904',
        availability: 'off_duty',
        safetyCertified: true,
        activeOrders: 0,
        completedOrders: 31,
        slaScore: 94.2,
    },
    {
        id: 'TECH-05',
        name: { en: 'Yasser Al-Mutairi', ar: 'ياسر المطيري' },
        specialty: {
            en: 'Microwave Backhaul & E-Band',
            ar: 'وصلات الميكروويف والنقل الخلفي',
        },
        region: {
            en: 'Central Corridor — Zone A',
            ar: 'الممر الأوسط — المنطقة أ',
        },
        phone: '+966 54 902 7133',
        availability: 'on_site',
        safetyCertified: true,
        activeOrders: 2,
        completedOrders: 28,
        slaScore: 97.0,
    },
];

export const DEMO_WORK_ORDERS: WorkOrderRecord[] = [
    {
        id: 'WO-1042',
        code: 'WO-2026-1042',
        title: {
            en: 'Metro Fiber Ring Splicing & OTDR Verification',
            ar: 'لحام حلقة الألياف الضوئية واختبار OTDR',
        },
        description: {
            en: 'Complete 48-core ribbon splicing at distribution manhole MH-19B and upload bidirectional OTDR attenuation traces within 0.25 dB/km tolerance.',
            ar: 'إتمام لحام كابل 48 نواة في غرفة التفتيش MH-19B ورفع قياسات الفقد الضوئي OTDR ضمن حد 0.25 ديسيبل/كم.',
        },
        category: 'fiber',
        siteCode: 'SITE-RYD-B19',
        siteLocation: {
            en: 'Al-Olaya North Corridor, Riyadh',
            ar: 'ممر العليا الشمالي، الرياض',
        },
        region: { en: 'Central Zone', ar: 'المنطقة الوسطى' },
        priority: 'critical',
        status: 'pending_review',
        progress: 95,
        dueDate: '2026-12-16',
        assignedTechnicianId: 'TECH-01',
        assignedTechnicianName: { en: 'Omar Al-Zahrani', ar: 'عمر الزهراني' },
        supervisorName: { en: 'Laila Al-Harbi', ar: 'ليلى الحربي' },
        slaHoursRemaining: 6,
        checklist: [
            {
                id: 'chk-1',
                label: {
                    en: 'Site access permit & LOTO verified',
                    ar: 'التحقق من تصريح الدخول وإجراءات العزل',
                },
                completed: true,
            },
            {
                id: 'chk-2',
                label: {
                    en: '48-core fusion splice tray sealed',
                    ar: 'إغلاق علبة لحام 48 نواة وعزلها',
                },
                completed: true,
            },
            {
                id: 'chk-3',
                label: {
                    en: 'Bidirectional OTDR trace attached',
                    ar: 'إرفاق تقارير الفحص الضوئي بالاتجاهين',
                },
                completed: true,
            },
        ],
        lastUpdated: { en: '25 mins ago', ar: 'منذ 25 دقيقة' },
        fieldNotes: {
            en: 'Measured average splice loss at 0.04 dB. Closure pressure test passed.',
            ar: 'متوسط فقد اللحام 0.04 ديسيبل. تم اجتياز اختبار ضغط الإغلاق بنجاح.',
        },
    },
    {
        id: 'WO-1045',
        code: 'WO-2026-1045',
        title: {
            en: '5G Massive MIMO Sector B Swap & Tilt Calibration',
            ar: 'استبدال هوائي 5G للقطاع B ومعايرة زاوية الميل',
        },
        description: {
            en: 'Replace legacy RRU module on Sector B, verify fiber CPRI jumpers, and validate electrical tilt angle per RF design sheet.',
            ar: 'استبدال وحدة التردد على القطاع B وفحص وصلات الألياف وضبط زاوية الميل وفق المخطط الهندسي.',
        },
        category: 'ran',
        siteCode: 'TOWER-RYD-142',
        siteLocation: {
            en: 'King Abdullah Financial District Perimeter',
            ar: 'محيط مركز الملك عبدالله المالي',
        },
        region: { en: 'Central Zone', ar: 'المنطقة الوسطى' },
        priority: 'high',
        status: 'in_progress',
        progress: 65,
        dueDate: '2026-12-17',
        assignedTechnicianId: 'TECH-01',
        assignedTechnicianName: { en: 'Omar Al-Zahrani', ar: 'عمر الزهراني' },
        supervisorName: { en: 'Laila Al-Harbi', ar: 'ليلى الحربي' },
        slaHoursRemaining: 18,
        checklist: [
            {
                id: 'chk-4',
                label: {
                    en: 'Working-at-height harness & rescue kit check',
                    ar: 'فحص معدات السلامة للعمل على الارتفاعات',
                },
                completed: true,
            },
            {
                id: 'chk-5',
                label: {
                    en: 'Mount 64T64R AAU & weatherproof connectors',
                    ar: 'تركيب وحدة الهوائي وعزل الموصلات',
                },
                completed: true,
            },
            {
                id: 'chk-6',
                label: {
                    en: 'VSWR sweep & NOC integration sign-off',
                    ar: 'فحص الموجة الواقفة واعتماد مركز الشبكة',
                },
                completed: false,
            },
        ],
        lastUpdated: { en: '1 hour ago', ar: 'منذ ساعة واحدة' },
        fieldNotes: {
            en: 'Hardware mounted on mast; waiting on NOC window for Sector B integration.',
            ar: 'تم تركيب المعدات على البرج؛ بانتظار نافذة التفعيل من مركز التشغيل.',
        },
    },
    {
        id: 'WO-1048',
        code: 'WO-2026-1048',
        title: {
            en: 'DC Rectifier Bank & Lithium Backup Audit',
            ar: 'فحص وحدات تقويم التيار وبطاريات الليثيوم الاحتياطية',
        },
        description: {
            en: 'Inspect 48V DC rectifier load sharing, test automatic transfer switch, and log individual battery cell impedance.',
            ar: 'فحص توزيع الأحمال لوحدات 48 فولت واختبار مفتاح التحويل التلقائي وتسجيل ممانعة الخلايا.',
        },
        category: 'power',
        siteCode: 'HUB-DMM-007',
        siteLocation: {
            en: 'Dammam Core Aggregation Hub 07',
            ar: 'مركز تجميع الدمام الرئيسي 07',
        },
        region: { en: 'Eastern Zone', ar: 'المنطقة الشرقية' },
        priority: 'normal',
        status: 'assigned',
        progress: 20,
        dueDate: '2026-12-19',
        assignedTechnicianId: 'TECH-03',
        assignedTechnicianName: {
            en: 'Mahmoud Al-Ghamdi',
            ar: 'محمود الغامدي',
        },
        supervisorName: { en: 'Laila Al-Harbi', ar: 'ليلى الحربي' },
        slaHoursRemaining: 42,
        checklist: [
            {
                id: 'chk-7',
                label: {
                    en: 'Thermal imaging scan of rectifier busbars',
                    ar: 'مسح حراري لقضبان التوزيع الكهربائية',
                },
                completed: true,
            },
            {
                id: 'chk-8',
                label: {
                    en: 'Battery discharge 15-min load test',
                    ar: 'اختبار تفريغ البطارية لمدة 15 دقيقة',
                },
                completed: false,
            },
        ],
        lastUpdated: { en: '3 hours ago', ar: 'منذ 3 ساعات' },
        fieldNotes: {
            en: 'Scheduled maintenance window confirmed with regional power desk.',
            ar: 'تم تأكيد نافذة الصيانة المجدولة مع فريق الطاقة الإقليمي.',
        },
    },
    {
        id: 'WO-1051',
        code: 'WO-2026-1051',
        title: {
            en: 'E-Band Microwave Dish Re-alignment',
            ar: 'إعادة ضبط محاذاة طبق الميكروويف E-Band',
        },
        description: {
            en: 'Correct RSL fade observed after high winds; re-peak link between Hub-04 and Repeater-12 to -34 dBm target.',
            ar: 'معالجة ضعف الإشارة بعد الرياح القوية وضبط المحاذاة للوصول إلى مستوى -34 dBm.',
        },
        category: 'ran',
        siteCode: 'MW-RYD-088',
        siteLocation: {
            en: 'Al-Kharj Industrial Link, South Sector',
            ar: 'وصلة الخرج الصناعية، القطاع الجنوبي',
        },
        region: { en: 'Central Zone', ar: 'المنطقة الوسطى' },
        priority: 'high',
        status: 'revision_requested',
        progress: 80,
        dueDate: '2026-12-16',
        assignedTechnicianId: 'TECH-01',
        assignedTechnicianName: { en: 'Omar Al-Zahrani', ar: 'عمر الزهراني' },
        supervisorName: { en: 'Laila Al-Harbi', ar: 'ليلى الحربي' },
        slaHoursRemaining: 9,
        checklist: [
            {
                id: 'chk-9',
                label: {
                    en: 'Re-align azimuth & elevation bolts',
                    ar: 'إعادة ضبط زوايا السمت والارتفاع',
                },
                completed: true,
            },
            {
                id: 'chk-10',
                label: {
                    en: 'Upload clear torque-seal close-up photo',
                    ar: 'إرفاق صورة واضحة لختم عزم البراغي',
                },
                completed: false,
            },
        ],
        lastUpdated: { en: '4 hours ago', ar: 'منذ 4 ساعات' },
        fieldNotes: {
            en: 'Follow-up requested sharper close-up photo of torque paint marks on mount.',
            ar: 'طلبت المنسقة صورة أوضح لعلامات تثبيت البراغي على الحامل.',
        },
    },
    {
        id: 'WO-1039',
        code: 'WO-2026-1039',
        title: {
            en: 'Tower Fence Grounding & Earthing Pit Rehabilitation',
            ar: 'تأهيل شبكة التأريض وسياج الحماية للبرج',
        },
        description: {
            en: 'Restore earth resistance below 2 Ohms and replace corroded copper bonding bars around shelter perimeter.',
            ar: 'إعادة مقاومة التأريض لأقل من 2 أوم واستبدال قضبان النحاس المتآكلة حول المحطة.',
        },
        category: 'civil',
        siteCode: 'TOWER-JUB-021',
        siteLocation: {
            en: 'Jubail Coastal Sector 03',
            ar: 'القطاع الساحلي 03، الجبيل',
        },
        region: { en: 'Eastern Zone', ar: 'المنطقة الشرقية' },
        priority: 'normal',
        status: 'approved',
        progress: 100,
        dueDate: '2026-12-14',
        assignedTechnicianId: 'TECH-04',
        assignedTechnicianName: { en: 'Nasser Al-Otaibi', ar: 'ناصر العتيبي' },
        supervisorName: { en: 'Laila Al-Harbi', ar: 'ليلى الحربي' },
        slaHoursRemaining: 0,
        checklist: [
            {
                id: 'chk-11',
                label: {
                    en: 'Earth resistance reading <= 1.4 Ohms',
                    ar: 'قراءة مقاومة التأريض أقل من 1.4 أوم',
                },
                completed: true,
            },
            {
                id: 'chk-12',
                label: {
                    en: 'Inspection pit cover sealed',
                    ar: 'إغلاق وتثبيت غطاء بئر التأريض',
                },
                completed: true,
            },
        ],
        lastUpdated: { en: 'Yesterday', ar: 'أمس' },
        fieldNotes: {
            en: 'Signed off by Follow-up Coordinator. Ready for billing batch.',
            ar: 'تم الاعتماد النهائي من فريق المتابعة وجاهز للفوترة.',
        },
    },
    {
        id: 'WO-1034',
        code: 'WO-2026-1034',
        title: {
            en: 'FTTH ODF Cabinet Patching & Labeling — Cluster C4',
            ar: 'ربط وترقيم لوحات التوزيع الضوئية ODF — المجمع C4',
        },
        description: {
            en: 'Terminate 96 drop fibers inside street cabinet C4-09 and verify laser continuity across all active splitters.',
            ar: 'إنهاء وترقيم 96 مساراً في الخزانة C4-09 والتحقق من سلامة الإشارة عبر المقسمات.',
        },
        category: 'fiber',
        siteCode: 'CAB-RYD-C409',
        siteLocation: {
            en: 'Al-Malqa Residential Cluster C4',
            ar: 'حي الملقا السكني — المجمع C4',
        },
        region: { en: 'Central Zone', ar: 'المنطقة الوسطى' },
        priority: 'normal',
        status: 'completed',
        progress: 100,
        dueDate: '2026-12-12',
        assignedTechnicianId: 'TECH-01',
        assignedTechnicianName: { en: 'Omar Al-Zahrani', ar: 'عمر الزهراني' },
        supervisorName: { en: 'Laila Al-Harbi', ar: 'ليلى الحربي' },
        slaHoursRemaining: 0,
        checklist: [
            {
                id: 'chk-13',
                label: {
                    en: 'Laser port mapping verified',
                    ar: 'التحقق من تطابق ترقيم المنافذ',
                },
                completed: true,
            },
            {
                id: 'chk-14',
                label: {
                    en: 'Weatherproof gasket & lock checked',
                    ar: 'فحص إحكام القفل وعازل الرطوبة',
                },
                completed: true,
            },
        ],
        lastUpdated: { en: '3 days ago', ar: 'منذ 3 أيام' },
        fieldNotes: {
            en: 'Zero defects recorded during final audit.',
            ar: 'لا توجد ملاحظات أثناء الفحص النهائي.',
        },
    },
];

export const DEMO_PENDING_APPROVALS: PendingApprovalItem[] = [
    {
        id: 'APR-301',
        workOrderCode: 'WO-2026-1042',
        title: {
            en: 'Metro Fiber Ring Splicing & OTDR Verification',
            ar: 'لحام حلقة الألياف الضوئية واختبار OTDR',
        },
        technicianName: { en: 'Omar Al-Zahrani', ar: 'عمر الزهراني' },
        siteCode: 'SITE-RYD-B19',
        submittedAt: { en: '25 mins ago', ar: 'منذ 25 دقيقة' },
        evidencePhotos: 6,
        testReading: {
            en: 'Avg loss 0.04 dB (Pass)',
            ar: 'متوسط الفقد 0.04 dB (مطابق)',
        },
        checklistScore: '3 / 3',
        status: 'pending',
    },
    {
        id: 'APR-302',
        workOrderCode: 'WO-2026-1040',
        title: {
            en: '5G Small Cell Backhaul Commissioning — Mall Atrium',
            ar: 'تشغيل وصلة 5G الداخلية — المجمع التجاري',
        },
        technicianName: { en: 'Khalid Al-Shammari', ar: 'خالد الشمري' },
        siteCode: 'IBS-RYD-054',
        submittedAt: { en: '2 hours ago', ar: 'منذ ساعتين' },
        evidencePhotos: 8,
        testReading: {
            en: 'Throughput 1.42 Gbps (Pass)',
            ar: 'سرعة النقل 1.42 جيجابت (مطابق)',
        },
        checklistScore: '5 / 5',
        status: 'pending',
    },
    {
        id: 'APR-303',
        workOrderCode: 'WO-2026-1037',
        title: {
            en: 'Generator ATS Controller Firmware & Load Test',
            ar: 'تحديث متحكم التحويل التلقائي واختبار الحمل للمولد',
        },
        technicianName: { en: 'Mahmoud Al-Ghamdi', ar: 'محمود الغامدي' },
        siteCode: 'HUB-DMM-003',
        submittedAt: { en: '5 hours ago', ar: 'منذ 5 ساعات' },
        evidencePhotos: 4,
        testReading: {
            en: 'Transfer 8.2s / 72% Load',
            ar: 'التحويل 8.2 ث / حمل 72%',
        },
        checklistScore: '4 / 4',
        status: 'pending',
    },
];

export const DEMO_ACTIVITIES: OperationalActivityItem[] = [
    {
        id: 'ACT-01',
        timestamp: { en: 'Today, 09:42', ar: 'اليوم، 09:42' },
        actor: { en: 'Omar Al-Zahrani', ar: 'عمر الزهراني' },
        role: 'technician',
        action: {
            en: 'Submitted OTDR traces and closure photos for review',
            ar: 'رفع تقارير الفحص الضوئي وصور الإغلاق للمراجعة',
        },
        targetCode: 'WO-2026-1042',
        tone: 'info',
    },
    {
        id: 'ACT-02',
        timestamp: { en: 'Today, 08:15', ar: 'اليوم، 08:15' },
        actor: { en: 'Laila Al-Harbi', ar: 'ليلى الحربي' },
        role: 'follow_up',
        action: {
            en: 'Requested torque-seal photo revision before sign-off',
            ar: 'طلبت إعادة تصوير ختم العزم قبل الاعتماد النهائي',
        },
        targetCode: 'WO-2026-1051',
        tone: 'warning',
    },
    {
        id: 'ACT-03',
        timestamp: { en: 'Yesterday, 17:30', ar: 'أمس، 17:30' },
        actor: { en: 'Tariq Al-Mansoor', ar: 'طارق المنصور' },
        role: 'company_admin',
        action: {
            en: 'Renewed annual HSE safety clearance roster for Central Zone',
            ar: 'جدد قائمة تصاريح السلامة السنوية للمنطقة الوسطى',
        },
        targetCode: 'HSE-2026-Q4',
        tone: 'success',
    },
    {
        id: 'ACT-04',
        timestamp: { en: 'Yesterday, 14:10', ar: 'أمس، 14:10' },
        actor: { en: 'Laila Al-Harbi', ar: 'ليلى الحربي' },
        role: 'follow_up',
        action: {
            en: 'Approved grounding & earthing rehabilitation completion',
            ar: 'اعتمدت إنجاز أعمال تأهيل شبكة التأريض للبرج',
        },
        targetCode: 'WO-2026-1039',
        tone: 'success',
    },
];

export const DEMO_REPORTS: ReportRecord[] = [
    {
        id: 'REP-01',
        code: 'RPT-SLA-2026-12',
        title: {
            en: 'December Regional SLA Adherence Summary',
            ar: 'ملخص الالتزام بمستوى الخدمة الإقليمي — ديسمبر',
        },
        period: { en: 'Dec 1 – Dec 15, 2026', ar: '1 – 15 ديسمبر 2026' },
        category: { en: 'SLA Performance', ar: 'أداء اتفاقيات الخدمة' },
        complianceRate: '98.4%',
        totalOrders: 64,
        onTimeRate: '96.9%',
        status: 'published',
        summary: {
            en: '62 of 64 field work orders closed within contractual SLA windows across Riyadh and Dammam clusters.',
            ar: 'تم إغلاق 62 من أصل 64 أمر عمل ميداني ضمن النوافذ الزمنية المتعاقد عليها في الرياض والدمام.',
        },
    },
    {
        id: 'REP-02',
        code: 'RPT-HSE-2026-Q4',
        title: {
            en: 'Q4 Contractor Safety & Clearance Audit',
            ar: 'تدقيق السلامة وتصاريح المقاولين — الربع الرابع',
        },
        period: { en: 'Oct – Dec 2026', ar: 'أكتوبر – ديسمبر 2026' },
        category: { en: 'HSE & Compliance', ar: 'السلامة والامتثال' },
        complianceRate: '97.4%',
        totalOrders: 188,
        onTimeRate: '99.0%',
        status: 'published',
        summary: {
            en: 'Zero lost-time incidents recorded; 1 pending technician clearance renewal scheduled before year-end.',
            ar: 'صفر حوادث مهدرة للوقت؛ مع حالة تجديد تصريح واحدة مجدولة قبل نهاية العام.',
        },
    },
    {
        id: 'REP-03',
        code: 'RPT-FBR-2026-12',
        title: {
            en: 'Metro Fiber Ring Rollout Acceptance Ledger',
            ar: 'سجل القبول الهندسي لتوسعة حلقة الألياف الضوئية',
        },
        period: { en: 'Current Cycle', ar: 'الدورة الحالية' },
        category: { en: 'Technical Acceptance', ar: 'القبول الهندسي' },
        complianceRate: '95.2%',
        totalOrders: 29,
        onTimeRate: '93.1%',
        status: 'draft',
        summary: {
            en: 'Draft acceptance dossier consolidating OTDR test certificates and splice closure audits for Zone B.',
            ar: 'مسودة ملف القبول المجمّع لشهادات فحص OTDR وتدقيق علب اللحام للمنطقة ب.',
        },
    },
];

export const DEMO_TECHNICIAN_HISTORY: TechnicianSubmissionRecord[] = [
    {
        id: 'SUB-901',
        workOrderCode: 'WO-2026-1042',
        title: {
            en: 'Metro Fiber Ring Splicing & OTDR Verification',
            ar: 'لحام حلقة الألياف الضوئية واختبار OTDR',
        },
        siteCode: 'SITE-RYD-B19',
        submittedDate: '2026-12-15',
        completionNote: {
            en: '48-core ribbon spliced, OTDR traces uploaded (max loss 0.06 dB).',
            ar: 'تم لحام 48 نواة ورفع نتائج OTDR (أعلى فقد 0.06 ديسيبل).',
        },
        evidenceCount: 6,
        reviewStatus: 'pending_review',
    },
    {
        id: 'SUB-899',
        workOrderCode: 'WO-2026-1051',
        title: {
            en: 'E-Band Microwave Dish Re-alignment',
            ar: 'إعادة ضبط محاذاة طبق الميكروويف E-Band',
        },
        siteCode: 'MW-RYD-088',
        submittedDate: '2026-12-14',
        completionNote: {
            en: 'RSL stabilized at -34.2 dBm; resubmitting torque-seal image.',
            ar: 'استقرار الإشارة عند -34.2 dBm؛ جارٍ إعادة إرفاق صورة ختم العزم.',
        },
        evidenceCount: 4,
        reviewStatus: 'revision_requested',
    },
    {
        id: 'SUB-894',
        workOrderCode: 'WO-2026-1034',
        title: {
            en: 'FTTH ODF Cabinet Patching & Labeling — Cluster C4',
            ar: 'ربط وترقيم لوحات التوزيع الضوئية ODF — المجمع C4',
        },
        siteCode: 'CAB-RYD-C409',
        submittedDate: '2026-12-12',
        completionNote: {
            en: 'All 96 ports terminated, labeled, and verified with optical power meter.',
            ar: 'تم إنهاء وترقيم 96 منفذاً والتحقق منها بجهاز قياس القدرة الضوئية.',
        },
        evidenceCount: 7,
        reviewStatus: 'approved',
    },
];
