<?php
$communityPosts = [];
$postComments = [];
try {
  $postRows = supabaseRequestRPC('f_get_community_posts_with_profiles', HttpMethod::Get, [
    'p_community_id' => (string) $community['id'],
    'p_user_id' => $userId !== '' ? $userId : null,
  ]);
  $communityPosts = $postRows;

  $likeCounts = [];
  $commentCounts = [];
  if (!empty($communityPosts)) {
    $postIds = array_map('strval', array_column($communityPosts, 'id'));
    $postIdFilter = 'in.(' . implode(',', $postIds) . ')';
    $likeRows = supabaseRequest('community_post_likes', HttpMethod::Get, [
      'select' => 'post_id',
      'post_id' => $postIdFilter,
    ]);
    foreach ($likeRows as $like) {
      $postId = (string) ($like['post_id'] ?? '');
      $likeCounts[$postId] = ($likeCounts[$postId] ?? 0) + 1;
    }

    $commentRows = supabaseRequestRPC('f_get_community_post_comments', HttpMethod::Get, [
      'p_post_ids' => '{' . implode(',', $postIds) . '}',
    ]);
    foreach ($commentRows as $comment) {
      $postId = (string) $comment['post_id'];
      $postComments[$postId][] = $comment;
      $commentCounts[$postId] = ($commentCounts[$postId] ?? 0) + 1;
    }
  }
  foreach ($communityPosts as &$post) {
    $postId = (string) ($post['id'] ?? '');
    $post['like_count'] = $likeCounts[$postId] ?? 0;
    $post['comment_count'] = $commentCounts[$postId] ?? 0;
  }
  unset($post);
} catch (Throwable $e) {
  $communityPosts = [];
  $postComments = [];
}
?>

<!-- Postingan Tab -->
<div data-detail-tab-content="posting" class="detail-tab-content">
  <div class="rounded-2xl p-5 border border-gray-100">
    <?php if ($isCommunityMember): ?>
      <form id="communityPostForm" enctype="multipart/form-data" class="flex flex-col gap-3">
        <input type="hidden" name="community_id" value="<?= htmlspecialchars((string)$community['id']) ?>" />
        <textarea name="caption" required placeholder="Apa aksi hijaumu hari ini?" class="w-full h-24 rounded-xl border border-gray-200 p-4 text-base outline-none focus:border-[#11773D]"></textarea>
        <label class="text-sm font-semibold text-gray-700">Foto postingan (opsional)</label>
        <input name="image" type="file" accept="image/*" data-image-preview data-image-preview-alt="Preview foto postingan" class="h-11 rounded-xl border border-gray-200 px-4 text-sm outline-none focus:border-[#11773D]" />
        <button type="submit" class="self-end bg-[#11773D] text-white px-6 py-2.5 rounded-xl font-bold text-base">Posting</button>
      </form>
    <?php else: ?>
      <div class="text-sm font-semibold text-gray-500">Gabung ke komunitas untuk membuat postingan.</div>
    <?php endif; ?>
  </div>

  <div class="flex flex-col gap-8">
    <?php if (empty($communityPosts)): ?>
      <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-6 text-center text-gray-500">
        Belum ada postingan di komunitas ini.
      </div>
    <?php else: ?>
      <?php foreach ($communityPosts as $post): ?>
        <div class="community-post flex flex-col gap-4 pb-8 border-b border-gray-100" data-post-id="<?= htmlspecialchars((string) $post['id']) ?>">
          <div class="flex flex-col items-start justify-between gap-3 sm:flex-row">
            <div class="flex items-center gap-3">
              <img loading="lazy" src="<?= htmlspecialchars($post['user_avatar'] ?: '/assets/ava1.webp') ?>" alt="" class="object-cover w-12 h-12 rounded-full" />
              <div>
                <div class="flex flex-wrap items-center gap-2">
                  <h4 class="text-lg font-bold text-gray-800"><?= htmlspecialchars($post['user_name'] ?: 'Anggota') ?></h4>
                  <span class="bg-[#EEF8F0] text-[#11773D] text-base px-3 py-0.5 rounded-full font-bold">Eco Contributor</span>
                </div>
                <div class="text-base font-medium text-gray-500"><?= htmlspecialchars(date('d M Y', strtotime($post['created_at']))) ?></div>
              </div>
            </div>
          </div>
          <p class="text-base font-medium leading-relaxed text-gray-800"><?= nl2br(htmlspecialchars($post['caption'] ?? '')) ?></p>
          <?php if (!empty($post['image'])): ?>
            <img loading="lazy" src="<?= htmlspecialchars($post['image']) ?>" alt="Post" class="h-40 w-full rounded-xl object-cover" />
          <?php endif; ?>
          <div class="flex items-center gap-6 text-sm text-gray-500">
            <button type="button" class="post-like-btn <?= !empty($post['user_liked']) ? 'text-red-500' : '' ?>" data-post-id="<?= htmlspecialchars((string) $post['id']) ?>">❤️ <span><?= (int) ($post['like_count'] ?? 0) ?></span></button>
            <span>💬 <span class="comment-count"><?= (int) ($post['comment_count'] ?? 0) ?></span></span>
          </div>
          <div class="flex flex-col gap-2">
            <?php foreach ($postComments[(string) $post['id']] ?? [] as $comment): ?>
              <div class="rounded-xl bg-gray-50 px-4 py-2 text-sm">
                <strong><?= htmlspecialchars($comment['user_name'] ?: 'Anggota') ?></strong>
                <span class="text-gray-600"><?= nl2br(htmlspecialchars($comment['content'])) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
          <?php if ($isCommunityMember): ?>
            <form class="post-comment-form flex gap-2" data-post-id="<?= htmlspecialchars((string) $post['id']) ?>">
              <input name="content" required maxlength="1000" placeholder="Tulis balasan..." class="min-w-0 flex-1 rounded-xl border border-gray-200 px-4 py-2 text-sm" />
              <button type="submit" class="rounded-xl bg-[#11773D] px-4 py-2 text-sm font-bold text-white">Balas</button>
            </form>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>


<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Community Post Form Submission
    document.getElementById('communityPostForm')?.addEventListener('submit', async function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      const response = await fetch('/dashboard/komunitas/services/create_post.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      });

      const result = await response.json();
      alert(result.message || 'Postingan berhasil dibuat.');

      if (result.success) {
        window.location.reload();
      }
    });

    document.querySelectorAll('.post-like-btn').forEach(function(button) {
      button.addEventListener('click', async function() {
        const response = await fetch('/dashboard/komunitas/services/toggle_like.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
          },
          body: new URLSearchParams({
            post_id: this.dataset.postId
          }).toString(),
          credentials: 'same-origin'
        });
        const result = await response.json();
        if (!result.success) {
          alert(result.message || 'Gagal menyukai postingan.');
          return;
        }
        this.classList.toggle('text-red-500', result.liked);
        this.querySelector('span').textContent = result.like_count;
      });
    });

    document.querySelectorAll('.post-comment-form').forEach(function(form) {
      form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const response = await fetch('/dashboard/komunitas/services/comment_post.php', {
          method: 'POST',
          body: new URLSearchParams({
            post_id: this.dataset.postId,
            content: this.elements.content.value
          }).toString(),
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
          },
          credentials: 'same-origin'
        });
        const result = await response.json();
        if (!result.success) {
          alert(result.message || 'Gagal menambahkan balasan.');
          return;
        }
        window.location.reload();
      });
    });
  });
</script>