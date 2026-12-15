const en = {
    common: {
        appName: 'ITCMS',
        appFullName: 'Internal Telecom Contractor Management System',
        language: 'Language',
        switchLanguage: 'Switch language',
        close: 'Close',
        navigationMenu: 'Navigation menu',
        search: 'Search',
        searchPlaceholder: 'Search work orders, sites, or personnel...',
        all: 'All',
        actions: 'Actions',
        save: 'Save',
        cancel: 'Cancel',
        submit: 'Submit',
        viewDetails: 'View Details',
        resetFilters: 'Reset Filters',
        noResults: 'No matching records found.',
        demoBadge: 'Interactive Demo Data',
        demoNoticeTitle: 'Local Frontend Preview Mode',
        demoNoticeDescription:
            'Changes made in this workspace update local preview state only and are not persisted to a database yet.',
        demoActionToast: 'Preview updated locally (not saved to database)',
        languages: {
            en: 'English',
            ar: 'العربية',
        },
    },
    nav: {
        platform: 'Workspace',
        roleWorkspaces: 'Role Dashboards',
        sections: 'Dashboard Sections',
        quickLinks: 'Portal',
        dashboard: 'Overview',
        publicHome: 'Public Landing',
        settings: 'Settings',
        settingsDescription: 'Manage your profile and account settings',
        profile: 'Profile',
        security: 'Security',
        appearance: 'Appearance',
        logIn: 'Log in',
        register: 'Register Company',
        logOut: 'Log out',
        signInReal: 'Sign In to Account',
    },
    roles: {
        label: 'Active Role View',
        switchRole: 'Switch Workspace Role',
        company_admin: {
            name: 'Company Admin',
            short: 'Admin',
            description: 'Organization governance, staff, work orders & reports',
        },
        follow_up: {
            name: 'Follow-up Desk',
            short: 'Follow-up',
            description: 'Dispatch coordination, technician monitoring & approvals',
        },
        technician: {
            name: 'Technician',
            short: 'Technician',
            description: 'Field execution, checklists, submissions & history',
        },
    },
    appearance: {
        light: 'Light',
        dark: 'Dark',
        system: 'System',
    },
    statuses: {
        assigned: 'Assigned',
        in_progress: 'In Progress',
        pending_review: 'Pending Review',
        approved: 'Approved',
        revision_requested: 'Revision Requested',
        completed: 'Completed',
        active: 'Active',
        on_leave: 'On Leave',
        pending_clearance: 'Pending Clearance',
        available: 'Available',
        dispatched: 'Dispatched',
        on_site: 'On Site',
        off_duty: 'Off Duty',
        verified: 'Verified & Compliant',
        review: 'Under Review',
        published: 'Published',
        draft: 'Draft',
        pending: 'Pending',
        rejected: 'Returned',
    },
    priorities: {
        critical: 'Critical',
        high: 'High',
        normal: 'Normal',
    },
    categories: {
        fiber: 'Fiber Optics',
        ran: '5G / RAN',
        power: 'Site Power',
        civil: 'Tower & Civil',
    },
    landing: {
        metaTitle: 'Telecom Contractor Governance & Field Operations',
        brandTagline: 'Telecom Operations Platform',
        nav: {
            capabilities: 'Capabilities',
            workflow: 'Workflow',
            governance: 'Governance',
            demoPreview: 'Interactive Demo',
            signIn: 'Sign in',
            register: 'Register Company',
            openDashboard: 'Open Dashboard',
        },
        hero: {
            badge: 'Internal Telecom Operations & Contractor Control',
            title: 'Structured control for telecom contractors, sites, and SLAs.',
            subtitle:
                'ITCMS centralizes vendor qualification, field dispatch, milestone verification, and compliance oversight across regional telecom infrastructure teams.',
            primaryCtaAuthenticated: 'Go to Dashboard',
            primaryCtaGuest: 'Sign in to Platform',
            secondaryCta: 'Explore Interactive Demo',
            highlights: {
                compliance: 'Compliance-gated site access',
                bilingual: 'Full English & Arabic (RTL/LTR)',
                governance: 'Tenant-scoped role governance',
            },
        },
        preview: {
            headerTitle: 'Operations Control Overview',
            headerSubtitle: 'Illustrative workspace layout',
            statusBadge: 'Illustrative Preview',
            metrics: {
                activeContractors: {
                    label: 'Qualified Vendors',
                    value: '48',
                    meta: '96% active compliance',
                },
                openWorkOrders: {
                    label: 'Active Site Dispatches',
                    value: '134',
                    meta: 'RAN & fiber rollouts',
                },
                slaAdherence: {
                    label: 'SLA On-Time Rate',
                    value: '98.4%',
                    meta: 'Rolling 30-day window',
                },
            },
            workstreamsTitle: 'Regional Delivery Queue',
            workstreams: {
                fiber: {
                    title: 'Metro Fiber Ring Expansion — Zone B',
                    contractor: 'Horizon Telecom Civil Works',
                    status: 'Inspection Ready',
                },
                ran: {
                    title: '5G Macro Site Upgrade — Sector 14',
                    contractor: 'Al-Noor RF Engineering',
                    status: 'In Progress',
                },
                power: {
                    title: 'DC Rectifier & Backup Audit — Hub 07',
                    contractor: 'GridPulse Field Services',
                    status: 'Verified',
                },
            },
        },
        capabilities: {
            eyebrow: 'Core Capabilities',
            title: 'Built for internal telecom engineering and procurement teams',
            subtitle:
                'Replace fragmented spreadsheets and email threads with a unified, auditable operational foundation.',
            items: {
                onboarding: {
                    title: 'Contractor Onboarding & Compliance',
                    description:
                        'Maintain verified vendor profiles, safety certifications, insurance validity, and technical clearance status before field dispatch.',
                },
                dispatch: {
                    title: 'Work Orders & Site Dispatch',
                    description:
                        'Coordinate tower, fiber, and core infrastructure assignments with clear ownership, schedules, and regional boundaries.',
                },
                sla: {
                    title: 'SLA & Milestone Verification',
                    description:
                        'Track deliverable completion, acceptance checklists, and corrective actions against contractual service-level targets.',
                },
                governance: {
                    title: 'Role-Based Access & Auditability',
                    description:
                        'Enforce strict permissions across internal coordinators, inspectors, and tenant boundaries with traceable activity records.',
                },
            },
        },
        workflow: {
            eyebrow: 'Operational Flow',
            title: 'From vendor qualification to verified handover',
            subtitle:
                'Every field engagement follows a standardized internal lifecycle.',
            steps: {
                qualify: {
                    step: '01',
                    title: 'Qualify & Authorize',
                    description:
                        'Validate contractor documentation, safety credentials, and scope eligibility prior to site assignment.',
                },
                execute: {
                    step: '02',
                    title: 'Assign & Execute',
                    description:
                        'Issue structured work packages to approved field crews with transparent timelines and site access windows.',
                },
                verify: {
                    step: '03',
                    title: 'Inspect & Sign Off',
                    description:
                        'Review completion evidence, confirm SLA adherence, and record formal engineering acceptance.',
                },
            },
        },
        governance: {
            eyebrow: 'Enterprise Foundation',
            title: 'Designed for security, clarity, and bilingual operations',
            subtitle:
                'Built on a unified Laravel and Vue architecture supporting both English and Arabic operational teams from day one.',
            points: {
                isolation: {
                    title: 'Organization & Role Isolation',
                    description:
                        'Scoped access controls ensure teams only view and manage authorized operational units.',
                },
                bilingual: {
                    title: 'Native RTL & LTR Experience',
                    description:
                        'Seamless switching between English and Arabic with synchronized server and client localization.',
                },
                theme: {
                    title: 'Enterprise Presentation & Workspace Modes',
                    description:
                        'Clean Light Enterprise public presentation paired with configurable Light, Dark, and System workspace themes.',
                },
            },
            ctaTitle: 'Ready to explore the ITCMS workspace?',
            ctaSubtitle:
                'Sign in with your organizational credentials or launch the interactive role-based MVP preview.',
            ctaPrimary: 'Sign in',
            ctaSecondary: 'Register Company',
            ctaDemo: 'Open Interactive Demo',
            ctaDashboard: 'Go to Dashboard',
        },
        footer: {
            description:
                'Internal Telecom Contractor Management System — unified contractor governance, field coordination, and SLA oversight.',
            copyright: '© {year} ITCMS. Internal Telecom Operations Platform.',
            platformLinks: 'Platform',
            accessLinks: 'Access',
        },
    },
    auth: {
        backToLanding: 'Back to ITCMS Overview',
        previewRolesCta: 'Or preview interactive role dashboards without signing in',
        login: {
            metaTitle: 'Sign in',
            title: 'Sign in to ITCMS',
            description:
                'Enter your organizational credentials to access your telecom contractor workspace.',
            emailLabel: 'Work Email Address',
            emailPlaceholder: 'name@company.com',
            passwordLabel: 'Password',
            passwordPlaceholder: 'Enter your password',
            forgotPassword: 'Forgot password?',
            rememberMe: 'Keep me signed in',
            submit: 'Sign in to Workspace',
            noAccount: 'Onboarding a new contractor company?',
            registerLink: 'Register your company',
            roleNoteTitle: 'Role-Scoped Access',
            roleNoteBody:
                'Your workspace automatically loads Company Admin, Follow-up, or Technician views based on your assigned organizational role.',
        },
        register: {
            metaTitle: 'Company Registration',
            title: 'Register Contractor Company',
            description:
                'Submit your telecom contracting company profile and create the primary Company Admin account.',
            companySectionTitle: 'Company Information',
            adminSectionTitle: 'Primary Company Admin Account',
            companyNameLabel: 'Company Name',
            companyNamePlaceholder: 'e.g. Horizon Telecom Contracting Co.',
            registrationNumberLabel: 'Commercial Registration (CR)',
            registrationNumberPlaceholder: 'CR-1010XXXXXX',
            specialtyLabel: 'Primary Telecom Scope',
            specialtyOptions: {
                fiber: 'Fiber Optics & FTTH Rollout',
                ran: '5G / RAN & Microwave',
                power: 'Site Power & Hybrid Systems',
                multi: 'Full Turnkey Telecom Infrastructure',
            },
            regionLabel: 'Operating Region',
            regionOptions: {
                central: 'Central Zone',
                eastern: 'Eastern Zone',
                western: 'Western Zone',
                national: 'National Coverage',
            },
            phoneLabel: 'Operations Phone',
            phonePlaceholder: '+966 11 XXX XXXX',
            adminNameLabel: 'Administrator Full Name',
            adminNamePlaceholder: 'Full name of authorized admin',
            emailLabel: 'Corporate Email Address',
            emailPlaceholder: 'admin@company.com',
            passwordLabel: 'Password',
            passwordPlaceholder: 'Create a strong password',
            confirmPasswordLabel: 'Confirm Password',
            confirmPasswordPlaceholder: 'Re-enter password',
            termsNote:
                'Account creation uses standard authentication while company onboarding details are prepared for compliance review.',
            submit: 'Register Company & Admin Account',
            alreadyRegistered: 'Already registered with ITCMS?',
            loginLink: 'Sign in instead',
        },
    },
    adminDashboard: {
        metaTitle: 'Company Admin Dashboard',
        eyebrow: 'Company Administration',
        title: 'Contractor Organization Control',
        subtitle:
            'Manage company compliance credentials, internal personnel, active telecom work orders, and operational reporting.',
        sections: {
            overview: 'Overview',
            company: 'Company Info',
            employees: 'Employees',
            workOrders: 'Work Orders',
            activity: 'Activity',
            reports: 'Reports',
        },
        kpis: {
            activeEmployees: 'Active Personnel',
            activeEmployeesMeta: '4 field-cleared specialists',
            openWorkOrders: 'Active Work Orders',
            openWorkOrdersMeta: '2 requiring urgent attention',
            slaCompliance: 'SLA Adherence',
            slaComplianceMeta: 'Rolling 30-day average',
            hseRating: 'HSE Safety Score',
            hseRatingMeta: 'Verified audit standing',
        },
        companyCard: {
            title: 'Company Profile & Compliance',
            description:
                'Registered telecom contractor entity details and active operational clearances.',
            editButton: 'Update Company Info',
            dialogTitle: 'Edit Company Information',
            dialogDescription:
                'Update preview organization details. Changes remain local in this MVP preview.',
            fields: {
                legalName: 'Legal Entity Name',
                registrationNumber: 'Commercial Registration',
                telecomLicense: 'Telecom License ID',
                classification: 'Classification',
                region: 'Authorized Zones',
                contactEmail: 'Operations Email',
                contactPhone: 'Operations Phone',
                insuranceValid: 'Insurance Valid Until',
                contractSince: 'Active Contract Since',
            },
        },
        employees: {
            title: 'Employee & Clearance Directory',
            description:
                'Manage company administrators, follow-up coordinators, and field engineering staff.',
            addButton: 'Add Employee',
            searchPlaceholder: 'Search by name, role, or email...',
            statusFilter: 'Filter by status',
            dialogTitle: 'Add Company Employee',
            dialogDescription:
                'Add a staff member to the local preview directory.',
            columns: {
                employee: 'Employee',
                role: 'Role & Department',
                region: 'Zone',
                assignments: 'Assignments',
                clearance: 'Clearance Valid',
                status: 'Status',
            },
            form: {
                name: 'Full Name',
                roleTitle: 'Job Title',
                department: 'Department',
                email: 'Work Email',
                phone: 'Phone Number',
                region: 'Assigned Region',
                status: 'Initial Status',
            },
        },
        workOrders: {
            title: 'Work Orders Overview',
            description:
                'Organization-wide visibility into assigned, active, and pending-review telecom site packages.',
            createButton: 'New Work Order',
            searchPlaceholder: 'Search code, site, or title...',
            statusFilter: 'Status',
            categoryFilter: 'Discipline',
            dialogTitle: 'Create Work Order (Preview)',
            dialogDescription:
                'Create a new telecom work order in local preview state.',
            columns: {
                code: 'Order ID',
                title: 'Work Package & Site',
                category: 'Scope',
                technician: 'Assigned Crew',
                priority: 'Priority',
                progress: 'Progress',
                status: 'Status',
            },
            form: {
                title: 'Work Order Title',
                siteCode: 'Site Code',
                siteLocation: 'Site Location',
                category: 'Discipline',
                priority: 'Priority',
                dueDate: 'Target Due Date',
                description: 'Scope Summary',
            },
        },
        activity: {
            title: 'Operational Activity Log',
            description:
                'Recent dispatch updates, safety renewals, and field submission milestones.',
        },
        reports: {
            title: 'Compliance & SLA Reports',
            description:
                'Operational performance dossiers and quarterly contractor audit summaries.',
            previewButton: 'Inspect Summary',
            dialogTitle: 'Report Executive Summary',
            totalOrdersLabel: 'Work Orders Covered',
            onTimeLabel: 'On-Time Delivery',
            complianceLabel: 'Compliance Index',
        },
    },
    followUpDashboard: {
        metaTitle: 'Follow-up Operations Dashboard',
        eyebrow: 'Follow-up & Quality Desk',
        title: 'Dispatch, Review & Progress Monitoring',
        subtitle:
            'Coordinate assigned field work orders, supervise technician readiness, inspect evidence, and process pending approvals.',
        sections: {
            overview: 'Overview',
            assignedOrders: 'Assigned Orders',
            technicians: 'Technicians',
            review: 'Order Review',
            approvals: 'Pending Approvals',
            progress: 'Progress Monitor',
        },
        kpis: {
            assignedActive: 'Assigned & Active',
            assignedActiveMeta: 'Across 2 operational zones',
            pendingApprovals: 'Pending Approvals',
            pendingApprovalsMeta: 'Awaiting coordinator sign-off',
            availableTechs: 'Technicians Active',
            availableTechsMeta: '100% HSE certified',
            slaAtRisk: 'SLA Window < 12h',
            slaAtRiskMeta: 'Prioritized for follow-up',
        },
        assignedOrders: {
            title: 'Assigned Work Orders Queue',
            description:
                'Filter work packages, reassign field technicians, and inspect real-time SLA windows.',
            reassignButton: 'Reassign Tech',
            inspectButton: 'Review Package',
            reassignDialogTitle: 'Assign Field Technician',
            reassignDialogDescription:
                'Select an available technician for this work order (local preview).',
            selectTechnician: 'Select Technician',
        },
        technicians: {
            title: 'Technician Management Roster',
            description:
                'Monitor field technician availability, safety clearance, workload, and SLA performance.',
            searchPlaceholder: 'Search technician or specialty...',
            availabilityFilter: 'Availability',
            toggleStatus: 'Cycle Availability',
            activeJobs: 'Active Jobs',
            completedJobs: 'Completed',
            slaScore: 'SLA Score',
            certified: 'HSE Certified',
        },
        review: {
            title: 'Work Order Review Workspace',
            description:
                'Select an active work order to verify checklist completion, field readings, and coordinator notes.',
            selectPrompt: 'Select a work order to inspect',
            checklistTitle: 'Verification Checklist',
            fieldNotesTitle: 'Latest Field Notes',
            coordinatorNoteLabel: 'Coordinator Review Note',
            coordinatorNotePlaceholder:
                'Add inspection remarks or revision instructions...',
            approveAction: 'Approve & Sign Off',
            revisionAction: 'Request Revision',
        },
        approvals: {
            title: 'Pending Completion Approvals',
            description:
                'Submissions awaiting coordinator sign-off after field completion and evidence upload.',
            evidencePhotos: 'Photos',
            checklistScore: 'Checklist',
            approve: 'Approve',
            reject: 'Return for Revision',
            emptyState: 'All pending submissions have been reviewed.',
        },
        progress: {
            title: 'Work Progress Monitoring',
            description:
                'Live completion milestones and remaining SLA time across regional field deployments.',
            slaRemaining: '{hours}h SLA left',
            slaClosed: 'Closed / Verified',
        },
    },
    technicianDashboard: {
        metaTitle: 'Technician Field Dashboard',
        eyebrow: 'Field Operations',
        title: 'Assigned Tasks & Field Submissions',
        subtitle:
            'Review assigned telecom work orders, update task progress, verify safety checklists, and submit completion evidence.',
        sections: {
            assigned: 'My Work Orders',
            details: 'Order Details',
            status: 'Task Status',
            submit: 'Submit Work',
            history: 'Work History',
        },
        kpis: {
            assignedCount: 'Active Assignments',
            assignedCountMeta: 'In your current dispatch queue',
            inProgressCount: 'In Progress / Revision',
            inProgressCountMeta: '1 revision note needs attention',
            completedCount: 'Completed Jobs',
            completedCountMeta: 'Verified this quarter',
            slaRating: 'Personal SLA Score',
            slaRatingMeta: 'Based on on-time handovers',
        },
        assignedList: {
            title: 'Assigned Work Orders',
            description:
                'Select any work order to inspect technical scope, update progress, or submit field evidence.',
            searchPlaceholder: 'Search assigned site or code...',
            openDetails: 'Open Details',
            dueLabel: 'Due',
        },
        details: {
            title: 'Work Order Technical Details',
            description:
                'Full site specifications, supervisor contact, and mandatory field checklist.',
            siteCode: 'Site Code',
            location: 'Location',
            supervisor: 'Follow-up Coordinator',
            dueDate: 'Target Due Date',
            progressLabel: 'Completion Progress',
            checklistTitle: 'Mandatory Safety & Technical Checklist',
            checklistHint:
                'Toggle checklist items interactively to reflect on-site completion.',
        },
        taskStatus: {
            title: 'Task Execution Status',
            description:
                'Update current field status and log operational progress for the selected work order.',
            currentStatus: 'Current Status',
            markInProgress: 'Start / Mark In Progress',
            markReadyForReview: 'Mark Ready for Review',
            progressSlider: 'Progress Percentage',
            notesLabel: 'Field Execution Note',
            notesPlaceholder:
                'Describe cable tests, equipment serials, or site access status...',
            updateButton: 'Update Task Status',
        },
        submission: {
            title: 'Work Completion Submission',
            description:
                'Attach test measurements, evidence photo count, and handover notes for coordinator approval.',
            workOrderSelect: 'Target Work Order',
            testReadingLabel: 'Primary Technical Reading (OTDR / VSWR / Power)',
            testReadingPlaceholder: 'e.g. Avg splice loss 0.04 dB / VSWR 1.15',
            photosCountLabel: 'Site Evidence Photos Attached',
            notesLabel: 'Handover Summary & Remarks',
            notesPlaceholder:
                'Summarize completed scope and confirm site left clean and locked...',
            confirmSafety:
                'I confirm all HSE lockout/tagout and site safety protocols were followed.',
            submitButton: 'Submit Completion Package',
        },
        history: {
            title: 'Submitted Work History',
            description:
                'Log of previously submitted completion packages and coordinator verification outcomes.',
            submittedOn: 'Submitted',
            evidenceCount: '{count} attachments',
        },
    },
};

export type MessageSchema = typeof en;

export default en;
