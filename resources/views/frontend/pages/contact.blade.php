@extends('frontend.layouts.app')
@section('title', 'Contact-Us')
@section('content')

<div class="contact-page">
    <!-- Title Section -->
    <div class="container">
        <h1 class="page-title">Contact us</h1>
    </div>

    <!-- Our Office Section -->
    <section class="our-office-section">
        <div class="container">
            <h2 class="section-title">Our Office</h2>

            <div class="office-content">
                <div class="row">
                    <!-- Office Image -->
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="office-image">
                            <img src="{{ asset('public/images/pages/office.jpg') }}" alt="Our Office" class="img-fluid rounded">
                            <p class="image-caption text-center mt-2">Mohammadpur Main Office</p>
                        </div>
                    </div>

                    <!-- Office Info & Schedule -->
                    <div class="col-lg-6">
                        <!-- Office Information Box -->
                        <div class="office-info-box">
                            <h5 class="info-title">Basic Rose Ville (1st Floor)</h5>
                            <p class="info-text"><strong>Address:</strong><br>Flat: B-1, Block: E, 1/10, Lalmatia Housing Estate, Satmasjid Road (Beside of City & Al-Noor Eye Hospital) Mohammadpur, Dhaka-1207</p>
                            <p class="info-text"><strong>Cell:</strong> <a href="tel:+8801727212747">+880 1727 212747</a></p>
                            <p class="info-text"><strong>WhatsApp:</strong> <a href="https://wa.me/8801727212747">+880 1727 212747</a></p>
                            <p class="info-text"><strong>Facebook:</strong> BAFIITA Secretariat</p>
                            <p class="info-text"><strong>Email:</strong> <a href="mailto:bafiita.association@gmail.com">bafiita.association@gmail.com</a></p>
                            <p class="info-text"><strong>Website:</strong> <a href="https://www.bafiita.org.bd" target="_blank">www.bafiita.org.bd</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="contact-form-section mt-5">
        <div class="container">
            <div class="row">
                <!-- Left Office Time Schedule -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="schedule-section mt-4">
                        <h5 class="table-title">Office Time Schedule</h5>
                        <table class="schedule-table table-bordered">
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Opening Time</th>
                                    <th>Closing Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Saturday-Wednesday</td>
                                    <td>9:30AM</td>
                                    <td>5:00PM</td>
                                </tr>
                                <tr>
                                    <td>Thursday</td>
                                    <td>9:30AM</td>
                                    <td>2:30PM</td>
                                </tr>
                                <tr>
                                    <td>Friday</td>
                                    <td colspan="2" class="text-center">Closed</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Membership Help Desk -->
                    <div class="schedule-section mt-4">
                        <h5 class="table-title">Membership Help Desk</h5>
                        <table class="schedule-table table-bordered">
                            <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Opening Time</th>
                                    <th>Closing Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Saturday-Wednesday</td>
                                    <td>9:30AM</td>
                                    <td>5:00PM</td>
                                </tr>
                                <tr>
                                    <td>Thursday</td>
                                    <td>9:30AM</td>
                                    <td>3:30PM</td>
                                </tr>
                                <tr>
                                    <td>Friday</td>
                                    <td colspan="2" class="text-center">Closed</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right: Contact Form -->
                <div class="col-lg-6">
                    <div class="contact-form-wrapper">
                        <h3 class="form-section-title">Contact us</h3>
                        <!-- Form -->
                        <form action="{{route('contact-us.store')}}" method="post" enctype="multipart/form-data" class="form">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6 form-group">
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" @guest value="{{ old('name')}}" @endguest @auth value="{{Auth::user()->name}}" @endauth  placeholder="Your Name" style="height: 55px;">
                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" @guest value="{{old('email')}}" @endguest @auth value="{{Auth::user()->email}}" @endauth placeholder="Your Email" style="height: 55px;">
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="col-12 form-group">
                                    <input type="text" class="form-control @error('subject') is-invalid @enderror" name="subject" value="{{old('subject')}}" placeholder="Subject" style="height: 55px;">
                                    @error('subject')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="col-12 form-group">
                                    <textarea class="form-control py-3 @error('description') is-invalid @enderror" name="description" value="{{old('description')}}" rows="4" placeholder="Message"></textarea>
                                    @error('description')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <div class="form-group login-btn text-right">
                                        <button class="btn" type="submit">Send</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!--/ End Form -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Google Map Section -->
    <section class="map-section mt-5">
        <div class="container">
            <h3 class="text-center map-title">Location</h3>
            <p class="text-center map-label">Google Map</p>
            <div class="map-container mt-4">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2705.5600679196727!2d90.36314387373076!3d23.7547652886118!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755bf55e5d15555%3A0x8531ce37402d3634!2sBAFIITA!5e1!3m2!1sen!2sbd!4v1775582175134!5m2!1sen!2sbd"
                        width="100%" height="400" style="border:0; border-radius: 10px;"
                        allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
</div>

@if (session()->has('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Your message was sent successfully.',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '{{ route("/") }}';
            }
        });
    </script>
@endif

<style>
    /* ==========================================
       CONTACT PAGE STYLING
    ========================================== */
    .contact-page {
        background: white;
        padding-top: 20px;
    }

    /* Page Title */
    .page-title {
        font-size: 2rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 30px;
        text-align: left;
    }

    /* Section Title */
    .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 25px;
        text-align: center;
    }

    /* Our Office Section */
    .our-office-section {
        padding: 40px 0;
    }

    .office-image {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .image-caption {
        font-size: 0.95rem;
        color: #e74c3c;
        font-weight: 600;
    }

    /* Office Info Box */
    .office-info-box {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        border: 2px solid #e0e0e0;
    }

    .info-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 15px;
    }

    .info-text {
        font-size: 0.9rem;
        color: #333;
        margin-bottom: 10px;
    }

    .info-text a {
        color: #667eea;
        text-decoration: none;
    }

    .info-text a:hover {
        text-decoration: underline;
    }

    /* Schedule Tables */
    .schedule-section {
        background: white;
    }

    .table-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 12px;
        display: inline-block;
        background: linear-gradient(90deg, #90EE90, #90EE90);
        padding: 5px 10px;
        border-radius: 4px;
    }

    .schedule-table {
        width: 100%;
        margin-top: 10px;
        font-size: 0.9rem;
        border-collapse: collapse;
    }

    .schedule-table thead {
        background: linear-gradient(90deg, #90EE90, #90EE90);
        font-weight: 700;
        color: #333;
    }

    .schedule-table th,
    .schedule-table td {
        padding: 10px;
        text-align: center;
        border: 1px solid #ddd;
    }

    .schedule-table tbody tr:nth-child(even) {
        background: #f9f9f9;
    }

    /* Contact Form Section */
    .contact-form-section {
        padding: 40px 0;
    }

    .location-section {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .location-label {
        font-size: 0.95rem;
        color: #e74c3c;
        font-weight: 600;
    }

    /* Contact Form Wrapper */
    .contact-form-wrapper {
        background: white;
    }

    .form-section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 25px;
    }

    .form-field {
        margin-bottom: 15px;
    }

    .form-input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 0.9rem;
        font-family: inherit;
        transition: all 0.3s ease;
    }

    .form-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        background: #f8fbff;
    }

    .form-textarea {
        resize: vertical;
        font-family: inherit;
    }

    .form-input.is-invalid {
        border-color: #e74c3c;
    }

    .error-text {
        color: #e74c3c;
        font-size: 0.85rem;
        display: block;
        margin-top: 5px;
    }

    /* Send Button */
    .btn-send {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 1rem;
        font-weight: 600;
        text-transform: lowercase;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-send:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    /* Map Section */
    .map-section {
        padding: 40px 0;
    }

    .map-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
    }

    .map-label {
        color: #666;
        font-size: 0.95rem;
    }

    .map-container {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-title {
            font-size: 1.5rem;
        }

        .section-title {
            font-size: 1.4rem;
        }

        .form-section-title {
            font-size: 1.2rem;
        }

        .office-info-box {
            margin-top: 20px;
        }

        .schedule-table {
            font-size: 0.85rem;
        }

        .schedule-table th,
        .schedule-table td {
            padding: 8px;
        }

        .map-container {
            height: 300px;
        }
    }

    @media (max-width: 576px) {
        .page-title {
            font-size: 1.3rem;
        }

        .section-title {
            font-size: 1.2rem;
        }

        .form-section-title {
            font-size: 1.1rem;
        }

        .schedule-table {
            font-size: 0.8rem;
        }

        .schedule-table th,
        .schedule-table td {
            padding: 6px 4px;
        }
    }
</style>

@endsection
