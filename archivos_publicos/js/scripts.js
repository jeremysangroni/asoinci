$( document ).ready(function() {
	var ultimasemana = $('#ultimasemana').prop('checked');
	if(ultimasemana==true){
		var semana = $('#semana').val(0);
		var fecha = $('#fecha').val('');
		var ano = $('#ano').val(0);
		var semana = $('#semana').attr('disabled','disabled');
		var fecha = $('#fecha').attr('disabled','disabled');
		var ano = $('#ano').attr('disabled','disabled');
	}

	$('#ultimasemana').change(function(){
		var ultimasemana = $('#ultimasemana').prop('checked');
		if(ultimasemana==true){
			var semana = $('#semana').val(0);
			var fecha = $('#fecha').val('');
			var ano = $('#ano').val(0);
			var semana = $('#semana').attr('disabled','disabled');
			var fecha = $('#fecha').attr('disabled','disabled');
			var ano = $('#ano').attr('disabled','disabled');
		}else{
			var semana = $('#semana').removeAttr('disabled');
			var fecha = $('#fecha').removeAttr('disabled');
			var ano = $('#ano').removeAttr('disabled');
		}
	});

    $('#btnFilterDiario').click(function(){
    	var ciudad = $('#ciudad').val();
    	var circuito = $('#circuito').val();
    	var pelicula = $('#pelicula').val();
    	var distribuidor = $('#distribuidor').val();
    	var pantalla = $('#pantalla').val();
    	var semana = $('#semana').val();
    	var fecha = $('#fecha').val();
    	var ultimasemana = $('#ultimasemana').prop('checked');
    	var ano = $('#ano').val();
    	$.ajax({
		  method: "POST",
		  url: "filterDiario",
		  data: { ciudad: ciudad, circuito: circuito, distribuidor: distribuidor,pelicula: pelicula, pantalla: pantalla,semana: semana,fecha: fecha,ultimasemana: ultimasemana,ano: ano, _token: $('#token').val() },
		  beforeSend: function(response) {
		    $('.loader').removeAttr('hidden');
		  }
		})
		.done(function( data ) {
			$('.loader').attr('hidden','hidden');
		    $('#information').html(data);
		});
    });

    $('#reset').click(function(){
		$.ajax({
		  method: "POST",
		  url: "resetDiario",
		  data: { _token: $('#token').val() },
		  beforeSend: function(response) {
		    $('.loader').removeAttr('hidden');
		  }
		})
		.done(function( data ) {
			var ciudad = $('#ciudad').val(0);
		    var circuito = $('#circuito').val(0);
		    var pelicula = $("#pelicula").select2("val", "0");
		    var distribuidor = $('#distribuidor').val(0);
		    var pantalla = $('#pantalla').val(0);
		    var semana = $('#semana').val(0);
		    var fecha = $('#fecha').val('');
			var ano = $('#ano').val(0);
			$('.loader').attr('hidden','hidden');
		    $('#information').html(data);
		});
    });


    $('#btnExportExcel').click(function(){
    	var ciudad = $('#ciudad').val();
    	var circuito = $('#circuito').val();
    	var pelicula = $('#pelicula').val();
    	var distribuidor = $('#distribuidor').val();
    	var pantalla = $('#pantalla').val();
    	var semana = $('#semana').val();
    	var fecha = $('#fecha').val();
    	var ultimasemana = $('#ultimasemana').prop('checked');
    	var ano = $('#ano').val();
    	$.ajax({
		  method: "POST",
		  url: "test",
		  data: { ciudad: ciudad, circuito: circuito, distribuidor: distribuidor,pelicula: pelicula, pantalla: pantalla,semana: semana,fecha: fecha,ultimasemana: ultimasemana,ano: ano, _token: $('#token').val() },
		  beforeSend: function(response) {
		    $('.loader').removeAttr('hidden');
		  }
		})
		.done(function( data,response ) {
			var ciudad = $('#ciudad').val(0);
	    	var circuito = $('#circuito').val(0);
	    	var pelicula = $("#pelicula").select2("val", "0");
	    	var distribuidor = $('#distribuidor').val(0);
	    	var pantalla = $('#pantalla').val(0);
	    	var semana = $('#semana').val(0);
	    	var fecha = $('#fecha').val('');
			var ano = $('#ano').val(0);
			$('.loader').attr('hidden','hidden');
		});
    });


    $('#btnFilterDiaXDia').click(function(){
    	var pelicula = $('#pelicula').val();
    	$.ajax({
		  method: "POST",
		  url: "filterDiaXDia",
		  data: { pelicula: pelicula, _token: $('#token').val() },
		  beforeSend: function( xhr ) {
		    $('.loader').removeAttr('hidden');
		  }
		})
		.done(function( data ) {
			$('.loader').attr('hidden','hidden');
		    $('#information').html(data);
		});
    });
});