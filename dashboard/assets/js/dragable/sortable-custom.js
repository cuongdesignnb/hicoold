(function ($) {
  "use strict";
  Sortable.create(more_additional_options, {
    group: "more_additional_options",
    animation: 150,
  });

  $("#more_additional_options").sortable({
    revert: true,
    animation: 150,
  });
})(jQuery);
