<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'More Space',
    'description' => 'A vertical spacer content element with a visual slider control in the backend to define pixel-based spacing.',
    'category' => 'fe',
    'author' => 'Björn Kindler',
    'author_email' => 'info@kindler-webservices.de',
    'state' => 'stable',
    'version' => '1.0.0',
    'constraints' => [
        'depends' => [
            'typo3' => '11.5.0-14.99.99',
            'fluid_styled_content' => '11.5.0-14.99.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
