document.addEventListener("DOMContentLoaded", function() {
    const chatInput = document.getElementById("chatInput");
    const sendChatBtn = document.getElementById("sendChatBtn");
    const heroInput = document.getElementById("heroInput");
    const heroSendBtn = document.getElementById("heroSendBtn");
    const messageContainer = document.getElementById("messageContainer");
    const typingIndicator = document.getElementById("typingIndicator");

    const recommendationList = document.getElementById("recommendationList");
    const recommendationEmptyState = document.getElementById("recommendationEmptyState");
    const generateRecommendationBtn = document.getElementById("generateRecommendationBtn");
    const refreshRecommendationBtn = document.getElementById("refreshRecommendationBtn");
    const STORAGE_KEY = "hijauin_recommendations";

    function renderRecommendations(items) {
      recommendationList.innerHTML = "";

      if (!items || items.length === 0) {
        recommendationList.innerHTML = `
          <div id="recommendationEmptyState" class="py-6 text-sm text-[#667085]">
            Belum ada rekomendasi. Klik tombol untuk mendapatkan saran yang sesuai dengan aktivitasmu.
          </div>
        `;
        return;
      }

      items.forEach(item => {
        const row = document.createElement("div");
        row.className = "flex items-center justify-between py-4";
        row.innerHTML = `
          <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F8FAF8]">
              <img loading="lazy" src="/assets/ai/rekomendasi.webp" class="h-6 w-6 object-contain" alt="" />
            </div>
            <div>
              <h4 class="text-[16px] font-semibold text-[#0B0F1F]">${escapeHtml(item.title || "Rekomendasi")}</h4>
              <p class="text-[13px] text-[#667085]">${escapeHtml(item.description || "")}</p>
            </div>
          </div>
          <span class="text-[16px] font-bold text-[#11773D]">+${Number(item.points || 20)}</span>
        `;
        recommendationList.appendChild(row);
      });
    }

    function loadRecommendationsFromStorage() {
      try {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (!raw) {
          renderRecommendations([]);
          return;
        }

        const parsed = JSON.parse(raw);
        renderRecommendations(Array.isArray(parsed) ? parsed : []);
      } catch (error) {
        console.error("Failed to parse recommendations from localStorage", error);
        renderRecommendations([]);
      }
    }

    async function fetchRecommendations() {
      try {
        generateRecommendationBtn.disabled = true;
        refreshRecommendationBtn.disabled = true;
        generateRecommendationBtn.textContent = "Mendapatkan...";
        refreshRecommendationBtn.textContent = "Mendapatkan...";

        const res = await fetch("/dashboard/ai-assistant/services/recommendations.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify({})
        });

        const data = await res.json();
        const recommendations = data.recommendations || [];

        localStorage.setItem(STORAGE_KEY, JSON.stringify(recommendations));
        renderRecommendations(recommendations);
      } catch (error) {
        console.error(error);
        renderRecommendations([]);
      } finally {
        generateRecommendationBtn.disabled = false;
        refreshRecommendationBtn.disabled = false;
        generateRecommendationBtn.textContent = "Get a recommendation";
        refreshRecommendationBtn.textContent = "Get another one";
      }
    }

    generateRecommendationBtn.addEventListener("click", fetchRecommendations);
    refreshRecommendationBtn.addEventListener("click", fetchRecommendations);

    loadRecommendationsFromStorage();

    const scanModal = document.getElementById("scanModal");
    const openScanModalBtn = document.getElementById("openScanModalBtn");
    const closeScanModalBtn = document.getElementById("closeScanModalBtn");
    const scanImageInput = document.getElementById("scanImageInput");
    const scanAnalyzeBtn = document.getElementById("scanAnalyzeBtn");
    const scanPreview = document.getElementById("scanPreview");
    const scanPreviewWrap = document.getElementById("scanPreviewWrap");
    const scanEmptyState = document.getElementById("scanEmptyState");
    const scanResultBox = document.getElementById("scanResultBox");
    const scanResultText = document.getElementById("scanResultText");

    function openScanModal() {
      scanModal.classList.remove("hidden");
      scanModal.classList.add("flex");
    }

    function closeScanModal() {
      scanModal.classList.add("hidden");
      scanModal.classList.remove("flex");
    }

    openScanModalBtn.addEventListener("click", openScanModal);
    closeScanModalBtn.addEventListener("click", closeScanModal);
    scanModal.addEventListener("click", function(event) {
      if (event.target === scanModal) {
        closeScanModal();
      }
    });

    scanImageInput.addEventListener("change", function(event) {
      const file = event.target.files[0];
      scanResultBox.classList.add("hidden");

      if (!file) {
        scanPreviewWrap.classList.add("hidden");
        scanEmptyState.classList.remove("hidden");
        return;
      }

      const reader = new FileReader();
      reader.onload = function(e) {
        scanPreview.src = e.target.result;
        scanPreviewWrap.classList.remove("hidden");
        scanEmptyState.classList.add("hidden");
      };
      reader.readAsDataURL(file);
    });

    scanAnalyzeBtn.addEventListener("click", async function() {
      const file = scanImageInput.files[0];
      if (!file) {
        alert("Pilih foto sampah terlebih dahulu");
        return;
      }

      scanAnalyzeBtn.disabled = true;
      scanAnalyzeBtn.textContent = "Menganalisis...";
      scanResultBox.classList.add("hidden");

      const formData = new FormData();
      formData.append("image", file);

      try {
        const response = await fetch("/dashboard/ai-assistant/services/scan-sampah.php", {
          method: "POST",
          body: formData
        });

        const data = await response.json();

        if (data.status !== "success") {
          throw new Error(data.message || "Gagal menganalisis foto");
        }

        scanResultText.textContent = data.response;
        scanResultBox.classList.remove("hidden");
      } catch (error) {
        scanResultText.textContent = error.message || "Terjadi kesalahan saat menganalisis foto.";
        scanResultBox.classList.remove("hidden");
      } finally {
        scanAnalyzeBtn.disabled = false;
        scanAnalyzeBtn.textContent = "Analisis Sampah";
      }
    });

    // Render initial markdown responses
    document.querySelectorAll('.markdown-body').forEach(el => {
      el.innerHTML = marked.parse(el.textContent.trim());
    });

    function scrollToBottom() {
      messageContainer.scrollTop = messageContainer.scrollHeight;
    }
    scrollToBottom();

    async function sendPrompt(promptText) {
      if (!promptText.trim()) return;

      // Append User Message UI
      const userDiv = document.createElement("div");
      userDiv.className = "flex justify-end";
      userDiv.innerHTML = `
            <div class="max-w-[88%] break-words rounded-[18px] bg-[#11773D] px-4 py-3 text-white sm:max-w-[63%] sm:px-5 sm:py-4">
                <p class="text-[17px] leading-8">${escapeHtml(promptText)}</p>
            </div>
        `;
      messageContainer.appendChild(userDiv);
      scrollToBottom();

      // Show Spinner
      typingIndicator.classList.remove("hidden");

      try {
        const res = await fetch("/dashboard/ai-assistant/services/ai-action.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify({
            prompt: promptText
          })
        });
        const data = await res.json();


        typingIndicator.classList.add("hidden");

        const aiText = data.status === "success" ? data.response : "Maaf, terjadi kesalahan saat menghubungi AI.";

        // Append AI Response UI
        const aiDiv = document.createElement("div");
        aiDiv.className = "flex items-start gap-3";
        aiDiv.innerHTML = `
                <img loading="lazy" src="/assets/ai/robot.webp" alt="Eco AI" class="mt-1 h-[38px] w-[38px] shrink-0 object-contain" />
                <div class="max-w-[88%] break-words rounded-[20px] bg-gray-200 px-4 py-3 markdown-body text-[16px] leading-relaxed text-gray-800 sm:max-w-[72%] sm:px-5 sm:py-4">
                    ${marked.parse(aiText)}
                </div>
            `;
        messageContainer.appendChild(aiDiv);
        scrollToBottom();

      } catch (err) {
        typingIndicator.classList.add("hidden");
        console.error(err);
      }
    }

    function escapeHtml(str) {
      return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;");
    }

    sendChatBtn.addEventListener("click", () => {
      const txt = chatInput.value;
      chatInput.value = "";
      sendPrompt(txt);
    });

    chatInput.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        const txt = chatInput.value;
        chatInput.value = "";
        sendPrompt(txt);
      }
    });

    heroSendBtn.addEventListener("click", () => {
      const txt = heroInput.value;
      heroInput.value = "";
      document.getElementById("chatSection").scrollIntoView({
        behavior: "smooth"
      });
      sendPrompt(txt);
    });

    document.querySelectorAll(".suggestion-btn").forEach(btn => {
      btn.addEventListener("click", function() {
        const txt = this.getAttribute("data-text");
        document.getElementById("chatSection").scrollIntoView({
          behavior: "smooth"
        });
        sendPrompt(txt);
      });
    });
  });
