document.addEventListener('DOMContentLoaded', function () {
  document.addEventListener('click', function (event) {
    const header = event.target.closest('.table-contents__header');

    if (!header) return;

    const tableContents = header.closest('.table-contents');

    if (!tableContents) return;

    tableContents.classList.toggle('table-contents--collapsed');
  });

  document.querySelectorAll('.article__content-wrapper .wp-block-table').forEach(tableBlock => {
    const wrapper = document.createElement('div');
    wrapper.className = 'article-table-scroll';
    tableBlock.parentNode.insertBefore(wrapper, tableBlock);
    wrapper.appendChild(tableBlock);

    const hint = document.createElement('span');
    hint.className = 'article-table-scroll__hint';
    hint.textContent = 'Swipe to see more';

    const track = document.createElement('div');
    track.className = 'article-table-scroll__track';
    track.setAttribute('aria-hidden', 'true');

    const thumb = document.createElement('div');
    thumb.className = 'article-table-scroll__thumb';
    track.appendChild(thumb);

    wrapper.append(tableBlock, track, hint);

    function updateScrollState() {
      const maxScrollLeft = tableBlock.scrollWidth - tableBlock.clientWidth;
      const hasOverflow = maxScrollLeft > 1;

      wrapper.classList.toggle('article-table-scroll--overflowing', hasOverflow);
      wrapper.classList.toggle(
        'article-table-scroll--at-end',
        !hasOverflow || tableBlock.scrollLeft >= maxScrollLeft - 1
      );

      if (!hasOverflow || !track.clientWidth) return;

      const thumbWidth = track.clientWidth * tableBlock.clientWidth / tableBlock.scrollWidth;
      const thumbOffset = (track.clientWidth - thumbWidth) * tableBlock.scrollLeft / maxScrollLeft;
      thumb.style.width = `${thumbWidth}px`;
      thumb.style.transform = `translateX(${thumbOffset}px)`;
    }

    tableBlock.addEventListener('scroll', updateScrollState, { passive: true });
    window.addEventListener('resize', updateScrollState);
    updateScrollState();
  });

  const tableOfContents = document.querySelector('.article__table-contents');

  if (tableOfContents) {
    const tocLinks = tableOfContents.querySelectorAll('.table-contents__link');
    const headings = Array.from(tocLinks).map(link => {
      const targetId = link.getAttribute('href').substring(1);
      return document.getElementById(targetId);
    });

    function updateActiveLink() {
      let activeIndex = -1;
      for (let i = 0; i < headings.length; i++) {
        if (headings[i].getBoundingClientRect().top <= 100) {
          activeIndex = i;
        } else {
          break;
        }
      }

      tocLinks.forEach((link, index) => {
        if (index === activeIndex) {
          link.classList.add('table-contents__link--active', 'grad-text');
        } else {
          link.classList.remove('table-contents__link--active', 'grad-text');
        }
      });
    }

    window.addEventListener('scroll', updateActiveLink);
    updateActiveLink();
  }

  const shareCopyTooltipTimeouts = new WeakMap();

  function showShareCopyTooltip(btn) {
    let tooltip = btn.querySelector('.share-copy-tooltip');

    if (!tooltip) {
      tooltip = document.createElement('span');
      tooltip.className = 'share-copy-tooltip';
      tooltip.textContent = 'Link copied';
      tooltip.setAttribute('role', 'status');
      tooltip.setAttribute('aria-live', 'polite');
      btn.appendChild(tooltip);
    }

    tooltip.classList.add('share-copy-tooltip--visible');
    window.clearTimeout(shareCopyTooltipTimeouts.get(btn));
    shareCopyTooltipTimeouts.set(btn, window.setTimeout(() => {
      tooltip.classList.remove('share-copy-tooltip--visible');
    }, 2000));
  }

  async function copyToClipboard(text) {
    let clipboardError;

    if (navigator.clipboard?.writeText) {
      try {
        await navigator.clipboard.writeText(text);
        return;
      } catch (error) {
        clipboardError = error;
      }
    }

    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);

    try {
      textarea.select();

      if (!document.execCommand('copy')) {
        if (clipboardError) throw clipboardError;
        throw new Error('Clipboard copy command was unsuccessful.');
      }
    } finally {
      textarea.remove();
    }
  }

  document.querySelectorAll('.share-btn--copy').forEach(btn => {
    btn.addEventListener('click', async () => {
      const url = btn.dataset.url;

      if (!url) {
        console.error('Unable to copy link: URL is missing.');
        return;
      }

      try {
        await copyToClipboard(url);
        btn.classList.add('is-copied');
        window.setTimeout(() => btn.classList.remove('is-copied'), 1500);
        showShareCopyTooltip(btn);
      } catch (error) {
        console.error('Unable to copy link.', error);
      }
    });
  });
});