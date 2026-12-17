@include('layouts.header')
<section class="contact_section">
		<div class="container">
			<div class="row">
				<div class="col-lg-2"></div>
				<div class="col-lg-4 image-signin p-2">
						<img src="images/about-img.png" alt="signin iamge" class="img-fluid">
				
				</div>
				<div class="col-lg-4 signin pt-2 pb-5">
					<h2 class="pb-4 text-white">Sign In</h2>
					<form action="" method="post" enctype="multipart/form-data">
					  <div class="mb-3">
						<input type="text" class="form-control rounded-0 " placeholder="Name" id="exampleInputEmail1" aria-describedby="emailHelp">
					  </div>
                      <div class="mb-3">
						<input type="email" class="form-control rounded-0 " placeholder="Email address" id="exampleInputEmail1" aria-describedby="emailHelp">
					  </div>
					  <div class="mb-3" id="password-field">
						<input type="password" placeholder="Password" class="form-control rounded-0" id="password1">
                        <i class="bi bi-eye-slash" id="togglePassword1"></i>
					  </div>
                      <div class="mb-3" id="password-field">
						<input type="password" placeholder="Confirm Password" class="form-control rounded-0" id="password2">
                        <i class="bi bi-eye-slash" id="togglePassword2"></i>
					  </div>
					  <button type="submit" class="btn btn-submit">Submit</button>
                      <a href="{{url('login')}}">Are you already register ? login</a>
					</form>
				</div>
				<div class="col-lg-2"></div>
			</div>
		</div>
	</section>
    @include('layouts.footer')