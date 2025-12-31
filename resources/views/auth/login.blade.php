<!doctype html>
<html lang="en">

<!-- Mirrored from preview.colorlib.com/theme/bootstrap/login-form-14/?_gl=1*h3l80f*_ga*MTQ3OTI3NzA4OC4xNzQ2Mjg3MTU5*_ga_SEKJ4E9T4H*czE3NjU2NzEyOTIkbzQkZzEkdDE3NjU2NzEzODUkajQ0JGwwJGgw by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 14 Dec 2025 00:17:48 GMT -->
<head>
  	<title>LE VICOMTE</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&amp;display=swap" rel="stylesheet">

	<link rel="stylesheet" href="{{ url('asset/../../../../stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css') }}">

	<link rel="stylesheet" href="{{ url('asset/css/style.css') }}">

	</head>
	<body>
	<section class="ftco-section">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-6 text-center mb-5">
					<h2 class="heading-section">Gestion de facturation</h2>
				</div>
			</div>
			<div class="row justify-content-center">
				<div class="col-md-12 col-lg-10">
					<div class="wrap d-md-flex">
						<div class="img" style="background-image: url({{ url('asset/bg-1.png') }});">
			      </div>
						<div class="login-wrap p-4 p-md-5">
			      	<div class="d-flex">
			      		<div class="w-100">
			      			<h3 class="mb-4">LE VICOMTE</h3>
			      		</div>
								<div class="w-100">
									<p class="social-media d-flex justify-content-end">
										<a href="#" class="social-icon d-flex align-items-center justify-content-center"><span class="fa fa-facebook"></span></a>
										<a href="#" class="social-icon d-flex align-items-center justify-content-center"><span class="fa fa-twitter"></span></a>
									</p>
								</div>
			      	</div>
						<form action="{{ route('login') }}" method="POST" class="signin-form">
    @csrf {{-- INDISPENSABLE : protège contre les attaques CSRF --}}

    {{-- Affichage des erreurs globales (identifiants incorrects) --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="form-group mb-3">
        <label class="label" for="email">Email</label>
        {{-- Ajout du name="email" --}}
        <input type="email" class="form-control" name="email" id="email"
               placeholder="votre mail" value="{{ old('email') }}" required>
    </div>

    <div class="form-group mb-3">
        <label class="label" for="password">Mot de passe</label>
        {{-- Ajout du name="password" --}}
        <input type="password" class="form-control" name="password" id="password"
               placeholder="Password" required>
    </div>

    <div class="form-group">
        <button type="submit" class="form-control btn btn-primary rounded submit px-3">
            Se connecter
        </button>
    </div>
</form>
		          <p class="text-center">Not a member? <a data-toggle="tab" href="#signup">Sign Up</a></p>
		        </div>
		      </div>
				</div>
			</div>
		</div>
	</section>

	<script src="js/jquery.min.js"></script>
  <script src="js/popper.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/main.js"></script>

	<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"cd0b4b3a733644fc843ef0b185f98241","server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
</body>

<!-- Mirrored from preview.colorlib.com/theme/bootstrap/login-form-14/?_gl=1*h3l80f*_ga*MTQ3OTI3NzA4OC4xNzQ2Mjg3MTU5*_ga_SEKJ4E9T4H*czE3NjU2NzEyOTIkbzQkZzEkdDE3NjU2NzEzODUkajQ0JGwwJGgw by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 14 Dec 2025 00:17:52 GMT -->
</html>

