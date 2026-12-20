<?php
if (!isset($config)) exit;
session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(24));
$fields = ['Name'=>80, 'Email'=>254, 'Service'=>90, 'Budget'=>80, 'Details'=>4000];
$brief = $page === 'start-project';
if ($brief) {
    $fields = ['Name'=>80, 'Email'=>254, 'Service'=>90, 'Reference'=>150, 'Budget'=>80, 'Timeline'=>80, 'Details'=>4000];
    $references = array_column($projects, 'title', 'slug');
}
$values = array_fill_keys(array_keys($fields), '');
if ($brief && is_string($_GET['project'] ?? null)) {
    $values['Reference'] = $references[$_GET['project']] ?? '';
}
$sent = !empty($_SESSION['sent']);
unset($_SESSION['sent']);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $name=>$max) {
        $value = $_POST[$name] ?? '';
        $values[$name] = is_string($value) ? trim($value) : '';
        if ((!in_array($name, ['Budget','Timeline','Reference'], true) && $values[$name] === '') ||
            !preg_match('/^.{0,'.$max.'}$/usD', $values[$name])) {
            $error = 'Please check the required fields and their lengths.';
        }
    }
    $email = $values['Email'];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || preg_match('/[\r\n]/',$email)) {
        $error = 'Enter a valid reply email address.';
    }
    if (!in_array($values['Service'], $options, true)) $error = 'Choose a project type.';
    if ($brief && $values['Reference'] !== '' && !in_array($values['Reference'], $references, true)) {
        $error = 'Choose a project from the portfolio or leave the reference blank.';
    }
    if (!is_string($_POST['token'] ?? null) || !hash_equals($_SESSION['token'], $_POST['token']) || !empty($_POST['company_url'])) {
        $error = 'Please refresh the page and try again.';
    }
    if (time() - ($_SESSION['last'] ?? 0) < 45) $error = 'Please wait a minute before trying again.';
    if (!$error) {
        $message = '';
        if ($brief) $config['subject'] = 'Project request – '.$values['Service'];
        foreach ($values as $key=>$value) {
            if ($value !== '') $message .= "$key: $value\r\n\r\n";
        }
        require_once __DIR__.'/delivery.php';
        if (deliver($config, $email, $message)) {
            $_SESSION['last'] = time();
            $_SESSION['sent'] = true;
            unset($_SESSION['token']);
            header('Location: '.$root.$canonicalRoute.'#feedback', true, 303);
            exit;
        }
        $error = 'Your message could not be sent. Please email '.$config['email'].' directly.';
    }
}
session_write_close();
