document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-articles-directory]').forEach((directory) => {
    const results = directory.querySelector('.articles-directory__results');
    const cards = directory.querySelector('.article-cards-section__cards');
    const filters = Array.from(directory.querySelectorAll('.articles-directory__filter'));
    const count = directory.querySelector('.articles-directory__count');
    const status = directory.querySelector('.articles-directory__status');
    const loadMore = directory.querySelector('.articles-directory__load-more');
    const pagination = directory.querySelector('.articles-directory__pagination');
    const paginationControls = directory.querySelector('.articles-directory__pagination-controls');
    const pageLabel = directory.querySelector('.articles-directory__page-label');

    let activeTagId = 0;
    let currentPage = 1;
    let totalPages = Number(directory.dataset.maxPages) || 1;
    let totalArticles = Number(directory.dataset.total) || 0;
    let pageSize = Number(directory.dataset.perPage) || 6;
    let isLoading = false;

    const getPageSize = () => window.matchMedia('(max-width: 767px)').matches ? 4 : 6;

    function renderPagination() {
      paginationControls.replaceChildren();

      if (totalPages <= 1) {
        pagination.hidden = true;
        return;
      }

      pagination.hidden = false;
      const previous = document.createElement('button');
      previous.type = 'button';
      previous.className = 'articles-directory__page-button articles-directory__page-button--text';
      previous.dataset.page = String(currentPage - 1);
      previous.disabled = currentPage <= 1;
      previous.textContent = '← Previous';
      paginationControls.append(previous);

      const visiblePages = new Set([1, totalPages]);
      for (let page = currentPage - 1; page <= currentPage + 1; page += 1) {
        if (page > 1 && page < totalPages) {
          visiblePages.add(page);
        }
      }

      let previousPage = 0;
      Array.from(visiblePages).sort((a, b) => a - b).forEach((page) => {
        if (previousPage && page - previousPage > 1) {
          const ellipsis = document.createElement('span');
          ellipsis.className = 'articles-directory__ellipsis';
          ellipsis.textContent = '…';
          paginationControls.append(ellipsis);
        }

        const pageButton = document.createElement('button');
        pageButton.type = 'button';
        pageButton.className = 'articles-directory__page-button';
        pageButton.dataset.page = String(page);
        pageButton.textContent = String(page);
        pageButton.setAttribute('aria-current', page === currentPage ? 'page' : 'false');
        if (page === currentPage) {
          pageButton.classList.add('articles-directory__page-button--active');
        }
        paginationControls.append(pageButton);
        previousPage = page;
      });

      const next = document.createElement('button');
      next.type = 'button';
      next.className = 'articles-directory__page-button articles-directory__page-button--text';
      next.dataset.page = String(currentPage + 1);
      next.disabled = currentPage >= totalPages;
      next.textContent = 'Next →';
      paginationControls.append(next);

      pageLabel.textContent = `Page ${currentPage} of ${totalPages}`;
    }

    async function loadPage(page, append) {
      if (isLoading) {
        return;
      }

      const currentPageSize = getPageSize();
      if (currentPageSize !== pageSize) {
        pageSize = currentPageSize;
        page = 1;
        append = false;
      }

      isLoading = true;
      results.setAttribute('aria-busy', 'true');
      status.textContent = '';
      loadMore.disabled = true;

      const formData = new FormData();
      formData.append('action', 'xpiktech_articles_directory');
      formData.append('nonce', window.xpiktechArticlesDirectory.nonce);
      formData.append('tag_id', String(activeTagId));
      formData.append('page', String(page));
      formData.append('per_page', String(pageSize));

      try {
        const response = await fetch(window.xpiktechArticlesDirectory.ajaxUrl, {
          method: 'POST',
          credentials: 'same-origin',
          body: formData,
        });
        const result = await response.json();

        if (!response.ok || !result.success) {
          throw new Error(result.data?.message || 'Unable to load articles.');
        }

        if (append) {
          cards.insertAdjacentHTML('beforeend', result.data.html);
        } else {
          cards.innerHTML = result.data.html;
        }

        currentPage = result.data.page;
        totalPages = result.data.maxPages;
        totalArticles = result.data.total;
        directory.dataset.maxPages = String(totalPages);
        count.textContent = `${new Intl.NumberFormat().format(totalArticles)} ${totalArticles > 1 ? 'articles' : 'article'}`;
        loadMore.hidden = currentPage >= totalPages;
        renderPagination();
      } catch (error) {
        if (error.name !== 'AbortError') {
          status.textContent = error.message;
        }
      } finally {
        isLoading = false;
        results.setAttribute('aria-busy', 'false');
        loadMore.disabled = false;
      }
    }

    filters.forEach((filter) => {
      filter.addEventListener('click', () => {
        if (isLoading) {
          return;
        }

        activeTagId = Number(filter.dataset.tagId) || 0;
        filters.forEach((item) => {
          const isActive = item === filter;
          item.classList.toggle('tag--active', isActive);
          item.setAttribute('aria-pressed', String(isActive));
        });
        loadPage(1, false);
      });
    });

    loadMore.addEventListener('click', () => {
      if (currentPage < totalPages) {
        loadPage(currentPage + 1, true);
      }
    });

    paginationControls.addEventListener('click', (event) => {
      const button = event.target.closest('[data-page]');
      if (!button || button.disabled || isLoading) {
        return;
      }

      const page = Number(button.dataset.page);
      if (page >= 1 && page <= totalPages && page !== currentPage) {
        loadPage(page, false);
      }
    });

    renderPagination();
    if (getPageSize() === 4) {
      loadPage(1, false);
    }
  });
});
