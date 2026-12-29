/**
 * begins.js — Pinned statement fill + dual-stream flying thumbnails (desktop)
 *             Simple unpinned word fill, no streams (mobile)
 */
(function () {
  'use strict';
  window.GW = window.GW || {};

  var section, titleEl, leadEl, leftStream, rightStream;
  var leftThumbs = [], rightThumbs = [];
  var titleWords = [], leadWords = [];

  function init() {
    section = document.querySelector('section#begins');
    if (!section) return;

    titleEl     = section.querySelector('.begins__title');
    leadEl      = section.querySelector('.begins__lead');
    leftStream  = section.querySelector('.begins__stream--left');
    rightStream = section.querySelector('.begins__stream--right');
    leftThumbs  = [].slice.call(section.querySelectorAll('.begins__stream--left .begins__thumb'));
    rightThumbs = [].slice.call(section.querySelectorAll('.begins__stream--right .begins__thumb'));

    if (window.GW.isReducedMotion || !window.gsap || !window.ScrollTrigger) {
      if (leftStream) leftStream.classList.add('is-static');
      if (rightStream) rightStream.classList.add('is-static');
      return;
    }

    // Split ONCE (not inside matchMedia, or it re-splits on every breakpoint change)
    var split = window.GW.utils && window.GW.utils.splitWords;
    titleWords = split ? split(titleEl) : [];
    leadWords  = split ? split(leadEl)  : [];

    var mm = gsap.matchMedia();

    // ---------- DESKTOP / TABLET: pinned + flying thumbs ----------
    mm.add('(min-width: 768px)', function () {
      buildDesktopTimeline();
      // no return needed: matchMedia reverts timeline, pin and pin-spacer on exit
    });

    // ---------- MOBILE: no pin, no streams, simple fill ----------
    mm.add('(max-width: 767px)', function () {
      buildMobileFill();
    });
  }

  function buildDesktopTimeline() {
    var allWords = titleWords.concat(leadWords);

    var tl = gsap.timeline({
      scrollTrigger: {
        trigger: section,
        start: 'top top',
        end: '+=180%',
        pin: true,
        scrub: 0.5,
        anticipatePin: 1,
        invalidateOnRefresh: true
      }
    });

    if (allWords.length) {
      var titleShare = titleWords.length / allWords.length;

      tl.to(titleWords, {
        opacity: 1,
        color: '#F6C214',
        duration: 0.08,
        stagger: { amount: titleShare * 0.72 },
        ease: 'none'
      }, 0);

      if (leadWords.length) {
        tl.to(leadWords, {
          opacity: 1,
          duration: 0.08,
          stagger: { amount: (leadWords.length / allWords.length) * 0.72 },
          ease: 'none'
        }, titleShare * 0.72);
      }
    }

    function animateStream(thumbs, isRight) {
      thumbs.forEach(function (thumb, i) {
        var speed = parseFloat(thumb.getAttribute('data-speed')) || 1;
        var rot   = parseFloat(thumb.getAttribute('data-rot')) || 0;
        var startY = function () {
          return window.innerHeight * (1.0 + 0.6 * i + (isRight ? 0.3 : 0));
        };

        tl.fromTo(thumb,
          { y: startY, rotation: rot },
          {
            y: function () { return startY() - window.innerHeight * 4.2 * speed; },
            rotation: rot * -0.5,
            duration: 1,
            ease: 'none'
          }, 0);
      });
    }

    animateStream(leftThumbs, false);
    animateStream(rightThumbs, true);
  }

  function buildMobileFill() {
    var words = titleWords.concat(leadWords);
    if (!words.length) return;

    // Not pinned: words fill as the block scrolls through the viewport
    gsap.to(words, {
      opacity: 1,
      duration: 0.1,
      ease: 'none',
      stagger: 0.1,
      scrollTrigger: {
        trigger: section.querySelector('.begins__content'),
        start: 'top 80%',
        end: 'bottom 55%',
        scrub: 0.5
      }
    });

    // Title words to gold, matching desktop
    gsap.to(titleWords, {
      color: '#F6C214',
      duration: 0.1,
      ease: 'none',
      stagger: 0.1,
      scrollTrigger: {
        trigger: section.querySelector('.begins__content'),
        start: 'top 80%',
        end: 'bottom 55%',
        scrub: 0.5
      }
    });
  }

  window.GW.begins = { init: init };
})();