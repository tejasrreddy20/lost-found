$(document).ready(function () {
    // Entrance animation
    $(".main-card").fadeIn(600);

    // Unique Lost / Found Mode Toggle
    $(".btn-mode").on("click", function () {
        const mode = $(this).data("mode");
        $(".btn-mode").removeClass("active");
        $(this).addClass("active");
        $("#report_type").val(mode);

        $("#formHeader").fadeOut(150, function () {
            if (mode === "Lost") {
                $(this).removeClass("header-found").addClass("header-lost");
                $("#modeBadge").text("Lost Item Report");
                $("#formTitle").text("Report a Lost Item");
                $("#formSubtitle").text("Provide details so the finder can quickly recognize and return it.");
                $("#dateLabel").text("Date Lost *");
                $("#locationLabel").text("Last Seen Location *");
                $("#submitBtn").removeClass("btn-found").addClass("btn-lost").text("Submit Lost Item Report");
            } else {
                $(this).removeClass("header-lost").addClass("header-found");
                $("#modeBadge").text("Found Item Report");
                $("#formTitle").text("Report a Found Item");
                $("#formSubtitle").text("Thank you for helping! Describe where you found it so the owner can claim it.");
                $("#dateLabel").text("Date Found *");
                $("#locationLabel").text("Location Found *");
                $("#submitBtn").removeClass("btn-lost").addClass("btn-found").text("Submit Found Item Report");
            }
            $(this).fadeIn(200);
        });
    });

    // Live Image Preview
    $("#item_image").on("change", function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $("#imagePreview").attr("src", e.target.result);
                $("#previewWrapper").removeClass("d-none").hide().fadeIn(300);
            };
            reader.readAsDataURL(file);
        } else {
            $("#previewWrapper").addClass("d-none");
        }
    });

    // Clear errors on input
    $("input, select, textarea").on("input change", function () {
        $(this).removeClass("is-invalid");
        if ($(this).hasClass("feature-check")) {
            $("#featureError").addClass("d-none");
        }
    });

    // Form Validation
    $("#itemForm").on("submit", function (e) {
        let isValid = true;
        $("#formAlert").addClass("d-none").text("");

        if ($("#item_name").val().trim().length < 3) {
            $("#item_name").addClass("is-invalid");
            isValid = false;
        }
        if ($("#category").val() === "") {
            $("#category").addClass("is-invalid");
            isValid = false;
        }
        if ($("#item_date").val() === "") {
            $("#item_date").addClass("is-invalid");
            isValid = false;
        }
        if ($("#location").val().trim() === "") {
            $("#location").addClass("is-invalid");
            isValid = false;
        }
        if ($(".feature-check:checked").length === 0) {
            $("#featureError").removeClass("d-none");
            isValid = false;
        }
        if ($("#description").val().trim() === "") {
            $("#description").addClass("is-invalid");
            isValid = false;
        }

        // Validate uploaded image
        const fileInput = $("#item_image")[0];
        if (fileInput.files.length === 0) {
            $("#item_image").addClass("is-invalid");
            isValid = false;
        } else {
            const file = fileInput.files[0];
            const allowed = ["jpg", "jpeg", "png", "webp"];
            const ext = file.name.split(".").pop().toLowerCase();
            if (!allowed.includes(ext) || file.size > 2 * 1024 * 1024) {
                $("#item_image").addClass("is-invalid");
                isValid = false;
            }
        }

        // Validate contact info
        if ($("#reporter_name").val().trim().length < 2) {
            $("#reporter_name").addClass("is-invalid");
            isValid = false;
        }
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test($("#reporter_email").val().trim())) {
            $("#reporter_email").addClass("is-invalid");
            isValid = false;
        }
        const phonePattern = /^[0-9]{10}$/;
        if (!phonePattern.test($("#reporter_phone").val().trim())) {
            $("#reporter_phone").addClass("is-invalid");
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
            $("#formAlert")
                .removeClass("d-none")
                .hide()
                .text("Please fix the highlighted fields before submitting.")
                .slideDown(250);
            $("html, body").animate({ scrollTop: 0 }, 350);
        } else {
            $("#submitBtn").prop("disabled", true).text("Submitting Report...");
        }
    });
});
