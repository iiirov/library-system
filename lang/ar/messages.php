<?php

return [
    'app_name' => 'نظام المكتبة',
    'main_navigation' => 'التنقل الرئيسي',
    'skip_to_content' => 'تخطي إلى المحتوى الرئيسي',
    'increase_text' => 'تكبير الخط',
    'decrease_text' => 'تصغير الخط',
    'high_contrast' => 'تبديل التباين العالي',
    'welcome' => 'مرحباً، :name',

    'dashboard' => 'لوحة التحكم', 'books' => 'الكتب', 'authors' => 'المؤلفون', 'categories' => 'التصنيفات',
    'loans' => 'الإعارات', 'users' => 'المستخدمون',
    'login' => 'تسجيل الدخول', 'logout' => 'تسجيل الخروج', 'register' => 'إنشاء حساب',
    'email' => 'البريد الإلكتروني', 'password' => 'كلمة المرور', 'confirm_password' => 'تأكيد كلمة المرور', 'remember' => 'تذكرني',
    'name' => 'الاسم', 'phone' => 'الهاتف', 'role' => 'الدور', 'membership_number' => 'رقم العضوية',
    'admin' => 'مدير', 'librarian' => 'أمين مكتبة', 'member' => 'عضو',

    'actions' => 'الإجراءات', 'add' => 'إضافة', 'edit' => 'تعديل', 'delete' => 'حذف', 'save' => 'حفظ', 'cancel' => 'إلغاء',
    'search' => 'بحث', 'all' => 'الكل', 'back' => 'رجوع', 'view' => 'عرض', 'no_records' => 'لا توجد سجلات.',
    'confirm_delete' => 'هل أنت متأكد من حذف هذا السجل؟',

    'title' => 'العنوان', 'isbn' => 'الرقم الدولي (ISBN)', 'category' => 'التصنيف', 'publisher' => 'الناشر', 'year' => 'السنة',
    'copies' => 'إجمالي النسخ', 'available' => 'المتاح', 'description' => 'الوصف', 'author_s' => 'المؤلف/المؤلفون',
    'nationality' => 'الجنسية', 'biography' => 'نبذة',

    'book' => 'الكتاب', 'loaned_at' => 'تاريخ الإعارة', 'due_at' => 'تاريخ الاستحقاق', 'returned_at' => 'تاريخ الإرجاع', 'fine' => 'الغرامة (ريال)',
    'status' => 'الحالة', 'borrowed' => 'مُعار', 'overdue' => 'متأخر', 'returned' => 'مُرجع',
    'issue_loan' => 'إعارة كتاب', 'return_book' => 'إرجاع', 'loan_days' => 'مدة الإعارة (أيام)',

    'total_titles' => 'العناوين', 'total_copies' => 'إجمالي النسخ', 'members' => 'الأعضاء', 'active_loans' => 'الإعارات النشطة',
    'overdue_loans' => 'الإعارات المتأخرة', 'fines_collected' => 'الغرامات (ريال)',
    'my_active_loans' => 'إعاراتي النشطة', 'my_overdue' => 'المتأخرة لدي', 'my_history' => 'الكتب المُرجعة', 'my_fines' => 'غراماتي (ريال)',
    'loans_per_month' => 'الإعارات حسب الشهر', 'books_per_category' => 'الكتب حسب التصنيف', 'loan_status' => 'حالة الإعارات',
    'recent_loans' => 'أحدث الإعارات',

    'saved' => 'تم الحفظ بنجاح.', 'deleted' => 'تم الحذف بنجاح.',
    'loan_issued' => 'تمت الإعارة بنجاح.', 'book_returned' => 'تم إرجاع الكتاب بنجاح.',
    'no_copies' => 'لا تتوفر نسخ من هذا الكتاب حالياً.',
    'max_loans' => 'لدى هذا العضو الحد الأقصى من الإعارات النشطة (:max).',
    'already_returned' => 'تم إرجاع هذه الإعارة مسبقاً.',
    'cannot_delete_book' => 'لا يمكن حذف هذا الكتاب لوجود سجل إعارات له.',
    'cannot_delete_category' => 'لا يزال هذا التصنيف يحتوي على كتب.',
    'cannot_delete_user' => 'لا يمكن حذف هذا المستخدم لوجود سجل إعارات له.',
    'cannot_delete_self' => 'لا يمكنك حذف حسابك.',
    'cannot_demote_self' => 'لا يمكنك إزالة دور المدير عن حسابك.',
    'cannot_reduce_copies' => 'لا يمكن أن يقل إجمالي النسخ عن :count نسخة معارة حالياً.',
    'invalid_credentials' => 'بيانات الدخول غير صحيحة.',

    'telegram_link' => 'بوت تيليجرام',
    'generate_code' => 'إنشاء رمز ربط تيليجرام',
    'telegram_code_hint' => 'أرسل هذا إلى البوت: /link :code',
];
