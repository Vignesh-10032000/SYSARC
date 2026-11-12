  setTimeout(function(){
    jQuery('body').addClass('loaded');
  }, 1000);  

  AOS.init({
    duration: 1200,
    easing: 'ease-out-back',
    once: true,
});


jQuery('.product-carousel').owlCarousel({
    loop: true,
    margin: 22,
    nav: false,
    dots: false,
    autoplay: false,
    autoplayHoverPause:false,
    responsive: {
        0: {
            items: 2
        },
        576: {
            items: 2.5
        },
        990: {
            items: 3.5
        },

        1200: {
            items: 5.5
        },
        1900: {
            items: 8
        },
        2700: {
            items: 10
        }
    }
})

function toggleSliderAnimation(playState, element) {
    element.style.animationPlayState = playState;
}
document.addEventListener('DOMContentLoaded', function () {
    const carousels = document.querySelectorAll('.owl-carousel.autoPlaySlider');

    carousels.forEach(carousel => {
        const owlStage = carousel.querySelector('.owl-stage');
        if (owlStage) {
            if (!(/Mobi/.test(navigator.userAgent))) {
                owlStage.addEventListener('mouseover', () => toggleSliderAnimation('paused', owlStage));
                owlStage.addEventListener('mouseout', () => toggleSliderAnimation('running', owlStage));
            } else {
                owlStage.addEventListener('touchstart', () => toggleSliderAnimation('paused', owlStage));
                owlStage.addEventListener('touchend', () => toggleSliderAnimation('running', owlStage));
            }
        } else {
            console.warn('Owl stage element not found in one of the product carousels.');
        }
    });
});

jQuery('.loanProductsList').owlCarousel({
    loop: true,
    margin: 25,
    nav: true,
    dots: false,
    autoplay: false,
    autoplayHoverPause: true,
    responsive: {
        0:{
            items: 2
        },
        576: {
            items: 3
        },
        767: {
            items: 4
        },
        990: {
            items: 4
        },
        1200: {
            items:5
        }
    }
})

jQuery('.lendingFunctionSlider').owlCarousel({
    loop: true,
    margin: 22,
    nav: false,
    dots: false,
    autoplay: false,
    autoplayHoverPause: true,
    responsive: {
        0: {
            items: 1,
            nav: false,
            dots: false
        },
        576:{
            items:1.6
        },
        1200: {
            items: 1
        }
    }
})

jQuery('.verticalSlider').owlCarousel({
    loop: true,
    margin: 22,
    nav: false,
    dots: false,
    autoplay: false,
    autoplayHoverPause: true,
    responsive: {
        0: {
            items: 1.5,
            nav: false,
            dots: false
        },
            576:{
            items:1.6
        },
        1200: {
            items: 1
        }
    }
})
jQuery('#our-news').owlCarousel({
    loop:true,
    margin:10,
    nav: true,
    dots: false,
    items: 1    
})

jQuery('.usersVideosList').owlCarousel({
  loop: true,
  margin: 20,
  nav: true,
  dots: false,
  autoplay: false,
  responsive: {
    0: { items: 1 },
    600: { items: 2 },
    1000: { items: 3 }
  }
});

jQuery('#testimonials_slider').owlCarousel({
    loop: true,
    margin: 15,
    autoplay: false,

    responsive: {
        0: {
            items: 1,
            nav: false,
            dots: true
        },

        600: {
            items: 2,
            nav: false,
            dots: true
        },

        1000: {
            items: 3,
            nav: true,
            dots: false
        }
    }
});


document.addEventListener('DOMContentLoaded', function () {
  const track = document.querySelector('.globalClientsLogo .fl-gallery');
  if (track) {
    track.innerHTML += track.innerHTML; 
  }
});

//Slider Top to Bottom and Bottom to Top start
(function () {
  'use strict';

  const CONFIG = {
    autoSpeedPx:    0.55,
    manualPx:       160,
    manualDuration: 480,
    resumeDelay:    900,
    easeOut: t => 1 - Math.pow(1 - t, 4),
  };

  function createSlider(trackEl, direction) {
    const origCards = Array.from(trackEl.children);

    function measureSetHeight() {
      const GAP = parseFloat(getComputedStyle(trackEl).gap) || 0;
      let setH  = 0;
      origCards.forEach(c => { setH += c.getBoundingClientRect().height + GAP; });
      return setH;
    }

    const viewportH  = trackEl.closest('.slider-viewport').offsetHeight;
    const singleSetH = measureSetHeight();
    const minFill    = viewportH * 8;
    const copies     = Math.max(10, Math.ceil(minFill / singleSetH));

    // Rebuild track with enough copies to never visibly jerk
    trackEl.innerHTML = '';
    for (let i = 0; i < copies; i++) {
      origCards.forEach(c => {
        const clone = c.cloneNode(true);
        if (i > 0) clone.setAttribute('aria-hidden', 'true');
        trackEl.appendChild(clone);
      });
    }

    const setHeight = singleSetH;
    const totalH    = setHeight * copies;

    let offset     = -setHeight * Math.floor(copies / 2);
    let raf        = null;
    let paused     = false;
    let manualLock = false;
    let resumeTimer= null;
    let manualAnim = null;

    function clamp() {
      if (offset <= -(totalH - setHeight)) offset += setHeight * Math.floor(copies / 2);
      if (offset >= -setHeight)            offset -= setHeight * Math.floor(copies / 2);
    }

    function applyTransform(y) {
      trackEl.style.transform = `translate3d(0, ${y}px, 0)`;
    }

    function tick() {
      if (!paused && !manualLock) {
        offset += direction * CONFIG.autoSpeedPx;
        clamp();
        applyTransform(offset);
      }
      raf = requestAnimationFrame(tick);
    }

    function manualScroll(dir) {
      if (manualAnim) cancelAnimationFrame(manualAnim);
      manualLock = true;
      clearTimeout(resumeTimer);

      const startOffset = offset;
      const target      = startOffset + dir * CONFIG.manualPx;
      const startTime   = performance.now();

      function animFrame(now) {
        const elapsed = now - startTime;
        const t       = Math.min(elapsed / CONFIG.manualDuration, 1);
        offset        = startOffset + (target - startOffset) * CONFIG.easeOut(t);
        clamp();
        applyTransform(offset);

        if (t < 1) {
          manualAnim = requestAnimationFrame(animFrame);
        } else {
          manualAnim = null;
          resumeTimer = setTimeout(() => { manualLock = false; }, CONFIG.resumeDelay);
        }
      }

      manualAnim = requestAnimationFrame(animFrame);
    }

    applyTransform(offset);
    raf = requestAnimationFrame(tick);

    return {
      manualScroll,
      pauseAuto()  { paused = true;  },
      resumeAuto() { paused = false; },
    };
  }

  function initStage(stage) {
    // Map each .slider-unit within THIS stage to its slider instance
    const unitMap = new Map();
    const isTouchDevice = () => window.matchMedia('(hover: none) and (pointer: coarse)').matches;

    stage.querySelectorAll('.slider-unit').forEach((unit, i) => {
      const track = unit.querySelector('.slider-track');
      const vp    = unit.querySelector('.slider-viewport');
      if (!track || !vp) return;

      // Even-index unit scrolls UP, odd scrolls DOWN
      const dir    = (i % 2 === 0) ? -1 : +1;
      const slider = createSlider(track, dir);

      // Desktop: pause on hover
      vp.addEventListener('mouseenter', () => { if (!isTouchDevice()) slider.pauseAuto(); });
      vp.addEventListener('mouseleave', () => { if (!isTouchDevice()) slider.resumeAuto(); });

      // Mobile: pause on tap (not on arrow buttons)
      vp.addEventListener('click', e => {
        if (!isTouchDevice()) return;
        if (e.target.closest('.arrow-btn')) return;
        slider._touchPaused ? slider.resumeAuto() : slider.pauseAuto();
        slider._touchPaused = !slider._touchPaused;
      });

      unitMap.set(unit, slider);
    });

    // Arrow buttons scoped to this stage only
    stage.querySelectorAll('.arrow-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const unit   = btn.closest('.slider-unit');
        const slider = unitMap.get(unit);
        if (!slider) return;
        slider.manualScroll(parseInt(btn.dataset.dir, 10));
      });
    });
  }

  // Init every .sliders-stage on the page — works for 1, 2, or more instances
  document.querySelectorAll('.sliders-stage').forEach(initStage);

})();

// Slider End

jQuery(window).on("scroll", function () {
  if (jQuery(this).scrollTop() > 90) {
    if (!jQuery(".custom-header .fl-page-header").hasClass("affix")) {
      jQuery(".custom-header .fl-page-header")
        .addClass("affix")
        .css("top", "-100px")
        .stop(true, true)
        .animate({ top: "0px" }, 1500);
    }
  } else {
    jQuery(".custom-header .fl-page-header").removeClass("affix");
  }
});

jQuery(function () {
  jQuery('[data-toggle="tooltip"]').tooltip()
})

window.addEventListener("scroll", function () {
  const stickyCard = document.querySelector('.webinarList .fl-row-content-wrap .fl-row-content .fl-col-group:first-child');
  
  if (stickyCard) {
    const rect = stickyCard.getBoundingClientRect();
    if (rect.top <= 100) {
      stickyCard.classList.add('is-stuck');
    } else {
      stickyCard.classList.remove('is-stuck');
    }
  }
});

jQuery(document).ready(function () {
  // Hide back-to-top button initially
  jQuery('.bacto_top').hide();

  // Show/hide on scroll
  jQuery(window).scroll(function () {
    if (jQuery(this).scrollTop() > 200) {
      jQuery('.bacto_top').fadeIn();
    } else {
      jQuery('.bacto_top').fadeOut();
    }
  });

  // Scroll to top on click using event delegation
  jQuery(document).on('click', '.bacto_top', function () {
  jQuery('html, body').animate({ scrollTop: 0 }, 2500);
    return false;
  });
});

jQuery(document).ready(function ($) {
    const selector = '.landPerfectSubmenu .mega-sub-menu li';
    $(selector).first().addClass('activeMenu');
    $(document).on('mouseenter', selector, function () {
        $(this).closest('.mega-sub-menu').find('li').removeClass('activeMenu');
        $(this).addClass('activeMenu');
    });
});


//const teamModal = document.getElementById('teamModal');
document.addEventListener('DOMContentLoaded', function () {
  const teamModal = document.getElementById('teamModal');

  if (!teamModal) return;
teamModal.addEventListener('show.bs.modal', function (event) {
  const card = event.relatedTarget;

  if (!card) return;

  // 🔹 Get data attributes
  const name = card.getAttribute('data-name') || '';
  const role = card.getAttribute('data-role') || '';
  const encodedDesc = card.getAttribute('data-description') || '';
  const image = card.getAttribute('data-image') || '';
  const linkedin = card.getAttribute('data-linkedin') || '#';

  // 🔹 Target elements
  const teamName = document.getElementById('teamName');
  const teamRole = document.getElementById('teamRole');
  const teamImage = document.getElementById('teamImage');
  const teamLinkedin = document.getElementById('teamLinkedin');
  const descContainer = document.getElementById('teamDescription');

  // 🔹 Set basic info
  teamName.textContent = name;
  teamRole.textContent = role;
  teamLinkedin.href = linkedin;

  // 🔹 Handle Image (Smooth Fade-In)
  teamImage.style.opacity = 0;

  if (image) {
    const img = new Image();
    img.onload = () => {
      teamImage.src = image;
      teamImage.style.transition = 'opacity 0.3s ease';
      teamImage.style.opacity = 1;
    };
    img.onerror = () => {
      teamImage.src = '';
      teamImage.style.opacity = 1;
    };
    img.src = image;
  } else {
    teamImage.src = '';
    teamImage.style.opacity = 1;
  }

  // 🔹 Handle Description (Base64 Decode + HTML Render)
  descContainer.innerHTML = '';

  if (encodedDesc) {
    try {
      const decodedDesc = atob(encodedDesc); // ✅ decode Base64
      descContainer.innerHTML = decodedDesc; // ✅ render HTML properly
    } catch (error) {
      console.error('Description decode failed:', error);
      descContainer.innerHTML = '<p>Unable to load description.</p>';
    }
  } else {
    descContainer.innerHTML = '<p>No description available.</p>';
  }
  });
});


document.addEventListener("DOMContentLoaded", function () {

  const modalElement = document.getElementById('videoModal');
  if (!modalElement) return;
  const modal = new bootstrap.Modal(modalElement);
  const iframe = document.getElementById('videoFrame');

  function convertToEmbed(url) {
    if (!url) return '';
    if (url.includes('youtube.com/watch')) {
      return url.replace('watch?v=', 'embed/');
    }
    if (url.includes('youtu.be/')) {
      return url.replace('youtu.be/', 'youtube.com/embed/');
    }
    return url;
  }

  document.querySelectorAll('.play-btn').forEach(button => {
    button.addEventListener('click', function () {

      let videoUrl = convertToEmbed(this.getAttribute('data-video'));

      videoUrl += videoUrl.includes('?') ? '&autoplay=1' : '?autoplay=1';

      iframe.src = videoUrl;
      modal.show();
    });
  });

  // Stop video when modal closes
  modalElement.addEventListener('hidden.bs.modal', function () {
    iframe.src = '';
  });

});

// NPA Rotating orbit 

function initOrbit(container) {
  const scene  = container.querySelector('.orbit-scene');
  const rings  = container.querySelectorAll('.ring');
  const wraps  = container.querySelectorAll('.pill-wrap');

  const PERIOD       = 40000;
  const startOffsets = [-Math.PI / 2, 0, Math.PI / 2, Math.PI];
  const ringFractions = [0.18, 0.28, 0.38, 0.48];
  const orbitFraction = 0.38;

  let CX, CY, orbitR;
  let hw = [], hh = [];
  let angle = 0, last = null;

  function updateDimensions() {
    const size = scene.offsetWidth;
    CX     = size / 2;
    CY     = size / 2;
    orbitR = size * orbitFraction;

    rings.forEach((ring, i) => {
      const r       = size * ringFractions[i];
      const opacity = (0.5 + i * 0.06).toFixed(2);
      ring.style.width  = ring.style.height = r * 2 + 'px';
      ring.style.border = `1.5px solid rgba(255,255,255,${opacity})`;
    });

    wraps.forEach((w, i) => {
      hw[i] = w.offsetWidth  / 2;
      hh[i] = w.offsetHeight / 2;
    });
  }

  function tick(ts) {
    if (last === null) { last = ts; requestAnimationFrame(tick); return; }
    const dt = Math.min(ts - last, 50);
    last = ts;
    angle += (dt / PERIOD) * Math.PI * 2;

    wraps.forEach((w, i) => {
      const a = angle + startOffsets[i];
      const x = CX + orbitR * Math.cos(a) - hw[i];
      const y = CY + orbitR * Math.sin(a) - hh[i];
      w.style.transform = `translate(${x}px, ${y}px)`;
    });

    requestAnimationFrame(tick);
  }

  updateDimensions();
  window.addEventListener('resize', updateDimensions);
  requestAnimationFrame(tick);
}

// Init all instances on the page
document.querySelectorAll('.npaManagementAnimation').forEach(initOrbit);





