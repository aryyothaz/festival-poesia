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

    
});