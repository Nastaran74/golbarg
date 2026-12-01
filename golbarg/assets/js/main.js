/**
 * Golbarg front-end behaviour. No build step, no dependencies.
 * jQuery is only used when WooCommerce has already loaded it (variation events).
 */
(function () {
  'use strict';

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const data = window.golbargData || { skinUrl: '/wp-json/golbarg/v1/skin-finder', i18n: {} };

  /* Sticky header gets a glass background after scrolling. */
  function initHeader() {
    const header = $('#site-header');
    if (!header) return;
    const update = () => { header.dataset.scrolled = window.scrollY > 10 ? 'true' : 'false'; };
    update();
    window.addEventListener('scroll', update, { passive: true });
  }

  /* Mobile drawer. */
  function initDrawer() {
    const drawer = $('[data-drawer]');
    const openBtn = $('[data-drawer-open]');
    if (!drawer || !openBtn) return;
    const overlay = drawer.firstElementChild;
    const panel = $('aside', drawer);

    const toggle = (open) => {
      drawer.classList.toggle('invisible', !open);
      overlay.classList.toggle('opacity-100', open);
      panel.classList.toggle('translate-x-full', !open);
      drawer.setAttribute('aria-hidden', String(!open));
      openBtn.setAttribute('aria-expanded', String(open));
      document.body.classList.toggle('overflow-hidden', open);
      if (open) { $('a, button', panel)?.focus(); } else { openBtn.focus(); }
    };

    openBtn.addEventListener('click', () => toggle(true));
    $$('[data-drawer-close]', drawer).forEach((el) => el.addEventListener('click', () => toggle(false)));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !drawer.classList.contains('invisible')) toggle(false);
    });
  }

  /* Search overlay. */
  function initSearch() {
    const overlay = $('[data-search]');
    if (!overlay) return;
    const input = $('input[type="search"]', overlay);

    const toggle = (open) => {
      overlay.classList.toggle('hidden', !open);
      overlay.classList.toggle('flex', open);
      if (open) input.focus();
    };

    $$('[data-search-open]').forEach((btn) => btn.addEventListener('click', () => toggle(true)));
    overlay.addEventListener('click', (e) => { if (e.target === overlay) toggle(false); });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') toggle(false);
      if (e.key === '/' && !/input|textarea/i.test(document.activeElement.tagName)) {
        e.preventDefault();
        toggle(true);
      }
    });
  }

  /* Accessible tabs (homepage product grids). */
  function initTabs() {
    $$('[data-tabs]').forEach((wrap) => {
      const tabs = $$('[role="tab"]', wrap);
      const select = (tab) => {
        tabs.forEach((t) => {
          const on = t === tab;
          t.setAttribute('aria-selected', String(on));
          t.tabIndex = on ? 0 : -1;
          document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
        });
      };
      tabs.forEach((tab, i) => {
        tab.addEventListener('click', () => select(tab));
        tab.addEventListener('keydown', (e) => {
          // RTL: ArrowLeft moves forward.
          const step = e.key === 'ArrowLeft' ? 1 : e.key === 'ArrowRight' ? -1 : 0;
          if (!step) return;
          const next = tabs[(i + step + tabs.length) % tabs.length];
          next.focus();
          select(next);
        });
      });
    });
  }

  /* Fade sections in as they enter the viewport. */
  function initReveal() {
    const items = $$('.reveal');
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      items.forEach((el) => el.classList.add('is-visible'));
      return;
    }
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -10% 0px' });
    items.forEach((el) => io.observe(el));
  }

  /* Skin-type quiz. */
  function initQuiz() {
    const quiz = $('[data-quiz]');
    if (!quiz) return;

    const questions = JSON.parse(quiz.dataset.questions || '[]');
    const types = JSON.parse(quiz.dataset.types || '{}');
    const step = $('[data-quiz-step]', quiz);
    const result = $('[data-quiz-result]', quiz);
    const progress = $('[data-quiz-progress]');
    const faDigits = (n) => String(n).replace(/\d/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]);

    let index = 0;
    let scores = {};

    const render = () => {
      const q = questions[index];
      $('[data-quiz-count]', quiz).textContent = `سؤال ${faDigits(index + 1)} از ${faDigits(questions.length)}`;
      $('[data-quiz-question]', quiz).textContent = q.q;
      const answers = $('[data-quiz-answers]', quiz);
      answers.replaceChildren();
      q.answers.forEach(([label, type]) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'rounded-2xl border border-white/15 bg-white/5 px-5 py-4 text-right text-sm font-semibold text-white transition hover:border-blush hover:bg-white/10';
        btn.textContent = label;
        btn.addEventListener('click', () => answer(type));
        answers.append(btn);
      });
      progress.style.width = `${(index / questions.length) * 100}%`;
    };

    const answer = (type) => {
      scores[type] = (scores[type] || 0) + 1;
      index += 1;
      if (index < questions.length) render(); else finish();
    };

    const finish = () => {
      progress.style.width = '100%';
      const winner = Object.keys(scores).sort((a, b) => scores[b] - scores[a])[0];
      const info = types[winner];
      $('[data-result-emoji]', quiz).textContent = info.emoji;
      $('[data-result-label]', quiz).textContent = info.label;
      $('[data-result-text]', quiz).textContent = info.text;
      step.classList.add('hidden');
      result.classList.remove('hidden');
      loadProducts(winner);
    };

    const loadProducts = async (type) => {
      const box = $('[data-result-products]', quiz);
      box.innerHTML = `<p class="col-span-full text-sm text-cream/60">${data.i18n.loading || ''}</p>`;
      try {
        const url = new URL(data.skinUrl, window.location.origin);
        url.searchParams.set('type', type);
        const res = await fetch(url);
        if (!res.ok) throw new Error(res.status);
        const items = await res.json();
        box.replaceChildren();
        if (!items.length) {
          box.innerHTML = `<p class="col-span-full text-sm text-cream/60">${data.i18n.empty || ''}</p>`;
          return;
        }
        items.forEach((item) => {
          const a = document.createElement('a');
          a.href = item.url;
          a.className = 'group rounded-2xl bg-white p-2 text-ink transition hover:-translate-y-1';
          a.innerHTML = '<span class="mb-2 block aspect-square overflow-hidden rounded-xl bg-powder"><img class="h-full w-full object-cover transition group-hover:scale-105" alt="" loading="lazy"></span><span class="block truncate px-1 text-xs font-bold"></span><span class="gb-price block px-1 text-xs"></span>';
          a.querySelector('img').src = item.image;
          a.querySelector('img').alt = item.name;
          a.children[1].textContent = item.name;
          a.children[2].innerHTML = item.price; // Escaped server-side with wp_kses_post().
          box.append(a);
        });
      } catch (e) {
        box.innerHTML = `<p class="col-span-full text-sm text-blush">${data.i18n.error || ''}</p>`;
      }
    };

    $('[data-quiz-restart]', quiz).addEventListener('click', () => {
      index = 0;
      scores = {};
      result.classList.add('hidden');
      step.classList.remove('hidden');
      render();
    });

    if (questions.length) render();
  }

  /* Variation swatches drive the hidden WooCommerce <select>. */
  function initSwatches() {
    $$('.gb-swatch-wrap').forEach((wrap) => {
      const select = $('select', wrap);
      const group = $('.gb-swatches', wrap);
      if (!select || !group) return;

      const paint = () => {
        const available = new Set(
          Array.from(select.options).filter((o) => o.value && !o.disabled).map((o) => o.value)
        );
        $$('.gb-swatch', group).forEach((btn) => {
          const on = btn.dataset.value === select.value;
          btn.classList.toggle('is-selected', on);
          btn.setAttribute('aria-checked', String(on));
          btn.classList.toggle('is-disabled', !available.has(btn.dataset.value));
        });
      };

      group.addEventListener('click', (e) => {
        const btn = e.target.closest('.gb-swatch');
        if (!btn || btn.classList.contains('is-disabled')) return;
        select.value = btn.classList.contains('is-selected') ? '' : btn.dataset.value;
        // WooCommerce listens with jQuery, so trigger through jQuery when present.
        if (window.jQuery) window.jQuery(select).trigger('change');
        else select.dispatchEvent(new Event('change', { bubbles: true }));
        paint();
      });

      select.addEventListener('change', paint);
      if (window.jQuery && select.form) {
        window.jQuery(select.form).on('woocommerce_update_variation_values reset_data', () => setTimeout(paint));
      }
      paint();
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initHeader();
    initDrawer();
    initSearch();
    initTabs();
    initReveal();
    initQuiz();
    initSwatches();
  });
})();
