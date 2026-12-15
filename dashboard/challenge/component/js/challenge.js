document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".join-challenge-btn").forEach(button => {
      button.addEventListener("click", async function() {
        const originalText = this.textContent;
        this.disabled = true;
        this.textContent = "Menyimpan...";

        const formData = new FormData();
        formData.set("challenge_id", this.dataset.challengeId || "");

        try {
          const response = await fetch("/dashboard/challenge/services/join_challenge.php", {
            method: "POST",
            body: formData,
          });
          const data = await response.json();

          if (data.status === "success") {
            window.location.reload();
          } else {
            alert(data.message || "Gagal mengikuti challenge.");
          }
        } catch (error) {
          alert("Terjadi kesalahan sistem.");
        } finally {
          this.disabled = false;
          this.textContent = originalText;
        }
      });
    });

    const challengeSearchInput = document.getElementById("challengeSearchInput");
    const challengeCategoryFilter = document.getElementById("challengeCategoryFilter");
    const challengeSortFilter = document.getElementById("challengeSortFilter");
    const challengeList = document.getElementById("challengeList");
    const challengeResultCount = document.getElementById("challengeResultCount");
    const challengeEmptyState = document.getElementById("challengeEmptyState");

    function applyChallengeFilters() {
      if (!challengeSearchInput || !challengeCategoryFilter || !challengeSortFilter || !challengeList) return;

      const query = challengeSearchInput.value.trim().toLowerCase();
      const category = challengeCategoryFilter.value;
      const sortType = challengeSortFilter.value;
      const cards = Array.from(challengeList.querySelectorAll(".challenge-card"));

      cards.forEach(card => {
        const searchableText = [
          card.dataset.title || "",
          card.dataset.desc || "",
          card.dataset.tag || "",
          card.dataset.badge || "",
        ].join(" ");
        const matchesSearch = !query || searchableText.includes(query);
        const matchesCategory = category === "semua" || (card.dataset.tag || "") === category;
        card.classList.toggle("hidden", !(matchesSearch && matchesCategory));
      });

      const visibleCards = cards.filter(card => !card.classList.contains("hidden"));

      visibleCards.sort((a, b) => {
        if (sortType === "poin-tertinggi") {
          return Number(b.dataset.point || 0) - Number(a.dataset.point || 0);
        }
        if (sortType === "nama") {
          return (a.dataset.title || "").localeCompare(b.dataset.title || "", "id");
        }
        return 0;
      });

      visibleCards.forEach(card => challengeList.appendChild(card));

      if (challengeResultCount) {
        challengeResultCount.textContent = visibleCards.length === 1 ?
          "1 challenge ditemukan" :
          `${visibleCards.length} challenge ditemukan`;
      }
      if (challengeEmptyState) {
        challengeEmptyState.classList.toggle("hidden", visibleCards.length !== 0);
      }
    }

    challengeSearchInput?.addEventListener("input", applyChallengeFilters);
    challengeCategoryFilter?.addEventListener("change", applyChallengeFilters);
    challengeSortFilter?.addEventListener("change", applyChallengeFilters);
    applyChallengeFilters();

    const tabBtns = document.querySelectorAll(".tab-btn");
    const tabContents = document.querySelectorAll(".tab-content");

    tabBtns.forEach(btn => {
      btn.addEventListener("click", function() {
        const targetTab = this.dataset.tab;

        tabBtns.forEach(b => {
          b.classList.remove("border-[#11773D]", "text-[#11773D]", "active");
          b.classList.add("border-transparent", "text-[#667085]");
        });

        this.classList.remove("border-transparent", "text-[#667085]");
        this.classList.add("border-[#11773D]", "text-[#11773D]", "active");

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
