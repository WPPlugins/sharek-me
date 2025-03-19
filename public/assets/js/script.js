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

jQuery(document).ready(function ($) {
  ("use strict");

  $("#shrk_me_button_clone").on("click", function (e) {
    e.preventDefault();
    let url = $(this).attr("data-url");

    let $tempInput = $("<input>");
    $("body").append($tempInput);
    $tempInput.val(url).select();
    document.execCommand("copy");
    $tempInput.remove();
    
    $(this).find("i").css("color", "#4caf50");
    setTimeout(() => {
      $(this).find("i").css("color", "");
    }, 1000);

  });

});
