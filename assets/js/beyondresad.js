(function () {
  'use strict';

  var toggles = document.querySelectorAll('[data-beyondresad-mobile-toggle]');
  var closeBtns = document.querySelectorAll('[data-beyondresad-drawer-close]');
  var drawer = document.getElementById('beyondresad-mobile-drawer');
  var backdrop = document.getElementById('beyondresad-drawer-backdrop');

  function setDrawerState(open) {
    if (!drawer) return;
    drawer.classList.toggle('is-open', open);
    drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    if (backdrop) {
      backdrop.classList.toggle('is-open', open);
      backdrop.setAttribute('aria-hidden', open ? 'false' : 'true');
    }
    document.body.style.overflow = open ? 'hidden' : '';

    toggles.forEach(function (btn) {
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (btn.classList.contains('beyondresad-mobile-item')) {
        btn.classList.toggle('is-active', open);
      }
    });
  }

  toggles.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var isOpen = drawer ? drawer.classList.contains('is-open') : false;
      setDrawerState(!isOpen);
    });
  });

  closeBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      setDrawerState(false);
    });
  });

  if (backdrop) {
    backdrop.addEventListener('click', function () {
      setDrawerState(false);
    });
  }

  if (drawer) {
    drawer.addEventListener('click', function (e) {
      var subBtn = e.target.closest('[data-beyondresad-subtoggle]');
      if (subBtn) {
        e.preventDefault();
        e.stopPropagation();
        var li = subBtn.closest('li');
        if (!li) return;
        var open = li.classList.toggle('is-submenu-open');
        subBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        return;
      }

      var link = e.target.closest('a');
      if (link) {
        var parentLi = link.closest('li');
        if (parentLi && parentLi.classList.contains('menu-item-has-children') && link.getAttribute('href') === '#') {
          e.preventDefault();
          var toggleBtn = parentLi.querySelector(':scope > .beyondresad-drawer-row > [data-beyondresad-subtoggle]');
          var nextOpen = parentLi.classList.toggle('is-submenu-open');
          if (toggleBtn) toggleBtn.setAttribute('aria-expanded', nextOpen ? 'true' : 'false');
          return;
        }
        setDrawerState(false);
      }
    });
  }

  /* Edge-aware desktop submenu flip so flyouts never clip off-screen */
  var desktopParents = document.querySelectorAll('.beyondresad-menu .menu-item-has-children');
  desktopParents.forEach(function (li) {
    var updateFlip = function () {
      var sub = li.querySelector(':scope > .beyondresad-submenu');
      if (!sub) return;
      li.classList.remove('is-flip-left');
      var rect = sub.getBoundingClientRect();
      if (rect.right > window.innerWidth - 16) {
        li.classList.add('is-flip-left');
      }
    };
    li.addEventListener('mouseenter', updateFlip);
    li.addEventListener('focusin', updateFlip);
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && drawer && drawer.classList.contains('is-open')) {
      setDrawerState(false);
    }
  });

  var header = document.querySelector('[data-beyondresad-header]');
  if (header) {
    var onScroll = function () {
      header.classList.toggle('is-scrolled', window.scrollY > 12);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* Accessible FAQ Accordion (Zero jQuery) */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-br-faq-btn]');
    if (!btn) return;
    var item = btn.closest('[data-br-faq-item]');
    var list = btn.closest('[data-br-faq-list]');
    if (!item || !list) return;
    var willOpen = !item.classList.contains('is-open');
    list.querySelectorAll('[data-br-faq-item]').forEach(function (other) {
      var otherBtn = other.querySelector('[data-br-faq-btn]');
      var otherPanel = other.querySelector('.br-home-faq-panel');
      other.classList.remove('is-open');
      if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
      if (otherPanel) otherPanel.hidden = true;
    });
    if (willOpen) {
      item.classList.add('is-open');
      btn.setAttribute('aria-expanded', 'true');
      var panel = item.querySelector('.br-home-faq-panel');
      if (panel) panel.hidden = false;
    }
  });

  /* Direct Contact Channel Copy-to-Clipboard (Zero jQuery) */
  document.addEventListener('click', function (e) {
    var copyBtn = e.target.closest('[data-br-copy-value]');
    if (!copyBtn) return;
    var val = copyBtn.getAttribute('data-br-copy-value') || '';
    if (!val || !navigator.clipboard || !navigator.clipboard.writeText) return;
    var origText = copyBtn.getAttribute('data-orig-label') || copyBtn.textContent || 'Copy';
    copyBtn.setAttribute('data-orig-label', origText);
    navigator.clipboard.writeText(val).then(function () {
      copyBtn.textContent = 'Copied';
      copyBtn.classList.add('is-copied');
      window.setTimeout(function () {
        copyBtn.textContent = origText;
        copyBtn.classList.remove('is-copied');
      }, 1800);
    }).catch(function () {});
  });

  /* Single Article Reading Progress Bar (Compositor-only transform) */
  var progressBar = document.querySelector('[data-br-progress-bar]');
  if (progressBar) {
    var rafId = 0;
    var updateProgress = function () {
      rafId = 0;
      var doc = document.documentElement;
      var maxScroll = Math.max(1, doc.scrollHeight - window.innerHeight);
      var pct = Math.min(1, Math.max(0, window.scrollY / maxScroll));
      progressBar.style.transform = 'scaleX(' + pct.toFixed(4) + ')';
    };
    var onScrollProgress = function () {
      if (!rafId) {
        rafId = window.requestAnimationFrame(updateProgress);
      }
    };
    updateProgress();
    window.addEventListener('scroll', onScrollProgress, { passive: true });
    window.addEventListener('resize', onScrollProgress, { passive: true });
  }

  /* Single Article Auto-Generated Table of Contents (DOM-safe, Zero innerHTML) */
  var articleBody = document.querySelector('[data-br-article-content]');
  var tocDesktopList = document.querySelector('[data-br-toc-list]');
  var tocDesktopCard = document.querySelector('[data-br-toc-card]');
  var tocMobileList = document.querySelector('[data-br-toc-list-mobile]');
  var tocMobileWrap = document.querySelector('[data-br-toc-mobile]');

  if (articleBody && (tocDesktopList || tocMobileList)) {
    var headings = articleBody.querySelectorAll('h2, h3');
    var items = [];
    headings.forEach(function (h, idx) {
      var text = (h.textContent || '').trim();
      if (!text) return;
      if (!h.id) {
        var slug = text
          .toLowerCase()
          .replace(/[^a-z0-9\u0980-\u09ff\s-]/g, '')
          .trim()
          .replace(/\s+/g, '-')
          .slice(0, 48);
        h.id = 'br-sec-' + (slug || String(idx + 1)) + '-' + (idx + 1);
      }
      items.push({ id: h.id, text: text, level: h.tagName.toLowerCase(), el: h });
    });

    if (items.length >= 2) {
      var populateList = function (container, closeMobile) {
        if (!container) return;
        items.forEach(function (it, idx) {
          var a = document.createElement('a');
          a.href = '#' + it.id;
          a.className = 'br-toc-link' + (it.level === 'h3' ? ' is-sub' : '');
          a.setAttribute('data-br-toc-target', it.id);

          var num = document.createElement('span');
          num.className = 'br-toc-num br-tabular';
          num.textContent = String(idx + 1).padStart(2, '0');

          var label = document.createElement('span');
          label.textContent = it.text;

          a.appendChild(num);
          a.appendChild(label);
          a.addEventListener('click', function (ev) {
            ev.preventDefault();
            it.el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            if (closeMobile && tocMobileWrap) {
              tocMobileWrap.open = false;
            }
          });
          container.appendChild(a);
        });
      };

      populateList(tocDesktopList, false);
      populateList(tocMobileList, true);
      if (tocDesktopCard) tocDesktopCard.hidden = false;
      if (tocMobileWrap) tocMobileWrap.hidden = false;

      if ('IntersectionObserver' in window) {
        var setActiveToc = function (id) {
          document.querySelectorAll('[data-br-toc-target]').forEach(function (link) {
            link.classList.toggle('is-active', link.getAttribute('data-br-toc-target') === id);
          });
        };
        setActiveToc(items[0].id);

        var obs = new IntersectionObserver(
          function (entries) {
            var visible = entries.filter(function (en) {
              return en.isIntersecting;
            });
            if (visible.length > 0) {
              visible.sort(function (a, b) {
                return a.boundingClientRect.top - b.boundingClientRect.top;
              });
              setActiveToc(visible[0].target.id);
            }
          },
          { rootMargin: '-18% 0px -65% 0px', threshold: 0.05 }
        );
        items.forEach(function (it) {
          obs.observe(it.el);
        });
      }
    }
  }

  /* Client Reviews Live Filter, Search & Sort (DOM-safe) */
  var reviewsPage = document.querySelector('[data-br-reviews-page]');
  if (reviewsPage) {
    var revGrid = reviewsPage.querySelector('[data-br-reviews-grid]');
    var revCards = Array.prototype.slice.call(reviewsPage.querySelectorAll('[data-br-review-card]'));
    var revTabs = Array.prototype.slice.call(reviewsPage.querySelectorAll('[data-br-review-tab]'));
    var revSearch = reviewsPage.querySelector('[data-br-review-search]');
    var revSort = reviewsPage.querySelector('[data-br-review-sort]');
    var revFeatured = reviewsPage.querySelector('[data-br-reviews-featured]');
    var revEmpty = reviewsPage.querySelector('[data-br-reviews-empty]');
    var revReset = reviewsPage.querySelector('[data-br-reviews-reset]');

    var activeTabEl = revTabs.find(function (t) {
      return t.classList.contains('is-active');
    });
    var state = {
      service: activeTabEl ? activeTabEl.getAttribute('data-br-review-tab') || 'All' : 'All',
      query: '',
      sort: revSort ? revSort.value || 'recent' : 'recent',
    };

    var applyReviewFilters = function () {
      var q = state.query.trim().toLowerCase();
      var showFeatured = Boolean(revFeatured) && state.service === 'All' && q === '';
      if (revFeatured) {
        revFeatured.hidden = !showFeatured;
      }

      var sorted = revCards.slice().sort(function (a, b) {
        if (state.sort === 'rating') {
          var ra = parseFloat(a.getAttribute('data-rating') || '0');
          var rb = parseFloat(b.getAttribute('data-rating') || '0');
          if (rb !== ra) return rb - ra;
        }
        return parseInt(a.getAttribute('data-order') || '0', 10) - parseInt(b.getAttribute('data-order') || '0', 10);
      });

      var visibleCount = 0;
      sorted.forEach(function (card) {
        if (revGrid) {
          revGrid.appendChild(card);
        }
        var svc = card.getAttribute('data-service') || '';
        var hay = card.getAttribute('data-search') || '';
        var isFeatDup = card.getAttribute('data-featured') === '1';
        var matchesSvc = state.service === 'All' || svc === state.service;
        var matchesQuery = q === '' || hay.indexOf(q) !== -1;
        var show = matchesSvc && matchesQuery && !(showFeatured && isFeatDup);
        card.hidden = !show;
        if (show) visibleCount++;
      });

      if (revEmpty) {
        revEmpty.hidden = visibleCount > 0;
      }

      revTabs.forEach(function (tab) {
        var active = (tab.getAttribute('data-br-review-tab') || '') === state.service;
        tab.classList.toggle('is-active', active);
        tab.setAttribute('aria-current', active ? 'true' : 'false');
      });
    };

    revTabs.forEach(function (tab) {
      tab.addEventListener('click', function (ev) {
        ev.preventDefault();
        state.service = tab.getAttribute('data-br-review-tab') || 'All';
        applyReviewFilters();
      });
    });

    if (revSearch) {
      revSearch.addEventListener('input', function () {
        state.query = revSearch.value || '';
        applyReviewFilters();
      });
    }

    if (revSort) {
      revSort.addEventListener('change', function () {
        state.sort = revSort.value || 'recent';
        applyReviewFilters();
      });
    }

    if (revReset) {
      revReset.addEventListener('click', function () {
        state.service = 'All';
        state.query = '';
        if (revSearch) revSearch.value = '';
        applyReviewFilters();
      });
    }
  }
})();
