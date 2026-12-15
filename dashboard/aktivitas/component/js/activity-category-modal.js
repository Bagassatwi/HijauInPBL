document.addEventListener("DOMContentLoaded", function() {
    const openCategoryModalButtons = document.querySelectorAll("[data-open-category-modal]");
    const categoryFilterModal = document.getElementById("categoryFilterModal");

    openCategoryModalButtons.forEach((button) => {
      button.addEventListener("click", function() {
        if (categoryFilterModal) {
          categoryFilterModal.showModal();
        }
      });
    });
  });
