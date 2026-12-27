<?php if (!isset($page)) exit;
function byteRobot(string $id) { ?>
  <svg class="buddy" viewBox="0 0 110 120" aria-hidden="true">
    <defs>
      <radialGradient id="shell-<?=$id?>" cx=".34" cy=".12" r="1.05">
        <stop stop-color="var(--shell-light)"/><stop offset=".46" stop-color="var(--shell)"/><stop offset="1" stop-color="var(--shell-deep)"/>
      </radialGradient>
      <linearGradient id="glass-<?=$id?>" x2=".35" y2="1">
        <stop stop-color="var(--visor-light)"/><stop offset=".6" stop-color="var(--visor)"/>
      </linearGradient>
      <radialGradient id="ground-<?=$id?>"><stop stop-color="var(--shadow)"/><stop offset="1" stop-color="var(--shadow)" stop-opacity="0"/></radialGradient>
    </defs>
    <ellipse class="bot-ground" cx="55" cy="114" rx="29" ry="5" fill="url(#ground-<?=$id?>)"/>
    <g class="torso" fill="url(#shell-<?=$id?>)">
      <path d="M36 87C36 80 41 77 47 77H63C69 77 74 80 74 87C74 99 65 107 55 107S36 99 36 87Z"/>
      <rect x="48" y="88" width="14" height="4.5" rx="2.25" class="bot-light"/>
      <ellipse cx="23" cy="89" rx="7" ry="10.5" transform="rotate(20 23 89)"/>
      <g class="arm"><ellipse cx="92" cy="86" rx="7" ry="10.5" transform="rotate(-24 92 86)"/></g>
      <rect x="4" y="37" width="14" height="21" rx="6" class="bot-ear"/><rect x="92" y="37" width="14" height="21" rx="6" class="bot-ear"/>
      <rect x="10" y="14" width="90" height="64" rx="30"/>
      <rect x="19" y="25" width="72" height="44" rx="21" fill="url(#glass-<?=$id?>)"/>
      <path d="M27 42C28 34 33 30 41 30H57" class="bot-shine"/>
      <g class="eyes bot-light"><rect x="36" y="38" width="9.5" height="15" rx="4.75"/><rect x="64.5" y="38" width="9.5" height="15" rx="4.75"/></g>
      <path d="M50 56Q55 60.5 60 56" class="smile"/>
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
<aside id="byte" hidden aria-label="Byte, portfolio assistant" data-page="<?=e(isset($item) ? $item['slug'] : $page)?>" data-whatsapp="<?=e($config['profiles']['WhatsApp'])?>">
  <div class="speech" id="byte-panel" hidden>
    <div class="byte-head">
      <?php byteRobot('head') ?>
      <div class="byte-name"><strong>Byte</strong><span id="byte-status">Roky’s AI assistant</span></div>
      <button type="button" class="byte-tool" id="byte-new" aria-label="Start a new chat" title="New chat" hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-6M18.400 3.600a2 2 0 0 1 2.900 2.900L13 14.700 9 16l1.200-4Z"/></svg></button>
      <button type="button" class="byte-tool" id="byte-size" aria-label="Larger chat" title="Larger chat" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 4h6v6M20 4l-7 7M10 20H4v-6M4 20l7-7"/></svg></button>
      <button type="button" class="byte-tool" id="byte-close" aria-label="Minimize chat" title="Minimize"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
    </div>
    <div class="byte-body">
      <div id="byte-log" role="log" aria-label="Conversation" aria-live="polite" tabindex="0">
        <div id="greeting">
          <p class="byte-salutation"></p>
          <p>I’m Byte. Ask about Roky’s work or your own project, in English, <span lang="bn">বাংলা</span> or Banglish.</p>
          <div class="byte-starters">
            <button type="button" data-brief>Can you help me plan my project?</button>
            <?php if (isset($item)): ?><button type="button" data-ask>What can <?=e($item['title'])?> do?</button><?php endif ?>
            <button type="button" data-ask>Which projects has Roky built?</button>
            <button type="button" data-ask>How does pricing work?</button>
            <?php if (!isset($item)): ?><button type="button" data-ask>How long does a project take?</button><?php endif ?>
          </div>
        </div>
      </div>
      <button type="button" id="byte-latest" aria-label="Go to the latest message" hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M6 13l6 6 6-6"/></svg></button>
    </div>
    <form id="byte-form" method="post" action="chat.php">
      <textarea name="message" rows="1" aria-label="Message Byte" placeholder="Ask Byte…" required maxlength="600" autocomplete="off" enterkeyhint="send"></textarea>
      <span id="byte-count" hidden></span>
      <button id="byte-send" aria-label="Send message">
        <svg class="send" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
        <svg class="stop" viewBox="0 0 24 24" aria-hidden="true"><rect x="7" y="7" width="10" height="10" rx="2"/></svg>
      </button>
    </form>
    <div class="byte-note">AI answers use OpenRouter and can be wrong. Leave out private details.<?php if ($config['profiles']['WhatsApp']): ?> <a href="<?=e($config['profiles']['WhatsApp'])?>" target="_blank" rel="noopener">WhatsApp Roky</a><?php endif ?></div>
    <template id="byte-whatsapp"><a class="byte-whatsapp" target="_blank" rel="noopener">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 0 0-7.700 13.600L3 21l4.500-1.200A9 9 0 1 0 12 3Z"/><path d="M8.600 8.200c-.4 3.600 3.600 7.600 7.200 7.200l.6-1.900-2.200-1.100-1 1c-1.100-.5-2.100-1.500-2.600-2.600l1-1-1.100-2.200Z"/></svg>
      Message Roky on WhatsApp</a></template>
  </div>
  <button type="button" class="byte-launch" aria-controls="byte-panel" aria-label="Chat with Byte" aria-expanded="false">
  <span class="byte-hello byte-salutation"></span>
  <?php byteRobot('chat') ?>
  </button>
</aside>
