document.addEventListener("DOMContentLoaded", function () {
  const moreButton = document.querySelector(".shrk_me-buttons .more-button");
  const moreIcons = document.querySelector(".shrk_me-buttons .more-icons");

  if (moreButton) {
    moreButton.addEventListener("click", function () {
      moreIcons.classList.toggle("show");
      if (moreIcons.classList.contains("show")) {
        moreButton.innerHTML = '<i class="fa-solid fa-minus"></i>';
      } else {
        moreButton.innerHTML = '<i class="fa-solid fa-plus"></i>';
      }
    });
  }
});
