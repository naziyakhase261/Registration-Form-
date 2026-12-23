$(function () {
  $("#studentForm").on("submit", function (event) {
    const mobile = $("#mobile").val().trim();
    const email = $("#email").val().trim();
    const message = $("#formMessage");
    message.text("");

    if (!this.checkValidity()) {
      event.preventDefault();
      message.text("Please complete all required fields.");
      this.reportValidity();
      return;
    }
    if (!/^[0-9]{10}$/.test(mobile)) {
      event.preventDefault();
      message.text("Mobile number must contain exactly 10 digits.");
      $("#mobile").focus();
      return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      event.preventDefault();
      message.text("Please enter a valid email address.");
      $("#email").focus();
    }
  });

  $("#studentForm").on("reset", function () {
    $("#formMessage").text("");
  });
});
