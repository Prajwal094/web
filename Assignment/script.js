$(document).ready(function () {
  $("#toggle-theme-btn").click(function () {
    $("body").toggleClass("dark");
  });

  $(".card").each(function (i) {
    $(this).delay(150 * i).queue(function () {
      $(this).addClass("visible");
    });
  });
});
