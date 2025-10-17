<?php

return [
    'title' => 'Magistratura qabul reglamenti',
    'subtitle' => 'ISFTda magistratura mutaxassisliklariga qabul boshlandi',
    'skip_to_content' => 'Kontentga o‘tish',

    'toc' => [
        'title'  => 'Mundarija',
        'about'  => '1.1 ISFT haqida ma’lumot',
        'period' => '1.2 Qabul va o‘quv davri',
        'majors' => '1.3 Qabul yo‘nalishlari',
        'quota'  => '2.1 Qabul kvotalari',
        'apply'  => '2.2 Ro‘yxatdan o‘tish',
        'exam'   => '2.3 Imtihon',
        'tuition'=> '3.1 Kontrakt summasi',
        'grants' => '3.2 Grantlar',
    ],

    'about' => [
        'title' => 'ISFT haqida ma’lumot',
        'p1'    => "2016-yilda tashkil topgan MChJ “International School of Finance Technology and Science” O‘zbekistondagi ilg‘or innovatsion oliy ta’lim muassasalaridan biridir.",
        'p2'    => "ISFT instituti amaldagi litsenziyaga ko‘ra 4 ta magistratura mutaxassisligiga o‘qitish vakolatiga ega.",
        'p3'    => "Qo‘shimcha 2 ta yo‘nalish bo‘yicha litsenziya olish rejalashtirilgan.",
        'note'  => 'Eslatma',
    ],

    'period' => [
        'title'      => 'Qabul va o‘quv davri',
        'reg_open'   => 'Qabul boshlanishi',
        'reg_close'  => 'Qabul yakuni',
        'open_text'  => '2025-04-21',
        'close_text' => '2025-08-30',
        'notes' => [
            'winter'   => 'Qishki qabul rejalashtirilmagan.',
            'study'    => 'O‘qish: sentyabr — iyun (an’anaviy yozgi qabul).',
            'time'     => 'Darslar: dushanba — juma, 13:30–18:00.',
            'schedule' => 'Dars jadvali akademik yil boshida e’lon qilinadi.',
        ],
    ],

    'majors' => [
        'title'   => 'Qabul yo‘nalishlari',
        'caption' => '2025–2026 o‘quv yili uchun magistratura yo‘nalishlari',
        'th'      => ['Magistratura mutaxassisliklari nomi', 'O‘quv davri', 'Ta’lim tili'],
    ],

    'quota' => [
        'title'   => 'Qabul kvotalari',
        'note'    => 'Qabul yakuniga qadar kvotalar miqdori qayta ko‘rib chiqilishi mumkin.',
        'caption' => 'Yo‘nalishlar kesimidagi rejalashtirilgan kvotalar',
        'th'      => ['Magistratura mutaxassisliklari nomi', 'Kunduzgi qabul rejasi', 'Ta’lim tili (o‘zbek)'],
        'footnote'=> 'Har bir yo‘nalishda 6 nafardan kam bo‘lmagan talabgorlardan guruh shakllantiriladi. Yetarli talabgor to‘planmasa, alternativ yo‘nalish taklif etiladi yoki shartnoma bekor qilinadi.',
    ],

    'apply' => [
        'title'       => 'Ro‘yxatdan o‘tish (hujjat topshirish)',
        'req_title'   => 'Talab etiladigan hujjatlar',
        'steps_title' => 'Ro‘yxatdan o‘tish tartibi',
        'success'     => 'Ro‘yxatdan o‘tish muvaffaqiyatli yakunlangani haqida SMS yuboriladi.',
        'post_title'  => 'Keyingi amallar (intranet.isft.uz)',
    ],

    'exam' => [
        'title' => 'Imtihon',
        'intro' => 'Imtihonlar tanlangan magistratura yo‘nalishi bo‘yicha mutaxassislik fanlaridan o‘tkaziladi. Qabul komissiyasi natijalarni reyting tizimi asosida baholaydi.',
        'schedule' => [
            'interview_label' => 'Suhbat sanalari',
            'mandate_label'   => 'Mandat sanasi',
        ],
        'table_caption'    => 'Mutaxassisliklar va imtihon talablari',
        'lang_bonus_title' => 'Til sertifikatlari uchun qo‘shimcha ball',
        'scoring_title'    => 'Baholash mezonlari',
    ],

    'tuition' => [
        'title'        => 'Kontrakt summasi',
        'amount_label' => 'Yillik kontrakt',
        'discount'     => 'Bir oiladan 2 yoki undan ortiq talaba o‘qisa — har bir talaba uchun 10% chegirma qo‘llanadi.',
    ],

    'grants' => [
        'title'   => 'Grantlar',
        'content' => 'Grantlar shartlari alohida e’lon qilinadi.',
    ],

    'pdf' => [
        'open'        => 'Reglament (PDF)',
        'modal_title' => 'Magistratura qabul reglamenti (PDF)',
        'open_new'    => 'Yangi oynada ochish',
        'download'    => 'Yuklab olish',
        'print'       => 'Chop etish',
        'close'       => 'Yopish',
        'blocked'     => 'PDF ko‘rish brauzer tomonidan bloklangan ko‘rinadi.',
        'fallback_text'=> 'Iltimos, yangi oynada ochish yoki yuklab olish tugmalaridan foydalaning.',
        'loading'     => 'Yuklanmoqda…',
    ],

    'cta_apply' => 'Online ro‘yxatdan o‘tish',
];
