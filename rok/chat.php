<?php
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
function respond(string $text, string $source = 'guide', int $status = 200): never {
    http_response_code($status);
    echo json_encode(['reply'=>$text,'source'=>$source], JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
$config = require __DIR__.'/config.php';
if ($config['chatbot_enabled'] !== true) {
    respond('Chat is currently disabled. Please use the contact form.', 'error', 403);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SERVER['HTTP_X_BYTE_CHAT'] ?? '') !== '1'
    || ($_SERVER['HTTP_SEC_FETCH_SITE'] ?? 'same-origin') !== 'same-origin') {
    respond('Open the chat on the portfolio to ask a question.', 'error', 403);
}
$data = json_decode(file_get_contents('php://input', false, null, 0, 4097), true);
$text = is_string($data['message'] ?? null) ? trim($data['message']) : '';
if (!preg_match('/^.{1,600}$/usD', $text)) respond('Please send 1–600 characters.', 'error', 400);

session_start();
$now = time();
$recent = array_filter($_SESSION['byte_times'] ?? [], fn($t) => $t > $now-60);
if (count($recent) >= 10) respond('Please wait a minute, then ask again.', 'error', 429);
$_SESSION['byte_times'] = [...$recent, $now];
$history = ($_SESSION['byte_last'] ?? 0) > $now-900 ? ($_SESSION['byte_chat'] ?? []) : [];
session_write_close();

require_once __DIR__.'/pages/content.php';
$projects = portfolioContent('projects');
$faq = portfolioContent('questions');
$services = array_column(portfolioContent('content')['services'], 1);
$work = array_column($projects, 'description', 'title');
$bio = 'RokByte is the personal portfolio of Roky Hossain, a full stack developer in Dhaka, Bangladesh. He works with Laravel, PHP, Next.js, TypeScript, Node.js, Rust and MySQL.';
$key = trim($config['openrouter_api_key']);
if ($key !== '' && function_exists('curl_init')) {
    $portfolio = [];
    foreach ($projects as $project) {
        $portfolio[$project['title']] = array_intersect_key($project, array_flip([
            'description','technologies','role','features','audience'
        ]));
    }
    $facts = json_encode(compact('bio','services','portfolio','faq'), JSON_UNESCAPED_UNICODE);
    $system = "You are Byte, Roky Hossain’s portfolio assistant. Reply in the visitor’s language, including Bangla or Banglish. Use only the following public facts about Roky, his projects, services and hiring. Keep replies under 70 words, plain text. Ask one relevant follow-up when helpful. Refer visitors to Request a quote for estimates. Never invent prices, commitments or links, solicit secrets or claim to have sent anything. Redirect unrelated requests to the portfolio. Facts: ".$facts;
    $user = ['role'=>'user','content'=>$text];
    $started = microtime(true);
    $ch = curl_init('https://openrouter.ai/api/v1/chat/completions');
    // Wamp's OpenSSL build may have no configured CA bundle.
    if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA') && !ini_get('curl.cainfo')) {
        curl_setopt($ch, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
    }
    curl_setopt_array($ch, [
        CURLOPT_POST=>true, CURLOPT_RETURNTRANSFER=>true,
        CURLOPT_CONNECTTIMEOUT=>6, CURLOPT_TIMEOUT=>35,
        CURLOPT_HTTPHEADER=>['Content-Type: application/json','Authorization: Bearer '.$key],
        CURLOPT_POSTFIELDS=>json_encode([
            'model'=>$config['openrouter_model'], 'max_tokens'=>2000, 'reasoning'=>['effort'=>'low'],
            'messages'=>[['role'=>'system','content'=>$system], ...$history, $user]
        ])
    ]);
    $response = curl_exec($ch);
    // Free models sometimes return an empty message. Retry once within the same 35-second limit.
    $left = 35 - (int)ceil(microtime(true) - $started);
    if (curl_getinfo($ch, CURLINFO_RESPONSE_CODE) === 200 && $left >= 5
        && trim((string)(json_decode($response ?: '', true)['choices'][0]['message']['content'] ?? '')) === '') {
        curl_setopt($ch, CURLOPT_TIMEOUT, $left);
        $response = curl_exec($ch);
    }
    $output = json_decode($response ?: '', true)['choices'][0]['message']['content'] ?? null;
    if (curl_getinfo($ch, CURLINFO_RESPONSE_CODE) === 200 && is_string($output) && trim($output) !== '') {
        session_start();
        $_SESSION['byte_chat'] = array_slice([...$history,$user,['role'=>'assistant','content'=>trim($output)]], -6);
        $_SESSION['byte_last'] = time();
        session_write_close();
        respond(trim($output), 'ai');
    }
    error_log(sprintf('Byte: OpenRouter returned no reply (HTTP %d, cURL %d).',
        curl_getinfo($ch, CURLINFO_RESPONSE_CODE), curl_errno($ch)));
}

// Keep useful portfolio answers available without a key or during provider outages.
foreach ($work as $title=>$description) {
    if (stripos($text,$title)!==false) respond("$title — $description");
}
if (preg_match('/দাম|খরচ|বাজেট|কত টাকা/u',$text)) respond('খরচ ফিচার ও কাজের পরিধির ওপর নির্ভর করে। Request a quote থেকে বাজেট ও প্রয়োজনীয় ফিচার জানাতে পারেন। কী তৈরি করতে চান?');
if (preg_match('/price|pricing|cost|budget|how much|koto|dam\b|khoroch/i',$text)) respond($faq[2][1]);
if (preg_match('/timeline|time|how long|deadline/i',$text)) respond($faq[3][1]);
if (preg_match('/support|maintenance/i',$text)) respond($faq[7][1]);
if (preg_match('/contact|hire|email|যোগাযোগ/iu',$text)) respond('Use Request a quote to share a brief with Roky, or visit Contact to send him a message.');
if (preg_match('/portfolio|project|work|প্রজেক্ট|কাজ/iu',$text)) respond(implode(', ',array_keys($work)).'. Which project would you like to learn about?');
if (preg_match('/service|build|develop|সেবা|সার্ভিস/iu',$text)) respond(implode(', ', $services).'. Which service interests you?');
respond($bio.' Would you like to see projects, services or pricing?');
