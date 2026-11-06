(function () {
    const carousel = document.getElementById('logoCarousel');
    const track = document.getElementById('logosTrack');
    if (!carousel || !track) return;
    const prevBtn = carousel.querySelector('.carousel-control-prev');
    const nextBtn = carousel.querySelector('.carousel-control-next');

    let step = 0;            // pixels to move per slide (exactly one card)
    let animating = false;
    let autoTimer = null;
    const AUTO_INTERVAL = 2000; // 1s

    function computeStep() {
      const first = track.querySelector('.logo-item');
      if (!first) return;
      const style = getComputedStyle(first);
      const mr = parseFloat(style.marginRight) || 0;
      step = first.getBoundingClientRect().width + mr;
    }

    // One-by-one infinite slide by rearranging children after transition
    function slideNext() {
      if (animating) return;
      animating = true;
      track.style.transition = 'transform 450ms ease';
      track.style.transform = `translateX(-${step}px)`;
      const onEnd = () => {
        track.removeEventListener('transitionend', onEnd);
        // move first card to the end, reset transform
        track.appendChild(track.firstElementChild);
        track.style.transition = 'none';
        track.style.transform = 'translateX(0)';
        // Allow next tick
        requestAnimationFrame(() => { animating = false; });
      };
      track.addEventListener('transitionend', onEnd);
    }

    function slidePrev() {
      if (animating) return;
      animating = true;
      // pre-move last card to the front without animation
      track.style.transition = 'none';
      track.prepend(track.lastElementChild);
      // instantly offset left, then animate back to 0 (looks like sliding right)
      track.style.transform = `translateX(-${step}px)`;
      requestAnimationFrame(() => {
        track.style.transition = 'transform 450ms ease';
        track.style.transform = 'translateX(0)';
        const onEnd = () => {
          track.removeEventListener('transitionend', onEnd);
          animating = false;
        };
        track.addEventListener('transitionend', onEnd);
      });
    }

    function startAuto() {
      stopAuto();
      autoTimer = setInterval(slideNext, AUTO_INTERVAL);
    }
    function stopAuto() {
      if (autoTimer) {
        clearInterval(autoTimer);
        autoTimer = null;
      }
    }

    // Hover pause (over the whole track and the logos)
    track.addEventListener('mouseenter', stopAuto);
    track.addEventListener('mouseleave', startAuto);

    // OPTIONAL: If you want to pause ONLY for 1s on hover (even if still hovering),
    // replace the two listeners above with these:
    // track.addEventListener('mouseenter', () => {
    //   stopAuto();
    //   setTimeout(startAuto, 1000); // resume after 1s regardless of hover state
    // });

    // Buttons
    nextBtn.addEventListener('click', () => { stopAuto(); slideNext(); startAuto(); });
    prevBtn.addEventListener('click', () => { stopAuto(); slidePrev(); startAuto(); });

    // Init
    computeStep();
    startAuto();
    // Recompute step on resize (card width changes with breakpoints)
    window.addEventListener('resize', () => {
      const wasRunning = !!autoTimer;
      stopAuto();
      computeStep();
      // ensure we are at transform 0 after width changes
      track.style.transition = 'none';
      track.style.transform = 'translateX(0)';
      if (wasRunning) startAuto();
    });
  })();