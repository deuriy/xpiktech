import Swiper from 'swiper';
import { Pagination, Navigation } from 'swiper/modules';

const initSwipers = () => {
  new Swiper('.company-review-slider', {
    modules: [Navigation],
    slidesPerView: 1,
    spaceBetween: 24,
    loop: true,
    // direction: 'vertical',

    navigation: {
      nextEl: '.company-review-slider-block__next-btn'
    },

    breakpoints: {
      768: {
        direction: 'horizontal'
      }
    }
  });

  new Swiper('.technology-slider', {
    modules: [Pagination],
    slidesPerView: 1,
    spaceBetween: 24,
    loop: true,

    pagination: {
      el: '.technology-slider__pagination',
      type: 'bullets',
    },
  });
  
  new Swiper('.running-systems-slider', {
    modules: [Pagination, Navigation],
    loop: true,
    slidesPerView: 1,
    spaceBetween: 24,

    pagination: {
      el: '.running-systems-slider__pagination',
      type: 'bullets',
    },

    navigation: {
      nextEl: '.running-systems-section__next-btn',
      prevEl: '.running-systems-section__prev-btn',
    },
  });
};

const setActiveTab = (tabs, tab) => {
  tabs.querySelectorAll('[data-tab-id]').forEach((item) => {
    item.classList.remove('active');
  });

  tab.classList.add('active');
};

const setActiveTabPanel = (tabs, tabId) => {
  tabs.querySelectorAll('[data-panel-id]').forEach((panel) => {
    panel.classList.toggle('show', panel.dataset.panelId === tabId);
  });
};

const initTabs = () => {
  document.addEventListener('click', (event) => {
    const tab = event.target.closest('[data-tab-id]');

    if (!tab) {
      return;
    }

    const tabs = tab.closest('[data-tabs-container]');

    if (!tabs) {
      return;
    }

    event.preventDefault();

    const rectBefore = tab.getBoundingClientRect().top;

    setActiveTab(tabs, tab);
    setActiveTabPanel(tabs, tab.dataset.tabId);

    requestAnimationFrame(() => {
      const rectAfter = tab.getBoundingClientRect().top;
      const diff = rectAfter - rectBefore;
      if (diff !== 0) {
        window.scrollBy(0, diff);
      }
    });
  });
};

const initTimeline = () => {
  const timeline = document.querySelector('.timeline');
  const desktopOnly = timeline.dataset.desktopOnly !== undefined;
  const inner = document.querySelector('.timeline__inner');
  const progress = document.querySelector('.timeline__progress');
  const items = document.querySelectorAll('.timeline__item');

  if (!timeline || !inner || !progress || !items.length) return;

  const mobileMedia = window.matchMedia('(max-width: 1023px)');

  function isMobile() {
    return mobileMedia.matches;
  }

  function updateDesktopProgress() {
    const rect = inner.getBoundingClientRect();
    const viewportCenter = window.innerHeight / 2;

    const progressHeight = viewportCenter - rect.top;

    const clampedHeight = Math.min(
      Math.max(progressHeight, 0),
      rect.height
    );

    progress.style.width = '';
    progress.style.height = `${clampedHeight}px`;
  }

  function updateMobileProgress() {
    const points = Array.from(inner.querySelectorAll('.timeline__point'));

    if (!points.length) return;

    const timelineRect = timeline.getBoundingClientRect();
    const innerRect = inner.getBoundingClientRect();

    const activationPoint = timelineRect.left + timeline.clientWidth * 0.42;

    const lineEndOffset = 24;
    const scrollEndTolerance = 4;

    const maxScrollLeft = timeline.scrollWidth - timeline.clientWidth;

    const isScrolledToEnd = timeline.scrollLeft >= maxScrollLeft - scrollEndTolerance;

    const pointCenters = points.map((point) => {
      const pointRect = point.getBoundingClientRect();

      return {
        point,
        item: point.closest('.timeline__item'),
        centerViewport: pointRect.left + pointRect.width / 2,
        centerInner: pointRect.left - innerRect.left + pointRect.width / 2,
      };
    });

    const firstPointCenter = pointCenters[0].centerInner;
    const lastPoint = pointCenters[pointCenters.length - 1];

    const lineEnd = inner.scrollWidth - lineEndOffset;

    const isLastPointReached = lastPoint.centerViewport <= activationPoint;

    const nextPoint = pointCenters.find((item) => {
      return item.centerViewport >= activationPoint;
    });

    let targetCenter;

    if (isScrolledToEnd || isLastPointReached) {
      // ✅ Если докрутили до конца — линия заполняется до конца,
      // даже если последняя цифра ещё не пересекла activationPoint
      targetCenter = lineEnd;
    } else if (nextPoint) {
      targetCenter = nextPoint.centerInner;
    } else {
      targetCenter = lineEnd;
    }

    const progressWidth = targetCenter - firstPointCenter;

    progress.style.height = '';
    progress.style.left = `${firstPointCenter}px`;
    progress.style.width = `${Math.max(progressWidth, 0)}px`;
  }

  function updateDesktopActiveItems() {
    const viewportCenter = window.innerHeight / 2;

    items.forEach((item) => {
      const point = item.querySelector('.timeline__point');

      if (!point) return;

      const pointRect = point.getBoundingClientRect();
      const pointCenter = pointRect.top + pointRect.height / 2;

      if (pointCenter <= viewportCenter) {
        item.classList.add('is-active');
      } else {
        item.classList.remove('is-active');
      }
    });
  }

  function updateMobileActiveItems() {
    const points = Array.from(inner.querySelectorAll('.timeline__point'));

    if (!points.length) return;

    const timelineRect = timeline.getBoundingClientRect();
    const innerRect = inner.getBoundingClientRect();

    const activationPoint = timelineRect.left + timeline.clientWidth * 0.42;

    const scrollEndTolerance = 4;
    const maxScrollLeft = timeline.scrollWidth - timeline.clientWidth;

    const isScrolledToEnd = timeline.scrollLeft >= maxScrollLeft - scrollEndTolerance;

    const pointCenters = points.map((point) => {
      const pointRect = point.getBoundingClientRect();

      return {
        point,
        item: point.closest('.timeline__item'),
        centerViewport: pointRect.left + pointRect.width / 2,
        centerInner: pointRect.left - innerRect.left + pointRect.width / 2,
      };
    });

    const lastPoint = pointCenters[pointCenters.length - 1];

    const isLastPointReached = lastPoint.centerViewport <= activationPoint;

    const nextPoint = pointCenters.find((item) => {
      return item.centerViewport >= activationPoint;
    });

    const activeLimit = isScrolledToEnd || isLastPointReached
      ? Infinity
      : nextPoint
        ? nextPoint.centerInner
        : Infinity;

    pointCenters.forEach((item) => {
      if (!item.item) return;

      if (item.centerInner <= activeLimit + 1) {
        item.item.classList.add('is-active');
      } else {
        item.item.classList.remove('is-active');
      }
    });
  }

  function updateTimeline() {
    if (isMobile() && !desktopOnly) {
      updateMobileProgress();
      updateMobileActiveItems();
    } else {
      updateDesktopProgress();
      updateDesktopActiveItems();
    }
  }

  let timelineFrame = 0;
  function scheduleTimeline() {
    if (timelineFrame) return;
    timelineFrame = requestAnimationFrame(() => {
      timelineFrame = 0;
      updateTimeline();
    });
  }

  window.addEventListener('scroll', scheduleTimeline, { passive: true });
  window.addEventListener('resize', scheduleTimeline);
  timeline.addEventListener('scroll', scheduleTimeline, { passive: true });

  updateTimeline();
};

const initWhatWeBuild = () => {
  document.addEventListener('click', (event) => {
    const button = event.target.closest('.what-we-build-section__more-btn');

    if (!button) {
      return;
    }

    const section = button.closest('.what-we-build-section');
    const buttonsList = button.closest('.what-we-build-section__buttons-list');

    if (!section || !buttonsList) {
      return;
    }

    section.classList.add('what-we-build-section--expanded');
    buttonsList.classList.add('hidden');
  });
};

const initSuccessfulFormMessage = () => {
  document.addEventListener('wpcf7submit', function (e) {
    const formWrapper = e.target.closest('.contact-form-section__form-wrapper');

    if (!formWrapper) return;

    const form = formWrapper.querySelector('form');
    const successfulMessage = formWrapper.querySelector('.contact-form-section__successful-message');
    
    if (!form || !successfulMessage) return;

    if (e.detail.status === 'mail_sent') {
      form.classList.add('hidden');
      successfulMessage.classList.remove('hidden');
    }
  });
};

const initSuccessfulMessageButtons = () => {
  document.addEventListener('click', function (e) {
    const showFormBtn = e.target.closest('.successful-message__show-form-btn');

    if (!showFormBtn) return;

    const message = showFormBtn.closest('.successful-message');
    const formWrapper = showFormBtn.closest('.contact-form-section__form-wrapper');

    if (!message || !formWrapper) return;

    const form = formWrapper.querySelector('form');

    if (!form) return;

    message.classList.add('hidden');
    form.classList.remove('hidden');
  });
};

document.addEventListener('DOMContentLoaded', function () {
  initSwipers();
  initTabs();
  initTimeline();
  initWhatWeBuild();
  initSuccessfulFormMessage();
  initSuccessfulMessageButtons();
});