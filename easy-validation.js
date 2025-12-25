$(function(){

$("form").on("submit", function(e){
    let ok = true;
    $(".err").remove();

    $(this).find("[name]").each(function(){
        let v = $(this).val().trim();

        if($(this).data("required") && v === ""){
            showErr(this, "Required");
            ok = false;
        }

        if($(this).data("type") === "number" && v !== "" && isNaN(v)){
            showErr(this, "Invalid number");
            ok = false;
        }
    });

    if(!ok) e.preventDefault();
});

function showErr(el,msg){
    $(el).after("<div class='err text-danger small'>"+msg+"</div>");
}

});
