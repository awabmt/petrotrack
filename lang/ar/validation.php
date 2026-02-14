<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'max' => [
        'string' => 'حقل :attribute يجب ألا يتجاوز :max حرفاً.',
        'numeric' => 'حقل :attribute يجب ألا يتجاوز :max.',
    ],
    'min' => [
        'string' => 'حقل :attribute يجب ألا يقل عن :min حرفاً.',
        'numeric' => 'حقل :attribute يجب ألا يقل عن :min.',
    ],
    'integer' => 'حقل :attribute يجب أن يكون رقماً صحيحاً.',
    'string' => 'حقل :attribute يجب أن يكون نصاً.',
    'email' => 'حقل :attribute يجب أن يكون بريداً إلكترونياً صالحاً.',
    'exists' => 'القيمة المختارة لـ :attribute غير صالحة.',
    'unique' => 'قيمة :attribute مستخدمة مسبقاً.',
    'confirmed' => 'تأكيد :attribute غير مطابق.',
    'custom' => [],
    'attributes' => [
        'plate' => 'اللوحة',
        'type' => 'النوع',
        'brand' => 'الماركة',
        'model' => 'الموديل',
        'fuel_type' => 'نوع الوقود',
        'daily_limit' => 'الحد اليومي',
        'monthly_limit' => 'الحد الشهري',
        'per_transaction_limit' => 'حد المعاملة الواحدة',
        'email' => 'البريد الإلكتروني',
        'password' => 'كلمة المرور',
        'name' => 'الاسم',
        'vehicle_id' => 'المركبة',
        'amount' => 'المبلغ',
    ],
];
