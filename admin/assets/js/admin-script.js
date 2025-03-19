/**
 * All of the code for your admin-facing JavaScript source
 */

  jQuery(document).ready(function ($) {
  ("use strict");

    $(".shrk-me-copy-btn").on("click", function () {
      var shortcodeText = $("#sharek-me-shortcode").text();

      var tempInput = $("<textarea>");
      $("body").append(tempInput);
      tempInput.val(shortcodeText).select();
      document.execCommand("Copy");
      tempInput.remove();
      
      $(this).find("i").css("color", "#e12828");
      setTimeout(() => {
        $(this).find("i").css("color", "");
      }, 1000);

    });   


  // initialize css code editor "codemirror"
  wp.codeEditor.initialize(jQuery("#shrk_me_custom_css"), cm_settings);

  // initialize spectrum
  jQuery("#shrk_me_button_custom_color").spectrum({
    showInput: true,
    showPalette: false,
    showAlpha: true,
    preferredFormat: "hex",
    palette: ["#000", "#333", "#666", "#999", "#ccc", "#fff"],
  });

  var jQuerysortableList = jQuery("#shrk-me-sortable-platforms");

  jQuerysortableList.sortable({
    placeholder: "sortable-placeholder",
    update: function (event, ui) {
      var sortedIDs = jQuerysortableList
        .children()
        .map(function () {
          return jQuery(this).attr("data-value");
        })
        .get();

      jQuery("#shrk_me_platforms_order").val(sortedIDs.join(","));
    },
  });

  jQuerysortableList.disableSelection();

});

