<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>ASOINCI a.c.</title>
  <!-- Google Fonts Inter -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- Bootstrap core CSS-->
  <link href="{{asset('sb-admin/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
  <!-- Custom fonts for this template-->
  <link href="{{asset('sb-admin/vendor/font-awesome/css/font-awesome.min.css')}}" rel="stylesheet" type="text/css">
  <!-- Page level plugin CSS-->
  <link href="{{asset('sb-admin/vendor/datatables/dataTables.bootstrap4.css')}}" rel="stylesheet">
  <!-- Custom styles for this template-->
  <link href="{{asset('sb-admin/css/sb-admin.css')}}" rel="stylesheet">
  <link href="{{asset('sb-admin/css/styles.css?v=1.1.6')}}" rel="stylesheet">
  <link href="{{asset('css/select2.css')}}" rel="stylesheet" />
	<!-- Scripts -->
	<!-- Bootstrap core JavaScript-->
	<script src="{{asset('sb-admin/vendor/jquery/jquery.min.js')}}"></script>
	<script src="{{asset('sb-admin/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
	<!-- Core plugin JavaScript-->
	<script src="{{asset('sb-admin/vendor/jquery-easing/jquery.easing.min.js')}}"></script>
	<!-- Page level plugin JavaScript-->
	<script src="{{asset('sb-admin/vendor/datatables/jquery.dataTables.js')}}"></script>
	<script src="{{asset('sb-admin/vendor/datatables/dataTables.bootstrap4.js')}}"></script>
	<!-- Custom scripts for all pages-->
	<script src="{{asset('sb-admin/js/sb-admin.min.js')}}"></script>
	<!-- Custom scripts for this page-->
	<script src="{{asset('sb-admin/js/sb-admin-datatables.min.js')}}"></script>
	<script src="{{asset('js/scripts.js')}}"></script>
	<script src="{{asset('js/select2.js')}}"></script>
</head>

<body class="fixed-nav sticky-footer" id="page-top">

	<!-- Navigation-->
	  <nav class="navbar navbar-expand-lg fixed-top navbar-light bg-light test" id="mainNav">
	    <a class="navbar-brand" href="{{route('home')}}">
	        <img src="{{asset('img/asoinci.png')}}" class="logo">
	    </a>
	    <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
	      <span class="navbar-toggler-icon"></span>
	    </button>
	    <div class="collapse navbar-collapse" id="navbarResponsive">
	      <ul class="navbar-nav navbar-sidenav test2" id="exampleAccordion">
	      	<div class="text-center center-block">
	      		<br>
	      	<div class="user-avatar-circle mx-auto">
		      	{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
	      	</div>
		      	<br>
	        <span>{{Auth::user()->name}}</span>
	        </div>
	        <li class="nav-item {{ Request::is('home') ? 'active' : '' }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Inicio">
	          <a class="nav-link" href="{{route('home')}}">
	            <i class="fa fa-fw fa-home"></i>
	            <span class="nav-link-text">Inicio</span>
	          </a>
	        </li>
	        @if(strtoupper(trim(Auth::user()->rol)) != 'CSV')
	        <li class="nav-item {{ Request::is('daily') ? 'active' : '' }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Dashboard">
	          <a class="nav-link" href="{{route('daily')}}">
	            <i class="fa fa-fw fa-table"></i>
	            <span class="nav-link-text">Diario x Semana</span>
	          </a>
	        </li>
	        @if(strtoupper(trim(Auth::user()->rol)) != 'DIARIO')
		        <li class="nav-item {{ Request::is('dayxday') ? 'active' : '' }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Dashboard">
		          <a class="nav-link" href="{{route('dayxday')}}">
		            <i class="fa fa-fw fa-table"></i>
		            <span class="nav-link-text">Película Día x Día</span>
		          </a>
		        </li>
	        @endif
	        @endif
	        @if(strtoupper(trim(Auth::user()->rol)) == 'ADMIN' || strtoupper(trim(Auth::user()->rol)) == 'CSV')
	        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Exportar CSV/Excel">
	          <a class="nav-link" data-toggle="modal" data-target="#exportCsvModal" style="cursor: pointer;">
	            <i class="fa fa-fw fa-download"></i>
	            <span class="nav-link-text">Exportar CSV/Excel</span>
	          </a>
	        </li>
	        @endif
	        @if(Auth::user()->rol == 'ADMIN' || Auth::user()->rol == 'ASISTENTE')
		        <li class="nav-item {{ Request::is('users') || Request::is('register') ? 'active' : '' }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Dashboard">
		          <a class="nav-link" href="{{route('users')}}">
		            <i class="fa fa-fw fa-user"></i>
		            <span class="nav-link-text">Users</span>
		          </a>
		        </li>
		    @endif
		    @if(Auth::user()->rol == 'ADMIN')
		        <li class="nav-item {{ Request::is('api-keys*') ? 'active' : '' }}" data-toggle="tooltip" data-placement="right" title="Accesos API">
		          <a class="nav-link" href="{{ route('api_keys.index') }}">
		            <i class="fa fa-fw fa-key"></i>
		            <span class="nav-link-text">Accesos API</span>
		          </a>
		        </li>
		        <li class="nav-item {{ Request::is('ciudades') || Request::is('circuitos') || Request::is('distribuidores') || Request::is('tipopantalla') ? 'active' : '' }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Components">
		          <a class="nav-link nav-link-collapse {{ Request::is('ciudades') || Request::is('circuitos') || Request::is('distribuidores') || Request::is('tipopantalla') ? '' : 'collapsed' }}" data-toggle="collapse" href="#collapseComponents" data-parent="#exampleAccordion">
		            <i class="fa fa-fw fa-wrench"></i>
		            <span class="nav-link-text">Filtros</span>
		          </a>
		          <ul class="sidenav-second-level collapse {{ Request::is('ciudades') || Request::is('circuitos') || Request::is('distribuidores') || Request::is('tipopantalla') ? 'show' : '' }}" id="collapseComponents">
		            <li>
		              <a href="{{route('ciudades')}}">Ciudades</a>
		            </li>
		            <li>
		              <a href="{{route('circuitos')}}">Circuitos</a>
		            </li>
		            <li>
		              <a href="{{route('distribuidores')}}">Distruibuidores</a>
		            </li>
		            <li>
		              <a href="{{route('tipopantalla')}}">Tipo de Pantalla</a>
		            </li>
		          </ul>
		        </li>
		     @endif
	      </ul>
	      <ul class="navbar-nav sidenav-toggler">
	        <li class="nav-item">
	          <a class="nav-link text-center" id="sidenavToggler">
	            <i class="fa fa-fw fa-angle-left"></i>
	          </a>
	        </li>
	      </ul>
	      <ul class="navbar-nav ml-auto">
	        <li class="nav-item">
	          <a class="nav-link" data-toggle="modal" data-target="#exampleModal">
	            <i class="fa fa-fw fa-sign-out"></i>Cerrar sesión</a>
	        </li>
	      </ul>
	    </div>
	  </nav>
	  	  @if(Session::has('message'))
	          <div class="alert {{ Session::get('alert-class') }} alert-dismissable" style="top:65px;position: fixed; right:30px;">
	            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
	            <strong>{{ Session::get('message') }}</strong>
	          </div>
	      @endif
        @yield('content')
		<footer class="sticky-footer">
	      <div class="container">
	        <div class="text-center">
	          <small>Copyright ©2026 ASOINCI a.c. | All rights reserved | by JM</small>
	        </div>
	      </div>
	    </footer>
	    <!-- Scroll to Top Button-->
	    <a class="scroll-to-top rounded" href="#page-top">
	      <i class="fa fa-angle-up"></i>
	    </a>
	    <!-- Logout Modal-->
	    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	      <div class="modal-dialog" role="document">
	        <div class="modal-content">
	          <div class="modal-header">
	            <h5 class="modal-title" id="exampleModalLabel">¿Preparado para irme?</h5>
	            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
	              <span aria-hidden="true">×</span>
	            </button>
	          </div>
	          <div class="modal-body">Seleccione "Cerrar sesión" a continuación si está listo para finalizar su sesión actual.</div>
	          <div class="modal-footer">
	            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
	            <a class="btn btn-primary" href="{{ route('logout') }}"
                    onclick="event.preventDefault();
                             document.getElementById('logout-form').submit();">
                    Cerrar sesión
                </a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                </form>
	          </div>
	        </div>
	      </div>
	  	    @if(strtoupper(trim(Auth::user()->rol)) == 'ADMIN' || strtoupper(trim(Auth::user()->rol)) == 'CSV')
	    <!-- Export CSV Modal-->
	    <div class="modal fade" id="exportCsvModal" tabindex="-1" role="dialog" aria-labelledby="exportCsvModalLabel" aria-hidden="true">
	      <div class="modal-dialog" role="document">
	        <div class="modal-content">
	          <form action="{{ route('exportCSVTable') }}" method="POST" id="exportCsvForm">
	            {{ csrf_field() }}
	            <div class="modal-header">
	              <h5 class="modal-title" id="exportCsvModalLabel">Exportar Datos de Tabla CSV</h5>
	              <button class="close" type="button" data-dismiss="modal" aria-label="Close">
	                <span aria-hidden="true">&times;</span>
	              </button>
	            </div>
	            <div class="modal-body">
	              <div class="form-group">
	                <label for="fecha_desde">Desde:</label>
	                <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" required onchange="validateExportDates()">
	              </div>
	              <div class="form-group">
	                <label for="fecha_hasta">Hasta:</label>
	                <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" required onchange="validateExportDates()">
	              </div>
	              <div id="date_error_msg" class="text-danger" style="display: none; margin-top: 10px; font-weight: 500;">
	                <i class="fa fa-exclamation-triangle"></i> La fecha 'Desde' no puede ser mayor que la fecha 'Hasta'.
	              </div>
	              <input type="hidden" name="format" id="export_format" value="csv">
	              
	              <!-- Loading indicator -->
	              <div id="export_loader" style="display: none; text-align: center; margin-top: 15px; padding: 10px; background-color: #f8f9fa; border-radius: 4px; border: 1px solid #e9ecef;">
	                <i class="fa fa-circle-o-notch fa-spin text-primary" style="font-size: 24px; vertical-align: middle;"></i>
	                <span style="margin-left: 10px; font-weight: 500; color: #495057;">Generando archivo, por favor espere...</span>
	              </div>
	            </div>
	            <div class="modal-footer">
	              <button class="btn btn-success" type="button" id="btnExportExcel" onclick="submitExportForm('xls')" disabled>
	                <i class="fa fa-file-excel-o"></i> Exportar Excel
	              </button>
	              <button class="btn btn-primary" type="button" id="btnExportCsv" onclick="submitExportForm('csv')" disabled>
	                <i class="fa fa-file-text-o"></i> Exportar CSV
	              </button>
	            </div>
	          </form>
	        </div>
	      </div>
	    </div>
	    @endif
	    </div>

	    <script>
	    var exportCheckTimer;

	    function validateExportDates() {
	        var desde = document.getElementById('fecha_desde').value;
	        var hasta = document.getElementById('fecha_hasta').value;
	        var btnExcel = document.getElementById('btnExportExcel');
	        var btnCsv = document.getElementById('btnExportCsv');
	        var errorMsg = document.getElementById('date_error_msg');
	        var loader = document.getElementById('export_loader');
	        
	        // If loader is active, keep buttons disabled
	        if (loader.style.display === 'block') {
	            btnExcel.disabled = true;
	            btnCsv.disabled = true;
	            return;
	        }

	        if (desde && hasta) {
	            if (desde <= hasta) {
	                btnExcel.disabled = false;
	                btnCsv.disabled = false;
	                errorMsg.style.display = 'none';
	            } else {
	                btnExcel.disabled = true;
	                btnCsv.disabled = true;
	                errorMsg.style.display = 'block';
	            }
	        } else {
	            btnExcel.disabled = true;
	            btnCsv.disabled = true;
	            errorMsg.style.display = 'none';
	        }
	    }

	    function showExportLoader() {
	        document.getElementById('export_loader').style.display = 'block';
	        document.getElementById('btnExportExcel').disabled = true;
	        document.getElementById('btnExportCsv').disabled = true;
	    }

	    function hideExportLoader() {
	        document.getElementById('export_loader').style.display = 'none';
	        validateExportDates();
	    }

	    function getCookie(name) {
	        var parts = ("; " + document.cookie).split("; " + name + "=");
	        if (parts.length == 2) return parts.pop().split(";").shift();
	    }

	    function expireCookie(name) {
	        document.cookie = name + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
	    }

	    function submitExportForm(format) {
	        document.getElementById('export_format').value = format;
	        
	        var token = new Date().getTime();
	        var form = document.getElementById('exportCsvForm');
	        
	        // Set query parameter in the form action to pass to Laravel
	        form.action = "{{ route('exportCSVTable') }}?download_token=" + token;
	        
	        showExportLoader();
	        
	        if (exportCheckTimer) {
	            clearInterval(exportCheckTimer);
	        }
	        
	        exportCheckTimer = setInterval(function () {
	            var cookieValue = getCookie("fileDownloadToken");
	            if (cookieValue == token) {
	                clearInterval(exportCheckTimer);
	                expireCookie("fileDownloadToken");
	                hideExportLoader();
	            }
	        }, 500);
	        
	        form.submit();
	    }

	    $(document).ready(function() {
	        $('#exportCsvModal').on('hide.bs.modal', function () {
	            if (exportCheckTimer) {
	                clearInterval(exportCheckTimer);
	            }
	            hideExportLoader();
	        });
	    });
	    </script>
</body>
</html>
