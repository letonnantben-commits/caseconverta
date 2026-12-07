/*! CaseConverta v1.6.0 */
(function () {
  'use strict';

  var data = window.caseconvertaData || {};
  var i18n = Object.assign({
    copied: '%s copied!',
    copyFailed: 'Copy failed',
    copyLabel: 'Copy',
    copiedLabel: 'Copied',
    fullCopied: 'Full text copied!',
    pasted: 'Text pasted',
    clipboardEmpty: 'Clipboard is empty',
    pasteFallback: 'Use Ctrl+V or Cmd+V to paste',
    preview: 'Preview',
    copyFull: 'Copy full text',
    closePreview: 'Close preview'
  }, data.i18n || {});

  var ICON_COPY = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="9" y="9" width="10" height="10" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>';
  var ICON_SUCCESS = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 6L9 17l-5-5"></path></svg>';
  var ICON_CLOSE = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';

  /* ---------- Conversions ---------- */

  var WORD_RE, LETTER_RE, WORD_START_RE, SENTENCE_START_RE, ALNUM_RE, HUMP_RE, ACRONYM_RE;
  var APOSTROPHE_RE = /['\u2019]/g;
  try {
    WORD_RE = new RegExp("[\\p{L}\\p{M}\\p{N}]+(?:['\\u2019\\-][\\p{L}\\p{M}\\p{N}]+)*", 'gu');
    LETTER_RE = new RegExp('\\p{L}', 'u');
    // First letter of a word (not after an apostrophe: "l'été" -> "L'été").
    WORD_START_RE = new RegExp("(^|[^\\p{L}\\p{M}\\p{N}'\\u2019])(\\p{L})", 'gu');
    // First letter of a sentence, after optional quotes / brackets ("\"hello" -> "\"Hello").
    SENTENCE_START_RE = new RegExp('^([^\\p{L}\\p{N}]*)(\\p{L})', 'u');
    ALNUM_RE = new RegExp('[\\p{L}\\p{M}\\p{N}]+', 'gu');
    HUMP_RE = new RegExp('([\\p{Ll}\\p{N}])(\\p{Lu})', 'gu');      // fooBar -> foo Bar
    ACRONYM_RE = new RegExp('(\\p{Lu})(\\p{Lu}\\p{Ll})', 'gu');    // HTMLParser -> HTML Parser
  } catch (e) {
    WORD_RE = /[A-Za-z0-9\u00C0-\u024F]+(?:['\u2019\-][A-Za-z0-9\u00C0-\u024F]+)*/g;
    LETTER_RE = /[A-Za-z\u00C0-\u024F]/;
    WORD_START_RE = /(^|[^A-Za-z0-9\u00C0-\u024F'\u2019])([A-Za-z\u00C0-\u024F])/g;
    SENTENCE_START_RE = /^([^A-Za-z0-9\u00C0-\u024F]*)([A-Za-z\u00C0-\u024F])/;
    ALNUM_RE = /[A-Za-z0-9\u00C0-\u024F]+/g;
    HUMP_RE = /([a-z0-9\u00DF-\u00FF])([A-Z\u00C0-\u00DE])/g;
    ACRONYM_RE = /([A-Z])([A-Z][a-z])/g;
  }

  function upperMatch(match, before, letter) {
    return before + letter.toUpperCase();
  }

  function tokenize(input) {
    if (!input) return [];
    return input.match(WORD_RE) || [];
  }

  // Words for the identifier formats (camelCase, snake_case…): hyphens, underscores,
  // dots, spaces and camelCase humps all separate words; apostrophes are dropped
  // ("my-var_name" / "myVarName" -> my var name, "don't" -> dont).
  function toWordsArray(input) {
    if (!input) return [];
    var s = input.replace(APOSTROPHE_RE, '').replace(HUMP_RE, '$1 $2').replace(ACRONYM_RE, '$1 $2');
    return s.match(ALNUM_RE) || [];
  }

  function cap(w) { return w.charAt(0).toUpperCase() + w.slice(1); }

  var converters = {
    uppercase: function (s) { return s.toUpperCase(); },
    lowercase: function (s) { return s.toLowerCase(); },
    // Keeps punctuation, spacing and line breaks; only the case changes.
    title: function (s) {
      return s.toLowerCase().replace(WORD_START_RE, upperMatch);
    },
    sentence: function (str) {
      if (!str) return '';
      // A sentence ends with . ! ? or …, possibly followed by closing quotes/brackets.
      var s = str.trim().toLowerCase().split(/([.!?\u2026]['"\u2019\u201D\u00BB)\]]*\s+)/);
      var o = '';
      for (var i = 0; i < s.length; i++) {
        if (i % 2 === 0) {
          var x = s[i].trim();
          if (x.length > 0) o += x.replace(SENTENCE_START_RE, upperMatch);
        } else {
          o += s[i];
        }
      }
      return o.trim();
    },
    camel: function (s) {
      var p = toWordsArray(s).map(function (x) { return x.toLowerCase(); });
      if (!p.length) return '';
      return p[0] + p.slice(1).map(cap).join('');
    },
    pascal: function (s) {
      return toWordsArray(s).map(function (p) { return cap(p.toLowerCase()); }).join('');
    },
    snake: function (s) {
      return toWordsArray(s).map(function (p) { return p.toLowerCase(); }).join('_');
    },
    kebab: function (s) {
      return toWordsArray(s).map(function (p) { return p.toLowerCase(); }).join('-');
    },
    constant: function (s) {
      return toWordsArray(s).map(function (p) { return p.toUpperCase(); }).join('_');
    },
    dot: function (s) {
      return toWordsArray(s).map(function (p) { return p.toLowerCase(); }).join('.');
    },
    alternating: function (s) {
      return s.split('').map(function (ch, i) {
        return LETTER_RE.test(ch) ? (i % 2 === 0 ? ch.toLowerCase() : ch.toUpperCase()) : ch;
      }).join('');
    },
    inverse: function (s) {
      return s.split('').map(function (ch) {
        return ch === ch.toUpperCase() ? ch.toLowerCase() : ch.toUpperCase();
      }).join('');
    }
  };

  // Lets themes/plugins add their own converters: window.CaseConverta.converters.myTool = fn.
  window.CaseConverta = window.CaseConverta || {};
  window.CaseConverta.converters = Object.assign(window.CaseConverta.converters || {}, converters);

  /* ---------- Clipboard ---------- */

  function legacyCopy(text) {
    var active = document.activeElement;
    var helper = document.createElement('textarea');
    helper.value = text;
    helper.setAttribute('readonly', '');
    helper.style.position = 'fixed';
    helper.style.top = '-9999px';
    helper.style.left = '-9999px';
    document.body.appendChild(helper);
    helper.focus();
    helper.select();
    var ok = false;
    try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
    document.body.removeChild(helper);
    if (active && typeof active.focus === 'function') active.focus();
    return ok;
  }

  function copyText(value) {
    var text = String(value == null ? '' : value);

    if (navigator.clipboard && window.isSecureContext) {
      // The async API can be refused (iframes without clipboard permission): fall back.
      return navigator.clipboard.writeText(text).then(
        function () { return true; },
        function () { return legacyCopy(text); }
      );
    }

    return Promise.resolve(legacyCopy(text));
  }

  function pasteText() {
    if (navigator.clipboard && window.isSecureContext && typeof navigator.clipboard.readText === 'function') {
      return navigator.clipboard.readText();
    }
    return Promise.reject(new Error('paste unavailable'));
  }

  /* ---------- Scroll isolation ----------
     Smooth-scroll libraries (Lenis, Locomotive…) listen to the wheel on window and
     scroll the page instead of the box under the cursor. Stopping the event at the box
     while it can still scroll keeps native scrolling working. */

  function canScroll(el, deltaY) {
    if (deltaY < 0) return el.scrollTop > 0;
    if (deltaY > 0) return el.scrollTop + el.clientHeight < el.scrollHeight - 1;
    return false;
  }

  function isolateScroll(el) {
    el.setAttribute('data-lenis-prevent', '');
    el.addEventListener('wheel', function (event) {
      if (canScroll(el, event.deltaY)) event.stopPropagation();
    }, { passive: true });
    el.addEventListener('touchmove', function (event) {
      if (el.scrollHeight > el.clientHeight) event.stopPropagation();
    }, { passive: true });
  }

  /* ---------- Shared toast + modal (appended to <body>) ---------- */

  var toastEl = null;
  var toastTimer = null;

  function showToast(msg) {
    if (!toastEl) {
      toastEl = document.createElement('div');
      toastEl.className = 'ccv-portal ccv-toast';
      toastEl.setAttribute('role', 'status');
      toastEl.setAttribute('aria-live', 'polite');
      document.body.appendChild(toastEl);
    }
    toastEl.textContent = msg;
    toastEl.classList.add('is-visible');
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toastEl.classList.remove('is-visible'); }, 1800);
  }

  var modal = null;

  function getModal() {
    if (modal) return modal;

    var backdrop = document.createElement('div');
    backdrop.className = 'ccv-portal ccv-modal-backdrop';
    backdrop.setAttribute('aria-hidden', 'true');
    backdrop.setAttribute('data-lenis-prevent', '');
    backdrop.innerHTML =
      '<div class="ccv-modal" role="dialog" aria-modal="true" aria-labelledby="ccv-modal-title">' +
        '<div class="ccv-modal-header">' +
          '<div class="ccv-modal-title" id="ccv-modal-title"></div>' +
          '<div class="ccv-modal-controls">' +
            '<button class="ccv-icon-btn ccv-modal-copy" type="button">' + ICON_COPY + '</button>' +
            '<button class="ccv-icon-btn ccv-modal-close" type="button">' + ICON_CLOSE + '</button>' +
          '</div>' +
        '</div>' +
        '<div class="ccv-modal-body" tabindex="0"></div>' +
      '</div>';
    document.body.appendChild(backdrop);

    modal = {
      backdrop: backdrop,
      dialog: backdrop.querySelector('.ccv-modal'),
      title: backdrop.querySelector('.ccv-modal-title'),
      body: backdrop.querySelector('.ccv-modal-body'),
      copyBtn: backdrop.querySelector('.ccv-modal-copy'),
      closeBtn: backdrop.querySelector('.ccv-modal-close'),
      text: '',
      lastFocus: null
    };

    // Scroll the preview text natively; never let the page behind scroll.
    backdrop.addEventListener('wheel', function (event) {
      event.stopPropagation();
      if (!modal.body.contains(event.target) || !canScroll(modal.body, event.deltaY)) {
        event.preventDefault();
      }
    }, { passive: false });
    backdrop.addEventListener('touchmove', function (event) {
      event.stopPropagation();
    }, { passive: true });

    modal.copyBtn.title = i18n.copyFull;
    modal.copyBtn.setAttribute('aria-label', i18n.copyFull);
    modal.closeBtn.title = i18n.closePreview;
    modal.closeBtn.setAttribute('aria-label', i18n.closePreview);

    modal.copyBtn.addEventListener('click', function () {
      copyText(modal.text).then(function (ok) {
        showToast(ok ? i18n.fullCopied : i18n.copyFailed);
      }, function () { showToast(i18n.copyFailed); });
    });
    modal.closeBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', function (event) {
      if (event.target === backdrop) closeModal();
    });
    document.addEventListener('keydown', function (event) {
      if (!backdrop.classList.contains('is-open')) return;
      if (event.key === 'Escape') {
        closeModal();
        return;
      }
      if (event.key === 'Tab') {
        var focusables = [modal.copyBtn, modal.closeBtn, modal.body];
        var idx = focusables.indexOf(document.activeElement);
        if (event.shiftKey && idx <= 0) {
          event.preventDefault();
          focusables[focusables.length - 1].focus();
        } else if (!event.shiftKey && idx === focusables.length - 1) {
          event.preventDefault();
          focusables[0].focus();
        }
      }
    });

    return modal;
  }

  function openModal(root, title, text) {
    var m = getModal();
    // Carry over colours customised on this instance (Elementor style controls).
    var styles = window.getComputedStyle(root);
    ['--ccv-scroll', '--ccv-scroll-hover', '--ccv-text', '--ccv-card'].forEach(function (prop) {
      var v = styles.getPropertyValue(prop);
      if (v) m.backdrop.style.setProperty(prop, v.trim());
    });

    m.text = text || '';
    m.title.textContent = title || i18n.preview;
    m.body.textContent = m.text;
    m.body.scrollTop = 0;
    m.lastFocus = document.activeElement;
    m.backdrop.classList.add('is-open');
    m.backdrop.setAttribute('aria-hidden', 'false');
    document.documentElement.classList.add('ccv-modal-open');
    m.closeBtn.focus();
  }

  function closeModal() {
    if (!modal) return;
    modal.backdrop.classList.remove('is-open');
    modal.backdrop.setAttribute('aria-hidden', 'true');
    document.documentElement.classList.remove('ccv-modal-open');
    if (modal.lastFocus && typeof modal.lastFocus.focus === 'function') {
      modal.lastFocus.focus();
    }
  }

  /* ---------- Instance ---------- */

  function setCopied(card, copied) {
    var icon = copied ? ICON_SUCCESS : ICON_COPY;
    card.copyBtn.classList.toggle('is-copied', copied);
    if (!card.copyIcon) {
      card.copyBtn.innerHTML = icon;
      return;
    }
    card.copyIcon.innerHTML = icon;
    // Markup without the stacked labels (e.g. a cached page): swap the text instead.
    if (card.copyLabel && !card.copyLabel.querySelector('.ccv-copied-text')) {
      card.copyLabel.textContent = copied ? i18n.copiedLabel : i18n.copyLabel;
    }
  }

  /* ---------- Animated placeholder ("typewriter") ----------
     The text area keeps its placeholder attribute in the HTML (no-JS, accessibility);
     with JS it is emptied and a layer types the phrases one by one, in a loop. */

  var REDUCED_MOTION = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var TYPE_MS = 55;
  var DELETE_MS = 27;
  var HOLD_MS = 1600;
  var NEXT_MS = 400;
  var typingInstances = [];

  function createTyping(root, txt) {
    var layer = root.querySelector('.ccv-typing');
    var textEl = layer && layer.querySelector('.ccv-typing-text');
    if (!layer || !textEl) return null;

    var phrases = [];
    try { phrases = JSON.parse(txt.getAttribute('data-ccv-phrases') || '[]'); } catch (e) { phrases = []; }
    phrases = phrases.filter(function (p) { return typeof p === 'string' && p.trim() !== ''; });
    if (!phrases.length && txt.placeholder) phrases = [txt.placeholder];
    if (!phrases.length) return null;

    txt.setAttribute('aria-placeholder', phrases[0]);
    txt.placeholder = '';
    layer.hidden = false;

    var state = { phrase: 0, chars: 0, deleting: false, timer: null };

    if (REDUCED_MOTION) {
      layer.classList.add('is-static');
      textEl.textContent = phrases[0];
    }

    function visible() {
      return !txt.value;
    }

    // Paused: field has text (layer hidden), field focused while empty, or tab hidden.
    function paused() {
      return !visible() || document.activeElement === txt || document.hidden;
    }

    function stop() {
      clearTimeout(state.timer);
      state.timer = null;
    }

    function schedule(delay) {
      stop();
      state.timer = setTimeout(tick, delay);
    }

    function tick() {
      state.timer = null;
      if (!document.documentElement.contains(root)) return; // removed (Elementor re-render)
      if (paused()) return;

      var phrase = phrases[state.phrase];
      if (!state.deleting) {
        state.chars++;
        textEl.textContent = phrase.slice(0, state.chars);
        if (state.chars >= phrase.length) {
          state.deleting = true;
          schedule(HOLD_MS);
        } else {
          schedule(TYPE_MS);
        }
      } else {
        state.chars--;
        textEl.textContent = phrase.slice(0, Math.max(state.chars, 0));
        if (state.chars <= 0) {
          state.deleting = false;
          state.phrase = (state.phrase + 1) % phrases.length;
          schedule(NEXT_MS);
        } else {
          schedule(DELETE_MS);
        }
      }
    }

    function refresh() {
      layer.hidden = !visible();
      if (REDUCED_MOTION) return;
      if (paused()) {
        stop();
      } else if (!state.timer) {
        schedule(TYPE_MS);
      }
    }

    txt.addEventListener('focus', refresh);
    txt.addEventListener('blur', refresh);
    txt.addEventListener('paste', function () { setTimeout(refresh, 0); });

    var instance = { refresh: refresh };
    typingInstances.push(instance);
    return instance;
  }

  document.addEventListener('visibilitychange', function () {
    typingInstances.forEach(function (instance) { instance.refresh(); });
  });

  // Inter: used when the theme already provides it; otherwise loaded once from Google
  // Fonts (disable with the caseconverta_load_inter filter, system fonts are the fallback).
  var interRequested = false;
  function ensureInter() {
    if (interRequested || data.loadInter === 'no' || !document.fonts) return;
    interRequested = true;
    var check = function () {
      var hasInter = false;
      document.fonts.forEach(function (face) {
        if (/^["']?inter\b/i.test(face.family)) hasInter = true;
      });
      if (hasInter || document.getElementById('ccv-inter-font')) return;
      var link = document.createElement('link');
      link.id = 'ccv-inter-font';
      link.rel = 'stylesheet';
      link.href = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap';
      document.head.appendChild(link);
    };
    if (document.fonts.ready) {
      document.fonts.ready.then(check, check);
    } else {
      check();
    }
  }

  /* ---------- Counter labels: "1 word" / "2 words" (Russian: 1 слово, 2 слова, 5 слов) ---------- */

  var pluralRules = null;
  try {
    pluralRules = new Intl.PluralRules(data.locale || document.documentElement.lang || 'en');
  } catch (e) {
    pluralRules = null;
  }

  function setCountLabel(el, kind, n) {
    var forms = data.plural && data.plural[kind];
    if (!el || !forms) return;
    var category = pluralRules ? pluralRules.select(n) : (n === 1 ? 'one' : 'other');
    var label = category === 'one' ? forms.one : (category === 'few' ? forms.few : forms.many);
    if (label && el.textContent !== label) el.textContent = label;
  }

  function shouldCollapse(text) {
    return text.length > 160 || text.indexOf('\n') !== -1;
  }

  function init(root) {
    if (!root || root.getAttribute('data-ccv-ready') === '1') return;
    root.setAttribute('data-ccv-ready', '1');

    var txt = root.querySelector('.ccv-text');
    if (!txt) return;

    var statChars = root.querySelector('.ccv-stat-chars');
    var statWords = root.querySelector('.ccv-stat-words');
    var statCharsLabel = root.querySelector('.ccv-stat-chars-label');
    var statWordsLabel = root.querySelector('.ccv-stat-words-label');
    var formatsSection = root.querySelector('.ccv-formats-section');
    var pasteBtn = root.querySelector('.ccv-paste-btn');
    var clearBtn = root.querySelector('.ccv-clear-btn');
    var selectBtn = root.querySelector('.ccv-select-btn');
    var showBeforeInput = root.getAttribute('data-preview') === 'yes';
    var lastValue = null;

    isolateScroll(txt);
    var typing = createTyping(root, txt);

    var cards = Array.prototype.map.call(root.querySelectorAll('.ccv-card[data-tool]'), function (el) {
      var body = el.querySelector('.ccv-card-body');
      var card = {
        id: el.getAttribute('data-tool'),
        name: (el.querySelector('.ccv-card-name') || {}).textContent || '',
        body: body,
        help: body ? body.textContent : '',
        copyBtn: el.querySelector('.ccv-copy-btn'),
        copyIcon: el.querySelector('.ccv-copy-icon'),
        copyLabel: el.querySelector('.ccv-copy-label'),
        actions: el.querySelector('.ccv-card-actions'),
        expandBtn: el.querySelector('.ccv-text-btn'),
        result: '',
        resetTimer: null
      };

      if (card.copyBtn) {
        card.copyBtn.addEventListener('click', function () {
          if (!card.result) return;
          copyText(card.result).then(function (ok) {
            if (!ok) throw new Error('copy failed');
            showToast(i18n.copied.replace('%s', card.name));
            setCopied(card, true);
            clearTimeout(card.resetTimer);
            card.resetTimer = setTimeout(function () { setCopied(card, false); }, 1600);
          }).catch(function () { showToast(i18n.copyFailed); });
        });
      }

      if (card.expandBtn) {
        card.expandBtn.addEventListener('click', function () {
          openModal(root, card.name, card.result);
        });
      }

      return card;
    });

    // A single tool shows its whole result (no "View full text"), and the text area and
    // the result grow with the text, keeping the same height.
    var single = cards.length === 1;
    var singleBody = single ? cards[0].body : null;

    function autosize() {
      if (!single) return;
      txt.style.removeProperty('height');
      if (singleBody) singleBody.style.removeProperty('height');
      // The visible input box is the padded wrapper around the text area.
      var wrapStyle = window.getComputedStyle(txt.parentNode);
      var padding = (parseFloat(wrapStyle.paddingTop) || 0) + (parseFloat(wrapStyle.paddingBottom) || 0);
      var minHeight = parseFloat(window.getComputedStyle(txt).minHeight) || 0;
      var textHeight = Math.ceil(Math.max(txt.scrollHeight, minHeight, singleBody ? singleBody.scrollHeight - padding : 0));
      txt.style.setProperty('height', textHeight + 'px', 'important');
      if (singleBody) singleBody.style.height = (textHeight + padding) + 'px';
    }

    if (single) {
      // Text wraps differently when the width changes (rotation, Elementor responsive
      // mode, column resize): recompute then. Height changes are ours, so ignore them.
      var resizeTimer = null;
      var lastWidth = 0;
      var scheduleAutosize = function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(autosize, 50);
      };
      if (window.ResizeObserver) {
        new ResizeObserver(function (entries) {
          var width = entries[0].contentRect.width;
          if (Math.abs(width - lastWidth) < 1) return;
          lastWidth = width;
          scheduleAutosize();
        }).observe(txt);
      } else {
        window.addEventListener('resize', scheduleAutosize);
      }
      window.addEventListener('load', autosize);
    }

    function setVisible(btn, visible) {
      if (btn) btn.classList.toggle('is-visible', visible);
    }

    function update() {
      var v = txt.value || '';
      if (v === lastValue) return;
      lastValue = v;

      var wordCount = tokenize(v).length;
      if (statChars) statChars.textContent = v.length;
      if (statWords) statWords.textContent = wordCount;
      setCountLabel(statCharsLabel, 'character', v.length);
      setCountLabel(statWordsLabel, 'word', wordCount);

      var empty = !v.trim();

      setVisible(pasteBtn, empty);
      setVisible(clearBtn, !empty);
      setVisible(selectBtn, !empty);
      if (formatsSection) formatsSection.hidden = empty && !showBeforeInput;

      cards.forEach(function (card) {
        if (!card.body) return;

        if (empty) {
          card.result = '';
          card.body.textContent = card.help;
          card.body.classList.add('is-placeholder');
          card.body.classList.remove('is-collapsed');
          if (card.copyBtn) card.copyBtn.disabled = true;
          if (card.actions) card.actions.hidden = true;
          return;
        }

        var fn = window.CaseConverta.converters[card.id];
        card.result = fn ? String(fn(v)) : v;
        card.body.textContent = card.result;
        card.body.classList.remove('is-placeholder');

        var collapse = !single && shouldCollapse(card.result);
        card.body.classList.toggle('is-collapsed', collapse);
        if (card.actions) card.actions.hidden = !collapse;
        if (card.copyBtn) card.copyBtn.disabled = false;
      });

      autosize();
      if (typing) typing.refresh();
    }

    txt.addEventListener('input', update);

    if (pasteBtn) {
      pasteBtn.addEventListener('click', function () {
        pasteText().then(function (pasted) {
          txt.focus();
          if (!pasted) {
            showToast(i18n.clipboardEmpty);
            return;
          }
          txt.value = pasted;
          update();
          showToast(i18n.pasted);
        }).catch(function () {
          txt.focus();
          showToast(i18n.pasteFallback);
        });
      });
    }

    if (clearBtn) {
      clearBtn.addEventListener('click', function () {
        txt.value = '';
        update();
        txt.focus();
      });
    }

    if (selectBtn) {
      selectBtn.addEventListener('click', function () {
        txt.focus();
        txt.select();
        txt.setSelectionRange(0, txt.value.length); // iOS ignores select().
      });
    }

    // Browsers may restore the textarea value on back/forward navigation.
    update();
  }

  function initAll(scope) {
    ensureInter();
    var context = scope && scope.querySelectorAll ? scope : document;
    if (context.classList && context.classList.contains('ccv-root')) {
      init(context);
      return;
    }
    Array.prototype.forEach.call(context.querySelectorAll('.ccv-root'), init);
  }

  window.CaseConverta.init = initAll;

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { initAll(); });
  } else {
    initAll();
  }

  /* ---------- Elementor (editor preview + dynamic rendering) ---------- */

  var elementorBound = false;
  function bindElementor() {
    if (elementorBound || !window.elementorFrontend || !window.elementorFrontend.hooks) return;
    elementorBound = true;
    window.elementorFrontend.hooks.addAction('frontend/element_ready/caseconverta.default', function ($scope) {
      initAll($scope && $scope[0] ? $scope[0] : document);
    });
    // Converters placed through the Shortcode / Text Editor widgets.
    ['shortcode.default', 'text-editor.default'].forEach(function (name) {
      window.elementorFrontend.hooks.addAction('frontend/element_ready/' + name, function ($scope) {
        if ($scope && $scope[0]) initAll($scope[0]);
      });
    });
  }

  bindElementor();
  window.addEventListener('elementor/frontend/init', bindElementor);
  if (window.jQuery) {
    window.jQuery(window).on('elementor/frontend/init', bindElementor);
  }
})();
