<?php

return [
    // Meta & Hero
    'title' => 'Bakalavr dasturlari',
    'subtitle' => 'ISFT’da zamonaviy bilimlar va amaliy loyihalar bilan boshlang!',
    'skip_to_content' => 'Kontentga o‘tish',
    'years' => 'yil',

    // TOC
    'toc' => [
        'title'  => 'Mundarija',
        'about'  => 'ISFT haqida',
        'period' => 'Qabul davri',
        'majors' => 'Yo‘nalishlar',
        'quota'  => 'Kvotalar',
        'apply'  => 'Ro‘yxatdan o‘tish',
        'exam'   => 'Imtihon',
        'tuition'=> 'To‘lov miqdori',
        'grants' => 'Grantlar',
    ],

    // About
    'about' => [
        'title' => 'ISFT haqida',
        'p1'    => 'ISFT — xalqaro hamkorlikka ega, amaliyotga yo‘naltirilgan innovatsion taʼlim muassasasi.',
        'p2'    => 'Talabalar zamonaviy laboratoriyalar, mentorlik va real loyihalar orqali tajriba orttiradilar.',
        'p3'    => 'Bakalavr bosqichi uchun barcha yo‘nalishlar tegishli davlat standartlariga muvofiq.',
        'note'  => 'Eslatma',
    ],

    // Period
    'period' => [
        'title'      => 'Qabul davri',
        'reg_open'   => 'Ro‘yxatdan o‘tish boshlanishi',
        'reg_close'  => 'Ro‘yxatdan o‘tish yakuni',
        'open_text'  => '1-iyun 2025',
        'close_text' => '20-avgust 2025',
        'notes' => [
            'documents'  => 'Hujjatlar onlayn tarzda qabul qilinadi.',
            'study_mode' => 'Kunduzgi va sirtqi shakllar mavjud (yo‘nalishga qarab).',
            'time'       => 'Ofis vaqti: dushanba–shanba, 09:00–18:00.',
            'schedule'   => 'Imtihon va suhbat muddatlari oldindan eʼlon qilinadi.',
        ],
    ],

    // Majors
    'majors' => [
        'title'   => 'Yo‘nalishlar',
        'caption' => 'ISFT bakalavr yo‘nalishlari va o‘qitish tili',
        'th' => [
            '0' => 'Yo‘nalish',
            '1' => 'Muddat',
            '2' => 'Taʼlim tili',
            '3' => 'Asosiy fanlar',
        ],
    ],

    // Quota
    'quota' => [
        'title'   => 'Kvotalar',
        'note'    => 'Kvotalar hujjatlar tasdiqlangandan so‘ng rasmiy buyruq bilan eʼlon qilinadi.',
        'caption' => 'Yo‘nalishlar bo‘yicha qabul kvotalari',
        'th' => [
            '0' => 'Yo‘nalish',
            '1' => 'Kunduzgi',
            '2' => 'Sirtqi',
        ],
        'footnote' => 'Eslatma: Kvotalar bo‘yicha o‘zgarishlar bo‘lishi mumkin.',
    ],

    // Apply
    'apply' => [
        'title'      => 'Ro‘yxatdan o‘tish',
        'req_title'  => 'Kerakli hujjatlar',
        'req' => [
            '0' => 'Rektor nomiga ariza',
            '1' => 'Pasport yoki ID-karta nusxasi',
            '2' => 'Akademik litsey/kollej yoki maktab attestati ilovasi bilan',
            '3' => 'Shaxsiy mobil raqam (SMS qabul qilishi kerak)',
        ],
        'steps_title' => 'Bosqichlar',
        'steps' => [
            '0' => 'onlayn ariza topshirish',
            '1' => 'Shaxsiy maʼlumotlarni to‘ldirish',
            '2' => 'SMS kod orqali tasdiqlash',
            '3' => 'Taʼlim yo‘nalishini tanlash',
            '4' => 'Hujjatlarni yuklash',
            '5' => 'Til sertifikat(lar)ini kiritish (agar bo‘lsa)',
            '6' => 'Maʼlumotlarni tekshirish',
            '7' => 'Arizani yakuniy tasdiqlash',
        ],
        'success'      => 'Muvaffaqiyatli ro‘yxatdan o‘tildi',
        'success_text' => 'Tasdiqlangach, telefon raqamingizga xabar yuboriladi.',
    ],

    // Exam
    'exam' => [
        'title'   => 'Imtihon talablari',
        'intro'   => 'Bakalavr qabulida test sinovlari va/yoki suhbat belgilangan tartibda o‘tkaziladi.',
        'schedule' => [
            'label'   => 'Imtihonlar',
            'results' => 'Natijalar eʼlon qilinishi',
        ],
        'table_caption' => 'Yo‘nalishlar kesimida test fanlari va bonuslar',
        'th' => [
            'major'   => 'Yo‘nalish',
            'subjects'=> 'Fanlar',
            'bonus'   => 'Bonus',
        ],
        'bonus' => [
            'cs'  => 'Matematika/fizika bo‘yicha yuqori natijalar uchun qo‘shimcha ball',
            'acc' => 'Profil fanlari bo‘yicha sertifikatlar uchun qo‘shimcha ball',
            'ped' => 'Pedagogik ko‘nikmalar bo‘yicha sinovlar hisobga olinadi',
            'lang'=> 'Chet tili sertifikatlari uchun qo‘shimcha ball',
        ],
        'lang_bonus_title' => 'Chet tili sertifikatlari bo‘yicha bonus',
        'lang_bonus_intro' => 'Amaldagi nizomga muvofiq, sertifikat darajasiga qarab bonus ball berilishi mumkin.',
        'lang_bonus' => [
            '0' => 'B2 — maksimal bonusgacha',
            '1' => 'C1 — yuqori bonus',
            '2' => 'C2 — eng yuqori bonus',
        ],
        'scoring_title' => 'Baholash mezonlari (oriyentir)',
        'scoring' => [
            'exam'        => 'Kirish testi',
            'certificate' => 'Sertifikat bonuslari',
            'total'       => 'Umumiy maksimal ball',
        ],
    ],

    // Tuition
    'tuition' => [
        'title'         => 'To‘lov miqdori',
        'amount_label'  => 'Yillik kontrakt',
        'amount_value'  => 'BHM asosida',
        'amount_sum'    => 'Eʼlon qilinadi',
        'discount_label'=> 'Oilaviy chegirma',
        'discount_note' => '2 va undan ortiq oila aʼzosi o‘qisa, chegirma beriladi.',
        'discount_title'=> 'Chegirma',
        'discount'      => 'Chegirmalar yo‘nalish va shaklga ko‘ra farqlanishi mumkin.',
    ],

    // Grants
    'grants' => [
        'title'   => 'Grantlar',
        'content' => 'Iqtidorli abituriyentlar uchun turli stipendiya va grant dasturlari mavjud.',
    ],

    // CTA & PDF
    'cta' => [
        'title'    => 'Bakalavr dasturiga qo‘shiling!',
        'subtitle' => 'ISFT bilan karyerangizni bugun boshlang.',
    ],
    'cta_apply' => 'Ariza topshirish',

    'pdf' => [
        'open'         => 'Reglament (PDF)',
        'modal_title'  => 'Bakalavr qabul reglamenti (PDF)',
        'close'        => 'Yopish',
        'open_new'     => 'Yangi oynada ochish',
        'download'     => 'Yuklab olish',
        'print'        => 'Chop etish',
        'loading'      => 'Yuklanmoqda…',
        'blocked'      => 'PDF ko‘rinmayapti',
        'fallback_text'=> 'Sahifa PDF’ni bloklayapti. Yangi oynada oching yoki yuklab oling.',
    ],
];
