<?php if (!isset($page)) exit;
function byteRobot(string $id) { ?>
  <svg class="buddy" viewBox="0 0 110 120" aria-hidden="true" stroke-width="3">
    <defs><linearGradient id="shell-<?=$id?>" x2=".4" y2="1"><stop stop-color="white"/><stop offset="1" stop-color="var(--shell)"/></linearGradient></defs>
    <g class="legs"><rect x="33" y="94" width="21" height="18" rx="8"/><rect x="59" y="94" width="21" height="18" rx="8"/></g>
    <g class="torso">
      <rect x="12" y="71" width="17" height="26" rx="9" transform="rotate(22 20 84)"/>
      <rect class="arm" x="84" y="53" width="17" height="30" rx="9"/>
      <rect x="29" y="64" width="54" height="38" rx="17" fill="url(#shell-<?=$id?>)"/>
      <path d="M49 79l-7 5 7 5m14-10 7 5-7 5m-5-11-4 12" fill="none" class="code-mark"/>
      <path d="M55 12v12"/><circle cx="55" cy="10" r="6" class="antenna"/>
      <rect x="12" y="20" width="86" height="54" rx="23" fill="url(#shell-<?=$id?>)"/>
      <rect x="21" y="30" width="68" height="36" rx="16" class="visor"/>
      <g class="eyes" stroke-linecap="round" stroke-width="6"><path d="M38 43v8m34-8v8"/></g>
      <path d="M49 53q6 7 12 0" class="smile" fill="none" stroke-linecap="round"/>
    </g>
  </svg>
<?php } ?>
<?php
// Normal reloads typically send max-age=0, hard reloads send no-cache.
$bypassCache = preg_match('/(?:^|,)\s*no-cache\s*(?:,|$)/i', $_SERVER['HTTP_CACHE_CONTROL'] ?? '');
?>
<aside id="mode-invite" <?=$bypassCache ? 'data-bypass-cache' : ''?> hidden aria-label="Choose a website mode">
  <div class="invite-card">
  <button type="button" class="hide-byte" aria-label="Dismiss mode suggestion">×</button>
  <p aria-live="polite"></p>
  <button type="button" class="keep-mode">Yes, I love it! 😎</button>
  <button type="button" id="byte-mode"></button>
  </div>
  <?php byteRobot('mode') ?>
</aside>
<?php if ($config['chatbot_enabled'] !== true) return; ?>
<aside id="byte" hidden aria-label="Byte, portfolio assistant">
  <div class="speech" id="byte-panel" hidden>
    <div class="byte-head"><strong>Byte</strong> · Portfolio assistant
      <button type="button" class="hide-byte" aria-label="Minimize chat">×</button>
    </div>
    <div id="byte-log" role="log" aria-label="Conversation" aria-live="polite" tabindex="0">
      <div id="greeting"><span class="byte-salutation"></span> I’m Byte, Roky Hossain’s assistant at RokByte. What would you like to build?</div>
    </div>
    <div class="choices">
      <button type="button">Services</button><button type="button">Projects</button><button type="button">Pricing</button>
    </div>
    <div class="byte-links"><a href="start-project">Request a quote ↗</a></div>
    <form id="byte-form" method="post" action="chat.php">
      <input name="message" aria-label="Message Byte" placeholder="Ask Byte…" required maxlength="600" autocomplete="off">
      <button aria-label="Send message">↑</button>
    </form>
    <div class="byte-note">AI replies use OpenRouter. Please leave out private details.</div>
  </div>
  <button type="button" class="byte-launch" aria-controls="byte-panel" aria-label="Chat with Byte" aria-expanded="false">
  <span class="byte-hello byte-salutation"></span>
  <?php byteRobot('chat') ?>
  </button>
</aside>
