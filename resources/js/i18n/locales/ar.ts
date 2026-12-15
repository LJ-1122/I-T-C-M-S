import type { MessageSchema } from './en';

const ar: MessageSchema = {
    common: {
        appName: 'ITCMS',
        appFullName: 'نظام إدارة مقاولي الاتصالات الداخلي',
        language: 'اللغة',
        switchLanguage: 'تبديل اللغة',
        close: 'إغلاق',
        navigationMenu: 'قائمة التنقل',
        search: 'بحث',
        searchPlaceholder: 'ابحث برقم أمر العمل أو الموقع أو الموظف...',
        all: 'الكل',
        actions: 'الإجراءات',
        save: 'حفظ',
        cancel: 'إلغاء',
        submit: 'إرسال',
        viewDetails: 'عرض التفاصيل',
        resetFilters: 'إعادة ضبط الفلاتر',
        noResults: 'لا توجد سجلات مطابقة للبحث.',
        demoBadge: 'بيانات عرض تفاعلية',
        demoNoticeTitle: 'وضع المعاينة المحلية للواجهة',
        demoNoticeDescription:
            'التعديلات في هذه الجلسة تحدث حالة المعاينة المحلية فقط ولا يتم حفظها في قاعدة البيانات بعد.',
        demoActionToast: 'تم تحديث المعاينة محلياً (لم يتم الحفظ في قاعدة البيانات)',
        languages: {
            en: 'English',
            ar: 'العربية',
        },
    },
    nav: {
        platform: 'مساحة العمل',
        roleWorkspaces: 'لوحات الأدوار',
        sections: 'أقسام اللوحة',
        quickLinks: 'البوابة',
        dashboard: 'نظرة عامة',
        publicHome: 'الصفحة الرئيسية',
        settings: 'الإعدادات',
        settingsDescription: 'إدارة ملفك الشخصي وإعدادات الحساب',
        profile: 'الملف الشخصي',
        security: 'الأمان',
        appearance: 'المظهر',
        logIn: 'تسجيل الدخول',
        register: 'تسجيل شركة',
        logOut: 'تسجيل الخروج',
        signInReal: 'تسجيل الدخول للحساب',
    },
    roles: {
        label: 'عرض الدور الحالي',
        switchRole: 'تبديل دور مساحة العمل',
        company_admin: {
            name: 'مدير الشركة',
            short: 'مدير الشركة',
            description: 'حوكمة المنشأة والموظفون وأوامر العمل والتقارير',
        },
        follow_up: {
            name: 'مكتب المتابعة',
            short: 'المتابعة',
            description: 'تنسيق التوجيه ومراقبة الفنيين والاعتمادات',
        },
        technician: {
            name: 'الفني الميداني',
            short: 'الفني',
            description: 'التنفيذ الميداني وقوائم الفحص والتسليم والسجل',
        },
    },
    appearance: {
        light: 'فاتح',
        dark: 'داكن',
        system: 'النظام',
    },
    statuses: {
        assigned: 'مُسند',
        in_progress: 'قيد التنفيذ',
        pending_review: 'بانتظار المراجعة',
        approved: 'معتمد',
        revision_requested: 'مطلوب تعديل',
        completed: 'مكتمل',
        active: 'نشط',
        on_leave: 'في إجازة',
        pending_clearance: 'بانتظار التصريح',
        available: 'متاح',
        dispatched: 'في طريقه للموقع',
        on_site: 'في الموقع',
        off_duty: 'خارج المناوبة',
        verified: 'موثق وممتثل',
        review: 'قيد المراجعة',
        published: 'منشور',
        draft: 'مسودة',
        pending: 'معلق',
        rejected: 'مُعاد للتعديل',
    },
    priorities: {
        critical: 'حرج',
        high: 'مرتفع',
        normal: 'عادي',
    },
    categories: {
        fiber: 'الألياف الضوئية',
        ran: 'شبكات 5G / RAN',
        power: 'أنظمة الطاقة',
        civil: 'الأبراج والأعمال المدنية',
    },
    landing: {
        metaTitle: 'حوكمة مقاولي الاتصالات والعمليات الميدانية',
        brandTagline: 'منصة عمليات الاتصالات',
        nav: {
            capabilities: 'القدرات',
            workflow: 'سير العمل',
            governance: 'الحوكمة',
            demoPreview: 'المعاينة التفاعلية',
            signIn: 'تسجيل الدخول',
            register: 'تسجيل شركة',
            openDashboard: 'فتح لوحة التحكم',
        },
        hero: {
            badge: 'إدارة عمليات الاتصالات الداخلية والرقابة على المقاولين',
            title: 'تحكم مؤسسي متكامل لمقاولي الاتصالات والمواقع ومستويات الخدمة.',
            subtitle:
                'يوحّد نظام ITCMS تأهيل الموردين، وتوجيه الفرق الميدانية، واعتماد المراحل التنفيذية، ومتابعة الامتثال عبر فرق البنية التحتية للاتصالات.',
            primaryCtaAuthenticated: 'الانتقال إلى لوحة التحكم',
            primaryCtaGuest: 'تسجيل الدخول إلى المنصة',
            secondaryCta: 'استعراض المعاينة التفاعلية',
            highlights: {
                compliance: 'دخول المواقع وفق الامتثال',
                bilingual: 'دعم كامل للعربية والإنجليزية (RTL/LTR)',
                governance: 'حوكمة صلاحيات متعددة المستويات',
            },
        },
        preview: {
            headerTitle: 'نظرة عامة على مركز العمليات',
            headerSubtitle: 'نموذج توضيحي لواجهة العمل',
            statusBadge: 'عرض توضيحي',
            metrics: {
                activeContractors: {
                    label: 'المقاولون المؤهلون',
                    value: '48',
                    meta: 'نسبة امتثال نشط 96%',
                },
                openWorkOrders: {
                    label: 'أوامر العمل الميدانية',
                    value: '134',
                    meta: 'توسعات الألياف والشبكات',
                },
                slaAdherence: {
                    label: 'الالتزام بمستوى الخدمة',
                    value: '98.4%',
                    meta: 'خلال آخر 30 يوماً',
                },
            },
            workstreamsTitle: 'قائمة التنفيذ الإقليمية',
            workstreams: {
                fiber: {
                    title: 'توسعة حلقة الألياف الضوئية — المنطقة ب',
                    contractor: 'شركة الأفق للأعمال المدنية للاتصالات',
                    status: 'جاهز للفحص',
                },
                ran: {
                    title: 'ترقية موقع 5G الرئيسي — القطاع 14',
                    contractor: 'النور لهندسة الترددات اللاسلكية',
                    status: 'قيد التنفيذ',
                },
                power: {
                    title: 'تدقيق وحدات الطاقة والنسخ الاحتياطي — المركز 07',
                    contractor: 'غريد بالس للخدمات الميدانية',
                    status: 'معتمد',
                },
            },
        },
        capabilities: {
            eyebrow: 'القدرات الأساسية',
            title: 'مصمم لفرق هندسة الاتصالات والمشتريات الداخلية',
            subtitle:
                'استبدل الجداول المتفرقة والمراسلات المبعثرة بأساس تشغيلي موحد وقابل للتدقيق.',
            items: {
                onboarding: {
                    title: 'تأهيل المقاولين والامتثال',
                    description:
                        'إدارة ملفات الموردين المعتمدين، وشهادات السلامة، وصلاحية التأمين، وحالة التصاريح الفنية قبل التوجيه الميداني.',
                },
                dispatch: {
                    title: 'أوامر العمل والتوجيه الميداني',
                    description:
                        'تنسيق مهام الأبراج والألياف الضوئية والبنية الأساسية مع وضوح المسؤوليات والجداول والنطاقات الإقليمية.',
                },
                sla: {
                    title: 'متابعة مستويات الخدمة والاعتماد',
                    description:
                        'تتبع إنجاز المخرجات، وقوائم الفحص والقبول، والإجراءات التصحيحية مقابل مستهدفات اتفاقيات مستوى الخدمة.',
                },
                governance: {
                    title: 'صلاحيات مبنية على الأدوار وقابلية التدقيق',
                    description:
                        'تطبيق صلاحيات دقيقة بين المنسقين الداخليين والمفتشين وحدود الجهات مع سجلات نشاط موثقة.',
                },
            },
        },
        workflow: {
            eyebrow: 'مسار التشغيل',
            title: 'من تأهيل المقاول إلى التسليم المعتمد',
            subtitle: 'يتبع كل تكليف ميداني دورة عمل داخلية موحدة وواضحة.',
            steps: {
                qualify: {
                    step: '01',
                    title: 'التأهيل والاعتماد',
                    description:
                        'التحقق من وثائق المقاول واعتمادات السلامة وأهلية النطاق قبل إسناد الموقع.',
                },
                execute: {
                    step: '02',
                    title: 'الإسناد والتنفيذ',
                    description:
                        'إصدار حزم عمل منظمة للفرق الميدانية المعتمدة وفق جداول زمنية ونوافذ دخول واضحة.',
                },
                verify: {
                    step: '03',
                    title: 'الفحص والاعتماد النهائي',
                    description:
                        'مراجعة إثباتات الإنجاز والتحقق من الالتزام بمستوى الخدمة وتوثيق القبول الهندسي.',
                },
            },
        },
        governance: {
            eyebrow: 'الأساس المؤسسي',
            title: 'مصمم للأمان والوضوح والعمليات ثنائية اللغة',
            subtitle:
                'مبني على معمارية موحدة بـ Laravel و Vue تدعم فرق التشغيل العربية والإنجليزية منذ اليوم الأول.',
            points: {
                isolation: {
                    title: 'عزل الجهات والأدوار',
                    description:
                        'تضمن ضوابط الوصول المحددة أن تطلع الفرق وتدير الوحدات التشغيلية المصرح بها فقط.',
                },
                bilingual: {
                    title: 'تجربة أصلية للاتجاهين RTL و LTR',
                    description:
                        'تبديل سلس بين العربية والإنجليزية مع مزامنة كاملة للغة بين الخادم والواجهة.',
                },
                theme: {
                    title: 'مظهر مؤسسي واضح وأنماط مساحة العمل',
                    description:
                        'واجهة عامة بهوية مؤسسية فاتحة إلى جانب دعم المظهر الفاتح والداكن وتلقائي النظام داخل التطبيق.',
                },
            },
            ctaTitle: 'هل أنت مستعد لاستكشاف مساحة عمل ITCMS؟',
            ctaSubtitle:
                'سجّل الدخول ببيانات مؤسستك أو افتح المعاينة التفاعلية للوحات الأدوار مباشرة.',
            ctaPrimary: 'تسجيل الدخول',
            ctaSecondary: 'تسجيل شركة',
            ctaDemo: 'فتح المعاينة التفاعلية',
            ctaDashboard: 'الانتقال إلى لوحة التحكم',
        },
        footer: {
            description:
                'نظام إدارة مقاولي الاتصالات الداخلي — حوكمة موحدة للمقاولين وتنسيق ميداني ومتابعة لمستويات الخدمة.',
            copyright: '© {year} ITCMS. منصة عمليات الاتصالات الداخلية.',
            platformLinks: 'المنصة',
            accessLinks: 'الوصول',
        },
    },
    auth: {
        backToLanding: 'العودة إلى صفحة ITCMS الرئيسية',
        previewRolesCta: 'أو استعرض لوحات الأدوار التفاعلية دون تسجيل دخول',
        login: {
            metaTitle: 'تسجيل الدخول',
            title: 'تسجيل الدخول إلى ITCMS',
            description:
                'أدخل بيانات مؤسستك للوصول إلى مساحة عمل إدارة مقاولي الاتصالات.',
            emailLabel: 'البريد الإلكتروني للعمل',
            emailPlaceholder: 'name@company.com',
            passwordLabel: 'كلمة المرور',
            passwordPlaceholder: 'أدخل كلمة المرور',
            forgotPassword: 'هل نسيت كلمة المرور؟',
            rememberMe: 'تذكر جلسة الدخول',
            submit: 'الدخول إلى مساحة العمل',
            noAccount: 'هل تسجل شركة مقاولات جديدة؟',
            registerLink: 'تسجيل حساب شركة',
            roleNoteTitle: 'صلاحيات حسب الدور',
            roleNoteBody:
                'يتم تحميل واجهة مدير الشركة أو مكتب المتابعة أو الفني الميداني تلقائياً وفق دورك المصرح به.',
        },
        register: {
            metaTitle: 'تسجيل شركة مقاولات',
            title: 'تسجيل شركة مقاولات اتصالات',
            description:
                'أدخل بيانات منشأتك وأنشئ حساب مدير الشركة الأساسي للبدء في التأهيل.',
            companySectionTitle: 'بيانات الشركة المقاولة',
            adminSectionTitle: 'حساب مدير الشركة الأساسي',
            companyNameLabel: 'اسم الشركة',
            companyNamePlaceholder: 'مثال: شركة الأفق لمقاولات الاتصالات',
            registrationNumberLabel: 'رقم السجل التجاري',
            registrationNumberPlaceholder: 'CR-1010XXXXXX',
            specialtyLabel: 'نطاق عمل الاتصالات الرئيسي',
            specialtyOptions: {
                fiber: 'الألياف الضوئية وشبكات FTTH',
                ran: 'شبكات الجيل الخامس 5G والميكروويف',
                power: 'أنظمة طاقة المواقع والحلول الهجينة',
                multi: 'تنفيذ متكامل للبنية التحتية للاتصالات',
            },
            regionLabel: 'النطاق الجغرافي',
            regionOptions: {
                central: 'المنطقة الوسطى',
                eastern: 'المنطقة الشرقية',
                western: 'المنطقة الغربية',
                national: 'تغطية على مستوى المملكة',
            },
            phoneLabel: 'هاتف العمليات',
            phonePlaceholder: '+966 11 XXX XXXX',
            adminNameLabel: 'الاسم الكامل لمدير الحساب',
            adminNamePlaceholder: 'اسم المسؤول المفوض',
            emailLabel: 'البريد الإلكتروني الرسمي',
            emailPlaceholder: 'admin@company.com',
            passwordLabel: 'كلمة المرور',
            passwordPlaceholder: 'أنشئ كلمة مرور قوية',
            confirmPasswordLabel: 'تأكيد كلمة المرور',
            confirmPasswordPlaceholder: 'أعد إدخال كلمة المرور',
            termsNote:
                'يستخدم إنشاء الحساب نظام المصادقة المعتمد مع تجهيز بيانات الشركة لمراجعة الامتثال.',
            submit: 'تسجيل الشركة وحساب المدير',
            alreadyRegistered: 'لديك حساب مسجل في ITCMS؟',
            loginLink: 'تسجيل الدخول',
        },
    },
    adminDashboard: {
        metaTitle: 'لوحة مدير الشركة',
        eyebrow: 'إدارة الشركة المقاولة',
        title: 'مركز التحكم المؤسسي للمقاول',
        subtitle:
            'إدارة بيانات الامتثال للشركة، والكوادر الداخلية، وأوامر العمل النشطة، والتقارير التشغيلية.',
        sections: {
            overview: 'نظرة عامة',
            company: 'بيانات الشركة',
            employees: 'الموظفون',
            workOrders: 'أوامر العمل',
            activity: 'النشاط التشغيلي',
            reports: 'التقارير',
        },
        kpis: {
            activeEmployees: 'الموظفون النشطون',
            activeEmployeesMeta: '4 مختصين بتصاريح ميدانية سارية',
            openWorkOrders: 'أوامر العمل النشطة',
            openWorkOrdersMeta: 'أمران يتطلبان متابعة عاجلة',
            slaCompliance: 'الالتزام بمستوى الخدمة',
            slaComplianceMeta: 'متوسط آخر 30 يوماً',
            hseRating: 'مؤشر السلامة HSE',
            hseRatingMeta: 'تقييم تدقيق معتمد',
        },
        companyCard: {
            title: 'ملف الشركة والامتثال',
            description:
                'البيانات التنظيمية لشركة مقاولات الاتصالات وحالة التصاريح التشغيلية.',
            editButton: 'تحديث بيانات الشركة',
            dialogTitle: 'تعديل معلومات الشركة',
            dialogDescription:
                'تحديث بيانات المنشأة في وضع المعاينة المحلية فقط.',
            fields: {
                legalName: 'الاسم القانوني للمنشأة',
                registrationNumber: 'السجل التجاري',
                telecomLicense: 'ترخيص الاتصالات',
                classification: 'التصنيف',
                region: 'المناطق المصرح بها',
                contactEmail: 'بريد العمليات',
                contactPhone: 'هاتف العمليات',
                insuranceValid: 'صلاحية التأمين حتى',
                contractSince: 'بداية التعاقد الفعلي',
            },
        },
        employees: {
            title: 'سجل الموظفين والتصاريح',
            description:
                'إدارة مسؤولي الشركة ومنسقي المتابعة والكوادر الهندسية والميدانية.',
            addButton: 'إضافة موظف',
            searchPlaceholder: 'ابحث بالاسم أو الدور أو البريد...',
            statusFilter: 'تصفية بالحالة',
            dialogTitle: 'إضافة موظف جديد',
            dialogDescription:
                'إضافة عضو فريق جديد إلى سجل المعاينة المحلية.',
            columns: {
                employee: 'الموظف',
                role: 'الدور والقسم',
                region: 'المنطقة',
                assignments: 'المهام',
                clearance: 'انتهاء التصريح',
                status: 'الحالة',
            },
            form: {
                name: 'الاسم الكامل',
                roleTitle: 'المسمى الوظيفي',
                department: 'القسم',
                email: 'البريد الإلكتروني',
                phone: 'رقم الجوال',
                region: 'المنطقة التشغيلية',
                status: 'الحالة الأولية',
            },
        },
        workOrders: {
            title: 'ملخص أوامر العمل',
            description:
                'متابعة شاملة لجميع حزم العمل المسندة والنشطة والتي بانتظار الاعتماد.',
            createButton: 'أمر عمل جديد',
            searchPlaceholder: 'ابحث بالرمز أو الموقع أو العنوان...',
            statusFilter: 'الحالة',
            categoryFilter: 'التخصص',
            dialogTitle: 'إنشاء أمر عمل (معاينة)',
            dialogDescription:
                'إضافة أمر عمل اتصالات جديد إلى حالة المعاينة المحلية.',
            columns: {
                code: 'رقم الأمر',
                title: 'حزمة العمل والموقع',
                category: 'النطاق',
                technician: 'الفني المسؤول',
                priority: 'الأولوية',
                progress: 'الإنجاز',
                status: 'الحالة',
            },
            form: {
                title: 'عنوان أمر العمل',
                siteCode: 'رمز الموقع',
                siteLocation: 'موقع التنفيذ',
                category: 'التخصص',
                priority: 'الأولوية',
                dueDate: 'تاريخ الاستحقاق',
                description: 'وصف النطاق الفني',
            },
        },
        activity: {
            title: 'سجل النشاط التشغيلي',
            description:
                'أحدث تحديثات التوجيه الميداني وتجديد تصاريح السلامة وتسليمات الفرق.',
        },
        reports: {
            title: 'تقارير الامتثال ومستوى الخدمة',
            description:
                'ملخصات الأداء التشغيلي وتقارير التدقيق الدورية للمقاول.',
            previewButton: 'معاينة الملخص',
            dialogTitle: 'الملخص التنفيذي للتقرير',
            totalOrdersLabel: 'أوامر العمل المشمولة',
            onTimeLabel: 'الإنجاز في الوقت المحدد',
            complianceLabel: 'مؤشر الامتثال',
        },
    },
    followUpDashboard: {
        metaTitle: 'لوحة المتابعة الميدانية',
        eyebrow: 'مكتب المتابعة والجودة',
        title: 'التوجيه والمراجعة ومراقبة التقدم',
        subtitle:
            'متابعة أوامر العمل المسندة، وإدارة جاهزية الفنيين، وفحص مرفقات الإنجاز، والبت في طلبات الاعتماد المعلقة.',
        sections: {
            overview: 'نظرة عامة',
            assignedOrders: 'الأوامر المسندة',
            technicians: 'الفنيون',
            review: 'مراجعة الأوامر',
            approvals: 'الاعتمادات المعلقة',
            progress: 'مراقبة التقدم',
        },
        kpis: {
            assignedActive: 'أوامر مسندة ونشطة',
            assignedActiveMeta: 'ضمن منطقتين تشغيليتين',
            pendingApprovals: 'اعتمادات معلقة',
            pendingApprovalsMeta: 'بانتظار مراجعة المنسق',
            availableTechs: 'الفنيون المتاحون والنشطون',
            availableTechsMeta: 'جميعهم معتمدون في السلامة',
            slaAtRisk: 'مهلة SLA أقل من 12 ساعة',
            slaAtRiskMeta: 'ذات أولوية للمتابعة الفورية',
        },
        assignedOrders: {
            title: 'قائمة أوامر العمل المسندة',
            description:
                'تصفية حزم العمل، وإعادة إسناد الفنيين، ومراقبة المهلة المتبقية لمستوى الخدمة.',
            reassignButton: 'إعادة إسناد',
            inspectButton: 'مراجعة الأمر',
            reassignDialogTitle: 'إسناد فني ميداني',
            reassignDialogDescription:
                'اختر الفني المناسب لتنفيذ أمر العمل (معاينة محلية).',
            selectTechnician: 'اختر الفني',
        },
        technicians: {
            title: 'إدارة الفنيين الميدانيين',
            description:
                'مراقبة حالة التوفر، واعتماد السلامة، وعبء المهام، ومؤشر الالتزام لكل فني.',
            searchPlaceholder: 'ابحث باسم الفني أو التخصص...',
            availabilityFilter: 'حالة التوفر',
            toggleStatus: 'تبديل الحالة',
            activeJobs: 'مهام نشطة',
            completedJobs: 'منجزة',
            slaScore: 'مؤشر SLA',
            certified: 'معتمد سلامة HSE',
        },
        review: {
            title: 'واجهة مراجعة أمر العمل',
            description:
                'اختر أمر عمل للتحقق من قائمة الفحص الميداني والقراءات الفنية وملاحظات المنسق.',
            selectPrompt: 'اختر أمر عمل لمعاينته',
            checklistTitle: 'قائمة التحقق الهندسي',
            fieldNotesTitle: 'أحدث الملاحظات الميدانية',
            coordinatorNoteLabel: 'ملاحظة منسق المتابعة',
            coordinatorNotePlaceholder:
                'أضف ملاحظات الفحص أو تعليمات التعديل المطلوبة...',
            approveAction: 'اعتماد وإغلاق',
            revisionAction: 'طلب تعديل',
        },
        approvals: {
            title: 'الاعتمادات المعلقة',
            description:
                'طلبات تسليم ميدانية مكتملة بانتظار اعتماد منسق المتابعة.',
            evidencePhotos: 'صور مرفقة',
            checklistScore: 'قائمة الفحص',
            approve: 'اعتماد',
            reject: 'إعادة للتعديل',
            emptyState: 'تمت مراجعة جميع الطلبات المعلقة.',
        },
        progress: {
            title: 'مراقبة تقدم الأعمال',
            description:
                'نسب الإنجاز الفعلية والوقت المتبقي لاتفاقية مستوى الخدمة لكل موقع.',
            slaRemaining: 'متبقي {hours} ساعة',
            slaClosed: 'مغلق / معتمد',
        },
    },
    technicianDashboard: {
        metaTitle: 'لوحة الفني الميداني',
        eyebrow: 'العمليات الميدانية',
        title: 'المهام المسندة وتسليم الأعمال',
        subtitle:
            'استعرض أوامر العمل المسندة إليك، وحدّث حالة التنفيذ وقوائم الفحص، وارفع إثباتات الإنجاز للمراجعة.',
        sections: {
            assigned: 'أوامر عملي',
            details: 'تفاصيل الأمر',
            status: 'حالة المهمة',
            submit: 'تسليم العمل',
            history: 'سجل الأعمال',
        },
        kpis: {
            assignedCount: 'المهام النشطة',
            assignedCountMeta: 'في قائمة التوجيه الحالية',
            inProgressCount: 'قيد التنفيذ / التعديل',
            inProgressCountMeta: 'طلب تعديل واحد يحتاج استكمالاً',
            completedCount: 'الأعمال المنجزة',
            completedCountMeta: 'معتمدة خلال الربع الحالي',
            slaRating: 'تقييم الالتزام الشخصي',
            slaRatingMeta: 'بناءً على التسليم في الموعد',
        },
        assignedList: {
            title: 'أوامر العمل المسندة لي',
            description:
                'اختر أي أمر عمل لعرض التفاصيل الفنية، أو تحديث الحالة، أو إرسال إثبات الإنجاز.',
            searchPlaceholder: 'ابحث برمز الموقع أو أمر العمل...',
            openDetails: 'فتح التفاصيل',
            dueLabel: 'الاستحقاق',
        },
        details: {
            title: 'التفاصيل الفنية لأمر العمل',
            description:
                'مواصفات الموقع، وبيانات منسق المتابعة، وقائمة التحقق الإلزامية.',
            siteCode: 'رمز الموقع',
            location: 'الموقع',
            supervisor: 'منسق المتابعة',
            dueDate: 'تاريخ الاستحقاق',
            progressLabel: 'نسبة الإنجاز',
            checklistTitle: 'قائمة الفحص الفني والسلامة الإلزامية',
            checklistHint:
                'يمكنك تأشير البنود تفاعلياً لتحديث حالة التنفيذ في الموقع.',
        },
        taskStatus: {
            title: 'تحديث حالة التنفيذ',
            description:
                'حدّث الحالة الحالية لأمر العمل المحدد وسجّل ملاحظات التقدم الميداني.',
            currentStatus: 'الحالة الحالية',
            markInProgress: 'بدء / قيد التنفيذ',
            markReadyForReview: 'تعيين كجاهز للمراجعة',
            progressSlider: 'نسبة التقدم المئوية',
            notesLabel: 'ملاحظات التنفيذ الميداني',
            notesPlaceholder:
                'اكتب نتائج الاختبارات أو الأرقام التسلسلية أو حالة الوصول للموقع...',
            updateButton: 'تحديث حالة المهمة',
        },
        submission: {
            title: 'واجهة تسليم وإنجاز العمل',
            description:
                'أرفق نتائج القياسات وعدد صور الإثبات وملخص التسليم لإرساله إلى مكتب المتابعة.',
            workOrderSelect: 'أمر العمل المستهدف',
            testReadingLabel: 'القراءة الفنية الأساسية (OTDR / VSWR / الطاقة)',
            testReadingPlaceholder: 'مثال: متوسط الفقد 0.04 dB / VSWR 1.15',
            photosCountLabel: 'عدد صور إثبات الموقع المرفقة',
            notesLabel: 'ملخص التسليم والملاحظات',
            notesPlaceholder:
                'لخّص الأعمال المنجزة وأكد نظافة وإغلاق الموقع...',
            confirmSafety:
                'أؤكد الالتزام الكامل بجميع اشتراطات السلامة المهنية وإجراءات العزل.',
            submitButton: 'إرسال حزمة التسليم',
        },
        history: {
            title: 'سجل الأعمال المسلمة',
            description:
                'سجل حزم الإنجاز المرسلة مسبقاً ونتائج المراجعة والاعتماد.',
            submittedOn: 'تاريخ الإرسال',
            evidenceCount: '{count} مرفقات',
        },
    },
};

export default ar;
