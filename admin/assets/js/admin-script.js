/**
 * All of the code for your admin-facing JavaScript source
 */

  jQuery(document).ready(function ($) {
  ("use strict");

    $(".shrk-wv-copy-btn").on("click", function () {
      var shortcodeText = $("#sharewave-shortcode").text();

      var tempInput = $("<textarea>");
      $("body").append(tempInput);
      tempInput.val(shortcodeText).select();
      document.execCommand("Copy");
      tempInput.remove();
      
      $(this).find("i").css("color", "#F77F00");
      setTimeout(() => {
        $(this).find("i").css("color", "");
      }, 1000);

    });   


  // initialize css code editor "codemirror"
  wp.codeEditor.initialize(jQuery("#sharewave_custom_css"), cm_settings);

  // initialize spectrum
  jQuery("#sharewave_button_custom_color").spectrum({
    showInput: true,
    showPalette: false,
    showAlpha: true,
    preferredFormat: "hex",
    palette: ["#000", "#333", "#666", "#999", "#ccc", "#fff"],
  });

  var jQuerysortableList = jQuery("#shrk-wv-sortable-platforms");

  jQuerysortableList.sortable({
    placeholder: "sortable-placeholder",
    update: function (event, ui) {
      var sortedIDs = jQuerysortableList
        .children()
        .map(function () {
          return jQuery(this).attr("data-value");
        })
        .get();

      jQuery("#sharewave_platforms_order").val(sortedIDs.join(","));
    },
  });

  jQuerysortableList.disableSelection();

});

