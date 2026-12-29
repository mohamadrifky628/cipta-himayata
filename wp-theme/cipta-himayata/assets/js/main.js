/**
 * PT. Cipta Himayata — Interactive Landing Page Controller
 * Replicates Framer Motion interactions using lightweight Vanilla JS.
 */
(function () {
  'use strict';

  const cfg = window.CH_THEME || {};
  const assetsUrl = (cfg.assetsUrl || './wp-theme/cipta-himayata/assets').replace(/\/$/, '');

  /* =========================================================
     1. Mobile Navigation Drawer
     ========================================================= */
  function initMobileMenu() {
    const drawer = document.getElementById('ch-mobile-drawer');
    const openBtn = document.getElementById('ch-mobile-open');
    const closeBtn = document.getElementById('ch-mobile-close');
    if (!drawer || !openBtn) return;

    const setOpen = (open) => {
      drawer.classList.toggle('is-open', open);
      document.body.style.overflow = open ? 'hidden' : '';
    };

    openBtn.addEventListener('click', () => setOpen(true));
    if (closeBtn) closeBtn.addEventListener('click', () => setOpen(false));
    drawer.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => setOpen(false));
    });
  }

  /* =========================================================
     2. Scroll Reveal & Animated Counters
     ========================================================= */
  function animateCounter(el) {
    if (el.dataset.counted === '1') return;
    el.dataset.counted = '1';
    const target = parseFloat(el.dataset.counter || '0');
    const suffix = el.dataset.suffix || '';
    const duration = 1600;
    const startTime = performance.now();

    function step(now) {
      const progress = Math.min((now - startTime) / duration, 1);
      // easeOutCubic
      const eased = 1 - Math.pow(1 - progress, 3);
      const val = Math.round(eased * target);
      el.textContent = val + suffix;
      if (progress < 1) {
        requestAnimationFrame(step);
      } else {
        el.textContent = target + suffix;
      }
    }
    requestAnimationFrame(step);
  }

  function initScrollReveals() {
    const revealEls = document.querySelectorAll('.ch-reveal, .ch-reveal-left, .ch-reveal-right');
    const counterEls = document.querySelectorAll('[data-counter]');

    if (!('IntersectionObserver' in window)) {
      revealEls.forEach((el) => el.classList.add('is-visible'));
      counterEls.forEach(animateCounter);
      return;
    }

    const revealObserver = new IntersectionObserver((entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    revealEls.forEach((el) => {
      const delay = el.dataset.delay;
      if (delay) el.style.transitionDelay = delay + 'ms';
      revealObserver.observe(el);
    });

    const counterObserver = new IntersectionObserver((entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.3 });

    counterEls.forEach((el) => counterObserver.observe(el));
  }

  /* =========================================================
     3. Character-by-Character Text Reveal (Metrics Section)
     ========================================================= */
  function initCharReveal() {
    const els = document.querySelectorAll('[data-char-reveal]');
    els.forEach((el) => {
      const text = el.textContent.trim();
      el.textContent = '';
      const frag = document.createDocumentFragment();
      Array.from(text).forEach((ch, idx) => {
        const span = document.createElement('span');
        span.className = 'ch-char';
        span.textContent = ch;
        span.style.transitionDelay = (idx * 12) + 'ms';
        frag.appendChild(span);
      });
      el.appendChild(frag);
    });

    if (!('IntersectionObserver' in window)) {
      els.forEach((el) => el.classList.add('is-revealed'));
      return;
    }

    const obs = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.25 });

    els.forEach((el) => obs.observe(el));
  }

  /* =========================================================
     4. How It Works — Interactive 4-Step Tabs
     ========================================================= */
  function initProcessTabs() {
    const tabs = document.querySelectorAll('[data-process-tab]');
    const contentWrap = document.getElementById('ch-process-text');
    const iconEl = document.getElementById('ch-process-icon');
    const titleEl = document.getElementById('ch-process-title');
    const descEl = document.getElementById('ch-process-desc');
    const listEl = document.getElementById('ch-process-list');
    const imgEl = document.getElementById('ch-process-img');
    if (!tabs.length || !titleEl || !imgEl) return;

    const iconSvgs = {
      1: '<svg class="w-8 h-8 text-[#188E38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>',
      2: '<svg class="w-8 h-8 text-[#188E38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.527a2 2 0 0 1-.211.896L4.72 20.55a1 1 0 0 0 .9 1.45h12.76a1 1 0 0 0 .9-1.45l-5.069-10.127A2 2 0 0 1 14 9.527V2"/><path d="M8.5 2h7"/><path d="M7 16h10"/></svg>',
      3: '<svg class="w-8 h-8 text-[#188E38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
      4: '<svg class="w-8 h-8 text-[#188E38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>',
    };

    const steps = {
      1: {
        heading: 'Penapisan Regulasi & Survei Tapak',
        subheading: 'Tim ahli kami memetakan kewajiban dokumen lingkungan sesuai KBLI proyek Anda serta melakukan observasi rona lingkungan awal di lapangan.',
        list: [
          'Analisis kesesuaian tata ruang (KKPR/WebGIS)',
          'Penapisan kewajiban AMDAL, UKL-UPL, atau Pertek',
          'Survei lapangan & pemetaan rona lingkungan awal',
        ],
        img: assetsUrl + '/process/process-01-survei.png',
      },
      2: {
        heading: 'Pengujian Sampel & Kajian Teknis',
        subheading: 'Pengambilan sampel kualitas air, udara, kebisingan, dan sosial-ekonomi yang diuji pada laboratorium terakreditasi KAN.',
        list: [
          'Sampling kualitas udara ambien, emisi & kebisingan',
          'Pengujian kualitas air permukaan, air tanah & limbah',
          'Pemodelan sebaran dampak & desain pengendalian',
        ],
        img: assetsUrl + '/process/process-02-uji-lab.png',
      },
      3: {
        heading: 'Penyusunan Dokumen & Sidang Teknis',
        subheading: 'Penyusunan dokumen sesuai standar PP 22/2021, pengunggahan melalui AMDALNET, serta pendampingan penuh dalam rapat teknis dan sidang komisi.',
        list: [
          'Penyusunan oleh tim penyusun bersertifikat KTPA/ATPA',
          'Registrasi & sinkronisasi dokumen di AMDALNET',
          'Pendampingan sidang teknis hingga berita acara selesai',
        ],
        img: assetsUrl + '/process/process-03-sidang-amdal.png',
      },
      4: {
        heading: 'Persetujuan Terbit & Monitoring ESG',
        subheading: 'Integrasi Persetujuan Lingkungan ke sistem OSS RBA serta pendampingan berkelanjutan pelaporan RKL-RPL, SIMPEL, dan penilaian PROPER.',
        list: [
          'Terbitnya SKKL / PKPLH & SLO terintegrasi OSS RBA',
          'Pelaporan berkala RKL-RPL per semester di SIMPEL',
          'Pendampingan strategi keberlanjutan & PROPER KLHK',
        ],
        img: assetsUrl + '/process/process-04-izin-monitoring.png',
      },
    };

    const checkSvg = '<div class="w-5 h-5 rounded-full bg-[#188E38]/10 flex items-center justify-center shrink-0"><svg class="w-3 h-3 text-[#188E38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>';

    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const id = parseInt(tab.dataset.processTab, 10);
        const data = steps[id];
        if (!data) return;

        tabs.forEach((t) => t.classList.remove('is-active'));
        tab.classList.add('is-active');

        if (iconEl) iconEl.innerHTML = iconSvgs[id] || '';
        titleEl.textContent = data.heading;
        descEl.textContent = data.subheading;
        listEl.innerHTML = data.list
          .map((item) => '<div class="flex items-center gap-3">' + checkSvg + '<span class="text-[#042718] font-inter text-base font-medium leading-6 tracking-[-0.3px]">' + item + '</span></div>')
          .join('');
        imgEl.src = data.img;
        imgEl.alt = data.heading;

        // Restart entrance animation
        [contentWrap, imgEl].forEach((el) => {
          if (!el) return;
          el.classList.remove('ch-process-animate');
          void el.offsetWidth;
          el.classList.add('ch-process-animate');
        });
      });
    });
  }

  /* =========================================================
     5. Why Choose Us — Sticky 300vh Scrollytelling
     ========================================================= */
  function initBenefitsScroll() {
    const container = document.getElementById('ch-benefits-track');
    const progressBar = document.getElementById('ch-benefits-progress');
    const list = document.getElementById('ch-benefits-list');
    if (!container || !list) return;

    function update() {
      if (window.innerWidth < 1024) {
        list.style.transform = 'none';
        if (progressBar) progressBar.style.transform = 'scaleY(1)';
        return;
      }
      const rect = container.getBoundingClientRect();
      const scrollable = Math.max(container.offsetHeight - window.innerHeight, 1);
      const passed = Math.min(Math.max(-rect.top, 0), scrollable);
      const progress = passed / scrollable;

      if (progressBar) {
        progressBar.style.transform = 'scaleY(' + progress.toFixed(4) + ')';
      }
      list.style.transform = 'translate3d(0, -' + (progress * 65).toFixed(3) + '%, 0)';
    }

    window.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
  }

  /* =========================================================
     6. Testimonial Infinite Centered Carousel
     ========================================================= */
  function initTestimonialCarousel() {
    const viewport = document.getElementById('ch-testi-viewport');
    const track = document.getElementById('ch-testi-track');
    const prevBtn = document.getElementById('ch-testi-prev');
    const nextBtn = document.getElementById('ch-testi-next');
    if (!viewport || !track) return;

    const testimonials = [
      {
        text: 'PT. Cipta Himayata sangat menguasai detail teknis AMDALNET dan PP 22/2021. Proses sidang komisi proyek kawasan kami berjalan lancar dan tepat jadwal.',
        name: 'Arif Wibowo',
        role: 'Direktur HSE, PT BumiKarya Infrastruktur',
        avatar: assetsUrl + '/avatars/avatar-01.png',
      },
      {
        text: 'Pendampingan inventarisasi emisi karbon dan strategi PROPER dari tim Cipta Himayata berhasil membawa fasilitas kami meraih peringkat PROPER Hijau.',
        name: 'Nadia Kusuma',
        role: 'Head of Sustainability & ESG, EcoNusa Energi',
        avatar: assetsUrl + '/avatars/avatar-02.png',
      },
      {
        text: 'Mulai dari kajian Pertek Air Limbah IPAL hingga terbitnya SLO ditangani secara profesional. Rekomendasi teknisnya sangat aplikatif di lapangan.',
        name: 'Rizky Mahendra',
        role: 'VP Operations, Kawasan Industri TirtaMandiri',
        avatar: assetsUrl + '/avatars/avatar-03.png',
      },
      {
        text: 'Pelaporan RKL-RPL semesteran dan pengujian laboratorium KAN kini jauh lebih tertata dan selalu tepat waktu tersinkron ke SIMPEL KLHK.',
        name: 'Dewi Rahmawati',
        role: 'Environmental Compliance Lead, AgroLestari Grup',
        avatar: assetsUrl + '/avatars/avatar-04.png',
      },
      {
        text: 'Ketelitian pemetaan spasial dan kajian hidrologi mereka memberikan kepastian hukum sekaligus solusi pengelolaan lingkungan yang efisien bagi operasi kami.',
        name: 'Hendra Pratama',
        role: 'Direktur Teknik, PrimaMineral Nusantara',
        avatar: assetsUrl + '/avatars/avatar-05.png',
      },
    ];

    const total = testimonials.length;
    const display = testimonials.concat(testimonials, testimonials); // 15 slides
    const videoSrc = assetsUrl + '/video/hero-bg.mp4';
    const gap = 24;
    let currentIndex = total; // start at middle set
    let cardWidth = 660;
    let autoPlay = true;
    let timer = null;

    track.innerHTML = display
      .map((item, idx) => (
        '<div class="ch-testimonial-card relative flex flex-col items-center shrink-0 rounded-[24px] md:rounded-[30px] overflow-hidden p-[32px] md:p-[48px_48px_40px_48px]" data-slide-idx="' + idx + '">' +
          '<div class="ch-testi-bg absolute inset-0 z-0">' +
            '<video autoplay loop muted playsinline class="w-full h-full object-cover"><source src="' + videoSrc + '" type="video/mp4" /></video>' +
            '<div class="absolute inset-0 bg-black/25"></div>' +
            '<div class="absolute bottom-0 left-0 right-0 h-[140px] bg-white/[0.05] backdrop-blur-md pointer-events-none" style="mask-image:linear-gradient(to top,black 40%,transparent);-webkit-mask-image:linear-gradient(to top,black 40%,transparent);"></div>' +
          '</div>' +
          '<div class="relative z-10 flex flex-col items-center w-full h-full justify-center">' +
            '<div class="flex items-center justify-center min-h-[90px] md:min-h-[108px] mb-[40px] md:mb-[48px]">' +
              '<p class="ch-testi-quote font-medium text-center transition-colors duration-500 text-[#042619] text-[18px] md:text-[24px] leading-[26px] md:leading-[33px]">&ldquo;' + item.text + '&rdquo;</p>' +
            '</div>' +
            '<div class="flex flex-col items-center">' +
              '<div class="w-[52px] h-[52px] rounded-full overflow-hidden mb-[12px] border-2 border-white/30 bg-[#042619]">' +
                '<img src="' + item.avatar + '" alt="' + item.name + '" class="w-full h-full object-cover" />' +
              '</div>' +
              '<p class="ch-testi-name font-medium text-[16px] md:text-[18px] leading-[26px] text-center mb-[2px] text-[#042619] transition-colors duration-500">' + item.name + '</p>' +
              '<p class="ch-testi-role text-[12px] md:text-[14px] leading-[20px] text-center text-[#042619] opacity-75 transition-colors duration-500">' + item.role + '</p>' +
            '</div>' +
          '</div>' +
        '</div>'
      ))
      .join('');

    const cards = Array.from(track.querySelectorAll('.ch-testimonial-card'));

    function computeCardWidth() {
      const w = window.innerWidth;
      if (w < 640) return Math.max(w - 48, 260);
      if (w < 1024) return 500;
      return 660;
    }

    function render(animate) {
      cardWidth = computeCardWidth();
      const vw = viewport.clientWidth || window.innerWidth;
      cards.forEach((c, i) => {
        c.style.width = cardWidth + 'px';
        c.classList.toggle('is-active', i === currentIndex);
      });
      const offset = (vw / 2) - (cardWidth / 2) - (currentIndex * (cardWidth + gap));
      track.style.transition = animate ? 'transform 0.55s cubic-bezier(0.22, 1, 0.36, 1)' : 'none';
      track.style.transform = 'translate3d(' + offset + 'px, 0, 0)';
    }

    function handleWrap() {
      if (currentIndex >= total * 2) {
        setTimeout(() => {
          currentIndex = (currentIndex % total) + total;
          render(false);
        }, 560);
      } else if (currentIndex < total) {
        setTimeout(() => {
          currentIndex = currentIndex + total;
          render(false);
        }, 560);
      }
    }

    function go(delta, manual) {
      if (manual) autoPlay = false;
      currentIndex += delta;
      render(true);
      handleWrap();
      scheduleAuto();
    }

    function scheduleAuto() {
      if (timer) clearTimeout(timer);
      if (!autoPlay) return;
      timer = setTimeout(() => go(1, false), 5200);
    }

    if (prevBtn) prevBtn.addEventListener('click', () => go(-1, true));
    if (nextBtn) nextBtn.addEventListener('click', () => go(1, true));

    if ('ResizeObserver' in window) {
      new ResizeObserver(() => render(false)).observe(viewport);
    }
    window.addEventListener('resize', () => render(false));

    render(false);
    scheduleAuto();
  }

  /* =========================================================
     7. Pricing Section — Toggle & Active Card Video Highlight
     ========================================================= */
  function initPricing() {
    const toggleBtns = document.querySelectorAll('[data-billing]');
    const cards = Array.from(document.querySelectorAll('.ch-pricing-card'));
    if (!cards.length) return;

    let billing = 'project'; // 'project' | 'retainer'
    let activeIdx = 1; // Default active: Paket AMDAL Terpadu
    let hoveredIdx = null;

    function syncCards() {
      const visualIdx = hoveredIdx !== null ? hoveredIdx : activeIdx;
      cards.forEach((card, i) => {
        card.classList.toggle('is-active', i === visualIdx);
        const priceEl = card.querySelector('[data-price-project]');
        const noteEl = card.querySelector('[data-price-note]');
        if (priceEl) {
          priceEl.textContent = billing === 'project' ? priceEl.dataset.priceProject : priceEl.dataset.priceRetainer;
        }
        if (noteEl) {
          noteEl.textContent = billing === 'project' ? noteEl.dataset.noteProject : noteEl.dataset.noteRetainer;
        }
      });
    }

    toggleBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        billing = btn.dataset.billing;
        toggleBtns.forEach((b) => {
          const isSel = b.dataset.billing === billing;
          b.className = 'px-6 sm:px-8 py-2 h-11 flex items-center justify-center rounded-full text-[15px] font-medium transition-all duration-300 gap-2 cursor-pointer ' +
            (isSel ? 'bg-[#042619] text-white shadow-md shadow-[#042619]/10' : 'text-[#042619]/60 hover:text-[#042619]');
        });
        syncCards();
      });
    });

    cards.forEach((card, i) => {
      card.addEventListener('mouseenter', () => {
        hoveredIdx = i;
        syncCards();
      });
      card.addEventListener('mouseleave', () => {
        hoveredIdx = null;
        syncCards();
      });
      card.addEventListener('click', () => {
        activeIdx = i;
        syncCards();
      });
    });

    syncCards();
  }

  /* =========================================================
     8. Footer Newsletter / Consultation Form Feedback
     ========================================================= */
  function initNewsletterForm() {
    const form = document.getElementById('ch-newsletter-form');
    const feedback = document.getElementById('ch-newsletter-feedback');
    if (!form) return;

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = form.querySelector('input[type="email"]');
      const email = input ? input.value.trim() : '';
      if (!email) return;
      if (feedback) {
        feedback.textContent = 'Terima kasih! Pembaruan regulasi lingkungan akan dikirim ke ' + email + '.';
        feedback.classList.remove('hidden');
      }
      form.reset();
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initScrollReveals();
    initCharReveal();
    initProcessTabs();
    initBenefitsScroll();
    initTestimonialCarousel();
    initPricing();
    initNewsletterForm();
  });
})();
