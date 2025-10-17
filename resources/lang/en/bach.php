<?php

return [
    // Meta & Hero
    'title' => 'Bachelor’s Programs',
    'subtitle' => 'Start strong at ISFT with modern skills and hands-on projects.',
    'skip_to_content' => 'Skip to content',
    'years' => 'years',

    // TOC
    'toc' => [
        'title'  => 'Table of Contents',
        'about'  => 'About ISFT',
        'period' => 'Application Period',
        'majors' => 'Majors',
        'quota'  => 'Quotas',
        'apply'  => 'How to Apply',
        'exam'   => 'Examination',
        'tuition'=> 'Tuition',
        'grants' => 'Grants',
    ],

    // About
    'about' => [
        'title' => 'About ISFT',
        'p1'    => 'ISFT is an innovation-driven institution with strong industry and international partnerships.',
        'p2'    => 'Students gain experience through modern labs, mentorship, and real-world projects.',
        'p3'    => 'All bachelor programs comply with national higher-education standards.',
        'note'  => 'Note',
    ],

    // Period
    'period' => [
        'title'      => 'Application Period',
        'reg_open'   => 'Registration Opens',
        'reg_close'  => 'Registration Closes',
        'open_text'  => 'June 1, 2025',
        'close_text' => 'August 20, 2025',
        'notes' => [
            'documents'  => 'Applications are submitted online.',
            'study_mode' => 'Full-time and part-time options (depending on major).',
            'time'       => 'Office hours: Mon–Sat, 09:00–18:00.',
            'schedule'   => 'Exam and interview dates are announced in advance.',
        ],
    ],

    // Majors
    'majors' => [
        'title'   => 'Majors',
        'caption' => 'ISFT Bachelor majors and language of instruction',
        'th' => [
            '0' => 'Major',
            '1' => 'Duration',
            '2' => 'Language',
            '3' => 'Core Subjects',
        ],
    ],

    // Quota
    'quota' => [
        'title'   => 'Quotas',
        'note'    => 'Quotas are finalized by official order after document verification.',
        'caption' => 'Intake quotas by major',
        'th' => [
            '0' => 'Major',
            '1' => 'Full-time',
            '2' => 'Part-time',
        ],
        'footnote' => 'Note: Quotas may be subject to change.',
    ],

    // Apply
    'apply' => [
        'title'      => 'How to Apply',
        'req_title'  => 'Required Documents',
        'req' => [
            '0' => 'Application addressed to the Rector',
            '1' => 'Passport or ID card (copy)',
            '2' => 'School diploma or Lyceum/College diploma with transcript',
            '3' => 'Personal mobile number (must receive SMS)',
        ],
        'steps_title' => 'Steps',
        'steps' => [
            '0' => 'submit an online application',
            '1' => 'Fill in personal details',
            '2' => 'Verify via SMS code',
            '3' => 'Choose your major',
            '4' => 'Upload documents',
            '5' => 'Add language certificates (if any)',
            '6' => 'Review your data',
            '7' => 'Confirm and submit',
        ],
        'success'      => 'Registration successful',
        'success_text' => 'You will receive a confirmation SMS after approval.',
    ],

    // Exam
    'exam' => [
        'title'   => 'Examination Requirements',
        'intro'   => 'Bachelor admissions include standardized tests and/or interviews per regulations.',
        'schedule' => [
            'label'   => 'Examination window',
            'results' => 'Results announcement',
        ],
        'table_caption' => 'Test subjects and bonus rules by major',
        'th' => [
            'major'   => 'Major',
            'subjects'=> 'Subjects',
            'bonus'   => 'Bonus',
        ],
        'bonus' => [
            'cs'  => 'Extra points for high Math/Physics performance',
            'acc' => 'Extra points for relevant certificates',
            'ped' => 'Pedagogical skills may be considered',
            'lang'=> 'Extra points for language certificates',
        ],
        'lang_bonus_title' => 'Language Certificate Bonus',
        'lang_bonus_intro' => 'According to current policy, bonus points may apply by certificate level.',
        'lang_bonus' => [
            '0' => 'B2 — up to bonus threshold',
            '1' => 'C1 — higher bonus',
            '2' => 'C2 — highest bonus',
        ],
        'scoring_title' => 'Scoring (guideline)',
        'scoring' => [
            'exam'        => 'Entrance test',
            'certificate' => 'Certificate bonuses',
            'total'       => 'Total maximum score',
        ],
    ],

    // Tuition
    'tuition' => [
        'title'         => 'Tuition',
        'amount_label'  => 'Annual tuition',
        'amount_value'  => 'Based on base rate',
        'amount_sum'    => 'To be announced',
        'discount_label'=> 'Family discount',
        'discount_note' => 'Applies if 2+ family members study.',
        'discount_title'=> 'Discount',
        'discount'      => 'Discounts vary by major and study mode.',
    ],

    // Grants
    'grants' => [
        'title'   => 'Grants',
        'content' => 'Scholarships and grant programs are available for talented applicants.',
    ],

    // CTA & PDF
    'cta' => [
        'title'    => 'Join a Bachelor’s Program!',
        'subtitle' => 'Kick-start your career at ISFT today.',
    ],
    'cta_apply' => 'Apply now',

    'pdf' => [
        'open'         => 'Regulation (PDF)',
        'modal_title'  => 'Bachelor Admissions Regulation (PDF)',
        'close'        => 'Close',
        'open_new'     => 'Open in new tab',
        'download'     => 'Download',
        'print'        => 'Print',
        'loading'      => 'Loading…',
        'blocked'      => 'PDF blocked',
        'fallback_text'=> 'Your browser blocked the PDF. Open in a new tab or download.',
    ],
];
