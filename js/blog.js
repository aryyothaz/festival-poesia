jQuery(document).ready(function ($) {

    if(window.location.hash.length > 0){
        $('html, body').scrollTop(0);
        $('html, body').animate({ scrollTop: $(window.location.hash).offset().top-60}, 500);
    }

    function find(busqueda){

    	var data = {
            'action' : 'busqueda',
            'busqueda' : busqueda
        };

        $.post( settings.ajaxurl, data, function( response ) {
        	if(response.success == true)
        		$('.entradas').replaceWith(response.data);
        });
    }

    $('.btn-busqueda').click(function(){
        var busqueda =$('.barra-busqueda').val();
        if(busqueda.length>0){
            find(busqueda);
        }
    });

    $('.barra-busqueda').keydown(function(e){
        if(e.keyCode == 13)
            $('.btn-busqueda').click();
    });

    function clamp_entrada(){
        $('.entrada-content-wrapper').children().each(function(){
            $(this).show();
            $(this).css('-webkit-line-clamp','100');
            if ($(this).offset().top + $(this).height() > $(this).parent().offset().top + $(this).parent().height()){
                var altura_hijo=$(this).offset().top + $(this).height();
                var altura_padre=$(this).parent().offset().top + $(this).parent().height();
                var altura= altura_hijo - altura_padre;
                var line_height= parseInt($(this).css('line-height'), 10);
                var line_clamp= Math.floor(($(this).height()-altura) / line_height);
                if(line_clamp==0){
                    $(this).hide();
                }
                $(this).css('-webkit-line-clamp',line_clamp.toString());
            }
        });
    }

    $(window).resize(function() {
        clamp_entrada();
    });
    clamp_entrada();
    
});