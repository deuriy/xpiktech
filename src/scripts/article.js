document.addEventListener('DOMContentLoaded', function () {
  document.addEventListener('click', function (event) {
    const header = event.target.closest('.table-contents__header');

    if (!header) return;

    const tableContents = header.closest('.table-contents');

    if (!tableContents) return;

    tableContents.classList.toggle('table-contents--collapsed');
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

  document.querySelectorAll('.share-btn--copy').forEach(btn => {
    btn.addEventListener('click', async () => {
      await navigator.clipboard.writeText(btn.dataset.url);
      btn.classList.add('is-copied');
      setTimeout(() => btn.classList.remove('is-copied'), 1500);
    });
  });
});