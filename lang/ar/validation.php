<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => 'يجب قبول حقل :attribute.',
    'accepted_if' => 'يجب قبول حقل :attribute عندما :other يكون :value.',
    'active_url' => 'يجب أن يكون حقل :attribute عنوان URL صحيح.',
    'after' => 'يجب أن يكون حقل :attribute تاريخًا بعد :date.',
    'after_or_equal' => 'يجب أن يكون حقل :attribute تاريخًا بعد أو يساوي :date.',
    'alpha' => 'يجب أن يحتوي حقل :attribute على أحرف فقط.',
    'alpha_dash' => 'يجب أن يحتوي حقل :attribute على أحرف وأرقام وشرطات وشرطات سفلية فقط.',
    'alpha_num' => 'يجب أن يحتوي حقل :attribute على أحرف وأرقام فقط.',
    'array' => 'يجب أن يكون حقل :attribute مصفوفة.',
    'ascii' => 'يجب أن يحتوي حقل :attribute على أحرف أبجدية من نوع ASCII ورموزًا فقط.',
    'before' => 'يجب أن يكون حقل :attribute تاريخًا قبل :date.',
    'before_or_equal' => 'يجب أن يكون حقل :attribute تاريخًا قبل أو يساوي :date.',
    'between' => [
        'array' => 'يجب أن يحتوي حقل :attribute على بين :min و :max عنصرًا.',
        'file' => 'يجب أن يكون حجم حقل :attribute بين :min و :max كيلوبايت.',
        'numeric' => 'يجب أن يكون حقل :attribute بين :min و :max.',
        'string' => 'يجب أن يكون حقل :attribute بين :min و :max حرفًا.',
    ],
    'boolean' => 'يجب أن يكون حقل :attribute صحيحًا أو خطأ.',
    'confirmed' => 'حقل تأكيد :attribute غير مطابق.',
    'current_password' => 'كلمة المرور غير صحيحة.',
    'date' => 'يجب أن يكون حقل :attribute تاريخًا صالحًا.',
    'date_equals' => 'يجب أن يكون حقل :attribute تاريخًا يساوي :date.',
    'date_format' => 'يجب أن يتوافق حقل :attribute مع الصيغة :format.',
    'decimal' => 'يجب أن يكون حقل :attribute بعد الفاصلة :decimal أرقام.',
    'declined' => 'يجب أن يكون حقل :attribute مرفوضًا.',
    'declined_if' => 'يجب أن يكون حقل :attribute مرفوضًا عندما يكون :other هو :value.',
    'different' => 'يجب أن يكون حقل :attribute مختلفًا عن :other.',
    'digits' => 'يجب أن يحتوي حقل :attribute على :digits أرقام.',
    'digits_between' => 'يجب أن يكون حقل :attribute بين :min و :max أرقام.',
    'dimensions' => 'حقل :attribute يحتوي على أبعاد صورة غير صالحة.',
    'distinct' => 'حقل :attribute يحتوي على قيمة مكررة.',
    'doesnt_end_with' => 'يجب ألا ينتهي حقل :attribute بأحد القيم التالية: :values.',
    'doesnt_start_with' => 'يجب ألا يبدأ حقل :attribute بأحد القيم التالية: :values.',
    'email' => 'يجب أن يكون حقل :attribute عنوان بريد إلكتروني صالح.',
    'ends_with' => 'يجب أن ينتهي حقل :attribute بأحد القيم التالية: :values.',
    'enum' => 'القيمة المحددة :attribute غير صالحة.',
    'exists' => 'القيمة المحددة :attribute غير صالحة.',
    'file' => 'يجب أن يكون حقل :attribute ملفًا.',
    'filled' => 'يجب أن يحتوي حقل :attribute على قيمة.',
    'gt' => [
        'array' => 'يجب أن يحتوي حقل :attribute على أكثر من :value عنصرًا.',
        'file' => 'يجب أن يكون حجم حقل :attribute أكبر من :value كيلوبايت.',
        'numeric' => 'يجب أن يكون حقل :attribute أكبر من :value.',
        'string' => 'يجب أن يكون حقل :attribute أكبر من :value حرفًا.',
    ],
    'gte' => [
        'array' => 'يجب أن يحتوي حقل :attribute على :value عنصر أو أكثر.',
        'file' => 'يجب أن يكون حجم حقل :attribute أكبر من أو يساوي :value كيلوبايت.',
        'numeric' => 'يجب أن يكون حقل :attribute أكبر من أو يساوي :value.',
        'string' => 'يجب أن يكون حقل :attribute أكبر من أو يساوي :value حرفًا.',
    ],
    'image' => 'يجب أن يكون حقل :attribute صورة.',
    'in' => 'القيمة المحددة :attribute غير صالحة.',
    'in_array' => 'يجب أن يحتوي حقل :attribute على قيمة موجودة في :other.',
    'integer' => 'يجب أن يكون حقل :attribute عددًا صحيحًا.',
    'ip' => 'يجب أن يكون حقل :attribute عنوان IP صالحًا.',
    'ipv4' => 'يجب أن يكون حقل :attribute عنوان IP من النوع IPv4 صحيح.',
    'ipv6' => 'يجب أن يكون حقل :attribute عنوان IP من النوع IPv6 صحيح.',
    'json' => 'يجب أن يكون حقل :attribute سلسلة JSON صحيحة.',
    'lowercase' => 'يجب أن يكون حقل :attribute بالأحرف الصغيرة.',
    'lt' => [
        'array' => 'يجب أن يحتوي حقل :attribute على أقل من :value عنصر.',
        'file' => 'يجب أن يكون حجم حقل :attribute أقل من :value كيلوبايت.',
        'numeric' => 'يجب أن يكون حقل :attribute أقل من :value.',
        'string' => 'يجب أن يكون حقل :attribute أقل من :value حرفًا.',
    ],
    'lte' => [
        'array' => 'يجب أن لا يحتوي حقل :attribute على أكثر من :value عنصر.',
        'file' => 'يجب أن يكون حجم حقل :attribute أقل من أو يساوي :value كيلوبايت.',
        'numeric' => 'يجب أن يكون حقل :attribute أقل من أو يساوي :value.',
        'string' => 'يجب أن يكون حقل :attribute أقل من أو يساوي :value حرفًا.',
    ],
    'mac_address' => 'يجب أن يكون حقل :attribute عنوان MAC صحيح.',
    'max' => [
        'array' => 'يجب أن لا يحتوي حقل :attribute على أكثر من :max عنصر.',
        'file' => 'يجب أن لا يتجاوز حجم حقل :attribute :max كيلوبايت.',
        'numeric' => 'يجب أن لا يتجاوز حقل :attribute القيمة :max.',
        'string' => 'يجب أن لا يتجاوز حقل :attribute :max حرفًا.',
    ],
    'max_digits' => 'يجب ألا يحتوي حقل :attribute على أكثر من :max أرقام.',
    'mimes' => 'يجب أن يكون حقل :attribute من نوع: :values.',
    'mimetypes' => 'يجب أن يكون حقل :attribute من نوع: :values.',
    'min' => [
        'array' => 'يجب أن يحتوي حقل :attribute على الأقل :min عناصر.',
        'file' => 'يجب أن يكون حجم حقل :attribute على الأقل :min كيلوبايت.',
        'numeric' => 'يجب أن يكون حقل :attribute على الأقل :min.',
        'string' => 'يجب أن يكون حقل :attribute على الأقل :min أحرف.',
    ],
    'min_digits' => 'يجب أن يحتوي حقل :attribute على الأقل على :min أرقام.',
    'missing' => 'يجب أن يكون حقل :attribute مفقودًا.',
    'missing_if' => 'يجب أن يكون حقل :attribute مفقودًا عندما يكون :other هو :value.',
    'missing_unless' => 'يجب أن يكون حقل :attribute مفقودًا ما لم يكن :other هو :value.',
    'missing_with' => 'يجب أن يكون حقل :attribute مفقودًا عندما يكون :values موجودًا.',
    'missing_with_all' => 'يجب أن يكون حقل :attribute مفقودًا عندما تكون :values موجودًا.',
    'multiple_of' => 'يجب أن يكون حقل :attribute مضاعفًا للقيمة :value.',
    'not_in' => 'القيمة المحددة لحقل :attribute غير صالحة.',
    'not_regex' => 'صيغة حقل :attribute غير صالحة.',
    'numeric' => 'يجب أن يكون حقل :attribute رقمًا.',
    'password' => [
        'letters' => 'يجب أن يحتوي حقل :attribute على حرف واحد على الأقل.',
        'mixed' => 'يجب أن يحتوي حقل :attribute على حرف كبير وحرف صغير على الأقل.',
        'numbers' => 'يجب أن يحتوي حقل :attribute على رقم واحد على الأقل.',
        'symbols' => 'يجب أن يحتوي حقل :attribute على رمز واحد على الأقل.',
        'uncompromised' => 'تم ظهور القيمة المعطاة لحقل :attribute في تسريب بيانات. يرجى اختيار قيمة مختلفة لـ :attribute.',
    ],
    'present' => 'يجب أن يكون حقل :attribute موجودًا.',
    'prohibited' => 'حقل :attribute ممنوع.',
    'prohibited_if' => 'حقل :attribute ممنوع عندما يكون :other هو :value.',
    'prohibited_unless' => 'حقل :attribute ممنوع ما لم يكن :other موجودًا في :values.',
    'prohibits' => 'حقل :attribute يمنع وجود :other.',
    'regex' => 'صيغة حقل :attribute غير صالحة.',
    'required' => 'يجب تعبئة حقل :attribute.',
    'required_array_keys' => 'يجب أن يحتوي حقل :attribute على مدخلات لـ :values.',
    'required_if' => 'يجب تعبئة حقل :attribute عندما يكون :other هو :value.',
    'required_if_accepted' => 'يجب تعبئة حقل :attribute عندما يتم قبول :other.',
    'required_unless' => 'يجب تعبئة حقل :attribute ما لم يكن :other في :values.',
    'required_with' => 'يجب تعبئة حقل :attribute عندما يكون :values موجودًا.',
    'required_with_all' => 'يجب تعبئة حقل :attribute عندما تكون :values موجودًا.',
    'required_without' => 'يجب تعبئة حقل :attribute عندما لا يكون :values موجودًا.',
    'required_without_all' => 'يجب تعبئة حقل :attribute عندما لا يوجد أي من :values.',
    'same' => 'يجب أن يتطابق حقل :attribute مع :other.',
    'size' => [
        'array' => 'يجب أن يحتوي حقل :attribute على :size عناصر.',
        'file' => 'يجب أن يكون حجم حقل :attribute :size كيلوبايت.',
        'numeric' => 'يجب أن يكون حقل :attribute :size.',
        'string' => 'يجب أن يكون طول حقل :attribute :size أحرف.',
    ],
    'starts_with' => 'يجب أن يبدأ حقل :attribute بأحد القيم التالية: :values.',
    'string' => 'يجب أن يكون حقل :attribute نصًا.',
    'timezone' => 'يجب أن يكون حقل :attribute منطقة زمنية صالحة.',
    'unique' => 'تم أخذ قيمة :attribute بالفعل.',
    'uploaded' => 'فشل تحميل حقل :attribute.',
    'uppercase' => 'يجب أن يكون حقل :attribute بحروف كبيرة.',
    'url' => 'يجب أن يكون حقل :attribute عنوان URL صالحًا.',
    'ulid' => 'يجب أن يكون حقل :attribute ULID صالحًا.',
    'uuid' => 'يجب أن يكون حقل :attribute UUID صالحًا.',
    'company_id' => [
        'required' => 'يجب تحديد الشركة.',
        'exists' => 'الشركة المحددة غير موجودة.',
    ],
    'from_workshop_id' => [
        'required' => 'يجب تحديد فرع العمل من.',
        'exists' => 'فرع العمل المحددة من غير موجودة.',
    ],
    'to_workshop_id' => [
        'required' => 'يجب تحديد فرع العمل إلى.',
        'exists' => 'فرع العمل المحددة إلى غير موجودة.',
    ],
    'name' => [
        'required' => 'يجب إدخال الاسم لكل لغة.',
        'array' => 'يجب أن يكون الاسم مصفوفة من أسماء اللغات.',
    ],
    'name.*' => [
        'required' => 'كل إدخال للاسم مطلوب.',
        'string' => 'يجب أن يكون كل إدخال للاسم نصاً.',
        'max' => 'لا يمكن أن يتجاوز كل إدخال للاسم 255 حرفاً.',
    ],
    'car_size' => [
        'required' => 'يجب تحديد حجم السيارة.',
        'in' => 'حجم السيارة المحدد غير صالح.',
    ],
    'normal_shipping_cost' => [
        'required' => 'يجب تحديد تكلفة الشحن العادية.',
        'numeric' => 'يجب أن تكون تكلفة الشحن العادية رقماً.',
    ],
    'normal_estimated_duration' => [
        'required' => 'يجب تحديد المدة التقديرية العادية.',
    ],
    'fast_shipping_cost' => [
        'required' => 'يجب تحديد تكلفة الشحن السريع.',
        'numeric' => 'يجب أن تكون تكلفة الشحن السريع رقماً.',
    ],
    'fast_estimated_duration' => [
        'required' => 'يجب تحديد المدة التقديرية السريعة.',
    ],
    'special_closed_shipping_cost' => [
        'required' => 'يجب تحديد تكلفة الشحن المغلق الخاص.',
        'numeric' => 'يجب أن تكون تكلفة الشحن المغلق الخاص رقماً.',
    ],
    'special_closed_estimated_duration' => [
        'required' => 'يجب تحديد المدة التقديرية المغلقة الخاصة.',
    ],
    'hydrolic_shipping_cost' => [
        'required' => 'يجب تحديد تكلفة الشحن الهيدروليكي.',
        'numeric' => 'يجب أن تكون تكلفة الشحن الهيدروليكي رقماً.',
    ],
    'hydrolic_estimated_duration' => [
        'required' => 'يجب تحديد المدة التقديرية الهيدروليكية.',
    ],


    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
        'engineer_id.required' => 'المهندس مطلوب.',
        'engineer_id.exists' => 'المهندس المحدد غير موجود.',

        'contract_duration.required' => 'مدة العقد مطلوبة.',
        'contract_duration.in' => 'مدة العقد غير صالحة.',

        'work_type.required' => 'نوع الدوام مطلوب.',
        'work_type.in' => 'نوع الدوام غير صالح.',

        'salary.required' => 'الراتب مطلوب.',
        'salary.numeric' => 'الراتب يجب أن يكون رقمًا.',

        'job_description.required' => 'وصف الوظيفة مطلوب.',
        'job_description.string' => 'وصف الوظيفة يجب أن يكون نصًا.',

        'start_date.required' => 'تاريخ البدء مطلوب.',
        'start_date.date' => 'تاريخ البدء يجب أن يكون تاريخًا صحيحًا.',

        'end_date.required' => 'تاريخ الانتهاء مطلوب.',
        'end_date.date' => 'تاريخ الانتهاء يجب أن يكون تاريخًا صحيحًا.',
        'end_date.after' => 'تاريخ الانتهاء يجب أن يكون بعد تاريخ البدء.',

        'offer_validity_days.required' => 'مدة صلاحية العرض مطلوبة.',
        'offer_validity_days.integer' => 'مدة الصلاحية يجب أن تكون عددًا صحيحًا.',
        'offer_validity_days.min' => 'مدة الصلاحية يجب ألا تقل عن يوم واحد.',

        'contract_details.string' => 'تفاصيل العقد يجب أن تكون نصًا.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [
        'name' => 'الاسم',
        'type' => 'النوع',
        'start_date' => 'تاريخ البدايه',
        'end_date' => 'تاريخ النهايه',
        'eff_id' => 'الكفاءات',
        'employee_id' => 'الموظفين',
        'periods.1.start_date' => 'تاريخ البدايه الفتره الاولى',
        'periods.1.end_date' => 'تاريخ النهايه الفتره الاولى',
        'periods.2.start_date' => 'تاريخ البدايه الفتره الثانيه',
        'periods.2.end_date' => 'تاريخ النهايه الفتره الثانيه',
        'periods.3.start_date' => 'تاريخ البدايه الفتره الثالثه',
        'periods.3.end_date' => 'تاريخ النهايه الفتره الثالثه',
        'periods.4.start_date' => 'تاريخ البدايه الفتره الرابعه',
        'name.en' => 'الاسم باللغة الانجليزية',
        'name.ar' => 'الاسم باللغة العربية',
    ],

];
