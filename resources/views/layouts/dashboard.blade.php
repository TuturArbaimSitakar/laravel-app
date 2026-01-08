<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="author" content="Arbaim">

	<link rel="icon" href="{{ asset('images/favicon.ico') }}">
	<link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('bootstrap-icons/bootstrap-icons.min.css')}}">
	<link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>

	<div class="d-flex" id="wrapper">
		<div class="bg-primary border-right" id="sidebar-wrapper">
			<div class="sidebar-heading text-white text-center">SIDAPEN</div>

			<div class="list-group list-group-flush text-center">
				<a href="{{ url('dashboard') }}" class="list=-group-item list-group-item-action {{Request::is('dashboard') ? 'active' : ''}}">Dashboard</a>
				<a href="{{ url('mahasiswa') }}" class="list=-group-item list-group-item-action {{Request::is('mahasiswa') ? 'active' : ''}}">Data Penduduk</a>

				<a class="list-group-item list-group-item-action" href="{{ route('logout') }}"
					onclick="event.preventDefault();
													document.getElementById('logout-form').submit();">
					{{__('logout')}}
				</a>
				<form id="logout-form" action="{{ route('logout')}}" method="POST" class="d-none">
					@csrf
				</form>

			</div>
		</div>
		<div id="page-content-wrapper">
			<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
				<div class="container-fluid">
					<button class="btn btn-primary" id="menu-toggle">
						<i class="bi bi-list"></i>
					</button>
				</div>
			</nav>

			<div class="container-fluid p-4">
				@yield('content')
			</div>
		</div>
	</div>

	<script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>
	<script src="{{ asset('js/app.js') }}"></script>

</body>

</html>