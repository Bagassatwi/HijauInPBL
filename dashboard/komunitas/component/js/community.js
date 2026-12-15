document.addEventListener("DOMContentLoaded", function() {
    const tabBtns = document.querySelectorAll(".tab-btn");
    const tabContents = document.querySelectorAll(".tab-content");

    document.querySelectorAll(".community-post-link").forEach(function(button) {
      button.addEventListener("click", function() {
        const communityId = this.dataset.communityId;
        if (communityId) {
          window.location.href = "/dashboard/komunitas/detail?id=" + encodeURIComponent(communityId);
        }
      });
    });

    tabBtns.forEach(btn => {
      btn.addEventListener("click", function() {
        const targetTab = this.dataset.tab;

        tabBtns.forEach(b => {
          b.classList.remove("text-[#11773D]", "border-[#11773D]", "active");
          b.classList.add("text-gray-500", "border-transparent");
        });

        this.classList.remove("text-gray-500", "border-transparent");
        this.classList.add("text-[#11773D]", "border-[#11773D]", "active");

        tabContents.forEach(content => {
          if (content.id === `tab-${targetTab}`) {
            content.classList.remove("hidden");
            content.classList.add("flex");
          } else {
            content.classList.add("hidden");
            content.classList.remove("flex");
          }
        });
      });
    });

    function applyCommunitySearchFilter(searchInput, selector, categoryFilter = null, locationFilter = null) {
      const searchValue = (searchInput?.value || "").trim().toLowerCase();
      const selectedCategory = (categoryFilter?.value || "all").toLowerCase();
      const selectedLocation = (locationFilter?.value || "all").toLowerCase();

      document.querySelectorAll(selector).forEach(card => {
        const cardSearch = (card.dataset.search || "").toLowerCase();
        const cardTag = (card.dataset.tag || "").toLowerCase();
        const cardLocation = (card.dataset.location || "").toLowerCase();

        const matchesSearch = !searchValue || cardSearch.includes(searchValue);
        const matchesCategory = selectedCategory === "all" || cardTag === selectedCategory;
        const matchesLocation = selectedLocation === "all" || cardLocation === selectedLocation;

        card.style.display = matchesSearch && matchesCategory && matchesLocation ? "" : "none";
      });
    }

    const berandaSearchInput = document.getElementById("berandaSearchInput");
    const myCommunitySearchInput = document.getElementById("myCommunitySearchInput");
    const discoverSearchInput = document.getElementById("discoverSearchInput");
    const discoverCategoryFilter = document.getElementById("discoverCategoryFilter");
    const discoverLocationFilter = document.getElementById("discoverLocationFilter");

    if (berandaSearchInput) {
      berandaSearchInput.addEventListener("input", () => applyCommunitySearchFilter(berandaSearchInput, ".community-card"));
    }

    if (myCommunitySearchInput) {
      myCommunitySearchInput.addEventListener("input", () => applyCommunitySearchFilter(myCommunitySearchInput, ".community-card"));
    }

    if (discoverSearchInput) {
      const discoverFilterHandler = () => applyCommunitySearchFilter(discoverSearchInput, ".community-card", discoverCategoryFilter, discoverLocationFilter);
      discoverSearchInput.addEventListener("input", discoverFilterHandler);
      discoverCategoryFilter?.addEventListener("change", discoverFilterHandler);
      discoverLocationFilter?.addEventListener("change", discoverFilterHandler);
    }

    const createModal = document.getElementById("createCommunityModal");
    const openCreateBtn = document.getElementById("openCreateCommunityModalBtn");
    const openCreateBtnSecondary = document.getElementById("openCreateCommunityModalBtnSecondary");
    const closeCreateBtn = document.getElementById("closeCreateCommunityModalBtn");
    const cancelCreateBtn = document.getElementById("cancelCreateCommunityBtn");

    const openCreateModal = () => {
      if (createModal) {
        createModal.classList.remove("hidden")
        createModal.classList.add("flex")
      };
    };

    const closeCreateModal = () => {
      if (createModal) {
        createModal.classList.add("hidden");
        createModal.classList.remove("flex");
      }
    };

    if (openCreateBtn) openCreateBtn.addEventListener("click", openCreateModal);
    if (openCreateBtnSecondary) openCreateBtnSecondary.addEventListener("click", openCreateModal);
    if (closeCreateBtn) closeCreateBtn.addEventListener("click", closeCreateModal);
    if (cancelCreateBtn) cancelCreateBtn.addEventListener("click", closeCreateModal);

    createModal?.addEventListener("click", function(event) {
      if (event.target === createModal) closeCreateModal();
    });

    const createForm = document.getElementById("createCommunityForm");
    if (createForm) {
      createForm.addEventListener("submit", async function(event) {
        event.preventDefault();

        const formData = new FormData(this);

        const response = await fetch("/dashboard/komunitas/services/create_community.php", {
          method: "POST",
          body: formData,
          credentials: "same-origin"
        });

        const result = await response.json();

        if (result.success) {
          alert(result.message || "Komunitas berhasil dibuat.");
          window.location.reload();
          return;
        }

        alert(result.message || "Gagal membuat komunitas.");
      });
    }

    document.querySelectorAll(".join-community-btn").forEach(function(button) {
      button.addEventListener("click", async function() {
        const communityId = this.dataset.communityId;
        if (!communityId) {
          alert("Komunitas belum tersedia untuk bergabung.");
          return;
        }

        if (this.dataset.joined === "1") {
          window.location.href = "/dashboard/komunitas/detail?id=" + communityId;
          return;
        }

        const response = await fetch("/dashboard/komunitas/services/join_community.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8",
            "X-Requested-With": "XMLHttpRequest"
          },
          body: new URLSearchParams({
            community_id: communityId
          }).toString(),
          credentials: "same-origin"
        });

        const result = await response.json();
        alert(result.message || "Proses bergabung selesai.");

        if (result.success) {
          window.location.reload();
        }
      });
    });

    document.querySelectorAll(".post-like-btn").forEach(function(button) {
      button.addEventListener("click", async function() {
        const response = await fetch("/dashboard/komunitas/services/toggle_like.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8"
          },
          body: new URLSearchParams({
            post_id: this.dataset.postId
          }).toString(),
          credentials: "same-origin"
        });
        const result = await response.json();
        if (!result.success) {
          alert(result.message || "Gagal menyukai postingan.");
          return;
        }
        this.classList.toggle("text-red-500", result.liked);
        this.classList.toggle("text-[#667085]", !result.liked);
        this.querySelector("span").textContent = result.like_count;
      });
    });
  });
