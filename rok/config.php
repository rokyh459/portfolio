<?php
$config = [
    'site_url' => getenv('ROKBYTE_SITE_URL') ?: 'https://rokbyte.com',
    'chatbot_enabled' => true, // false disables the chat widget and API
    // OpenRouter chat. Keep real keys out of Git.
    'openrouter_api_key' => '',
    // Tried in order (three at most) when one is busy.
    'openrouter_model' => ['prime-intellect/intellect-4:free', 'z-ai/glm-5.3:free', 'google/gemma-4-31b-it:free'],
    'name' => 'RokByte',
    'address' => 'Dhaka, Bangladesh',
    'subject' => 'RokByte project inquiry',
    'message' => 'Thank you for your interest in our project. We will get back to you as soon as possible.',
    'email' => 'mdrokeyhossian@gmail.com',
    'sender' => '',
    'personal_email' => '',
    'personal_image' => 'assets/projects/roky.webp',
    'hero_image' => 'assets/roky-portrait.webp',
    'hero_image_light' => 'assets/roky-portrait.webp',
    // Empty host uses PHP mail(). Use tls with 587 or ssl with 465.
    'smtp' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'encryption' => 'tls',
        'username' => '',
        'password' => '',
    ],
    'profiles' => [
        'GitHub' => 'https://github.com/rokyh459',
        'LinkedIn' => 'https://www.linkedin.com/in/roky-hossain47',
        'Telegram' => 'https://t.me/mdrokeyhossian',
        'WhatsApp' => 'https://wa.me/8801776785556', // Byte sends direct and detailed queries here
    ],
    // Add only approved client quotes here, as ['quote' => '...', 'author' => '...'].
    'testimonials' => [],
];

$local = __DIR__.'/config.local.php';
if (is_file($local)) $config = array_replace_recursive($config, require $local);
foreach (['personal_email','personal_image','hero_image','hero_image_light'] as $key) {
    $config[$key] = getenv('ROKBYTE_'.strtoupper($key)) ?: $config[$key];
}
foreach ($config['smtp'] as $key => $default) {
    $value = getenv('SMTP_'.strtoupper($key));
    if ($value !== false) $config['smtp'][$key] = $key === 'port' ? (int)$value : $value;
}
$config['openrouter_api_key'] = getenv('OPENROUTER_API_KEY') ?: $config['openrouter_api_key'];
return $config;
