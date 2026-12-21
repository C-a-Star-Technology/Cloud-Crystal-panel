<?php

/**
 * يحتوي على جميع نصوص الترجمة لأحداث سجل النشاطات المختلفة.
 * يجب أن تكون هذه النصوص مرتبطة بالقيمة الموجودة قبل النقطتين (:)
 * في اسم الحدث. إذا لم تكن هناك نقطتان، يجب أن تكون في المستوى الأعلى.
 */
return [
    'auth' => [
        'fail' => 'فشل تسجيل الدخول',
        'success' => 'تم تسجيل الدخول',
        'password-reset' => 'تم إعادة تعيين كلمة المرور',
        'reset-password' => 'طلب إعادة تعيين كلمة المرور',
        'checkpoint' => 'طلب التحقق بخطوتين',
        'recovery-token' => 'استخدم رمز استرداد التحقق بخطوتين',
        'token' => 'تم حل تحدي التحقق بخطوتين',
        'ip-blocked' => 'تم حظر الطلب من عنوان IP غير مدرج لـ :identifier',
        'sftp' => [
            'fail' => 'فشل تسجيل الدخول عبر SFTP',
        ],
    ],
    'user' => [
        'user' => [
            'create' => 'تم إنشاء مستخدم جديد :email',
        ],
        'account' => [
            'email-changed' => 'تم تغيير البريد الإلكتروني من :old إلى :new',
            'password-changed' => 'تم تغيير كلمة المرور',
        ],
        'api-key' => [
            'create' => 'تم إنشاء مفتاح API جديد :identifier',
            'delete' => 'تم حذف مفتاح API :identifier',
        ],
        'ssh-key' => [
            'create' => 'تم إضافة مفتاح SSH :fingerprint إلى الحساب',
            'delete' => 'تم إزالة مفتاح SSH :fingerprint من الحساب',
        ],
        'two-factor' => [
            'create' => 'تم تفعيل المصادقة بخطوتين',
            'delete' => 'تم تعطيل المصادقة بخطوتين',
        ],
    ],
    'server' => [
        'reinstall' => 'تم إعادة تثبيت الخادم',
        'console' => [
            'command' => 'تم تنفيذ ":command" على الخادم',
        ],
        'power' => [
            'start' => 'تم تشغيل الخادم',
            'stop' => 'تم إيقاف الخادم',
            'restart' => 'تم إعادة تشغيل الخادم',
            'kill' => 'تم إنهاء عملية الخادم',
        ],
        'backup' => [
            'download' => 'تم تحميل النسخة الاحتياطية :name',
            'delete' => 'تم حذف النسخة الاحتياطية :name',
            'restore' => 'تم استعادة النسخة الاحتياطية :name (تم حذف الملفات: :truncate)',
            'restore-complete' => 'تم الانتهاء من استعادة النسخة الاحتياطية :name',
            'restore-failed' => 'فشل استعادة النسخة الاحتياطية :name',
            'start' => 'بدأ إنشاء نسخة احتياطية جديدة :name',
            'complete' => 'تم وضع علامة اكتمال على النسخة الاحتياطية :name',
            'fail' => 'تم وضع علامة فشل على النسخة الاحتياطية :name',
            'lock' => 'تم قفل النسخة الاحتياطية :name',
            'unlock' => 'تم فتح قفل النسخة الاحتياطية :name',
        ],
        'database' => [
            'create' => 'تم إنشاء قاعدة بيانات جديدة :name',
            'rotate-password' => 'تم تدوير كلمة مرور قاعدة البيانات :name',
            'delete' => 'تم حذف قاعدة البيانات :name',
        ],
        'file' => [
            'compress_one' => 'تم ضغط :directory:files.0',
            'compress_other' => 'تم ضغط :count ملف في :directory',
            'read' => 'تم عرض محتويات :file',
            'copy' => 'تم إنشاء نسخة من :file',
            'create-directory' => 'تم إنشاء مجلد :directory:name',
            'decompress' => 'تم فك ضغط :files في :directory',
            'delete_one' => 'تم حذف :directory:files.0',
            'delete_other' => 'تم حذف :count ملف في :directory',
            'download' => 'تم تحميل :file',
            'pull' => 'تم تحميل ملف عن بعد من :url إلى :directory',
            'rename_one' => 'تم إعادة تسمية :directory:files.0.from إلى :directory:files.0.to',
            'rename_other' => 'تم إعادة تسمية :count ملف في :directory',
            'write' => 'تم كتابة محتوى جديد إلى :file',
            'upload' => 'بدأ رفع ملف',
            'uploaded' => 'تم رفع :directory:file',
        ],
        'sftp' => [
            'denied' => 'تم حظر الوصول إلى SFTP بسبب الصلاحيات',
            'create_one' => 'تم إنشاء :files.0',
            'create_other' => 'تم إنشاء :count ملفات جديدة',
            'write_one' => 'تم تعديل محتويات :files.0',
            'write_other' => 'تم تعديل محتويات :count ملفات',
            'delete_one' => 'تم حذف :files.0',
            'delete_other' => 'تم حذف :count ملفات',
            'create-directory_one' => 'تم إنشاء مجلد :files.0',
            'create-directory_other' => 'تم إنشاء :count مجلدات',
            'rename_one' => 'تم إعادة تسمية :files.0.from إلى :files.0.to',
            'rename_other' => 'تم إعادة تسمية أو نقل :count ملفات',
        ],
        'allocation' => [
            'create' => 'تم إضافة :allocation إلى الخادم',
            'notes' => 'تم تحديث ملاحظات :allocation من ":old" إلى ":new"',
            'primary' => 'تم تعيين :allocation كتخصيص أساسي للخادم',
            'delete' => 'تم حذف التخصيص :allocation',
        ],
        'schedule' => [
            'create' => 'تم إنشاء جدول :name',
            'update' => 'تم تحديث جدول :name',
            'execute' => 'تم تنفيذ جدول :name يدوياً',
            'delete' => 'تم حذف جدول :name',
        ],
        'task' => [
            'create' => 'تم إنشاء مهمة جديدة ":action" لجدول :name',
            'update' => 'تم تحديث المهمة ":action" لجدول :name',
            'delete' => 'تم حذف مهمة لجدول :name',
        ],
        'settings' => [
            'rename' => 'تم إعادة تسمية الخادم من :old إلى :new',
            'description' => 'تم تغيير وصف الخادم من :old إلى :new',
        ],
        'startup' => [
            'edit' => 'تم تغيير متغير :variable',
            'image' => 'تم تحديث صورة Docker للخادم من :old إلى :new',
        ],
        'subuser' => [
            'create' => 'تم إضافة :email كمستخدم فرعي',
            'update' => 'تم تحديث صلاحيات المستخدم الفرعي لـ :email',
            'delete' => 'تم إزالة :email كمستخدم فرعي',
        ],
    ],
];