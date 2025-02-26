jQuery(document).ready(function ($) {
  ("use strict");

  /**
   * All of the code for your admin-facing JavaScript source
   */
  // initialize css code editor "codemirror"
  wp.codeEditor.initialize($("#shrk_me_custom_css"), cm_settings);

  // initialize spectrum
  $("#shrk_me_button_custom_color").spectrum({
    showInput: true,
    showPalette: false,
    showAlpha: true,
    preferredFormat: "hex",
    palette: ["#000", "#333", "#666", "#999", "#ccc", "#fff"],
  });
});

