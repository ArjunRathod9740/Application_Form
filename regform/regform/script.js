$(function () {
  $("#print").on("click", function () { window.print(); });

  $("#reg").on("submit", function (e) {
    var errors = [];
    $(".bad").removeClass("bad");
    function fail(sel, msg) { $(sel).addClass("bad"); errors.push(msg); }

    $("#name, #dob, #course, #address").each(function () {
      if (!$.trim($(this).val())) fail(this, $("label[for=" + this.id + "]").text() + " is required.");
    });
    if (!/^\S+@\S+\.\S+$/.test($.trim($("#email").val()))) fail("#email", "Enter a valid email.");
    if (!/^[6-9]\d{9}$/.test($.trim($("#phone").val()))) fail("#phone", "Enter a valid 10-digit mobile number.");
    if (!$("input[name=gender]:checked").length) errors.push("Gender is required.");

    if (errors.length) {
      e.preventDefault();
      $("#errors").empty().append($.map(errors, function (m) { return $("<li>").text(m)[0]; }));
      $("html, body").animate({ scrollTop: 0 }, 300);
    }
  });
});
