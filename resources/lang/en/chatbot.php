<?php

return [
    'title'        => 'Ak Bulut assistant',
    'subtitle'     => 'We usually reply within a few hours',
    'open'         => 'Chat with us',
    'close'        => 'Close chat',
    'footer_link'  => 'Chat with us online',
    'placeholder'  => 'Type your answer…',
    'type_or'      => 'Or type your own answer…',
    'send'         => 'Send',
    'skip'         => 'Skip',
    'restart'      => 'Start over',

    'greeting' => 'Hello! 👋 I\'m the Ak Bulut assistant. I\'ll ask a few quick questions so our team can help you properly.',

    'q_topic'    => 'What can we help you with?',
    'topics' => [
        'products' => 'Products & prices',
        'install'  => 'Ceiling installation / advice',
        'partner'  => 'Partnership & wholesale',
        'gips'     => 'Turkmen Gips',
        'other'    => 'Something else',
    ],

    'q_kind' => [
        'products' => 'Which product are you interested in?',
        'install'  => 'What do you need?',
        'partner'  => 'What kind of cooperation are you looking for?',
        'gips'     => 'Which Turkmen Gips product are you interested in?',
    ],
    'kinds' => [
        'products' => ['Vinyl ceiling panels', 'Lay-in / Clip-in systems', 'Profiles & accessories', 'I\'m not sure yet'],
        'install'  => ['New ceiling', 'Replacing / repairing a ceiling', 'Just advice'],
        'partner'  => ['Dealer / reseller', 'Contractor / big project', 'Distribution'],
        'gips'     => ['Gypsum board', 'Dry building mixes', 'Other'],
    ],

    'q_volume'  => 'About how much do you need? (area in m² or quantity)',
    'q_city'    => 'Which city or region is the project in?',
    'q_details' => 'Anything else our team should know?',

    'q_intro'   => 'Great, thank you! Now let\'s leave your contact details so one of us can reach you.',
    'q_name'    => 'What is your name?',
    'q_phone'   => 'What phone number can we reach you on? (WhatsApp is fine)',
    'q_email'   => 'Your email (optional)',

    'bad_phone' => 'Please enter a valid phone number, for example +993 6X XXXXXX.',
    'bad_email' => 'That email doesn\'t look right. Please check it or press Skip.',
    'bad_name'  => 'Please enter your name.',

    'sending'   => 'Sending your request…',
    'done'      => 'Thank you, :name! ✅ One of our team members will contact you very soon.',
    'done_hint' => 'In a hurry? Call us: +993 12 754244',
    'error'     => 'Sorry, something went wrong and we could not send your request. Please call us on +993 12 754244 or email info.akbulut.es@gmail.com.',

    // Summary labels for the email (sent to staff in English), shown to user too
    'labels' => [
        'topic'   => 'Topic',
        'kind'    => 'Interest',
        'volume'  => 'Quantity / area',
        'city'    => 'City / region',
        'details' => 'Notes',
        'name'    => 'Name',
        'phone'   => 'Phone',
        'email'   => 'Email',
    ],
];
