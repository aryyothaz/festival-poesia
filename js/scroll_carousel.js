jQuery(document).ready(function ($) {
  var scrollHandle = 0,
    scrollStep = 5;

  $(document).on("initCarousels", function () {
    //Start the scrolling process
    $(".scrollable-carousel-control").off("mousedown");
    $(".scrollable-carousel-control").mousedown(function () {
      var data = $(this).data("scrollModifier"),
        direction = parseInt(data, 10),
        parent = $(this).data("carousel");
      startScrolling($(parent), direction, scrollStep);
    });
  });
  $(document).trigger("initCarousels");

  //Kill the scrolling
  $(document).mouseup(function () {
    stopScrolling();
  });

  //Actual handling of the scrolling
  function startScrolling(parent, modifier, step) {
    if (scrollHandle === 0) {
      scrollHandle = setInterval(function () {
        var newOffset = parent.scrollLeft() + scrollStep * modifier;
        parent.scrollLeft(newOffset);
      }, 10);
    }
  }

  function stopScrolling() {
    clearInterval(scrollHandle);
    scrollHandle = 0;
  }
});
