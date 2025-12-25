$(function () {

    $("form").on("submit", function (e) {
        let ok = true;

        // required fields
        $(this).find("[data-required='1']").each(function () {
            if ($(this).val().trim() === "") {
                $(this).addClass("is-invalid");
                ok = false;
            } else {
                $(this).removeClass("is-invalid");
            }
        });

        // numeric fields
        $(this).find("[data-type='number']").each(function () {
            if ($(this).val() !== "" && isNaN($(this).val())) {
                $(this).addClass("is-invalid");
                ok = false;
            } else {
                $(this).removeClass("is-invalid");
            }
        });

        if (!ok) {
            alert("⚠ જરૂરી માહિતી સાચી રીતે ભરો");
            e.preventDefault();
        }
    });


});

