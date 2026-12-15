document.addEventListener("DOMContentLoaded", function() {
    const tabBtns = document.querySelectorAll(".tab-btn");
    const tabContents = document.querySelectorAll(".tab-content");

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

    const profileModal = document.getElementById('profile-modal');
    const openButtons = document.querySelectorAll('[data-open-profile-modal]');
    const closeButtons = document.querySelectorAll('[data-close-profile-modal]');

    openButtons.forEach(button => {
      button.addEventListener('click', function() {
        profileModal.classList.remove('hidden');
        profileModal.classList.add('flex');
      });
    });

    closeButtons.forEach(button => {
      button.addEventListener('click', function() {
        profileModal.classList.add('hidden');
        profileModal.classList.remove('flex');
      });
    });

    profileModal.addEventListener('click', function(event) {
      if (event.target === profileModal) {
        profileModal.classList.add('hidden');
        profileModal.classList.remove('flex');
      }
    });
  });
