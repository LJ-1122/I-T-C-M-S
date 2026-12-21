const en = {
    common: {
        appName: 'TickLink',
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
        noDataTitle: 'No data yet',
        noDataDescription: 'Information will appear here once it is added.',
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
    },
    roles: {
        label: 'Active Role View',
        switchRole: 'Switch Workspace Role',
        company_admin: {
            name: 'Company Admin',
            short: 'Admin',
            description:
                'Organization governance, staff, work orders & reports',
        },
        follow_up: {
            name: 'Follow-up Desk',
            short: 'Follow-up',
            description:
                'Dispatch coordination, technician monitoring & approvals',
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
    landing: {
        metaTitle: 'Work orders for telecom contractors',
        title: 'Work orders for telecom contracting companies',
        description:
            'TickLink follows each work order from creation to approval. The Company Admin and the Follow-up assign the work to field technicians, and the technicians submit their notes and photos for review.',
        registerHint:
            'Registering a company needs an invitation code from the TickLink team.',
        copyright: '© {year} TickLink.',
        nav: {
            signIn: 'Sign in',
            register: 'Register Company',
            openDashboard: 'Open Dashboard',
        },
    },
    auth: {
        login: {
            metaTitle: 'Sign in',
            title: 'Sign in to TickLink',
            description:
                'Enter your organizational credentials to access your telecom contractor workspace.',
            emailLabel: 'Work Email Address',
            emailPlaceholder: "name{'@'}company.com",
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
                'Registration is by invitation only. Create your company and its first Company Admin account.',
            optional: 'optional',
            invitationCodeLabel: 'Invitation Code',
            invitationCodePlaceholder: 'XXXX-XXXX-XXXX-XXXX-XXXX-XXXX',
            invitationCodeHint:
                'Enter the invitation code you received from the TickLink team.',
            companySectionTitle: 'Company Information',
            companyNameLabel: 'Company Name',
            companyNamePlaceholder: 'e.g. Horizon Telecom Contracting Co.',
            legalNameLabel: 'Legal Company Name',
            legalNamePlaceholder: 'As shown on the commercial registration',
            companyEmailLabel: 'Company Email',
            companyEmailPlaceholder: "info{'@'}company.com",
            companyPhoneLabel: 'Company Phone',
            companyPhonePlaceholder: '+966 11 XXX XXXX',
            adminSectionTitle: 'Company Admin Account',
            adminNameLabel: 'Administrator Full Name',
            adminNamePlaceholder: 'Full name of authorized admin',
            emailLabel: 'Administrator Email',
            emailPlaceholder: "admin{'@'}company.com",
            passwordLabel: 'Password',
            passwordPlaceholder: 'Create a strong password',
            confirmPasswordLabel: 'Confirm Password',
            confirmPasswordPlaceholder: 'Re-enter password',
            submit: 'Register Company & Admin Account',
            alreadyRegistered: 'Already registered with TickLink?',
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
    },
};

export type MessageSchema = typeof en;

export default en;
