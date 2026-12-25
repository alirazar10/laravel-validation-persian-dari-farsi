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

    "accepted"         => ":attribute باید پذیرفته شده باشد.",
    'accepted_if'      => 'هنگامی که :other، :value است باید با :attribute توافق کنید.',
    "active_url"       => "آدرس :attribute معتبر نیست",
    "after"            => ":attribute باید تاریخی بعد از :date باشد.",
    'after_or_equal'   => ':attribute باید بعد از یا برابر تاریخ :date باشد.',
    "alpha"            => ":attribute باید شامل حروف الفبا باشد.",
    "alpha_dash"       => ":attribute باید شامل حروف الفبا و عدد و خط تیره(-) و زیرخط(_) باشد.",
    "alpha_num"        => ":attribute باید شامل حروف الفبا و عدد باشد.",
    'any_of'           => ':attribute معتبر نیست.',
    "array"            => ":attribute باید شامل آرایه باشد.",
    'array_keys'       => 'فیلد :attribute فقط میتواند شامل این کلیدها باشد: :values.',
    'ascii'            => ':attribute فقط میتواند شامل حروف، اعداد و نمادهای تک بایتی (ASCII) باشد.',
    'base64'           => ':attribute باید یک رشته معتبر Base64 باشد.',
    "before"           => ":attribute باید تاریخی قبل از :date باشد.",
    'before_or_equal' => ':attribute باید قبل از یا برابر تاریخ :date باشد.',
    "between"          => [
        "numeric" => ":attribute باید بین :min و :max باشد.",
        "file"    => ":attribute باید بین :min و :max کیلوبایت باشد.",
        "string"  => ":attribute باید بین :min و :max کاراکتر باشد.",
        "array"   => ":attribute باید بین :min و :max آیتم باشد.",
    ],
    "boolean"          => "فیلد :attribute فقط میتواند صحیح و یا غلط باشد",
    'can'              => 'فیلد :attribute شامل یک مقدار غیرمجاز است.',
    "confirmed"        => ":attribute با تاییدیه مطابقت ندارد.",
    'contains'         => 'فیلد :attribute یک مقدار الزامی را ندارد.',
    'current_password' => 'رمز عبور اشتباه است.',
    "date"             => ":attribute یک تاریخ معتبر نیست.",
    'date_equals'      => ':attribute باید برابر تاریخ :date باشد.',
    "date_format"      => ":attribute با الگوی :format مطابقت ندارد.",
    'decimal'          => ':attribute باید :decimal رقم اعشار داشته باشد.',
    'declined'         => ':attribute باید پذیرفته نشود.',
    'declined_if'      => 'هنگامی که :other، :value است باید با :attribute نپذیرید.',
    "different"        => ":attribute و :other باید متفاوت باشند.",
    "digits"           => ":attribute باید :digits رقم باشد.",
    "digits_between"   => ":attribute باید بین :min و :max رقم باشد.",
    'dimensions'       => 'dimensions مربوط به فیلد :attribute اشتباه است.',
    'distinct'         => ':attribute مقدار تکراری دارد.',
    'doesnt_contain'   => ':attribute نباید شامل هیچ یک از این مقادیر باشد: :values.',
    'doesnt_end_with'  => ':attribute نباید با یکی از این مقادیر تمام شود: :values.',
    'doesnt_start_with' => ':attribute نباید با یکی از این مقادیر شروع شود: :values.',
    "email"            => "فرمت :attribute معتبر نیست.",
    'encoding'         => ':attribute باید با :encoding کدگذاری شده باشد.',
    'ends_with'        => ':attribute باید با این مقدار تمام شود: :values.',
    'enum'             => ':attribute انتخاب شده، معتبر نیست.',
    "exists"           => ":attribute انتخاب شده، معتبر نیست.",
    'extensions'       => 'فیلد :attribute باید یکی از این پسوندها را داشته باشد: :values.',
    'file' 	       => 'فیلد :attribute باید فایل باشد.',
    "filled"           => "فیلد :attribute الزامی است",
    'gt' => [
        'numeric' => ':attribute باید بیشتر از :value باشد.',
        'file'    => ':attribute باید بیشتر از :value کیلوبایت باشد.',
        'string'  => ':attribute باید بیشتر از :value کاراکتر باشد.',
        'array'   => ':attribute باید بیشتر از :value ایتم باشد.',
    ],
    'gte' => [
        'numeric' => ':attribute باید بیشتر یا برابر :value باشد.',
        'file'    => ':attribute باید بیشتر یا برابر :value کیلوبایت باشد.',
        'string'  => ':attribute باید بیشتر یا برابر :value کاراکتر باشد.',
        'array'   => ':attribute باید :value ایتم یا بیشتر را داشته باشد.',
    ],
    'hex_color'        => ':attribute باید یک رنگ هگزادسیمال معتبر باشد.',
    "image"            => ":attribute باید تصویر باشد.",
    "in"               => ":attribute انتخاب شده، معتبر نیست.",
    'in_array'         => 'فیلد :attribute در :other موجود نیست.',
    'in_array_keys'    => 'فیلد :attribute باید حداقل شامل یکی از این کلیدها باشد: :values.',
    "integer"          => ":attribute باید نوع داده ای عددی (integer) باشد.",
    "ip"               => ":attribute باید IP آدرس معتبر باشد.",
    'ipv4'             => ':attribute باید یک ادرس درست IPv4 باشد.',
    'ipv6'             => ':attribute باید یک ادرس درست IPv6 باشد.',
    'json'             => ':attribute باید یک مقدار درست JSON باشد.',
    'list'             => 'فیلد :attribute باید یک لیست باشد.',
    'lowercase'        => ':attribute باید با حروف کوچک باشد.',
    'lt' => [
        'numeric' => ':attribute باید کمتر از :value باشد.',
        'file'    => ':attribute باید کمتر از :value کیلوبایت باشد.',
        'string'  => ':attribute باید کمتر از :value کاراکتر باشد.',
        'array'   => ':attribute باید کمتر از :value ایتم داشته باشد.',
    ],
    'lte' => [
        'numeric' => ':attribute باید کمتر یا برابر :value باشد.',
        'file'    => ':attribute باید کمتر یا برابر :value کیلوبایت باشد.',
        'string'  => ':attribute باید کمتر یا برابر :value کاراکتر باشد.',
        'array'   => ':attribute باید :value ایتم یا کمتر را داشته باشد.',
    ],
    'mac_address'      => ':attribute باید یک آدرس MAC معتبر باشد.',
    "max"              => [
        "numeric" => ":attribute نباید بزرگتر از :max باشد.",
        "file"    => ":attribute نباید بزرگتر از :max کیلوبایت باشد.",
        "string"  => ":attribute نباید بیشتر از :max کاراکتر باشد.",
        "array"   => ":attribute نباید بیشتر از :max آیتم باشد.",
    ],
    'max_digits'       => ':attribute نباید بیشتر از :max رقم داشته باشد.',
    "mimes"            => ":attribute باید یکی از فرمت های :values باشد.",
    'mimetypes'        => ':attribute باید تایپ ان از نوع: :values باشد.',
    "min"              => [
        "numeric" => ":attribute نباید کوچکتر از :min باشد.",
        "file"    => ":attribute نباید کوچکتر از :min کیلوبایت باشد.",
        "string"  => ":attribute نباید کمتر از :min کاراکتر باشد.",
        "array"   => ":attribute نباید کمتر از :min آیتم باشد.",
    ],
    'min_digits'       => ':attribute باید حداقل :min رقم داشته باشد.',
    'missing'          => 'فیلد :attribute نباید وجود داشته باشد.',
    'missing_if'       => 'هنگامی که :other برابر با :value است، فیلد :attribute نباید وجود داشته باشد.',
    'missing_unless'   => 'فیلد :attribute نباید وجود داشته باشد مگر اینکه :other برابر با :value باشد.',
    'missing_with'     => 'زمانی که :values موجود است، فیلد :attribute نباید وجود داشته باشد.',
    'missing_with_all' => 'زمانی که :values موجود هستند، فیلد :attribute نباید وجود داشته باشد.',
    'multiple_of'      => ':attribute باید ضریبی از :value باشد.',
    "not_in"           => ":attribute انتخاب شده، معتبر نیست.",
    'not_regex'        => ':attribute فرمت معتبر نیست.',
    "numeric"          => ":attribute باید شامل عدد باشد.",
    'password' => [
        'letters'       => ':attribute باید حداقل شامل یک حرف باشد.',
        'mixed'         => ':attribute باید حداقل شامل یک حرف بزرگ و یک حرف کوچک باشد.',
        'numbers'       => ':attribute باید حداقل شامل یک عدد باشد.',
        'symbols'       => ':attribute باید حداقل شامل یک نماد باشد.',
        'uncompromised' => ':attribute وارد شده در یک نشت اطلاعات دیده شده است. لطفا :attribute دیگری انتخاب کنید.',
    ],
    'present'          => ':attribute باید وجود داشته باشد.',
    'present_if'       => 'هنگامی که :other برابر با :value است، فیلد :attribute باید وجود داشته باشد.',
    'present_unless'   => 'فیلد :attribute باید وجود داشته باشد مگر اینکه :other برابر با :value باشد.',
    'present_with'     => 'زمانی که :values موجود است، فیلد :attribute باید وجود داشته باشد.',
    'present_with_all' => 'زمانی که :values موجود هستند، فیلد :attribute باید وجود داشته باشد.',
    'prohibited'       => 'فیلد :attribute ممنوع است.',
    'prohibited_if'    => 'هنگام که :other، :value است فیلد :attribute ممنوع است.',
    'prohibited_if_accepted' => 'هنگامی که :other پذیرفته شده است، فیلد :attribute ممنوع است.',
    'prohibited_if_declined' => 'هنگامی که :other رد شده است، فیلد :attribute ممنوع است.',
    'prohibited_unless' => ':attribute ممنوع است مگر اینکه :other برابر با (:values) باشد.',
    'prohibits'        => 'هنگام ورود فیلد :attribute، وارد کردن فیلد :other ممنوع است.',
    "regex"            => ":attribute یک فرمت معتبر نیست",
    "required"         => "فیلد :attribute الزامی است",
    'required_array_keys' => 'فیلد :attribute باید شامل این کلیدها باشد: :values.',
    "required_if"      => "فیلد :attribute هنگامی که :other برابر با :value است، الزامیست.",
    'required_if_accepted' => 'هنگامی که :other پذیرفته شده است، فیلد :attribute الزامی است.',
    'required_if_declined' => 'هنگامی که :other رد شده است، فیلد :attribute الزامی است.',
    'required_unless'  => 'فیلد :attribute الزامیست مگر این فیلد :other مقدارش :values باشد.',
    "required_with"    => ":attribute الزامی است زمانی که :values موجود است.",
    "required_with_all" => ":attribute الزامی است زمانی که :values موجود است.",
    "required_without" => ":attribute الزامی است زمانی که :values موجود نیست.",
    "required_without_all" => ":attribute الزامی است زمانی که هیچ یک از :values موجود نیستند.",
    "same"             => ":attribute و :other باید مانند هم باشند.",
    "size"             => [
        "numeric" => ":attribute باید برابر با :size باشد.",
        "file"    => ":attribute باید برابر با :size کیلوبایت باشد.",
        "string"  => ":attribute باید برابر با :size کاراکتر باشد.",
        "array"   => ":attribute باید شامل :size آیتم باشد.",
    ],
    'starts_with'      => ':attribute باید با یکی از این مقادیر شروع شود: :values.',
    "string"           => ":attribute باید رشته باشد.",
    "timezone"         => "فیلد :attribute باید یک منطقه صحیح باشد.",
    "unique"           => ":attribute قبلا انتخاب شده است.",
    'uploaded'         => 'فیلد :attribute به درستی اپلود نشد.',
    'uppercase'        => ':attribute باید با حروف بزرگ باشد.',
    "url"              => "فرمت آدرس :attribute اشتباه است.",
    'ulid'             => ':attribute باید یک ULID معتبر باشد.',
    'uuid'             => ':attribute باید یک فرمت درست UUID باشد.',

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

    'custom' => [],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap attribute place-holders
    | with something more reader friendly such as E-Mail Address instead
    | of "email". This simply helps us make messages a little cleaner.
    |
    */
    'attributes' => [
        "name" => "نام",
        "username" => "نام کاربری",
        "email" => "پست الکترونیکی",
        "firstname" => "نام",
        "lastname" => "نام خانوادگی",
        "family" => "نام خانوادگی",
        "password" => "رمز عبور",
        "password_confirmation" => "تاییدیه ی رمز عبور",
        "city" => "شهر",
        "province" => "ولایت",
        "district" => "ولسوالی",
        "country" => "کشور",
        "address" => "نشانی",
        "phone" => "تلفن",
        "mobile" => "تلفن همراه",
        "age" => "سن",
        "sex" => "جنسیت",
        "gender" => "جنسیت",
        "day" => "روز",
        "month" => "ماه",
        "year" => "سال",
        "hour" => "ساعت",
        "minute" => "دقیقه",
        "second" => "ثانیه",
        "title" => "عنوان",
        "text" => "متن",
        "content" => "محتوا",
        "description" => "توضیحات",
        "excerpt" => "گلچین کردن",
        "date" => "تاریخ",
        "time" => "زمان",
        "available" => "موجود",
        "size" => "اندازه",
	"file" => "فایل",
	"fullname" => "نام کامل"
    ],
];
