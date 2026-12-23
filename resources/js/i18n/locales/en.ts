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
        quickLinks: 'Portal',
        dashboard: 'Dashboard',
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
        toggle: 'Switch between light and dark',
    },
    landing: {
        metaTitle: 'Work orders for telecom contractors',
        title: 'Follow every work order from the office to approval',
        description:
            'TickLink is for telecom contracting companies. The office assigns the work, technicians send notes and photos from the site, and the office approves the result.',
        whatsappLink: 'Ask for a code on WhatsApp',
        whatsappMessage:
            'Hello, I would like an invitation code to register my company on TickLink.',
        copyright: '© {year} TickLink.',
        footerNav: 'Page sections',
        nav: {
            howItWorks: 'How it works',
            about: 'About',
            contact: 'Contact',
            signIn: 'Sign in',
            register: 'Register company',
            openDashboard: 'Open dashboard',
        },
        workflow: {
            title: 'How a work order moves',
            run: 'Run the example',
            stop: 'Stop',
            hint: 'Follow one work order through every step.',
            status: {
                new: 'New',
                assigned: 'Assigned',
                submitted: 'Submitted',
                returned: 'Returned with a reason',
                approved: 'Approved',
            },
            actions: {
                create: 'Creates the work order',
                assign: 'Assigns a technician',
                work: 'Sends notes and photos',
                review: 'Approves it or returns it',
                approved: 'The work order is complete',
            },
            steps: {
                created:
                    'The admin creates a work order: install a fiber line.',
                assigned: 'The follow-up desk assigns it to a technician.',
                working:
                    'The technician does the work on site and takes photos.',
                submitted: 'The follow-up desk reviews the notes and photos.',
                returned: 'One photo is not clear, so the work goes back.',
                resubmitted:
                    'The technician sends a new photo for another review.',
                approved: 'Approved. The work order is complete.',
            },
        },
        roles: {
            company_admin:
                'Adds the staff and the teams, creates work orders for any team, and sees all the work in the company.',
            follow_up:
                'Leads one team: assigns its technicians, reviews what they send, and approves the work or returns it with a reason.',
            technician:
                'Sees only the work assigned to them, and sends notes and photos from the phone.',
        },
        about: {
            title: 'About TickLink',
            text: 'TickLink is a work order app for telecom contracting companies. Each work order keeps its status, notes and photos in one place, from the day it is created until it is approved.',
            facts: {
                isolation: {
                    title: "Each company's data is separate",
                    text: "No company can see another company's work, staff or photos.",
                },
                visibility: {
                    title: 'Everyone sees their own part',
                    text: 'Technicians see their work, the follow-up desk sees its team, and the admin sees the whole company.',
                },
                history: {
                    title: 'Every step is recorded',
                    text: 'Who assigned the work, who sent it, who returned or approved it, and when.',
                },
                phone: {
                    title: "Works in the phone's browser",
                    text: 'Nothing to install, in Arabic and English.',
                },
            },
        },
        contact: {
            title: 'Register your company',
            text: 'Registration is by invitation. Get a code from the TickLink team, then register your company and add your staff.',
            haveCode: 'I have a code',
        },
    },
    auth: {
        login: {
            metaTitle: 'Sign in',
            title: 'Sign in to TickLink',
            description: 'Enter your email address and password.',
            emailLabel: 'Email address',
            emailPlaceholder: "name{'@'}company.com",
            passwordLabel: 'Password',
            passwordPlaceholder: 'Password',
            forgotPassword: 'Forgot your password?',
            rememberMe: 'Remember me',
            submit: 'Sign in',
            noAccount: 'Registering a new company?',
            registerLink: 'Register your company',
        },
        passkey: {
            signIn: 'Sign in with a passkey',
            loading: 'Checking your passkey...',
            separator: 'Or continue with email',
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
