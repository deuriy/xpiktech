document.addEventListener('DOMContentLoaded', function () {
  const tableOfContents = document.querySelector('.article__table-contents');
  console.log('tableOfContents:', tableOfContents);
  if (tableOfContents) {
    const tocLinks = tableOfContents.querySelectorAll('.table-contents__link');
    const headings = Array.from(tocLinks).map(link => {
      const targetId = link.getAttribute('href').substring(1);
      return document.getElementById(targetId);
    });

    console.log('headings:', headings);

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
});