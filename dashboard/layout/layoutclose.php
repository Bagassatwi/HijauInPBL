</main>
</body>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const profileBtn = document.getElementById("profileDropdownBtn");
    const profileMenu = document.getElementById("profileMenu");
    const chevron = document.getElementById("chevronIcon");

    const notificationBtn = document.getElementById("notificationDropdownBtn");
    const notificationMenu = document.getElementById("notificationMenu");
    const mobileSidebar = document.getElementById("dashboardSidebar");
    const mobileSidebarOpenBtn = document.getElementById("mobileSidebarOpenBtn");
    const mobileSidebarBackdrop = document.getElementById("mobileSidebarBackdrop");

    function closeMobileSidebar() {
      if (!mobileSidebar || !mobileSidebarBackdrop || !mobileSidebarOpenBtn) return;
      mobileSidebar.classList.add("-translate-x-full");
      mobileSidebar.classList.add("invisible");
      mobileSidebarBackdrop.classList.add("hidden");
      mobileSidebarOpenBtn.setAttribute("aria-expanded", "false");
      document.body.classList.remove("overflow-hidden");
    }

    if (mobileSidebar && mobileSidebarBackdrop && mobileSidebarOpenBtn) {
      mobileSidebarOpenBtn.addEventListener("click", function() {
        mobileSidebar.classList.remove("invisible");
        mobileSidebar.classList.remove("-translate-x-full");
        mobileSidebarBackdrop.classList.remove("hidden");
        mobileSidebarOpenBtn.setAttribute("aria-expanded", "true");
        document.body.classList.add("overflow-hidden");
      });

      mobileSidebarBackdrop.addEventListener("click", closeMobileSidebar);
      mobileSidebar.querySelectorAll("a").forEach(function(link) {
        link.addEventListener("click", closeMobileSidebar);
      });

      document.addEventListener("keydown", function(event) {
        if (event.key === "Escape") closeMobileSidebar();
      });
    }

    if (profileBtn && profileMenu) {
      profileBtn.addEventListener("click", function(e) {
        e.stopPropagation();
        profileMenu.classList.toggle("hidden");
        if (notificationMenu && !notificationMenu.classList.contains("hidden")) {
          notificationMenu.classList.add("hidden");
        }
        if (chevron) {
          chevron.classList.toggle("rotate-180");
        }
      });
    }

    const readAllBtn = document.getElementById("readAllNotificationsBtn");

    if (notificationBtn && notificationMenu) {
      notificationBtn.addEventListener("click", function(e) {
        e.stopPropagation();
        notificationMenu.classList.toggle("hidden");
        if (profileMenu && !profileMenu.classList.contains("hidden")) {
          profileMenu.classList.add("hidden");
        }
        if (chevron) {
          chevron.classList.remove("rotate-180");
        }
      });
    }

    if (readAllBtn) {
      readAllBtn.addEventListener("click", function(e) {
        e.stopPropagation();

        fetch("/dashboard/actions/notifications/mark_read.php", {
            method: "POST",
            headers: {
              "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8",
              "X-Requested-With": "XMLHttpRequest"
            },
            credentials: "same-origin"
          })
          .then(function(response) {
            if (!response.ok) {
              throw new Error("Failed to mark notifications as read");
            }
            return response.json();
          })
          .then(function(data) {
            if (data.success) {
              window.location.reload();
            }
          })
          .catch(function() {
            window.location.reload();
          });
      });
    }

    document.addEventListener("click", function() {
      if (profileMenu && !profileMenu.classList.contains("hidden")) {
        profileMenu.classList.add("hidden");
      }
      if (notificationMenu && !notificationMenu.classList.contains("hidden")) {
        notificationMenu.classList.add("hidden");
      }
      if (chevron) {
        chevron.classList.remove("rotate-180");
      }
    });
  });
</script>

</html>