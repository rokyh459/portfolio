<?php if (!isset($page)) exit; ?>
<aside id="byte" hidden aria-label="Theme assistant">
  <div class="speech">
    <button class="hide-byte" aria-label="Dismiss assistant">×</button>
    <div role="status" id="greeting"></div>
    <div class="choices">
      <button id="keep-view">Yes, I love it! &#128526;</button>
      <button id="try-dev">Try Serious Mode &#128188;</button>
    </div>
  </div>
  <svg class="buddy" viewBox="0 0 110 120" aria-hidden="true" stroke="#182655" stroke-width="3" fill="#edf7ff">
    <defs><linearGradient id="shell" x2=".4" y2="1"><stop stop-color="white"/><stop offset="1" stop-color="#9fbaff"/></linearGradient></defs>
    <g class="legs"><rect x="33" y="94" width="21" height="18" rx="8"/><rect x="59" y="94" width="21" height="18" rx="8"/></g>
    <g class="torso">
      <rect x="12" y="71" width="17" height="26" rx="9" transform="rotate(22 20 84)"/>
      <rect class="arm" x="84" y="53" width="17" height="30" rx="9"/>
      <rect x="29" y="64" width="54" height="38" rx="17" fill="url(#shell)"/>
      <path d="M49 79l-7 5 7 5m14-10 7 5-7 5m-5-11-4 12" fill="none" stroke="#3954cc"/>
      <path d="M55 12v12"/><circle cx="55" cy="10" r="6" fill="#57f6fb"/>
      <rect x="12" y="20" width="86" height="54" rx="23" fill="url(#shell)"/>
      <rect x="21" y="30" width="68" height="36" rx="16" fill="#101b40"/>
      <g class="eyes" stroke="#63faff" stroke-linecap="round" stroke-width="6"><path d="M38 43v8m34-8v8"/></g>
      <path d="M49 53q6 7 12 0" stroke="#63faff" fill="none" stroke-linecap="round"/>
    </g>
  </svg>
</aside>
