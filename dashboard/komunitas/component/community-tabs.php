<?php
$joinedCommunityLookup = array_flip(fetchJoinedCommunityIdsByUser($userId));
?>

    <!-- Left Column (Span 2) -->
    <div class="flex min-w-0 flex-col gap-6 lg:col-span-2">
      <div class="rounded-3xl flex flex-col flex-1 p-6 bg-white shadow-sm">
        <!-- Navigation Tabs -->
        <div class="flex items-center gap-8 mb-6 overflow-x-auto border-b border-gray-100">
          <button type="button" class="tab-btn active text-base font-bold pb-4 whitespace-nowrap border-b-2 text-[#11773D] border-[#11773D]" data-tab="beranda">
            Beranda
          </button>
          <button type="button" class="tab-btn text-base font-bold pb-4 whitespace-nowrap border-b-2 text-gray-500 border-transparent hover:text-gray-800" data-tab="saya">
            Komunitas Saya
          </button>
          <button type="button" class="tab-btn text-base font-bold pb-4 whitespace-nowrap border-b-2 text-gray-500 border-transparent hover:text-gray-800" data-tab="temukan">
            Temukan Komunitas
          </button>
        </div>

        <?php require __DIR__ . '/community-home.php'; ?>
        <?php require __DIR__ . '/community-mine.php'; ?>
        <?php require __DIR__ . '/community-discover.php'; ?>

      </div>
    </div>

    <script>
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
      });
    </script>

    <script>
      document.addEventListener("DOMContentLoaded", function() {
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
      });
    </script>

    <script>
      document.addEventListener("DOMContentLoaded", function() {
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
            const likebtn = document.querySelector('#like-count');
            likebtn.textContent = result.like_count;
            this.querySelector("span").textContent = result.like_count;
            console.log(this.querySelector("span"));

          });
        });
      });
    </script>