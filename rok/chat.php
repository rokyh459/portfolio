<?php
ini_set('display_errors', '0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');
function respond(string $text, string $source = 'guide', int $status = 200, bool $whatsapp = false): never {
    global $config, $questions;
    http_response_code($status);
    $reply = ['reply'=>$text,'source'=>$source];
    if ($source !== 'error' && isset($questions)) {
        $reply['projects'] = byteCards($text);
        $reply['next'] = byteSuggestions($questions);
    }
    $link = $config['profiles']['WhatsApp'] ?? '';
    if ($whatsapp && $link !== '') {
        // The visitor reviews and sends this message; nothing is sent from here.
        $asked = array_slice(array_filter($questions ?? [], fn($q) => !byteWantsRoky($q)), -3);
        $note = $asked ? "I was asking about:\n".implode("\n", array_map(fn($q) => '- '.mb_substr($q, 0, 300), $asked)) : 'I’d like to talk to you about a project.';
        $reply['whatsapp'] = $link.'?text='.rawurlencode("Hi Roky, I was chatting with Byte on your website.\n\n".$note);
    }
    echo json_encode($reply, JSON_INVALID_UTF8_SUBSTITUTE);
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
if (is_array($data) && ($data['reset'] ?? null) === true) {
    // A new chat forgets the earlier questions but keeps the rate limit.
    session_start();
    unset($_SESSION['byte_chat'], $_SESSION['byte_last']);
    respond('', 'reset');
}
$text = is_string($data['message'] ?? null) ? trim($data['message']) : '';
$viewing = is_string($data['page'] ?? null) ? $data['page'] : '';
if (!preg_match('/^.{1,600}$/usD', $text)) respond('Please send 1–600 characters.', 'error', 400);

session_start();
$now = time();
$recent = array_filter($_SESSION['byte_times'] ?? [], fn($t) => $t > $now-60);
if (count($recent) >= 10) respond('Please wait a minute, then ask again.', 'error', 429);
$_SESSION['byte_times'] = [...$recent, $now];
$history = ($_SESSION['byte_last'] ?? 0) > $now-900 ? ($_SESSION['byte_chat'] ?? []) : [];
session_write_close();

require_once __DIR__.'/pages/byte-guide.php';
$user = ['role'=>'user','content'=>$text];
$questions = [...array_column(array_filter($history, fn($turn) => $turn['role'] === 'user'), 'content'), $text];
function answer(string $reply, string $source, bool $whatsapp): never {
    global $history, $user;
    session_start();
    $_SESSION['byte_chat'] = array_slice([...$history, $user, ['role'=>'assistant','content'=>$reply]], -12);
    $_SESSION['byte_last'] = time();
    session_write_close();
    respond($reply, $source, 200, $whatsapp);
}
if (byteWantsRoky($text)) answer(byteHandover($text), 'guide', true);

$key = trim($config['openrouter_api_key']);
if ($key !== '' && function_exists('curl_init')) {
    $started = microtime(true);
    $models = array_slice((array)$config['openrouter_model'], 0, 3);
    $ch = curl_init('https://openrouter.ai/api/v1/chat/completions');
    // Wamp's OpenSSL build may have no configured CA bundle.
    if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA') && !ini_get('curl.cainfo')) {
        curl_setopt($ch, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
    }
    curl_setopt_array($ch, [
        CURLOPT_POST=>true, CURLOPT_RETURNTRANSFER=>true,
        CURLOPT_CONNECTTIMEOUT=>6,
        CURLOPT_HTTPHEADER=>['Content-Type: application/json','Authorization: Bearer '.$key],
    ]);
    // Shared free models are often busy for a second or return an empty message.
    // Try up to four times, within 14 seconds altogether.
    for ($try = 1; $try <= 4; $try++) {
        $left = 14 - (int)ceil(microtime(true) - $started);
        if ($left < 4) break;
        // The free router can pick models with poor Bangla, so it is a last resort for English only.
        if ($try === 4) {
            if (byteLanguage($text) !== 0) break;
            $models = ['openrouter/free'];
        }
        curl_setopt_array($ch, [CURLOPT_TIMEOUT=>$left, CURLOPT_POSTFIELDS=>json_encode([
            'models'=>$models, 'max_tokens'=>2000, 'reasoning'=>['effort'=>'low'],
            'messages'=>[['role'=>'system','content'=>bytePrompt($viewing)], ...$history, $user]
        ])]);
        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $filled = trim((string)(json_decode($response ?: '', true)['choices'][0]['message']['content'] ?? '')) !== '';
        if (($status === 200 && $filled) || !in_array($status, [200, 429, 502, 503], true)) break;
        if ($status !== 200 && $try < 3) usleep(1300000);
    }
    $output = json_decode($response ?: '', true)['choices'][0]['message']['content'] ?? null;
    if (curl_getinfo($ch, CURLINFO_RESPONSE_CODE) === 200 && is_string($output) && trim($output) !== '') {
        $offer = preg_match('/\[\s*WHATSAPP\s*\]|whats\s?app|হোয়াটস/iu', $output) === 1;
        // Remove the hand-over token and markdown the chat does not display. It does show lists and **bold**.
        $output = trim(preg_replace(['/\[\s*WHATSAPP\s*\]/i','/__|`|^#+\s*/m'], '', $output));
        $output = trim(preg_replace('~\s*\(\s*https?://[^\s)]+\s*\)~i', '', $output));
        if ($output !== '') answer($output, 'ai', $offer);
    }
    error_log(sprintf('Byte: OpenRouter returned no reply (HTTP %d, cURL %d).',
        curl_getinfo($ch, CURLINFO_RESPONSE_CODE), curl_errno($ch)));
}

// Keep useful answers available without a key or while the AI service is busy.
[$reply, $offer] = byteFallback($text);
answer($reply, 'guide', $offer);
