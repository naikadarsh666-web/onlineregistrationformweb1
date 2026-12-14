$(document).ready(function () {
  // Client-side form validation and confirmation before PHP processing.
  $("#registrationForm").on("submit", function (event) {
    const phone = $("#phone").val().trim();
    if (!/^[0-9]{10}$/.test(phone)) {
      event.preventDefault();
      alert("Please enter a valid 10-digit mobile number.");
      $("#phone").focus();
      return;
    }

    const score = Number($("#percentage").val());
    if (score < 0 || score > 100) {
      event.preventDefault();
      alert("Percentage must be between 0 and 100.");
      $("#percentage").focus();
      return;
    }

    if (!$("#declaration").is(":checked")) {
      event.preventDefault();
      alert("Please confirm the declaration before submitting.");
      return;
    }

    return confirm("Are you sure you want to submit this registration form?");
  });

  // Small jQuery interaction: visually highlight a field when it is focused.
  $("input, select, textarea").on("focus", function () {
    $(this).closest(".field").addClass("field-focused");
  }).on("blur", function () {
    $(this).closest(".field").removeClass("field-focused");
  });
});
