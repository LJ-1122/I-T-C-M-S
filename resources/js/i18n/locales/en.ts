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
        copy: 'Copy',
        copied: 'Copied',
        edit: 'Edit',
        delete: 'Delete',
        choose: 'Choose',
        pages: 'Pages',
        previous: 'Previous',
        next: 'Next',
        pageOf: 'Page {page} of {pages}',
        toggleSidebar: 'Show or hide the menu',
        breadcrumb: 'You are here',
        back: 'Back',
        confirm: 'Confirm',
        somethingWrong: 'Something went wrong',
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
        company: 'Your company',
        workOrders: 'Work orders',
        staff: 'Staff',
        teams: 'Teams',
        jobTypes: 'Job types',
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
        whatsappLink: 'Ask for a link on WhatsApp',
        whatsappMessage:
            'Hello, I would like an invitation link to register my company on TickLink.',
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
            text: 'Registration is by invitation. Get a link from the TickLink team, then register your company and add your staff.',
            haveInvitation: 'I have an invitation',
        },
    },
    auth: {
        newPassword: 'New password',
        confirmNewPassword: 'Repeat the new password',
        passwordHint:
            'Use 15 characters or more. A short sentence is easy to remember.',
        showPassword: 'Show password',
        hidePassword: 'Hide password',
        confirmPassword: {
            title: 'Confirm your password',
            description:
                'This page is protected. Enter your password to open it.',
            submit: 'Confirm',
            passkey: 'Confirm with a passkey',
            separator: 'Or use your password',
        },
        temporaryPassword: {
            title: 'Choose your password',
            description:
                'You signed in with a temporary password. Choose your own to continue.',
        },
        forgotPassword: {
            title: 'Forgot your password?',
            description: 'Enter your email address to receive a reset link.',
            askDescription: 'Someone you know can let you back in.',
            submit: 'Send the link',
            googleHint:
                'Did you connect your Google account? Sign in with it, without a password.',
            staffHint:
                'Follow-up or technician? Your Company Admin can give you a new temporary password right away.',
            adminHint: 'Company Admin? Contact the TickLink team.',
            whatsappLink: 'Contact us on WhatsApp',
            whatsappMessage: 'Hello, I cannot sign in to TickLink.',
            back: 'Back to sign-in',
        },
        resetPassword: {
            title: 'Choose a new password',
            description: 'After this, sign in with the new password.',
            submit: 'Save the password',
        },
        twoFactor: {
            title: 'Enter your code',
            description: 'Open your authenticator app and enter the 6 digits.',
            useRecovery: 'Use a recovery code instead',
            recoveryTitle: 'Recovery code',
            recoveryDescription:
                'Enter one of the recovery codes that you saved when you turned on two-step sign-in.',
            useCode: 'Use the app code instead',
            submit: 'Continue',
        },
        verifyEmail: {
            title: 'Verify your email',
            description: 'Open the link that we sent to your email address.',
            sent: 'A new link was sent to your email address.',
            resend: 'Send the link again',
        },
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
            google: 'Sign in with Google',
            noAccount: 'Registering a new company?',
            registerLink: 'Register your company',
        },
        passkey: {
            signIn: 'Sign in with a passkey',
            loading: 'Checking your passkey...',
            failed: 'The passkey did not work. Try again or use your password.',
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
                'Open the invitation link you received from the TickLink team, or enter the code from it.',
            invitedNotice:
                'You are invited to register your company on TickLink.',
            invitedEmailHint:
                'This email comes from your invitation and cannot be changed.',
            invalidLinkTitle: 'This invitation link does not work',
            invalidLinkDescription:
                'It has expired or was already used. Ask the TickLink team for a new link.',
            backHome: 'Back to home',
            companySectionTitle: 'Company Information',
            companyNameLabel: 'Company Name',
            companyNamePlaceholder: 'e.g. Horizon Telecom Contracting Co.',
            legalNameLabel: 'Legal Company Name',
            legalNamePlaceholder: 'As shown on the commercial registration',
            companyEmailLabel: 'Company Email',
            companyEmailPlaceholder: "info{'@'}company.com",
            companyPhoneLabel: 'Company Phone',
            companyPhonePlaceholder: '+962 7X XXX XXXX',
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
    settings: {
        appearance: {
            title: 'Appearance',
            description: 'Choose how TickLink looks on this device',
        },
        profile: {
            title: 'Profile',
            description: 'Your name as the rest of the company sees it',
            name: 'Full name',
            emailHint:
                'You sign in with this email, so it cannot be changed here.',
            unverified: 'Your email address is not verified yet.',
        },
        security: {
            title: 'Security',
            passwordTitle: 'Change password',
            passwordDescription:
                'Changing it signs you out on your other devices',
            currentPassword: 'Current password',
        },
        google: {
            title: 'Google account',
            description:
                'Connect your own Google account once, then sign in with it instead of a password',
            connect: 'Continue with Google',
            connected: 'Your Google account is connected.',
            disconnect: 'Disconnect',
        },
        twoFactor: {
            title: 'Two-step sign-in',
            description: 'A second check after your password',
            disabledHint:
                'When it is on, signing in also asks for a 6-digit code from an authenticator app on your phone.',
            enabledHint:
                'It is on. Signing in asks for a code from your authenticator app.',
            enable: 'Turn on two-step sign-in',
            disable: 'Turn it off',
            continueSetup: 'Continue setup',
            enabledTitle: 'Two-step sign-in is on',
            setupDescription:
                'Scan the picture with your authenticator app, or enter the key in it.',
            manualKey: 'Or enter this key in the app',
            verifyTitle: 'Enter the code',
            verifyDescription: 'Enter the 6 digits that the app shows.',
            loadFailed:
                'This could not be loaded. Refresh the page and try again.',
        },
        recoveryCodes: {
            title: 'Recovery codes',
            description:
                'Use one of them if you lose your phone. Keep them in a safe place.',
            show: 'Show the codes',
            hide: 'Hide the codes',
            regenerate: 'Create new codes',
            hint: 'Each code works once. Creating new codes stops the old ones.',
        },
        passkeys: {
            title: 'Passkeys',
            description:
                'Sign in with your fingerprint, face or device PIN instead of a password',
            empty: 'No passkeys yet',
            emptyHint: 'Add one to sign in without a password.',
            add: 'Add a passkey',
            name: 'Passkey name',
            nameHint: 'A name helps you recognize it later.',
            added: 'Added {time}',
            lastUsed: 'Last used {time}',
            remove: 'Remove passkey',
            removeQuestion:
                'Remove "{name}"? You will no longer be able to sign in with it.',
            unsupported: 'This browser does not support passkeys.',
            failed: 'The passkey was not added. Try again.',
        },
    },
    platform: {
        eyebrow: 'Platform owner',
        title: 'Platform panel',
        subtitle:
            'Invite companies and see who has registered. The data inside each company stays private to it.',
        login: {
            title: 'Platform sign-in',
            description: 'Only for the people who run TickLink.',
            submit: 'Continue',
        },
        twoFactor: {
            title: 'Enter your code',
            description: 'Open your authenticator app and enter the 6 digits.',
            setupTitle: 'Connect your phone',
            setupDescription:
                'Scan the picture with an authenticator app, such as Google Authenticator, then enter the 6 digits that it shows.',
            qrCode: 'QR code for the authenticator app',
            keyHint: 'Cannot scan it? Enter this key in the app instead.',
            key: 'Setup key',
            code: '6-digit code',
            submit: 'Sign in',
        },
        invitations: {
            newTitle: 'Invite a company',
            newDescription:
                'Check the email with the company first: the account is created with it.',
            email: 'Email of the Company Admin',
            create: 'Create link',
            ready: 'The link for {email} is ready. Copy it now: it is shown only once.',
            link: 'Invitation link',
            sendWhatsapp: 'Send on WhatsApp',
            whatsappMessage:
                'Hello, this is your link to register your company on TickLink. It works once and lasts 7 days: {link}',
            title: 'Invitations',
            empty: 'No invitations yet.',
            until: 'Until {date}',
            stop: 'Stop',
            stopFor: 'Stop the link for {email}',
            status: {
                waiting: 'Waiting',
                used: 'Used',
                expired: 'Ended',
            },
        },
        companies: {
            title: 'Companies',
            emptyTitle: 'No companies yet',
            emptyDescription:
                'A company appears here once it registers from its link.',
            registered: 'Registered {date}',
            users: 'Users: {count}',
            workOrders: 'Work orders: {total} ({open} open)',
            newPassword: 'New password',
            newPasswordFor: 'New password for the Company Admin of {company}',
            newPasswordDescription:
                'The Company Admin of {company} gets a temporary password for 3 days, shown only once. They are signed out everywhere, and their two-step sign-in, passkeys and Google connection are removed. This password opens all the data of the company, so make sure that the Company Admin is really the one asking.',
            codeHint:
                'From your authenticator app. If you have just used a code, wait for the next one.',
            tooManyCodes:
                'Too many tries. Wait a while, then try again. It can take up to an hour.',
        },
    },
    staff: {
        title: 'Staff',
        subtitle: 'The Follow-up and technician accounts of your company.',
        add: 'Add a person',
        addDescription:
            'You get a temporary password to give them. They choose their own at the first sign-in.',
        edit: 'Edit the account',
        editFor: 'Edit {name}',
        emptyTitle: 'No staff yet',
        emptyDescription:
            'Add your Follow-up people and technicians. They sign in with the email and the password you give them.',
        emailHint: 'They sign in with this email.',
        role: 'Role',
        noTeam: 'No team',
        followUpNoTeam: 'No team: sees no work orders',
        followUpHint:
            'A Follow-up sees only the work orders of the team they lead. After you save, open Teams and choose them as the Follow-up of a team.',
        openTeams: 'Open Teams',
        temporaryPassword: 'Temporary password',
        passwordReady:
            'The temporary password of {name} is ready. Copy it now: it is shown only once, and works for 3 days.',
        whatsappMessage:
            'Hello, this is your TickLink account.\nLink: {link}\nEmail: {email}\nTemporary password: {password}\nYou will choose your own password when you sign in.',
        reset: 'New temporary password',
        resetFor: 'New temporary password for {name}',
        resetDescription:
            'The current password of {name} stops working, and they are signed out everywhere. Their two-step sign-in, passkeys and Google connection are removed too.',
        password: {
            temporary: 'Has not signed in yet',
            expired: 'Temporary password ended',
        },
    },
    teams: {
        title: 'Teams',
        subtitle: 'A team is one Follow-up and their technicians.',
        add: 'New team',
        edit: 'Edit the team',
        editFor: 'Edit {name}',
        delete: 'Delete the team',
        deleteFor: 'Delete {name}',
        deleteQuestion: 'Delete "{name}"?',
        name: 'Team name',
        formDescription:
            'The Follow-up assigns and reviews the work of these technicians.',
        technicians: 'Technicians',
        noTechnicians: 'No technicians yet',
        nowIn: 'Now in {team}',
        emptyTitle: 'No teams yet',
        emptyDescription:
            'Create a team so that work orders have someone to do them.',
        needFollowUp: 'Every team needs a Follow-up. Add one in Staff first.',
    },
    jobTypes: {
        title: 'Job types',
        subtitle:
            'The kinds of work that your company does. Every work order has one.',
        add: 'New job type',
        name: 'Name',
        example:
            'For example: Fiber installation, Router replacement, Tower maintenance.',
        rename: 'Rename the job type',
        renameFor: 'Rename {name}',
        delete: 'Delete the job type',
        deleteFor: 'Delete {name}',
        used: 'Work orders: {count}',
        emptyTitle: 'No job types yet',
        emptyDescription:
            'Add the kinds of work that your company does, such as fiber installation.',
    },
    workOrders: {
        title: 'Work orders',
        subtitle: 'Every job, from the first request to the approval.',
        add: 'New work order',
        editTitle: 'Edit work order #{number}',
        formSubtitle: 'The technician sees these details on the phone.',
        titleExample: 'For example: Replace the router at the main office',
        searchPlaceholder: 'Number, title, customer or address',
        statusFilter: 'Filter by status',
        emptyTitle: 'No work orders yet',
        emptyDescription: 'They appear here as soon as they are created.',
        setupTitle: 'Your company is not ready for work orders yet',
        setupDescription:
            'Every work order needs a job type and a team. The dashboard shows what is missing.',
        setupFollowUp: 'Your Company Admin must add the job types first.',
        setupLink: 'See the steps',
        noMatch: 'Try another word or another status.',
        team: 'Team',
        customer: 'Customer',
        details: 'Details',
        createdAt: 'Created',
        noTechnician: 'No technician yet',
        late: 'Late',
        assignLater: 'Assign later',
        seeAll: 'See all {count}',
        toReview: 'Waiting for your review',
        unassigned: 'Need a technician',
        nothingWaiting: 'Nothing is waiting for you',
        nothingWaitingHint:
            'Work to review and work without a technician will appear here.',
        status: {
            new: 'New',
            assigned: 'Assigned',
            in_progress: 'In progress',
            submitted: 'To review',
            returned: 'Returned',
            approved: 'Approved',
            cancelled: 'Cancelled',
        },
        fields: {
            title: 'Title',
            description: 'Description',
            job_type_id: 'Job type',
            customer_name: 'Customer name',
            customer_phone: 'Customer phone',
            address: 'Address',
            scheduled_for: 'Date',
            team_id: 'Team',
        },
        assign: 'Assign',
        reassign: 'Change technician',
        moveTeam: 'Move to this team',
        moveFirst:
            'The work order moves to this team first. Then you choose its technician.',
        noOtherTechnician: 'This team has no other technician.',
        reassignWarning:
            'What the current technician has not submitted stays in the history. The new technician starts again.',
        start: 'Start work',
        startHint:
            'Press Start when you begin. Then you can add photos and notes.',
        yourWork: 'Your work',
        photos: 'Photos',
        addPhotos: 'Add photos',
        uploading: 'Sending {done} of {total}',
        photoFailed:
            'The photo was not sent. Check your connection and try again.',
        photoNumber: 'Photo {number}',
        deletePhoto: 'Delete photo {number}',
        notes: 'Notes',
        notesHint: 'What you did, and anything the office should know.',
        submit: 'Send for review',
        returnedBecause: 'Returned to you because:',
        submission: 'Submission {number}',
        abandoned: 'Work that was not sent',
        reason: 'Reason',
        history: 'History',
        to: 'to',
        events: {
            created: 'Created',
            assigned: 'Assigned',
            reassigned: 'Technician changed',
            team_changed: 'Team changed',
            edited: 'Details edited',
            started: 'Work started',
            submitted: 'Sent for review',
            approved: 'Approved',
            returned: 'Returned',
            cancelled: 'Cancelled',
        },
        decisions: {
            approve: {
                title: 'Approve this work?',
                description: 'This closes the work order. It cannot be undone.',
                confirm: 'Approve',
            },
            return: {
                title: 'Return to the technician',
                description:
                    'The technician sees your reason and sends the work again.',
                confirm: 'Return',
            },
            cancel: {
                title: 'Cancel this work order?',
                description:
                    'This closes it for good. The history keeps your reason.',
                confirm: 'Cancel the work order',
            },
        },
    },
    adminDashboard: {
        metaTitle: 'Dashboard',
        eyebrow: 'Your company',
        title: 'Dashboard',
        subtitle: 'The work of all your teams.',
        hello: 'Hello, {name}',
        summary:
            '{new} new work orders need a technician, and {submitted} are waiting for review.',
        assignNow: 'Assign work orders',
        overview: 'Work orders overview',
        overviewTotal: '{count} in total',
        setup: {
            title: 'Get your company ready',
            description: 'Four steps, in this order.',
            done: 'Done',
            open: 'Open',
            jobTypes: {
                title: 'Add your job types',
                hint: 'Such as fiber installation or router replacement.',
            },
            staff: {
                title: 'Add your people',
                hint: 'At least one Follow-up and one technician.',
            },
            teams: {
                title: 'Create a team',
                hint: 'One Follow-up with their technicians.',
            },
            workOrder: {
                title: 'Create your first work order',
                hint: 'Then assign it to a technician.',
            },
            google: 'Optional: connect your Google account, so that a forgotten password does not lock you out.',
            googleLink: 'Open Security',
        },
    },
    followUpDashboard: {
        metaTitle: 'Dashboard',
        eyebrow: 'Follow-up',
        title: 'Dashboard',
        subtitle:
            'Assign the work of your team, then review what the technicians send.',
        noTeamTitle: 'You do not lead a team yet',
        noTeamDescription:
            'Ask your Company Admin to add you to a team. Its work orders will appear here.',
        summaryLead: 'Waiting for you:',
        summaryReview: '{count} to review',
        summaryAssign: '{count} need a technician',
        summaryEmpty: 'Nothing is waiting for you right now.',
        openQueue: 'Open review queue',
        teamStatus: 'Team status',
        teamTotal: '{count} work orders',
        table: {
            technician: 'Technician',
            status: 'Status',
            review: 'Review',
            assign: 'Assign',
        },
    },
    technicianDashboard: {
        metaTitle: 'My work',
        eyebrow: 'Technician',
        title: 'My work',
        subtitle:
            'Open a work order to see the address, start, and send photos.',
        returned: 'Returned to you',
        inProgress: 'In progress',
        assigned: 'Next',
        emptyTitle: 'No work for you now',
        emptyDescription:
            'New work orders appear here when they are assigned to you.',
        summaryLead: 'Your work now:',
        summaryReturned: '{count} to fix',
        summaryInProgress: '{count} in progress',
        summaryAssigned: '{count} to start',
        summaryEmpty: 'Nothing is waiting for you right now.',
        fixHint:
            'These came back from the office. Open one to read the reason, fix it and send it again.',
    },
};

export type MessageSchema = typeof en;

export default en;
