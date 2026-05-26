document.addEventListener("DOMContentLoaded", function () {
  const moreButton = document.querySelector(".shr_wv-buttons .more-button");
  const moreIcons  = document.querySelector(".shr_wv-buttons .more-icons");

  const pathPlus  = "M19 11h-6V5h-2v6H5v2h6v6h2v-6h6z";
  const pathMinus = "M19 13H5v-2h14v2z";

  if (moreButton) {
    moreButton.addEventListener("click", function () {
      moreIcons.classList.toggle("show");
      const isOpen = moreIcons.classList.contains("show");
      const path = moreButton.querySelector("svg path");
      if (path) {
        path.setAttribute("d", isOpen ? pathMinus : pathPlus);
      }
    });
  }
});

jQuery(document).ready(function ($) {
  ("use strict");

  $("#sharewave_button_clone").on("click", function (e) {
    e.preventDefault();
    let url = $(this).attr("data-url");

    let $tempInput = $("<input>");
    $("body").append($tempInput);
    $tempInput.val(url).select();
    document.execCommand("copy");
    $tempInput.remove();

    $(this).find("svg").css("fill", "#4caf50");
    setTimeout(() => {
      $(this).find("svg").css("fill", "");
    }, 1000);

  });

});