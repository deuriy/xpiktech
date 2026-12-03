import { Fancybox } from "@fancyapps/ui/dist/fancybox/";
import Prism from "prismjs";
import "prismjs/components/prism-typescript";
import "prismjs/components/prism-markup";
import "prismjs/components/prism-css";
import "prismjs/components/prism-json";
import "prismjs/components/prism-bash";
import "prismjs/components/prism-sql";
import "prismjs/components/prism-python";
import "prismjs/components/prism-java";
import "prismjs/components/prism-c";
import "prismjs/components/prism-cpp";
import "prismjs/components/prism-csharp";
import "prismjs/components/prism-go";
import "prismjs/components/prism-kotlin";
import "prismjs/components/prism-ruby";
import "prismjs/components/prism-rust";
import "prismjs/components/prism-swift";
import "prismjs/components/prism-yaml";
import "prismjs/components/prism-scss";
import "prismjs/components/prism-markup-templating";
import "prismjs/components/prism-php";

document.addEventListener('DOMContentLoaded', function () {
  initFancybox();
  initGutenbergCodeBlocks();
  
  // Offcanvas toggle
  document.addEventListener('click', function (e) {
    const toggleBtn = e.target.closest('[data-offcanvas-toggle]');

    if (!toggleBtn) return;

    const offcanvasId = toggleBtn.dataset.offcanvasId;

    if (!offcanvasId) return;

    const offcanvas = document.getElementById(offcanvasId);

    if (!offcanvas) return;

    const openedOffcanvas = document.querySelector('.offcanvas--opened');

    if (openedOffcanvas && openedOffcanvas != offcanvas) {
      openedOffcanvas.classList.remove('offcanvas--opened');
    }

    offcanvas.classList.toggle('offcanvas--opened');

    e.preventDefault();
  });

  // Offcanvas close
  document.addEventListener('click', function (e) {
    const closeBtn = e.target.closest('[data-offcanvas-close]');

    if (!closeBtn) return;

    const offcanvas = closeBtn.closest('.offcanvas');

    if (!offcanvas) return;

    offcanvas.classList.remove('offcanvas--opened');

    e.preventDefault();
  });

  document.addEventListener('click', function (e) {
    if (e.target.closest('.offcanvas--opened') || e.target.closest('[data-offcanvas-toggle]')) return;

    const openedOffcanvas = document.querySelector('.offcanvas--opened');

    if (!openedOffcanvas) return;

    openedOffcanvas.classList.remove('offcanvas--opened');
  });

  document.addEventListener('wpcf7submit', function (e) {
    let messageTemplate;

    const contactFormPopup = e.target.closest('.contact-form-popup');

    if (!contactFormPopup) return;

    const contactFormWrapperInner = contactFormPopup.querySelector('.contact-form-popup__form-wrapper-inner');
    const contactFormMessageWrapper = contactFormPopup.querySelector('.contact-form-popup__form-message-wrapper');

    if (e.detail.status === 'mail_sent') {
      messageTemplate = document.getElementById('success-form-message');
      messageTemplate.content.querySelector('.form-message__your-name').textContent = e.detail.inputs.find(input => input.name === 'first-name').value;
      messageTemplate.content.querySelector('.form-message__your-email').textContent = e.detail.inputs.find(input => input.name === 'your-email').value;
    } else if (e.detail.status === 'validation_failed' || e.detail.status === 'mail_failed') {
      messageTemplate = document.getElementById('error-form-message');
    }

    if (messageTemplate && contactFormWrapperInner) {
      contactFormMessageWrapper.replaceChildren(messageTemplate.content.cloneNode(true));
      contactFormWrapperInner.style.display = 'none';
    }
  });

  document.addEventListener('click', function (e) {
    const contactRepeatBtn = e.target.closest('.form-message__contact-repeat-btn');

    if (!contactRepeatBtn) return;

    const contactFormPopup = e.target.closest('.contact-form-popup');
    const contactFormWrapperInner = contactFormPopup.querySelector('.contact-form-popup__form-wrapper-inner');
    const contactFormMessageWrapper = contactFormPopup.querySelector('.contact-form-popup__form-message-wrapper');

    contactFormMessageWrapper.replaceChildren();
    contactFormWrapperInner.style.display = '';
  });

  document.addEventListener('click', function (e) {
    const voiceControlOpenBtn = e.target.closest('[data-voice-control-open]');

    if (!voiceControlOpenBtn) return;

    const voiceControlOpen = voiceControlOpenBtn.dataset.voiceControlOpen;
    const voiceControl = document.getElementById(voiceControlOpen);

    if (!voiceControl) return;

    voiceControl.classList.remove('invisible');

    e.preventDefault();
  });

  document.addEventListener('click', function (e) {
    const voiceControlCloseBtn = e.target.closest('[data-voice-control-close]');

    if (!voiceControlCloseBtn) return;

    const voiceControl = voiceControlCloseBtn.closest('.voice-control');

    if (!voiceControl) return;

    voiceControl.classList.add('invisible');

    e.preventDefault();
  });

  document.addEventListener('click', function (e) {
    const voiceControlMicroBtn = e.target.closest('.voice-control__micro-btn');

    if (!voiceControlMicroBtn) return;

    const voiceControl = voiceControlMicroBtn.closest('.voice-control');

    if (!voiceControl) return;

    const voiceControlText = voiceControl.querySelector('.voice-control__text');
    const recognizedMessages = voiceControl.querySelector('.voice-control__recognized-messages');

    if (voiceControlMicroBtn.classList.contains('btn-white-transparent--active')) {
      voiceControlMicroBtn.classList.replace('btn-white-transparent--active', 'btn-white-transparent--selected');
      voiceControlText.classList.remove('invisible');
      recognizedMessages.classList.add('invisible');
    } else if (voiceControlMicroBtn.classList.contains('btn-white-transparent--selected')) {
      voiceControlMicroBtn.classList.replace('btn-white-transparent--selected', 'btn-white-transparent--active');
      voiceControlText.classList.add('invisible');
      recognizedMessages.classList.remove('invisible');
    }
  });

  document.addEventListener('click', function (e) {
    const voiceControlActionsLink = e.target.closest('.voice-control__actions-link');

    if (!voiceControlActionsLink) return;

    const voiceControlActionsList = voiceControlActionsLink.closest('.voice-control__actions-list');

    if (!voiceControlActionsList) return;

    const actionDescriptionsList = voiceControlActionsList.nextElementSibling;
    console.log(actionDescriptionsList);

    if (!actionDescriptionsList.classList.contains('voice-control__action-descriptions-list')) return;

    voiceControlActionsList.classList.add('invisible');
    actionDescriptionsList.classList.remove('invisible');
    actionDescriptionsList.querySelector(`.voice-control__action-description[data-index="0"]`).classList.remove('invisible');

    e.preventDefault();
  });

  const header = document.querySelector('.header');

  const SCROLL_THRESHOLD = 40;

  let lastScrollY = window.scrollY;
  let ticking = false;

  function updateHeader() {
    const currentScrollY = window.scrollY;

    if (currentScrollY > SCROLL_THRESHOLD) {
      header.classList.add('header--is-scrolled');
    } else {
      header.classList.remove('header--is-scrolled');
    }

    lastScrollY = currentScrollY;
    ticking = false;
  }

  window.addEventListener('scroll', () => {
    if (!ticking) {
      window.requestAnimationFrame(updateHeader);
      ticking = true;
    }
  });

  document.addEventListener('click', function (event) {
    const title = event.target.closest('.accordion-panel__title-wrapper');
    if (!title) return;

    const item = title.closest('.accordion-panel');
    const text = item.querySelector('.accordion-panel__text');
    const isExpanded = item.classList.contains('accordion-panel--expanded');

    const list = item.closest('.accordion-section__items');
    list.querySelectorAll('.accordion-panel--expanded').forEach((expandedItem) => {
      if (expandedItem === item) return;

      expandedItem.classList.remove('accordion-panel--expanded');
      expandedItem.querySelector('.accordion-panel__text').style.maxHeight = null;
    });

    if (isExpanded) {
      item.classList.remove('accordion-panel--expanded');
      text.style.maxHeight = null;
    } else {
      item.classList.add('accordion-panel--expanded');
      text.style.maxHeight = text.scrollHeight + 'px';
    }
  });

  document.querySelectorAll('.accordion-panel--expanded').forEach((item) => {
    item.querySelector('.accordion-panel__text').style.maxHeight =
      item.querySelector('.accordion-panel__text').scrollHeight + 'px';
  });
});

const initFancybox = () => {
  Fancybox.bind('[data-fancybox]', {
    dragToClose: false
  });
};

const GUTENBERG_LANGUAGE_LABELS = {
  bash: 'Bash',
  c: 'C',
  cpp: 'C++',
  csharp: 'C#',
  css: 'CSS',
  go: 'Go',
  html: 'HTML',
  java: 'Java',
  javascript: 'JavaScript',
  js: 'JavaScript',
  json: 'JSON',
  kotlin: 'Kotlin',
  php: 'PHP',
  python: 'Python',
  ruby: 'Ruby',
  rust: 'Rust',
  scss: 'SCSS',
  shell: 'Shell',
  sql: 'SQL',
  swift: 'Swift',
  ts: 'TypeScript',
  typescript: 'TypeScript',
  xml: 'XML',
  yaml: 'YAML',
  yml: 'YAML'
};

const getCodeLanguage = (block, code) => {
  const candidates = [
    block.dataset.language,
    block.querySelector('code')?.dataset.language,
    block.querySelector('code')?.className,
    block.className
  ];

  for (const candidate of candidates) {
    if (!candidate) continue;

    const match = String(candidate).match(/(?:^|\s)(?:language|lang)[-_:]([a-z0-9+#-]+)/i)
      || String(candidate).match(/(?:language|lang)[-_:]([a-z0-9+#-]+)/i);
    if (match) return match[1].toLowerCase();
  }

  const sample = code.trim();
  if (/^\s*(<!doctype|<html|<div|<span|<main)/i.test(sample)) return 'html';
  if (/^\s*(\{|\[).*[\}\]]\s*$/s.test(sample) && /["'][^"']+["']\s*:/.test(sample)) return 'json';
  if (/^\s*(import\s.+from\s+['"]|interface\s|\btype\s+\w+\s*=|\bconst\s+\w+\s*:\s*)/m.test(sample)) return 'typescript';
  if (/^\s*(<\?php|function\s+\w+\(|namespace\s+)/m.test(sample)) return 'php';
  if (/^\s*(function\s|const\s|let\s|var\s|import\s|export\s)/m.test(sample)) return 'javascript';
  if (/^\s*(body\s*\{|[.#][\w-]+\s*\{|@(?:media|keyframes))/m.test(sample)) return 'css';
  if (/^\s*(SELECT|INSERT|UPDATE|DELETE|CREATE TABLE)\b/im.test(sample)) return 'sql';
  if (/^\s*(#!\/|sudo\s|npm\s|yarn\s|cd\s|ls\s)/m.test(sample)) return 'bash';
  return 'text';
};

const escapeCodeHtml = (value) => value
  .replace(/&/g, '&amp;')
  .replace(/</g, '&lt;')
  .replace(/>/g, '&gt;');

const highlightCodeLine = (line, language) => {
  const prismLanguage = {
    html: 'markup',
    xml: 'markup',
    js: 'javascript',
    ts: 'typescript',
    csharp: 'csharp',
    cpp: 'cpp',
    shell: 'bash',
    yml: 'yaml'
  }[language] || language;

  if (!Prism.languages[prismLanguage]) {
    return escapeCodeHtml(line);
  }

  try {
    return Prism.highlight(line, Prism.languages[prismLanguage], prismLanguage);
  } catch (error) {
    return escapeCodeHtml(line);
  }
};

const initGutenbergCodeBlocks = () => {
  document.querySelectorAll('pre.wp-block-code').forEach((pre) => {
    if (pre.closest('.xpiktech-code-block')) return;

    const code = pre.querySelector('code') || pre;
    const source = code.textContent.replace(/\n$/, '');
    const language = getCodeLanguage(pre, source);
    const label = GUTENBERG_LANGUAGE_LABELS[language] || 'Code';

    const wrapper = document.createElement('div');
    wrapper.className = 'xpiktech-code-block';
    wrapper.setAttribute('data-language', language);

    const header = document.createElement('div');
    header.className = 'xpiktech-code-block__header';
    header.innerHTML = `
      <div class="xpiktech-code-block__dots" aria-hidden="true">
        <span class="xpiktech-code-block__dot"></span><span class="xpiktech-code-block__dot"></span><span class="xpiktech-code-block__dot"></span>
      </div>
      <span class="xpiktech-code-block__language">${label}</span>
      <button class="xpiktech-code-block__copy-btn" type="button" aria-label="Copy code">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" aria-hidden="true"><path fill="#fff" d="M11.813 1.531h-7a.656.656 0 0 0-.657.657v1.968H2.188a.656.656 0 0 0-.657.657v7a.656.656 0 0 0 .657.656h7a.656.656 0 0 0 .656-.656v-1.97h1.969a.656.656 0 0 0 .656-.655v-7a.656.656 0 0 0-.656-.657M8.53 11.156H2.844V5.47H8.53zm2.625-2.625H9.844V4.812a.656.656 0 0 0-.656-.656h-3.72V2.844h5.688z"/></svg>
        <span>Copy</span>
      </button>
    `;

    pre.parentNode.insertBefore(wrapper, pre);
    wrapper.appendChild(header);
    wrapper.appendChild(pre);

    pre.classList.add('xpiktech-code-block__pre');
    code.className = `${code.className || ''} xpiktech-code-block__code`.trim();

    const lines = source.split('\n');
    code.replaceChildren();

    lines.forEach((line) => {
      const lineElement = document.createElement('span');
      lineElement.className = 'xpiktech-code-block__line';
      lineElement.innerHTML = highlightCodeLine(line || ' ', language);
      code.appendChild(lineElement);
    });

    const copyButton = header.querySelector('.xpiktech-code-block__copy-btn');
    copyButton.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(source);
      } catch (error) {
        const textarea = document.createElement('textarea');
        textarea.value = source;
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        textarea.remove();
      }

      copyButton.classList.add('is-copied');
      copyButton.querySelector('span').textContent = 'Copied';
      window.setTimeout(() => {
        copyButton.classList.remove('is-copied');
        copyButton.querySelector('span').textContent = 'Copy';
      }, 1800);
    });
  });
};