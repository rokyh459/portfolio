<?php
return [
    'name' => 'RokByte',
    'address' => 'Dhaka, Bangladesh',
    'subject' => 'RokByte project inquiry',
    'message' => 'Thank you for your interest in our project. We will get back to you as soon as possible.',
    'email' => getenv('ROKBYTE_EMAIL') ?: 'mdrokeyhossian@gmail.com',
    'sender' => getenv('ROKBYTE_SENDER') ?: '',
    // Empty host uses PHP mail(). Use tls with 587 or ssl with 465.
    'smtp' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'encryption' => 'tls',
        'username' => 'rokyh459@gmail.com',
        'password' => 'fdreccwxxejpygnq',
    ],
    'profiles' => [
        'GitHub' => 'https://github.com/rokyh459',
        'LinkedIn' => 'https://www.linkedin.com/in/roky-hossain47',
        'Telegram' => 'https://t.me/mdrokeyhossian',
        'WhatsApp' => '',
    ],
    // Add only approved client quotes here, as ['quote' => '...', 'author' => '...'].
    'testimonials' => [],
];
