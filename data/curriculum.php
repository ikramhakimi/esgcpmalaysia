<?php

/**
 * Seed: Curriculum programme content
 * Purpose: Shared copy and facts for the curriculum page and any template built on the same programme.
 * Structure: One key per content domain. Values are plain copy only; layout classes, positions and colours
 *            stay in the sections that render them.
 * Data: Read with seed('curriculum.<key>'), e.g. seed('curriculum.event.venue').
 *       Example programme data for template development; confirm dates, fees and venue before launch.
 */

return [
  'meta'          => [
    'title'       => 'ESG Certified Professional (ESGCP) Programme | ESGCP Malaysia',
    'description' => 'Three days of ESG training in Kuala Lumpur, ending with the ESGCP exam. '
      . 'For business leaders, ESG professionals and anyone building ESG expertise. HRD Corp claimable.',
  ],

  'programme'     => [
    'name'          => 'ESG Certified Professional (ESGCP) Programme',
    'name_lines'    => ['ESG Certified', 'Professional Programme'],
    'short_name'    => 'ESGCP',
    'brand'         => 'ESGCP®',
    'organiser'     => 'ESGCP Malaysia',
    'summary'       => 'Three days of ESG training in Kuala Lumpur, ending with the ESGCP exam.',
    'audience'      => 'Open to business leaders, ESG professionals, consultants, finance, real estate and '
      . 'construction professionals, academics and students.',
    'audience_list' => [
      'Business leaders and executives',
      'ESG and sustainability professionals',
      'Consultants and corporate professionals',
      'Finance, real estate and construction professionals',
      'Academics, students and graduates',
      'Anyone building ESG expertise',
    ],
    'proof'         => 'Taught by ESG practitioners',
    'presenters'    => [
      ['short_name' => 'AEC',        'name' => 'Allied Environmental Consultants'],
      ['short_name' => 'Nottingham', 'name' => 'University of Nottingham Malaysia'],
      ['short_name' => 'CHKLC',      'name' => 'The Chamber of Hong Kong Listed Companies'],
    ],
    'hrd_corp'      => [
      'label'  => 'HRD Corp claimable',
      'number' => '10001752441',
    ],
    // Frameworks and topic areas listed in the programme overview.
    'standards'     => ['IFRS S1', 'IFRS S2', 'GRI', 'Bursa SRG', 'NSRF'],
    'key_topics'    => ['GHG accounting', 'Climate risk', 'Nature', 'Social', 'Governance'],
  ],

  'event'         => [
    'year'          => '2027',
    'starts_at'     => '2027-08-13T10:00',
    'dates_label'   => 'Aug 13–15, 2027',
    'registration'  => '09:00',
    'city'          => 'Kuala Lumpur',
    'venue'         => 'KL Convention Centre',
    'venue_full'    => 'Kuala Lumpur Convention Centre',
    'address'       => 'Jalan Pinang, 50088 Kuala Lumpur',
    'directions'    => 'https://www.google.com/maps/search/?api=1&query=Kuala+Lumpur+Convention+Centre',
    'venue_notes'   => ['Near KLCC LRT', 'Covered parking', 'Step-free access'],
  ],

  'links'         => [
    'register'      => '#pricing-heading',
    'pricing'       => '#pricing-heading',
    'agenda'        => '#agenda-heading',
    'speakers'      => '#speakers-heading',
    'venue'         => '#venue-heading',
    'calendar'      => '#',
    'enquiry'       => '#',
    'handbook'      => 'https://esgcpmalaysia.com/examination-handbook',
  ],

  'navigation'    => [
    ['icon' => 'calendar-line',       'label' => 'Agenda',   'href' => '#agenda-heading'],
    ['icon' => 'shield-check-line',   'label' => 'Exam',     'href' => '#certifications-heading'],
    ['icon' => 'user-line',           'label' => 'Trainers', 'href' => '#speakers-heading'],
    ['icon' => 'shopping-bag-4-line', 'label' => 'Pricing',  'href' => '#pricing-heading'],
  ],

  'socials'       => [
    ['icon' => 'linkedin-box-fill',    'label' => 'LinkedIn', 'href' => '#'],
    ['icon' => 'facebook-circle-fill', 'label' => 'Facebook', 'href' => '#'],
    ['icon' => 'twitter-x-fill',       'label' => 'X',        'href' => '#'],
  ],

  // Short labels reused by the hero chips and topic tags.
  'topics'        => [
    'ifrs-s1-s2'          => 'IFRS S1 & S2',
    'gri'                 => 'GRI',
    'bursa-srg'           => 'Bursa SRG',
    'nsrf'                => 'NSRF',
    'ghg-accounting'      => 'GHG accounting',
    'climate-risk'        => 'Climate risk',
    'nature'              => 'Nature',
    'social'              => 'Social',
    'governance'          => 'Governance',
    'transition-planning' => 'Transition planning',
    'materiality'         => 'Materiality',
  ],

  'highlights'    => [
    'HRD Corp claimable',
    'Three days in Kuala Lumpur',
    'IFRS S1, IFRS S2, GRI, Bursa SRG and NSRF',
    'Malaysian case studies',
    'Group sustainability report',
    'Exam on day three',
    'Exam in English or Malay',
  ],

  'outcomes'      => [
    'title'       => 'ESG skills you can use at work',
    'description' => 'Apply reporting frameworks to Malaysian business cases and draft a sustainability report '
      . 'with your group.',
    'items'       => [
      [
        'icon'        => 'dossier-line',
        'title'       => 'Build ESG knowledge',
        'description' => 'Understand ESG principles and frameworks, including IFRS S1, IFRS S2, GRI, Bursa SRG and '
          . 'NSRF.',
      ],
      [
        'icon'        => 'compasses-2-line',
        'title'       => 'Gain practical skills',
        'description' => 'Apply ESG concepts to real business cases, from materiality to GHG accounting and climate '
          . 'risk.',
      ],
      [
        'icon'        => 'shield-check-line',
        'title'       => 'Strengthen your career profile',
        'description' => 'Work towards the ESGCP credential and show employers you can handle ESG reporting.',
      ],
      [
        'icon'        => 'chat-history-line',
        'title'       => 'Expand your network',
        'description' => 'Work alongside ESG professionals, industry peers and trainers in group sessions.',
      ],
    ],
  ],

  'exam'          => [
    'title'       => 'Earn the ESGCP credential',
    'description' => 'Sit the exam on day three of the programme. Pass to earn the ESGCP credential.',
    'format'      => 'In-person, computer-based · English & Malay',
    'facts'       => [
      ['label' => 'Questions', 'value' => '60'],
      ['label' => 'Duration',  'value' => '90 min'],
      ['label' => 'Pass mark', 'value' => '70%'],
    ],
    'modules'     => [
      'Introduction: evolution of ESG in Malaysia and globally',
      'ESG in the Malaysian business context',
      'Regulatory and reporting frameworks, 2025/2026',
      'ESG governance: board accountability and integration',
      'Materiality assessment and stakeholder engagement',
      'ESG governance structures in Malaysian corporations',
      'Climate risk, carbon reporting and transition strategies',
      'ESG reporting, assurance and compliance frameworks',
      'Framework comparison and sectoral examples',
    ],
  ],

  // Times use HH:MM on 30-minute steps between 10:00 and 18:00 (see sections/curriculum/agenda.php).
  'agenda'        => [
    [
      'label'    => 'Thursday',
      'date'     => 'Aug 13',
      'sessions' => [
        [
          'start' => '10:00',
          'end'   => '11:00',
          'title' => 'Opening address',
          'type'  => 'Keynote',
          'room'  => 'Main Hall',
        ],
        [
          'start' => '11:00',
          'end'   => '13:00',
          'title' => 'ESG in the Malaysian context',
          'type'  => 'Module',
          'room'  => 'Room A',
        ],
        [
          'start' => '13:00',
          'end'   => '14:00',
          'title' => 'Lunch',
          'type'  => 'Break',
          'room'  => 'Lounge',
        ],
        [
          'start' => '14:00',
          'end'   => '16:00',
          'title' => 'Regulatory and reporting frameworks',
          'type'  => 'Module',
          'room'  => 'Room A',
        ],
        [
          'start' => '16:00',
          'end'   => '18:00',
          'title' => 'Materiality assessment',
          'type'  => 'Workshop',
          'room'  => 'Lab 1',
        ],
      ],
    ],
    [
      'label'    => 'Friday',
      'date'     => 'Aug 14',
      'sessions' => [
        [
          'start' => '10:00',
          'end'   => '11:30',
          'title' => 'Board accountability and governance',
          'type'  => 'Module',
          'room'  => 'Room A',
        ],
        [
          'start' => '11:30',
          'end'   => '13:00',
          'title' => 'Applying IFRS S1 and S2',
          'type'  => 'Panel',
          'room'  => 'Main Hall',
        ],
        [
          'start' => '13:00',
          'end'   => '14:00',
          'title' => 'Lunch',
          'type'  => 'Break',
          'room'  => 'Lounge',
        ],
        [
          'start' => '14:00',
          'end'   => '15:30',
          'title' => 'GHG accounting',
          'type'  => 'Workshop',
          'room'  => 'Lab 1',
        ],
        [
          'start' => '15:30',
          'end'   => '18:00',
          'title' => 'Malaysian sector case studies',
          'type'  => 'Case study',
          'room'  => 'Room B',
        ],
      ],
    ],
    [
      'label'    => 'Saturday',
      'date'     => 'Aug 15',
      'sessions' => [
        [
          'start' => '10:00',
          'end'   => '11:00',
          'title' => 'Climate risk and transition planning',
          'type'  => 'Module',
          'room'  => 'Room A',
        ],
        [
          'start' => '11:00',
          'end'   => '13:00',
          'title' => 'Group report review',
          'type'  => 'Workshop',
          'room'  => 'Lab 1',
        ],
        [
          'start' => '13:00',
          'end'   => '14:00',
          'title' => 'Lunch',
          'type'  => 'Break',
          'room'  => 'Lounge',
        ],
        [
          'start' => '14:00',
          'end'   => '15:30',
          'title' => 'ESGCP exam',
          'type'  => 'Exam',
          'room'  => 'Room A',
        ],
        [
          'start' => '16:00',
          'end'   => '17:00',
          'title' => 'Closing and next steps',
          'type'  => 'Session',
          'room'  => 'Main Hall',
        ],
      ],
    ],
  ],

  'trainers'      => [
    [
      'name'     => 'Ioannes Tang Yu Hoe',
      'role'     => 'Lead trainer',
      'company'  => 'ESGCP Malaysia',
      'portrait' => 'assets/images/home/ioannes-tang.webp',
    ],
    [
      'name'     => 'Wendy Gan Siew Wei',
      'role'     => 'Trainer',
      'company'  => 'ESGCP Malaysia',
      'portrait' => 'assets/images/home/wendy-gan.webp',
    ],
    [
      'name'     => 'Kelsey Chen',
      'role'     => 'Sustainability manager',
      'company'  => 'Invited speaker',
      'portrait' => 'assets/images/home/kelsey-chen.webp',
    ],
  ],

  'testimonials'  => [
    [
      'quote' => 'The programme was exceptionally well organised, with a strong lineup of trainers and sessions that '
        . 'stayed relevant from start to finish.',
      'name'  => 'Kelsey Chen',
      'role'  => 'Sustainability manager',
      'image' => 'assets/images/home/kelsey-chen.webp',
    ],
  ],

  'pricing'       => [
    'plans'  => [
      [
        'name'        => 'Standard',
        'description' => 'Three days of training and one ESGCP exam sitting.',
        'price'       => 'RM 1,299',
        'price_was'   => 'RM 1,599',
        'features'    => ['All modules and workshops', 'Case study workbook', 'One exam sitting'],
        'featured'    => false,
      ],
      [
        'name'        => 'Premium',
        'description' => 'Everything in Standard, plus a free resit and a review of your group report.',
        'price'       => 'RM 1,799',
        'price_was'   => 'RM 2,099',
        'features'    => ['Everything in Standard', 'One free resit within 12 months', 'Trainer feedback on your report'],
        'featured'    => true,
      ],
    ],
    'extras' => [
      ['icon' => 'download-line',  'label' => 'Programme materials'],
      ['icon' => 'file-copy-line', 'label' => 'Reporting templates'],
      ['icon' => 'stack-line',     'label' => 'Trainer slides'],
      ['icon' => 'check-line',     'label' => 'Certificate of attendance'],
    ],
  ],

  // Keys match the logo IDs in assets/images/logos-sprite.json.
  'organizations' => [
    'university-of-nottingham'                        => 'University of Nottingham Malaysia',
    'mycrest'                                         => 'MyCREST',
    'cidb-malaysia'                                   => 'CIDB Malaysia',
    'hkira'                                           => 'Hong Kong Investor Relations Association',
    'certified-esg-strategists'                       => 'Certified ESG Strategists',
    'hong-kong-chartered-governance-institute'        => 'The Hong Kong Chartered Governance Institute',
    'our-hong-kong-foundation'                        => 'Our Hong Kong Foundation',
    'green-council'                                   => 'Green Council',
    'hkicpa'                                          => 'Hong Kong Institute of Certified Public Accountants',
    'hong-kong-association-of-financial-advisors'     => 'The Hong Kong Association of Financial Advisors',
    'cpa-australia'                                   => 'CPA Australia',
    'astri'                                           => 'ASTRI',
    'institute-of-compliance-officers'                => 'Institute of Compliance Officers',
    'gba-carbon-neutrality-association'               => 'GBA Carbon Neutrality Association',
    'esg-academy'                                     => 'ESG Academy',
    'fhki'                                            => 'Federation of Hong Kong Industries',
    'lingnan-university'                              => 'Lingnan University',
    'hkgbc'                                           => 'Hong Kong Green Building Council',
    'association-of-family-offices-in-asia'           => 'Association of Family Offices in Asia',
    'pieaa'                                           => 'Public Interest Entity Auditors Association Limited',
    'grant-thornton'                                  => 'Grant Thornton',
    'ey'                                              => 'EY',
    'hkcmp'                                           => 'Association of Hong Kong Capital Market Practitioners',
    'chartered-accountants-australia-and-new-zealand' => 'Chartered Accountants Australia and New Zealand',
    'crecchki'                                        => 'CRECCHKI',
    'tech-on-fire'                                    => 'Tech on Fire',
    'bdo'                                             => 'BDO',
    'gba-hong-kong-women-entrepreneurs-association'   => 'Greater Bay Area Hong Kong Women Entrepreneurs Association',
    'hkined'                                          => 'The Hong Kong Independent Non-Executive Director Association',
    'ifphk'                                           => 'Institute of Financial Planners of Hong Kong',
  ],
];
