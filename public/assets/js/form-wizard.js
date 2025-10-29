// $(document).ready(function(){

    var current_fs, next_fs, previous_fs; //fieldsets
    var opacity;
    var steps = $("fieldset").length;

    $(".next").click(function(){
        nextWizard($(this));
    });

    $(".previous").click(function(){
        prevWizard($(this));
    });

    function prevWizard(obj){
        current_fs = obj.parent();
        previous_fs = obj.parent().prev();

        //Remove class active
        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("d-inline-block");
        $("#progressbar li").eq($("fieldset").index(previous_fs)).addClass("d-inline-block");

        //show the previous fieldset
        previous_fs.show();

        //hide the current fieldset with style
        current_fs.animate({opacity: 0}, {
            step: function(now) {
                // for making fielset appear animation
                opacity = 1 - now;

                current_fs.css({
                    'display': 'none',
                    'position': 'relative'
                });

                previous_fs.css({'opacity': opacity});
            },
            duration: 500
        });

        // setProgressBar(--current);
    }

    function nextWizard(obj){
        current_fs = obj.parent();
        next_fs = obj.parent().next();

        //Add Class Active
        $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
        $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("d-inline-block");
        $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("d-inline-block");

        //show the next fieldset
        next_fs.show();
        //hide the current fieldset with style
        current_fs.animate({opacity: 0}, {
            step: function(now) {
                // for making fielset appear animation
                opacity = 1 - now;

                current_fs.css({
                    'display': 'none',
                    'position': 'relative'
                });

                next_fs.css({'opacity': opacity});
            },
            duration: 500
        });
    }

    function setProgressBar(curStep){
        var percent = parseFloat(100 / steps) * curStep;
        percent = percent.toFixed();
        $(".progress-bar")
        .css("width",percent+"%")
    }

    $('input, select').keypress(function(event) {
        if (event.keyCode == 13) {
            event.preventDefault();
        }
    });


// });