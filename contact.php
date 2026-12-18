<?php
include_once('elements/header.php')
?>

<!--======  Start Page Hero Section  ======-->
<section class="page-hero bg_cover p-r z-1" data-src="assets/images/innerpage/bg/page-bg.jpg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!--=== Page Content ===-->
                <div class="page-content text-center">
                    <h1>Contact Us</h1>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li>Contact Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--======  End Page Hero Section  ======-->

<section class="axis-contact_three pt-120 pb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-10">
                <!-- Fexo Contact Box -->
                <div class="axis-contact-box mb-5 mb-xl-0">
                    <h2 class="text-anm">Contact Our Technology Experts</h2>
                    <p data-aos="fade-up" data-aos-duration="1000">Have a project in mind or looking for the right technology partner? We're here to help. Whether you need custom software, web development, AI-powered solutions, or IT consulting, our team is ready to understand your requirements and help turn your ideas into reality.</p>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="axis-info-box style-one mb-30" data-aos="fade-up" data-aos-duration="1000">
                                <div class="icon">
                                    <i class="fa fa-map-marker-alt"></i>
                                </div>
                                <div class="content">
                                    <h5>Our Office</h5>
                                    <p><a href="https://maps.app.goo.gl/svTPh26U3jPhoDvE6">Office No. 409 , Churchill Tower 1- Commercial, Business Bay, Dubai, United Arab Emirates</a></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="axis-info-box style-one mb-30" data-aos="fade-up" data-aos-duration="1200">
                                <div class="icon">
                                    <i class="fa fa-phone-alt"></i>
                                </div>
                                <div class="content">
                                    <h5>Contact Number</h5>
                                    <p><a href="tel:+971547884786">+971 547884786</a></p>
                                    <!-- <p><a href="tel:+(132)-1732-2978">+(163)-5565-0697</a></p> -->
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="axis-info-box style-one mb-30" data-aos="fade-up" data-aos-duration="1400">
                                <div class="icon">
                                    <i class="fa fa-envelope"></i>
                                </div>
                                <div class="content">
                                    <h5>Email Address</h5>
                                    <!-- <p><a href="mailto:axishelp@gmail.com">axishelp@gmail.com</a></p> -->
                                    <p><a href="mailto:hello@rishaantechno.com">hello@rishaantechno.com</a></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="axis-info-box style-one mb-30" data-aos="fade-up" data-aos-duration="1600">
                                <div class="icon">
                                    <i class="fa fa-clock"></i>
                                </div>
                                <div class="content">
                                    <h5>Business Hours</h5>
                                    <p>Mon - Sat: 9:00 - 18:00</p>
                                    <p>Sunday: Closed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="social-box-wrap" data-aos="fade-up" data-aos-duration="1800">
                        <h4>Stay Connected With Us</h4>
                        <p>Follow Rishaan Techno for the latest technology insights, innovative solutions, company updates, and digital transformation trends.</p>
                        <div class="social-box">
                            <a href="javascript:void();"><i class="fab fa-facebook-f"></i></a>
                            <a href="javascript:void();"><i class="fab fa-twitter"></i></a>
                            <a href="javascript:void();"><i class="fab fa-linkedin-in"></i></a>
                            <a href="javascript:void();"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <style>
                .form_control select,
                select.form_control {
                    width: 100%;
                    height: 50px;
                    padding: 0 18px;
                    border: 1px solid #ddd;
                    border-radius: 25px;
                    background-color: #fff;
                    color: #25356f;
                    font-family: 'Poppins', sans-serif;
                    font-size: 14px;
                    outline: none;
                    cursor: pointer;
                    appearance: auto;
                }

                select.form_control:invalid {
                    color: #888;
                }
            </style>

            <div class="col-xl-5 col-lg-10">
                <!-- Contact Wrapper -->
                <div class="axis-contact-wrapper" data-aos="fade-up" data-aos-duration="1800">
                    <h4>Send Us message</h4>
                    <form action="send-contact.php" method="POST">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <input type="text" class="form_control" placeholder="Full Name*" name="name" required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <input type="email" class="form_control" placeholder="Email Address*" name="email" required>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <input type="text" class="form_control" placeholder="Company Name*" name="cname" required>
                                </div>
                            </div>

                            <!-- Contact Number -->
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <input type="tel" class="form_control"
                                        placeholder="Contact Number*" name="phone"
                                        autocomplete="tel" required>
                                </div>
                            </div>


                            <!-- Select Service -->
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <select class="form_control" name="service" required>
                                        <option value="" selected disabled>Select Your Service*</option>
                                        <option value="Custom Software Development">Custom Software Development</option>
                                        <option value="Website Design & Development">Website Design & Development</option>
                                        <option value="Mobile App Development">Mobile App Development</option>
                                        <option value="AI & Machine Learning">AI & Machine Learning</option>
                                        <option value="Cloud Solutions">Cloud Solutions</option>
                                        <option value="Cybersecurity Solutions">Cybersecurity Solutions</option>
                                        <option value="IT Consulting & Managed Services">IT Consulting & Managed Services</option>
                                        <option value="Digital Transformation">Digital Transformation</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-lg-12">
                                <div class="form-group">
                                    <textarea name="message"
                                        placeholder="Tell Us About Your Project*"
                                        rows="5"
                                        class="form_control"
                                        required></textarea>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <button type="submit" class="theme-btn style-one">
                                        Send Inquiry <i class="far fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="contact-map-sec" data-aos="fade-up" data-aos-duration="1000">
    <!--=== Map Box ===-->
    <div class="map-box mt-5 mt-xl-0" data-aos="fade-up" data-aos-duration="1200">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3610.6611478137434!2d55.26079087608164!3d25.18091703235853!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f69ce658fbc5b%3A0x62ca80127bf7e0f6!2sChurchill%20Executive%20Towers!5e0!3m2!1sen!2sin!4v1797573269163!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
    </div>
</section>

<?php
include_once('elements/footer.php')
?>