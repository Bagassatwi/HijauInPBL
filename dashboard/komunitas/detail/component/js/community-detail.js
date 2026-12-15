document.addEventListener('DOMContentLoaded', function() {
document.querySelectorAll('.join-community-btn').forEach(function(button) {
    button.addEventListener('click', async function() {
      const communityId = this.dataset.communityId;
      if (!communityId) {
        alert('Komunitas belum tersedia untuk bergabung.');
        return;
      }

      if (this.dataset.joined === '1') {
        window.location.href = '/dashboard/komunitas/detail?id=' + encodeURIComponent(communityId);
        return;
      }

      const response = await fetch('/dashboard/komunitas/services/join_community.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: new URLSearchParams({
          community_id: communityId
        }).toString(),
        credentials: 'same-origin'
      });

      const result = await response.json();
      alert(result.message || 'Proses bergabung selesai.');

      if (result.success) {
        window.location.reload();
      }
    });
  });

  // Detail Tabs Navigation
  document.querySelectorAll('.detail-tab').forEach(function(tab) {
    tab.addEventListener('click', function() {

      const activeTab = document.querySelector('.active-tab');
      if (activeTab) {
        activeTab.classList.remove('text-[#11773D]', 'border-[#11773D]', 'active-tab');
        activeTab.classList.add('text-gray-500', 'border-transparent');
      }

      this.classList.remove('text-gray-500', 'border-transparent');
      this.classList.add('text-[#11773D]', 'border-[#11773D]', 'active-tab');

      const targetContent = this.dataset.detailTab;
      document.querySelectorAll('.detail-tab-content').forEach(function(content) {
        content.classList.add('hidden');
      });
      document.querySelector(`[data-detail-tab-content="${targetContent}"]`).classList.remove('hidden');
    });
  });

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

  // Remove Member Button
  document.querySelectorAll('.remove-member-btn').forEach(function(button) {
    button.addEventListener('click', async function() {
      const memberId = this.dataset.memberId;
      const communityId = button.dataset.communityId;

      if (!memberId || !communityId) {
        alert('Terjadi kesalahan. Silakan coba lagi.');
        return;
      }

      if (!confirm('Anda yakin ingin menghapus anggota ini dari komunitas?')) {
        return;
      }

      const response = await fetch('/dashboard/komunitas/services/remove_member.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: new URLSearchParams({
          member_id: memberId,
          community_id: communityId
        }).toString(),
        credentials: 'same-origin'
      });

      const result = await response.json();
      alert(result.message || 'Proses penghapusan selesai.');

      if (result.success) {
        window.location.reload();
      }
    });
  });

  // Community Event Form Submission
  document.getElementById('communityEventForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const response = await fetch('/dashboard/komunitas/services/create_event.php', {
      method: 'POST',
      body: formData,
      credentials: 'same-origin'
    });

    const result = await response.json();
    alert(result.message || 'Event berhasil dibuat.');

    if (result.success) {
      window.location.reload();
    }
  });

  // Community Settings Form Submission
  document.getElementById('communitySettingsForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const response = await fetch('/dashboard/komunitas/services/update_community.php', {
      method: 'POST',
      body: formData,
      credentials: 'same-origin'
    });

    const result = await response.json();
    alert(result.message || 'Pengaturan komunitas berhasil diperbarui.');

    if (result.success) {
      window.location.reload();
    }
  });

  document.querySelectorAll('.join-event-btn').forEach(function(button) {
    button.addEventListener('click', async function() {
      const response = await fetch('/dashboard/komunitas/services/join_event.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
        },
        body: new URLSearchParams({
          event_id: this.dataset.eventId
        }).toString(),
        credentials: 'same-origin'
      });
      const result = await response.json();
      alert(result.message || 'Pendaftaran event selesai.');
      if (result.success) window.location.reload();
    });
  });

  async function copyCommunityLink() {
    const link = window.location.href;
    try {
      await navigator.clipboard.writeText(link);
      alert('Tautan komunitas berhasil disalin.');
    } catch (e) {
      prompt('Salin tautan komunitas:', link);
    }
  }
  document.getElementById('inviteCommunityBtn')?.addEventListener('click', copyCommunityLink);
  document.getElementById('shareCommunityBtn')?.addEventListener('click', copyCommunityLink);
});
