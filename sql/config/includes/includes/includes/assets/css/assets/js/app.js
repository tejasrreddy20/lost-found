$(document).ready(function () {
  // Entrance animation
  $(".card-shell").hide().fadeIn(420);

  // Toggle "Other" feature input
  $("#chk_other").on("change", function () {
    if ($(this).is(":checked")) {
      $("#otherFeatureWrap").slideDown(220);
    } else {
      $("#otherFeatureWrap").slideUp(220);
      $("#other_feature").val("").removeClass("is-invalid-field");
      $("#err_other_feature").hide();
    }
  });

  // Live description character count
  $("#description").on("input", function () {
    $("#charCount").text($(this).val().length);
  });

  // File dropzone interactions
  $("#browseBtn, #dropzone").on("click", function (e) {
    if (e.target.id !== "item_photo") {
      $("#item_photo").trigger("click");
    }
  });

  $("#item_photo").on("change", function () {
    validateFile(this.files[0]);
  });

  $("#dropzone")
    .on("dragover dragenter", function (e) {
      e.preventDefault();
      $(this).addClass("dragover");
    })
    .on("dragleave drop", function (e) {
      e.preventDefault();
      $(this).removeClass("dragover");
    })
    .on("drop", function (e) {
      const files = e.originalEvent.dataTransfer.files;
      if (files.length > 0) {
        $("#item_photo")[0].files = files;
        validateFile(files[0]);
      }
    });

  function validateFile(file) {
    $("#err_photo").hide();
    $("#photoPreviewWrap").empty();

    if (!file) {
      $("#fileStatus").text("JPG, PNG, WEBP, or PDF (max 2 MB)");
      return true;
    }

    const allowed = ["image/jpeg", "image/png", "image/webp", "application/pdf"];
    const maxSize = 2 * 1024 * 1024;
    if (!allowed.includes(file.type) || file.size > maxSize) {
      $("#err_photo").slideDown(160);
      $("#fileStatus").text("Invalid file selected.");
      return false;
    }

    const sizeKB = (file.size / 1024).toFixed(1);
    $("#fileStatus").html("<strong>" + file.name + "</strong> (" + sizeKB + " KB) ready");

    if (file.type.startsWith("image/")) {
      const reader = new FileReader();
      reader.onload = function (ev) {
        $("#photoPreviewWrap").html(
          '<img src="' + ev.target.result + '" alt="Item preview" class="preview-thumb" />'
        );
      };
      reader.readAsDataURL(file);
    }
    return true;
  }

  // Client-side jQuery validation
  $("#lostFoundForm").on("submit", function (e) {
    let valid = true;
    $(".error-msg").hide();
    $(".form-control, .form-select").removeClass("is-invalid-field");

    if ($("input[name='report_type']:checked").length === 0) {
      $("#err_report_type").slideDown(160);
      valid = false;
    }

    if ($("#item_title").val().trim() === "") {
      $("#item_title").addClass("is-invalid-field");
      $("#err_item_title").slideDown(160);
      valid = false;
    }

    if ($("#category").val() === "") {
      $("#category").addClass("is-invalid-field");
      $("#err_category").slideDown(160);
      valid = false;
    }

    if ($("#item_date").val() === "") {
      $("#item_date").addClass("is-invalid-field");
      $("#err_item_date").slideDown(160);
      valid = false;
    }

    if ($("#location").val().trim() === "") {
      $("#location").addClass("is-invalid-field");
      $("#err_location").slideDown(160);
      valid = false;
    }

    if ($("input[name='features[]']:checked").length === 0) {
      $("#err_features").slideDown(160);
      valid = false;
    }

    if ($("#chk_other").is(":checked") && $("#other_feature").val().trim() === "") {
      $("#other_feature").addClass("is-invalid-field");
      $("#err_other_feature").slideDown(160);
      valid = false;
    }

    if ($("#reporter_name").val().trim() === "") {
      $("#reporter_name").addClass("is-invalid-field");
      $("#err_reporter_name").slideDown(160);
      valid = false;
    }

    if ($("#reporter_id").val().trim() === "") {
      $("#reporter_id").addClass("is-invalid-field");
      $("#err_reporter_id").slideDown(160);
      valid = false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test($("#email").val().trim())) {
      $("#email").addClass("is-invalid-field");
      $("#err_email").slideDown(160);
      valid = false;
    }

    const phoneRegex = /^[0-9]{10}$/;
    if (!phoneRegex.test($("#phone").val().replace(/\D/g, ""))) {
      $("#phone").addClass("is-invalid-field");
      $("#err_phone").slideDown(160);
      valid = false;
    }

    const fileInput = $("#item_photo")[0].files[0];
    if (fileInput && !validateFile(fileInput)) {
      valid = false;
    }

    if (!$("#consent").is(":checked")) {
      $("#err_consent").slideDown(160);
      valid = false;
    }

    if (!valid) {
      e.preventDefault();
      $("html, body").animate(
        { scrollTop: $(".error-msg:visible").first().offset().top - 120 },
        300
      );
    }
  });
});
