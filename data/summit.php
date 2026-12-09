<?php

/**
 * Seed: Summit editorial content
 * Purpose: Provide Summit programme copy, navigation and photography.
 * Data: Facts, pricing, people and agenda come from the shared curriculum seed.
 */

return [
  'navigation'  => [
    ['label' => 'Overview', 'href' => '#overview'],
    ['label' => 'Schedule', 'href' => '#schedule'],
    ['label' => 'Trainers', 'href' => '#trainers'],
    ['label' => 'Exam',     'href' => '#exam'],
    ['label' => 'Venue',    'href' => '#venue'],
  ],
  'photos'      => [
    'event' => [
      'path' => 'assets/images/home/faculty-event.webp',
      'alt'  => 'ESGCP programme participants and trainers',
    ],
    'workshop' => [
      'path' => 'assets/images/home/faculty-workshop.webp',
      'alt'  => 'Trainers taking part in a panel discussion',
    ],
    'group_work' => [
      'path' => 'assets/images/home/faculty-group-work.webp',
      'alt'  => 'Participants talking during the programme',
    ],
    'foundations' => [
      'path' => 'assets/images/home/faculty-foundations.webp',
      'alt'  => 'A trainer presenting to programme participants',
    ],
  ],
  'resources'   => [
    [
      'title'       => 'Reporting',
      'description' => 'IFRS S1 and S2, GRI, Bursa SRG and NSRF',
      'href'        => '#schedule',
      'icon'        => 'dossier-line',
    ],
    [
      'title'       => 'Case studies',
      'description' => 'Practise with Malaysian business cases',
      'href'        => '#programme-in-practice',
      'icon'        => 'compasses-2-line',
    ],
    [
      'title'       => 'Certification',
      'description' => 'Prepare for the ESGCP exam',
      'href'        => '#exam-details',
      'icon'        => 'shield-check-line',
    ],
  ],
  'schedule'    => [
    'day_titles'           => [
      'Aug 13' => 'Start with the reporting foundations',
      'Aug 14' => 'Apply the frameworks',
      'Aug 15' => 'Bring it together and sit the exam',
    ],
    'session_descriptions' => [
      'Opening address'                      => 'Get oriented to the programme and the three-day learning plan.',
      'ESG in the Malaysian context'          => 'Explore how ESG priorities connect to decisions '
        . 'in Malaysian businesses.',
      'Regulatory and reporting frameworks'  => 'Compare reporting requirements and where each framework applies.',
      'Materiality assessment'               => 'Identify material issues and consider which stakeholders to involve.',
      'Board accountability and governance'  => 'Examine how boards oversee ESG risks, decisions and disclosures.',
      'Applying IFRS S1 and S2'               => 'Discuss what businesses disclose about sustainability '
        . 'and climate risk.',
      'GHG accounting'                       => 'Work through how to identify and classify greenhouse gas emissions.',
      'Malaysian sector case studies'         => 'Apply reporting concepts to examples from Malaysian industries.',
      'Climate risk and transition planning' => 'Connect climate risks to the decisions that shape a transition plan.',
      'Group report review'                  => 'Review your draft sustainability report with your group.',
      'ESGCP exam'                           => 'Sit the in-person, computer-based exam in English or Malay.',
      'Closing and next steps'               => 'Recap the programme and review the next steps for participants.',
    ],
  ],
  'intro'       => 'Build practical ESG skills through Malaysian case studies. Work with your group to draft a '
    . 'sustainability report, then sit the ESGCP exam on day three.',
  'pass_intro'  => 'Both passes include all three days of training, programme materials and one ESGCP exam sitting.',
  'contact_url' => 'https://wa.me/60125496238',
];
