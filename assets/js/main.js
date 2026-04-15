/**
 * 東和機電工業 メインJS
 */

/* --------------------------------------------------
 * トンネルローダー（ページ読み込み時のトンネル演出）
 * -------------------------------------------------- */
(function () {
  const loader = document.getElementById('tunnel-loader');
  if (!loader) return;

  // アニメーション完了 + ページ読み込み完了の両方を待ってからフェードアウト
  let animDone  = false;
  let loadDone  = false;

  const dismiss = () => {
    loader.classList.add('is-done');
    setTimeout(() => { if (loader.parentNode) loader.remove(); }, 550);
  };

  const tryDismiss = () => { if (animDone && loadDone) dismiss(); };

  // CSS アニメーションはフラッシュ含め ~2.2s → 余裕を持たせて 2.3s 後に解除
  setTimeout(() => { animDone = true; tryDismiss(); }, 2300);

  if (document.readyState === 'complete') {
    loadDone = true;
  } else {
    window.addEventListener('load', () => { loadDone = true; tryDismiss(); }, { once: true });
  }

  // モーション軽減設定のユーザーには即座に非表示
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    loader.remove();
  }
})();

document.addEventListener('DOMContentLoaded', () => {

  /* --------------------------------------------------
   * ハンバーガーメニュー
   * -------------------------------------------------- */
  const hamburger = document.querySelector('.site-header__hamburger');
  const globalNav = document.querySelector('#global-nav');

  if (hamburger && globalNav) {
    hamburger.addEventListener('click', () => {
      const isOpen = hamburger.getAttribute('aria-expanded') === 'true';
      hamburger.setAttribute('aria-expanded', String(!isOpen));
      globalNav.classList.toggle('is-open', !isOpen);
      document.body.style.overflow = isOpen ? '' : 'hidden';
    });

    // 画面リサイズ時にメニューをリセット
    window.addEventListener('resize', () => {
      if (window.innerWidth > 900) {
        hamburger.setAttribute('aria-expanded', 'false');
        globalNav.classList.remove('is-open');
        document.body.style.overflow = '';
      }
    });
  }

  /* --------------------------------------------------
   * スクロール時のヘッダー影
   * -------------------------------------------------- */
  const header = document.querySelector('.site-header');
  if (header) {
    const onScroll = () => {
      header.classList.toggle('is-scrolled', window.scrollY > 16);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* --------------------------------------------------
   * 取引先ロゴ スライダー（CSS スクロール + JS 自動送り）
   * -------------------------------------------------- */
  const slider = document.querySelector('#client-slider');
  if (slider) {
    let pos = 0;
    const speed = 0.5; // px/frame

    const tick = () => {
      pos += speed;
      if (pos >= slider.scrollWidth / 2) pos = 0;
      slider.style.transform = `translateX(-${pos}px)`;
      requestAnimationFrame(tick);
    };

    // アイテムを複製してループ対応
    const items = slider.querySelectorAll('.client-slider__item');
    items.forEach(item => {
      const clone = item.cloneNode(true);
      clone.setAttribute('aria-hidden', 'true');
      slider.appendChild(clone);
    });

    // アニメーション開始（ユーザーが動きを減らす設定をしていなければ）
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      requestAnimationFrame(tick);
    }
  }

  /* --------------------------------------------------
   * スムーススクロール（アンカーリンク）
   * -------------------------------------------------- */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (!target) return;
      e.preventDefault();
      const headerH = header ? header.offsetHeight : 0;
      const top = target.getBoundingClientRect().top + window.scrollY - headerH - 16;
      window.scrollTo({ top, behavior: 'smooth' });
    });
  });

  /* --------------------------------------------------
   * 製品スライドショー
   * -------------------------------------------------- */
  const productSlider = document.querySelector('#product-slider');
  if (productSlider) {
    const track  = productSlider.querySelector('#product-slider-track');
    const dotsEl = productSlider.querySelector('#product-slider-dots');
    const items  = track.querySelectorAll('.product-slider__item');
    const total  = items.length;

    // 画面幅に応じた表示数
    const getVisible = () => window.innerWidth <= 600 ? 1 : window.innerWidth <= 900 ? 2 : 3;

    let current = 0;

    // ドット生成
    const buildDots = () => {
      dotsEl.innerHTML = '';
      const visible = getVisible();
      const pages = Math.ceil(total / visible);
      for (let i = 0; i < pages; i++) {
        const btn = document.createElement('button');
        btn.className = 'product-slider__dot' + (i === 0 ? ' is-active' : '');
        btn.setAttribute('aria-label', `スライド ${i + 1}`);
        btn.addEventListener('click', () => goTo(i * visible));
        dotsEl.appendChild(btn);
      }
    };

    const updateDots = () => {
      const visible = getVisible();
      const page = Math.floor(current / visible);
      dotsEl.querySelectorAll('.product-slider__dot').forEach((d, i) => {
        d.classList.toggle('is-active', i === page);
      });
    };

    const goTo = (index) => {
      const visible = getVisible();
      current = Math.max(0, Math.min(index, total - visible));
      const gap   = parseFloat( getComputedStyle( track ).columnGap ) || 0;
      const itemW = items[0].getBoundingClientRect().width + gap;
      track.style.transform = `translateX(-${current * itemW}px)`;
      updateDots();
    };

    productSlider.querySelector('.product-slider__prev').addEventListener('click', () => {
      goTo(current - getVisible());
    });
    productSlider.querySelector('.product-slider__next').addEventListener('click', () => {
      goTo(current + getVisible());
    });

    buildDots();

    // リサイズ時にリセット
    window.addEventListener('resize', () => {
      current = 0;
      track.style.transform = 'translateX(0)';
      buildDots();
    });
  }

  /* --------------------------------------------------
   * TODO: 日本地図 実績プロット
   * SVG 静的案 or Leaflet.js は別ファイルで実装予定
   * -------------------------------------------------- */

});
