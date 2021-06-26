<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <title>Canadian secondary academy</title>
    @include('csa.layout.cssJS')
</head>

<body>
    <div class="wrapper">
        <!--:- header -:--->
        @include('csa.layout.header')

        <section class="banner">
            <div class="container">
                <div class="col-sm-6 banner-left">
                    <h2>Shap your</h2>
                    <h2 class="title-2">future </h2>
                    <h2 class="title-3">with the</h2>
                    <span>
                        <h2>Shapping your <strong>tomorrow,</strong></h2>
                    </span>
                </div>
                <div class="col-sm-6 banner-right"><img src="{{ asset('csa') }}/images/Layer 1.png" alt="" /><img
                        class="img-2" src="{{ asset('csa') }}/images/logo-icon.png" alt="" /></div>
            </div>
        </section>
        <section class="body-section-1">
            <div class="container">
                <div class="col-sm-6 left-youtube">
                    <div class="video-section">
                        <iframe width="560" height="315" src="https://www.youtube.com/embed/MJZN700YS0o"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                    </div>
                </div>
                <div class="col-sm-6 right-text">
                    <h1 class="title">How it Work</h1>
                    <p class="sub-title">Education for everyone</p>
                    <p class="paragraph">
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been
                        the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley
                        of type and scrambled it to make a type specimen book. It has survived not only five centuries,
                        but also the leap into electronic typesetting, Lorem Ipsum is simply dummy text of the printing
                        and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the
                        1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen
                        book.
                    </p>
                    <button class="view-courses"> View Courses</button>
                </div>
            </div>
        </section>
        <section class="body-section-2">
            <div class="container">
                <div class="section-heading">
                    <img src="{{ asset('csa') }}/images/logo-icon.png" alt="" />
                    <h1>Why should you enrol <br />with the</h1>
                </div>
                <div class="content-box">
                    <div class="col-sm-4">
                        <div class="inner-content">
                            <h2 class="heading">Global<br /> education</h2>
                            <p class="inner-txt">Canada is recognized the world over for its excellence in education and
                                its academic achievements. As a result, CSA is in the unique position of being able to
                                encourage students to learn and flourish in a way that best suits them.</p>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="inner-content">
                            <h2 class="heading">Individualized<br /> Support</h2>
                            <p class="inner-txt">In addition to our cutting-edge program, designed to nurture student
                                growth and achievement, we provide private tutoring at no extra cost. With CSA, the
                                possibilities are limitless.</p>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="inner-content">
                            <h2 class="heading">Dedicated <br />Teaching</h2>
                            <p class="inner-txt">Our teachers are highly trained and bring an enriching, multi-faceted
                                style to the classroom. By instilling in students the courage to fulfill their dreams
                                and reach their highest potential, our OSSD certified instructors provide a stepping
                                stone to a better future. </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="grup-img-sec">
                        <img src="{{ asset('csa') }}/images/grup-img.png" alt="" /></div>
                </div>
                <div class="content-box">
                    <div class="col-sm-4">
                        <div class="inner-content">
                            <h2 class="heading">A Pathway into <br />Top-tier </h2>
                            <p class="inner-txt">CSA has a core focus on ensuring students are better prepared for
                                University and workforce entry and success around the globe. ESL pre-admission courses
                                are available.</p>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="inner-content">
                            <h2 class="heading">Fostering <br />Student</h2>
                            <p class="inner-txt">Ability placement, progress monitoring and flexible learning allow us
                                to place students in courses based on their level of competence, not just their age,
                                better positioning them for success.</p>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="inner-content">
                            <h2 class="heading">Ministry <br />Approved</h2>
                            <p class="inner-txt">CSA facilitates premium Canadian education and credible academic
                                qualifications to students in the comfort and safety of their own homes.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="body-section-3">
            <div class="container">
                <div class="section-heading">
                    <h1> What are students and parents <br />saying about CSA</h1>
                </div>
                <div class="row">
                    <div class="col-sm-4 box-1">
                        <div class="box-inner">
                            <p class="content-text">�I waited to completely finish the course to rate it. This was my
                                first approach to python, i am an excel and VBA user. The professor has an excellent way
                                to explain it and a lot or order and organization. I really recommend it.�</p>
                            <div class="client-details">
                                <img src="{{ asset('csa') }}/images/client-photo.png" alt="" />
                                <div class="name-detis">
                                    <h5 class="name">Henk Fortuin</h5>
                                    <p class="last-name">Founder of Crips</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 box-2">
                        <div class="box-inner">
                            <p class="content-text">�I waited to completely finish the course to rate it. This was my
                                first approach to python, i am an excel and VBA user. The professor has an excellent way
                                to explain it and a lot or order and organization. I really recommend it.�</p>
                            <div class="client-details">
                                <img src="{{ asset('csa') }}/images/client-photo.png" alt="" />
                                <div class="name-detis">
                                    <h5 class="name">Henk Fortuin</h5>
                                    <p class="last-name">Founder of Crips</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 box-3">
                        <div class="box-inner">
                            <p class="content-text">�I waited to completely finish the course to rate it. This was my
                                first approach to python, i am an excel and VBA user. The professor has an excellent way
                                to explain it and a lot or order and organization. I really recommend it.�</p>
                            <div class="client-details">
                                <img src="{{ asset('csa') }}/images/client-photo.png" alt="" />
                                <div class="name-detis">
                                    <h5 class="name">Henk Fortuin</h5>
                                    <p class="last-name">Founder of Crips</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="body-section-4">
            <div class="container">
                <div class="section-heading">
                    <h1>Preview of Our Courses</h1>
                </div>
                <div class="row">
                    <div class="product-slide">
                        <div class="col-sm-3 box-one">
                            <div class="box-inner">
                                <img src="{{ asset('csa') }}/images/box-img-1.jpg" alt="" />
                                <h2 class="title">Advanced Functions 101 </h2>
                                <p class="section-category">Mathematics</p>
                                <p class="box-text">This course explores Canadian history from the late 1700s to the
                                    1900s. This course has weekly quizzes, assignments, and includes a final exam. This
                                    course has weekly quizzes, assignments, and includes a final exam. </p>
                                <div class="review-sec">
                                    <span class="star"><img src="{{ asset('csa') }}/images/star.jpg" alt="" /></span>
                                    <span class="review">36 reviews</span>
                                </div>
                                <div class="price-sec">
                                    <span class="left-lern">Learn</span>
                                    <span class="right-proce">$229</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 box-two">
                            <div class="box-inner">
                                <img src="{{ asset('csa') }}/images/box-img-2.jpg" alt="" />
                                <h2 class="title">Canadian Geography </h2>
                                <p class="section-category">Geography</p>
                                <p class="box-text">This course explores Canadian history from the late 1700s to the
                                    1900s. This course has weekly quizzes, assignments, and includes a final exam. This
                                    course has weekly quizzes, assignments, and includes a final exam. </p>
                                <div class="review-sec">
                                    <span class="star"><img src="{{ asset('csa') }}/images/star.jpg" alt="" /></span>
                                    <span class="review">36 reviews</span>
                                </div>
                                <div class="price-sec">
                                    <span class="left-lern">Learn</span>
                                    <span class="right-proce">$229</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 box-three">
                            <div class="box-inner">
                                <img src="{{ asset('csa') }}/images/box-img-3.jpg" alt="" />
                                <h2 class="title">Chemistry 10ABH1 </h2>
                                <p class="section-category">Geography</p>
                                <p class="box-text">This course explores Canadian history from the late 1700s to the
                                    1900s. This course has weekly quizzes, assignments, and includes a final exam. This
                                    course has weekly quizzes, assignments, and includes a final exam. </p>
                                <div class="review-sec">
                                    <span class="star"><img src="{{ asset('csa') }}/images/star.jpg" alt="" /></span>
                                    <span class="review">36 reviews</span>
                                </div>
                                <div class="price-sec">
                                    <span class="left-lern">Learn</span>
                                    <span class="right-proce">$229</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 box-four">
                            <div class="box-inner">
                                <img src="{{ asset('csa') }}/images/box-img-4.jpg" alt="" />
                                <h2 class="title">Rhetoric and Literature </h2>
                                <p class="section-category">Geography</p>
                                <p class="box-text">This course explores Canadian history from the late 1700s to the
                                    1900s. This course has weekly quizzes, assignments, and includes a final exam. This
                                    course has weekly quizzes, assignments, and includes a final exam. </p>
                                <div class="review-sec">
                                    <span class="star"><img src="{{ asset('csa') }}/images/star.jpg" alt="" /></span>
                                    <span class="review">36 reviews</span>
                                </div>
                                <div class="price-sec">
                                    <span class="left-lern">Learn</span>
                                    <span class="right-proce">$229</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 button-section"><button class="courses">See all courses</button></div>
                </div>
            </div>
        </section>

        <section class="body-section-5">
            <div class="container">
                <div class="section-heading">
                    <h1>Frequently asked questions</h1>
                </div>
                <div class="col-sm-8 asked-questions">
                    <div id="accordion">
                        <div class="card">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne"
                                        aria-expanded="true" aria-controls="collapseOne">
                                        Student Accreditation and Exemptions
                                        <span class="icon"></span>
                                    </button>
                                </h5>
                            </div>

                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                data-parent="#accordion">
                                <div class="card-body">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis,
                                    mattis a est ut, maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur
                                    adipiscing elit. Phasellus erat turpis, mattis a est ut, maximus commodo mauris.
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse"
                                        data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Do you offer chat support?
                                        <span class="icon"></span>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                data-parent="#accordion">
                                <div class="card-body">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis,
                                    mattis a est ut, maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur
                                    adipiscing elit. Phasellus erat turpis, mattis a est ut, maximus commodo mauris.
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingThree">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse"
                                        data-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        Do you offer course refunds?
                                        <span class="icon"></span>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                                data-parent="#accordion">
                                <div class="card-body">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis,
                                    mattis a est ut, maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur
                                    adipiscing elit. Phasellus erat turpis, mattis a est ut, maximus commodo mauris.
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingFour">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse"
                                        data-target="#headingFour" aria-expanded="false" aria-controls="headingFour">
                                        Do you offer chat support?
                                        <span class="icon"></span>
                                    </button>
                                </h5>
                            </div>
                            <div id="headingFour" class="collapse" aria-labelledby="headingFour"
                                data-parent="#accordion">
                                <div class="card-body">
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis,
                                    mattis a est ut, maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur
                                    adipiscing elit. Phasellus erat turpis, mattis a est ut, maximus commodo mauris.
                                    Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="faq-utton-section">
                        <button class="all-faq">view all faq</button>
                    </div>
                </div>
            </div>
        </section>

        <section class="body-section-6">
            <div class="container">
                <div class="section-heading">
                    <h1 class="section-titile">Get started with CSA</h1>
                    <p class="sub-title">Shaping your <strong>tommorow,</strong> today!</p>
                    <button class="contact-councillor">Contact a counncillor</button>
                </div>
            </div>
        </section>

        <!---:- footer -:--->
        @include('csa.layout.footer')

        <script>
            $( document ).ready( function () {
                $( '.product-slide' ).slick( {
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    autoplay: false,
                    autoplaySpeed: 4500,
                    arrows: false,
                    dots: true,
                    pauseOnHover: false,
                    responsive: [ {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 2
                        }
                    }, {
                        breakpoint: 520,
                        settings: {
                            slidesToShow: 1
                        }
                    } ]
                } );
            } );


            var slideIndex = 1;
            showSlides( slideIndex );

            function plusSlides( n ) {
                showSlides( slideIndex += n );
            }

            function currentSlide( n ) {
                showSlides( slideIndex = n );
            }

            function showSlides( n ) {
                var i;
                var slides = document.getElementsByClassName( "mySlides" );
                var dots = document.getElementsByClassName( "demo" );
                var captionText = document.getElementById( "caption" );
                if ( n > slides.length ) {
                    slideIndex = 1
                }
                if ( n < 1 ) {
                    slideIndex = slides.length
                }
                for ( i = 0; i < slides.length; i++ ) {
                    slides[ i ].style.display = "none";
                }
                for ( i = 0; i < dots.length; i++ ) {
                    dots[ i ].className = dots[ i ].className.replace( " active", "" );
                }
                slides[ slideIndex - 1 ].style.display = "block";
                dots[ slideIndex - 1 ].className += " active";
                captionText.innerHTML = dots[ slideIndex - 1 ].alt;
            }

        </script>

    </div>
</body>

</html>
