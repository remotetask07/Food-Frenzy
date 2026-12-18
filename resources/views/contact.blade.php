@extends('layouts.webapp')

@section('content')

    <!-- bredcrumb Area Start-->
    <section class="breadcrumb-area">
        <div class="banner-bg-img"></div>
        <div class="banner-shape-1"><img src="assets/img/banner/shape-1.png" alt="img"></div>
        <div class="banner-shape-2"><img src="assets/img/banner/shape-2.png" alt="img"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 align-self-center">
                    <div class="banner-inner text-center">
                        <h3>Contact with Us
                        </h3>
                        <h1>Contact</h1>
                        <nav aria-label="breadcrumb">
                            <ul class="breadcrumb">
                              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                              <li class="breadcrumb-item active" aria-current="page">Contact</li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- bredcrumb Area End --> 

    <!-- contact start -->
    <div class="contact-area pd-top-120 pd-bottom-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <ul class="contact_info_list">
                        <h4>Details Of The Grievance Officer & Nodal Person:</h4><br>
                        
                        <li class="single-info-item">
                            <img src="assets/img/icon/person.png" alt="icon">
                            <div class="details">
                            <h4>Abhishek Dewangan</h4>
                        <p>Grievance Officer & Nodal Officer,Foodfrenzy</p>
                            </div>
                        </li>
                        <li class="single-info-item">
                            <img src="assets/img/icon/location.png" alt="icon">
                            <div class="details">
                                Ground Floor, House No 779, Madhuban Road, Dayalband, Bilaspur, Chhattisgarh - 495001
                            </div>
                        </li>
                        <li class="single-info-item">
                            <img src="assets/img/icon/envelope.png" alt="icon">
                            <div class="details">
                                 info@foodfrenzy.co.in 
                            </div>
                        </li>
                        <li class="single-info-item">
                            <img src="assets/img/icon/phone.png" alt="icon">
                            <div class="details">
                                +91123456789
                            </div>
                        </li>
                        <h4>Details Of The Company:</h4><br>
                        <li class="single-info-item">
                            <img src="assets/img/icon/location.png" alt="icon">
                            <div class="details">
                                Ground Floor, House No 779, Madhuban Road, Dayalband, Bilaspur, Chhattisgarh - 495001
                            </div>
                        </li>
                        <li class="single-info-item">
                            <img src="assets/img/icon/envelope.png" alt="icon">
                            <div class="details">
                                 info@foodfrenzy.co.in 
                            </div>
                        </li>
                        <li class="single-info-item">
                            <img src="assets/img/icon/phone.png" alt="icon">
                            <div class="details">
                                +91123456789
                            </div>
                        </li>
                    </ul>
                    <p></p>
                </div>
                <div class="col-lg-6">
                    <form class="default-form-wrap border-0 p-0 mt-4 mt-lg-0">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="single-input-wrap">
                                    <input type="text" class="form-control" placeholder="Your Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="single-input-wrap">
                                    <input type="text" class="form-control" placeholder="Your Email">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="single-textarea-wrap">
                                    <textarea rows="4" placeholder="Message..."></textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-base">Submit your Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- contact end -->

    <div class="location-map">
        <div class="responsive-map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d231.07579035728114!2d82.16870303350646!3d22.07969459921079!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a280b1e92bdff91%3A0xf9c735f15b443a8d!2sMadhuban%20Rd%2C%20Dayalband%2C%20Chhattisgarh%20495001!5e0!3m2!1sen!2sin!4v1629446493789!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
               
        </div>
    </div>

   @endsection
   