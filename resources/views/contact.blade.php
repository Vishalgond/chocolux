@include('layouts.header')


    <!-- contact section -->

    <section class="contact_section layout_padding">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-5 col-lg-4 offset-md-1 offset-lg-2">
            <div class="form_container">
              <div class="heading_container">
                <h2>
                  Contact Us
                </h2>
              </div>
              @if(Session::has('success'))
              <div class="alert alert-success">
                  {{ Session::get('success') }}
                  @php
                      Session::forget('success');
                  @endphp
              </div>
              @endif
              <form action="{{ url('contact') }}" method="POST">
              {{ csrf_field() }}
                <div>
                  <input type="text" placeholder="Full Name "  name="name"/>
                  @if ($errors->has('name'))
                    <span class="text-danger">{{ $errors->first('name') }}</span>
                  @endif
                </div>
                <div>
                  <input type="text" placeholder="Phone number" name="phone"/>
                  @if ($errors->has('phone'))
                    <span class="text-danger">{{ $errors->first('phone') }}</span>
                  @endif
                </div>
                <div>
                  <input type="email" placeholder="Email" name="email"/>
                  @if ($errors->has('email'))
                    <span class="text-danger">{{ $errors->first('email') }}</span>
                  @endif
                </div>
                <div>
                  <input type="text" class="message-box" placeholder="Message" name="message" />
                  @if ($errors->has('message'))
                    <span class="text-danger">{{ $errors->first('message') }}</span>
                  @endif
                </div>
                <div class="d-flex ">
                  <button class="btn-submit">
                    SEND NOW
                  </button>
                </div>
              </form>
            </div>
          </div>
          <div class="col-md-6  px-0">
            <div class="map_container">
              <div class="map">
                <div id="googleMap"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- end contact section -->


    <!-- info section -->
    @include('layouts.footer')