$(function () {
  const MAX_IDEA_CHARS = 250;
  const $form = $("#registrationForm");
  const $errorSummary = $("#errorSummary");
  const $errorList = $("#errorList");
  const $usn = $("#usn");
  const $idea = $("#idea");
  const $charCount = $("#charCount");

  // Auto-uppercase VTU USN as the user types
  $usn.on("input", function () {
    this.value = this.value.toUpperCase();
  });

  // Live character counter for Brief Project Idea
  function updateCounter() {
    const length = $idea.val().length;
    $charCount.text(length);
    $charCount.css("color", length >= MAX_IDEA_CHARS ? "#dc2626" : "#475569");
  }
  $idea.on("input", updateCounter);
  updateCounter();

  // Clear .invalid highlights as soon as a user edits a field
  $form.on("input change", "input, select, textarea", function () {
    $(this).removeClass("invalid");
    if (this.name === "skills[]") $("#skillsGroup").removeClass("invalid");
    if (this.name === "mode") $("#modeGroup").removeClass("invalid");
    if (this.id === "terms") $(this).closest(".terms-label").removeClass("invalid");
  });

  // Reset error banner and character counter on form reset
  $form.on("reset", function () {
    setTimeout(function () {
      $form.find(".invalid").removeClass("invalid");
      $errorSummary.slideUp(150);
      $errorList.empty();
      updateCounter();
    }, 0);
  });

  // Client-side validation on submit
  $form.on("submit", function (e) {
    const errors = [];
    $form.find(".invalid").removeClass("invalid");

    const fullname = $("#fullname").val().trim();
    const usn = $usn.val().trim().toUpperCase();
    const email = $("#email").val().trim();
    const mobile = $("#mobile").val().trim();
    const department = $("#department").val();
    const semester = $("#semester").val();
    const track = $("#track").val();
    const mode = $("input[name='mode']:checked").val();
    const skillsCount = $("input[name='skills[]']:checked").length;
    const idea = $idea.val().trim();
    const termsChecked = $("#terms").is(":checked");

    const usnRegex = /^[1-4][A-Z]{2}\d{2}[A-Z]{2}\d{3}$/;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const mobileRegex = /^[6-9]\d{9}$/;

    if (fullname.length < 3) {
      errors.push("Full Name must be at least 3 characters long.");
      $("#fullname").addClass("invalid");
    }

    if (!usnRegex.test(usn)) {
      errors.push("VTU USN must match the format 1SV23CS001 (e.g., ^[1-4][A-Z]{2}\\d{2}[A-Z]{2}\\d{3}$).");
      $usn.addClass("invalid");
    }

    if (!emailRegex.test(email)) {
      errors.push("Please enter a valid email address.");
      $("#email").addClass("invalid");
    }

    if (!mobileRegex.test(mobile)) {
      errors.push("Mobile Number must be a valid 10-digit Indian number starting with 6–9.");
      $("#mobile").addClass("invalid");
    }

    if (!department) {
      errors.push("Please select your Department / Branch.");
      $("#department").addClass("invalid");
    }

    if (!semester) {
      errors.push("Please select your current Semester.");
      $("#semester").addClass("invalid");
    }

    if (!track) {
      errors.push("Please choose a Competition Track.");
      $("#track").addClass("invalid");
    }

    if (!mode) {
      errors.push("Please select a Participation Mode (Individual or Team).");
      $("#modeGroup").addClass("invalid");
    }

    if (skillsCount < 1) {
      errors.push("Select at least one Primary Tech Stack option.");
      $("#skillsGroup").addClass("invalid");
    }

    if (idea.length < 15) {
      errors.push("Brief Project Idea must be at least 15 characters long.");
      $idea.addClass("invalid");
    }

    if (!termsChecked) {
      errors.push("You must accept the declaration / terms confirmation checkbox.");
      $("#terms").closest(".terms-label").addClass("invalid");
    }

    if (errors.length > 0) {
      e.preventDefault();
      $errorList.empty();
      errors.forEach(function (msg) {
        $errorList.append($("<li>").text(msg));
      });
      $errorSummary.stop(true, true).slideDown(220);
      $("html, body").animate({ scrollTop: $errorSummary.offset().top - 16 }, 250);
    } else {
      $errorSummary.hide();
    }
  });
});
