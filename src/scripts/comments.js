document.addEventListener('DOMContentLoaded', () => {
  const commentsList = document.querySelector('#comment-list');
  const loadMoreButton = document.querySelector('[data-comments-load-more]');
  const feedback = document.querySelector('.comments-feedback');
  const commentsTitle = document.querySelector('.comments-title');
  const commentForm = document.querySelector('#commentform');

  if (!commentsList || !window.xpiktechComments) return;

  const newCommentIds = [];

  function showMessage(message, isError = false) {
    if (!feedback) return;

    feedback.hidden = !message;
    feedback.textContent = message;
    feedback.dataset.status = isError ? 'error' : 'success';
  }

  function updateCount(count, countLabel) {
    commentsList.dataset.total = count;

    if (commentsTitle) {
      commentsTitle.textContent = `${xpiktechComments.commentsLabel} (${countLabel})`;
    }

    if (loadMoreButton) {
      loadMoreButton.hidden = count - newCommentIds.length <= Number(commentsList.dataset.offset);
    }
  }

  async function sendRequest(payload) {
    const body = new URLSearchParams(payload);
    const response = await fetch(xpiktechComments.ajaxUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body
    });
    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.data?.message || 'Something went wrong. Please try again.');
    }

    return result.data;
  }

  function appendCommentCards(html) {
    const template = document.createElement('template');
    template.innerHTML = html;

    Array.from(template.content.children).forEach(commentCard => {
      const parentId = Number(commentCard.dataset.parentId);
      const parentCard = parentId ? document.getElementById(`comment-${parentId}`) : null;
      let parentChildren = parentCard?.querySelector(':scope > .comment-card__children');

      if (parentCard) {
        if (!parentChildren) {
          parentChildren = document.createElement('div');
          parentChildren.className = 'comment-card__children';
          parentCard.append(parentChildren);
        }

        parentChildren.append(commentCard);
      } else {
        commentsList.append(commentCard);
      }
    });
  }

  loadMoreButton?.addEventListener('click', async () => {
    loadMoreButton.disabled = true;
    const originalLabel = loadMoreButton.textContent;
    loadMoreButton.textContent = xpiktechComments.loadingLabel;
    showMessage('');

    try {
      const result = await sendRequest({
        action: 'xpiktech_load_comments',
        nonce: xpiktechComments.nonce,
        post_id: commentsList.dataset.postId,
        offset: commentsList.dataset.offset,
        exclude: newCommentIds.join(',')
      });

      appendCommentCards(result.html);
      commentsList.dataset.offset = result.offset;
      loadMoreButton.hidden = !result.hasMore;
    } catch (error) {
      showMessage(error.message, true);
    } finally {
      loadMoreButton.disabled = false;
      loadMoreButton.textContent = originalLabel;
    }
  });

  commentForm?.addEventListener('submit', async event => {
    event.preventDefault();
    const submitButton = commentForm.querySelector('[type="submit"]');
    if (submitButton) submitButton.disabled = true;
    showMessage('');

    try {
      const payload = new URLSearchParams(new FormData(commentForm));
      payload.set('action', 'xpiktech_post_comment');
      payload.set('nonce', xpiktechComments.nonce);
      const response = await fetch(xpiktechComments.ajaxUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        body: payload
      });
      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(result.data?.message || 'Something went wrong. Please try again.');
      }

      if (result.data.approved) {
        appendCommentCards(result.data.html);
        newCommentIds.push(result.data.commentId);
      }

      updateCount(result.data.count, result.data.countLabel);
      showMessage(result.data.message);
      commentForm.reset();

      const cancelReplyLink = document.getElementById('cancel-comment-reply-link');
      if (cancelReplyLink && cancelReplyLink.style.display !== 'none') {
        cancelReplyLink.click();
      } else {
        const commentParentField = commentForm.querySelector('[name="comment_parent"]');
        if (commentParentField) commentParentField.value = '0';
      }
    } catch (error) {
      showMessage(error.message, true);
    } finally {
      if (submitButton) submitButton.disabled = false;
    }
  });
});
