@extends('layouts.app')

@section('title', 'Home - Madushan Travels')

@section('content')
    <section id="home" class="text-white hero-section position-relative d-flex align-items-center justify-content-center" style="background-image: url('{{ asset('images/welcome.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; min-height: 110vh; height: 110vh;">
        <div class="top-0 position-absolute start-0 w-100 h-150"></div>
    </section>
    
    <script>
    const images = [
        '{{ asset('images/welcome.jpg') }}',
        '{{ asset('images/wallpaper2.jpg') }}',
        '{{ asset('images/rentBanner.jpg') }}',
    ];
    let current = 0;
    setInterval(() => {
        current = (current + 1) % images.length;
        document.getElementById('home').style.backgroundImage = `url('${images[current]}')`;
    }, 5000);
    </script>
    
    <section class="py-5 container-fluid" style="background: linear-gradient(to bottom, #1a1a1a 0%, #7cbbee 50%, #000000 100%); box-shadow: 0 8px 32px rgba(0,0,0,0.18); margin-top: 0; font-family: 'Poppins', 'Segoe UI', Arial, sans-serif; font-size: 0.95rem;">
      <div class="row align-items-center">
        <div class="mb-4 text-justify col-lg-7 d-flex flex-column justify-content-center align-items-center mb-lg-0">
          <h1 class="mb-4 text-center text-white display-3 fw-bold text-uppercase letter-spacing-2" style="letter-spacing: 2px; text-shadow: 2px 4px 16px #000, 0 2px 8px #1c8ddd; font-family: 'Montserrat', 'Segoe UI', Arial, sans-serif; font-size: 2.2rem;">Welcome to Madushan Travels</h1>
          <h1 class="mb-4 display-4 fw-bold text-start" style="font-family: 'Pacifico', 'Montserrat', cursive, 'Segoe UI', Arial, sans-serif; font-size: 2.1rem; color: #00e0ff; letter-spacing: 1.5px; text-shadow: 1px 2px 8px #0a1a2f, 0 1px 4px #1976d2;">
            Our vision and mission
          </h1>
          <h1 class="mb-4 display-4 fw-bold text-warning text-start" style="font-family: 'Montserrat', 'Segoe UI', Arial, sans-serif; font-size: 1.8rem;">Vision.</h1>
          <p class="mb-4 lead fw-bold fs-4 text-start" style="color: #e3f2fd; text-shadow: 1px 2px 8px #0a1a2f, 0 1px 4px #1976d2; font-size: 1.1rem; font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;">
            Your safety, our property.<br><br>
          </p>
          <h1 class="mb-4 display-4 fw-bold text-warning text-start" style="font-family: 'Montserrat', 'Segoe UI', Arial, sans-serif; font-size: 1.8rem;">Mission.</h1>
          <p class="mb-4 lead fw-bold fs-4 text-start" style="color: #e3f2fd; text-shadow: 1px 2px 8px #0a1a2f, 0 1px 4px #1976d2; font-size: 1.1rem; font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;">At Madushan travles , our mission is to provide 
            exceptional passenger service, focusing on luxury long-distance travel and versatile vehicle rentals, all with a commitment to enhancing 
            lives and fostering thriving communities. We are dedicated to revolutionising the transportation experience for our passengers, emphasising safety, comfort, and sustainability.</p>
          <p class="fw-bold fs-5 text-start" style="color: #e3f2fd; text-shadow: 1px 2px 8px #0a1a2f, 0 1px 4px #1976d2; font-size: 1rem; font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;">
            We're more than just a transportation service – we're your trusted partner in seamless and reliable travel experiences.
          </p>
          <br><br>
        </div>
        <div class="text-center col-lg-5 d-flex align-items-start justify-content-center">
          <img src="{{ asset('images/vision.webp') }}" alt="Our Vision" class="img-fluid rounded-4" style="max-width: 500px; height: auto; object-fit: contain;">
        </div>
      </div>
      <div id="after-services-separator" class="my-5"></div>
    </section>
    
    <!-- Company Profile Section START -->
    <section id="company-profile" class="py-5 container-fluid" style="background:url('{{ asset('images/profile.jpg') }}') center/cover no-repeat; position: relative; min-height: 400px;">
      <div class="container text-white position-relative z-2" style="backdrop-filter: blur(6px) saturate(120%); background: rgba(10,26,47,0.55); border-radius: 2rem; box-shadow: 0 8px 32px rgba(0,0,0,0.18); padding: 2rem;">
        <!-- Company profile section-->
        <div class="row align-items-center">
          <div class="mb-4 text-center col-md-4 mb-md-0">
            <img src="{{ asset('images/logo.png') }}" alt="Madushan Travels Logo" style="width: 500px; height: 500px; object-fit: contain; background: none !important; box-shadow: none !important; border: none !important; padding: 0; display: inline-block;" class="mb-3">
          </div>
          <div class="col-md-8">
            <div class="mt-5 row align-items-center">
              <div class="col-12">
                <h2 class="mb-3 fw-bold text-info" style="letter-spacing: 1.5px; text-shadow: 1px 2px 8px #0a1a2f, 0 1px 4px #1976d2;">Driving Towards Excellence</h2>
                <h3 class="mb-3 text-white fw-bold" style="letter-spacing: 1px;">Company Profile</h3>
                <p class="mb-3 fs-5" style="color: #b3e5fc; text-align: justify;">
                  Madushan travles Private Limited is one of the largest and most trusted transport providers in Sri Lanka. With a fleet strength of buses, categorized 
                  into super luxury, semi-luxury, and normal buses, we have been serving the transportation needs of our customers since our establishment. At Madushan Travels :
                </p>
                <ul class="mb-3 fs-5" style="color: #b3e5fc;">
                  <li>Secure payment options for your peace of mind.</li>
                  <li>Highly trained drivers with excellent safety records.</li>
                  <li>Timely departures and arrivals to ensure you reach your destination on time.</li>
                  <li>We offer a comprehensive network of scheduled routes, connecting major cities and towns.</li>
                  <li>Your safety is our property. We adhere to strict safety protocols and regulations.</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    
    <!-- Cards Section -->
    <section id="services-cards" class="py-5 container-fluid" style="background: linear-gradient(to bottom, #222 0%, #629dba 100%); box-shadow: 0 8px 32px rgba(0,0,0,0.18); font-family: 'Poppins', 'Segoe UI', Arial, sans-serif; font-size: 0.95rem;">
    <h1 class="mb-4 text-center display-4 fw-bold text-warning" style="font-family: 'Montserrat', 'Segoe UI', Arial, sans-serif; font-size: 1.8rem;">Our services</h1>
      <div class="mb-4 row justify-content-center g-4">
        <div class="col-md-6 col-lg-3">
          <div class="p-4 overflow-hidden text-center border-0 shadow-lg card rounded-4 h-100 position-relative">
            <div class="top-0 m-2 position-absolute end-0" style="opacity:0.08; font-size:3.5rem; pointer-events:none;">🚌</div>
            <div class="mb-2 fs-1 text-warning">🚌</div>
            <h5 class="mb-2 fw-bold text-dark">Long-Distance Bus Transport</h5>
            <p class="mb-3 text-secondary small">Reliable and comfortable bus services across {{ $busRoutesCount }} major routes in Sri Lanka, connecting major cities like Colombo, Kandy, Galle, Jaffna, and more.</p>
            <a href="{{ route('bookings.index') }}" class="px-4 shadow-sm btn btn-warning rounded-pill fw-semibold">Book Now</a>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="p-4 overflow-hidden text-center border-0 shadow-lg card rounded-4 h-100 position-relative">
            <div class="top-0 m-2 position-absolute end-0" style="opacity:0.08; font-size:3.5rem; pointer-events:none;">💺</div>
            <div class="mb-2 fs-1 text-warning">💺</div>
            <h5 class="mb-2 fw-bold text-dark">Online Seat Reservation</h5>
            <p class="mb-3 text-secondary small">View schedules, select seats, and confirm your bookings in just a few clicks with our user-friendly platform.</p>
            <a href="{{ route('bookings.index') }}" class="px-4 shadow-sm btn btn-warning rounded-pill fw-semibold">Reserve Seat</a>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="p-4 overflow-hidden text-center border-0 shadow-lg card rounded-4 h-100 position-relative">
            <div class="top-0 m-2 position-absolute end-0" style="opacity:0.08; font-size:3.5rem; pointer-events:none;">🚗</div>
            <div class="mb-2 fs-1 text-warning">🚗</div>
            <h5 class="mb-2 fw-bold text-dark">Vehicle Rental Services</h5>
            <p class="mb-3 text-secondary small">A range of rental options, from cars to vans, ensuring you have the right vehicle for your journey.</p>
            <a href="{{ route('vehicles.index') }}" class="px-4 shadow-sm btn btn-warning rounded-pill fw-semibold">See Vehicles</a>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="p-4 overflow-hidden text-center border-0 shadow-lg card rounded-4 h-100 position-relative">
            <div class="top-0 m-2 position-absolute end-0" style="opacity:0.08; font-size:3.5rem; pointer-events:none;">📞</div>
            <div class="mb-2 fs-1 text-warning">📞</div>
            <h5 class="mb-2 fw-bold text-dark">Customer Support</h5>
            <p class="mb-3 text-secondary small">Our dedicated support team is available 24/7 to assist you with any inquiries or issues you may have during your travel.</p>
            <a href="{{ route('contact.index') }}" class="px-4 shadow-sm btn btn-warning rounded-pill fw-semibold">Contact Us</a>
          </div>
        </div>
      </div>
    </section>
@endsection
