/**
 * machines.js — 3-image collage with parallax + entrance reveal
 */
(function() {
  'use strict';
  window.GW = window.GW || {};

  function init() {
    var section = document.querySelector('section#machines');
    if (!section) return;

    var cols = section.querySelectorAll('.machines__col');
    if (!cols.length) return;

    if (window.GW.isReducedMotion || !window.gsap || !window.ScrollTrigger) return;

    setupEntranceAndParallax(section, cols);
  }

  function setupEntranceAndParallax(section, cols) {
    var isMobile = window.innerWidth < 768;
    var driftPct = isMobile ? 6 : 8;

    // Entrance reveal
    gsap.fromTo(cols, {
      clipPath: 'inset(100% 0% 0% 0%)'
    }, {
      clipPath: 'inset(0% 0% 0% 0%)',
      duration: 1.2,
      stagger: 0.2,
      ease: 'expo.inOut',
      scrollTrigger: {
        trigger: section,
        start: 'top 80%',
        once: true
      }
    });

    var labels = section.querySelectorAll('.machines__col-label');
    if (labels.length) {
      gsap.fromTo(labels, {
        y: 30,
        opacity: 0
      }, {
        y: 0,
        opacity: 1,
        duration: 0.8,
        stagger: 0.2,
        delay: 0.4,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: section,
          start: 'top 80%',
          once: true
        }
      });
    }

    // Parallax: alternate drift direction per card
    cols.forEach(function(col, i) {
      var img = col.querySelector('.machines__img');
      if (!img) return;

      var dir = (i % 2 === 0) ? 1 : -1;

      gsap.fromTo(img, {
        yPercent: driftPct * dir
      }, {
        yPercent: -driftPct * dir,
        ease: 'none',
        scrollTrigger: {
          trigger: section,
          start: 'top bottom',
          end: 'bottom top',
          scrub: 0.6
        }
      });
    });
  }


      var caption = section.querySelector('.machines__caption');
    if (caption) {
      gsap.fromTo(caption, {
        y: 20,
        opacity: 0
      }, {
        y: 0,
        opacity: 1,
        duration: 0.8,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: caption,
          start: 'top 90%',
          once: true
        }
      });
    }

  window.GW.machines = {
    init: init
  };
})();