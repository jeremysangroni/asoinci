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
  <link href="{{asset('sb-admin/css/styles.css?v=1.1.5')}}" rel="stylesheet">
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
	        <li class="nav-item {{ Request::is('daily') ? 'active' : '' }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Dashboard">
	          <a class="nav-link" href="{{route('daily')}}">
	            <i class="fa fa-fw fa-table"></i>
	            <span class="nav-link-text">Diario x Semana</span>
	          </a>
	        </li>
	        @if(Auth::user()->rol != 'DIARIO')
		        <li class="nav-item {{ Request::is('dayxday') ? 'active' : '' }}" data-toggle="tooltip" data-placement="right" title="" data-original-title="Dashboard">
		          <a class="nav-link" href="{{route('dayxday')}}">
		            <i class="fa fa-fw fa-table"></i>
		            <span class="nav-link-text">Película Día x Día</span>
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
	    </div>
</body>
</html>
