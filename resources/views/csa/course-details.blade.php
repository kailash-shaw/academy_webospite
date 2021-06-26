<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Course Details</title>
    @include('csa.layout.cssJS')
</head>

<body class="course-details">
    <div class="wrapper">
        <!--:- header -:--->
        @include('csa.layout.header')


        <section class="banner course-details-banner">
            <div class="container">
                <div class="col-sm-6 banner-right"><img src="{{ asset('csa') }}/images/box-img-12.png" alt="" /></div>
                <div class="col-sm-6 banner-left">
                    <button class="science">Science</button>
                    <h1>Lorem Ipsum 101</h1>
                    <p>Learn how to design experiences users love. Uncover the secrets of businesses able to keep users
                        coming back. (Brief description)</p>
                    <table class="product-details">
                        <tr>
                            <th>Grade:</th>
                            <td>11</td>
                        </tr>
                        <tr>
                            <th>Type:</th>
                            <td>University /College</td>
                        </tr>
                        <tr>
                            <th>Prerequisite:</th>
                            <td><a href="#">AW87YD</a> (Visual Art), <a href="#">HA87H2</a> (Photography) </td>
                        </tr>
                        <tr>
                            <th>Course Cost</th>
                            <td>$299.00</td>
                        </tr>
                    </table>
                    <div class="cart-button-sec">
                        <a href="#" class="cart">add to cart</a> <a href="#" class="fevourites">add to fevourites</a>
                    </div>
                </div>
            </div>
        </section>
        <section class="cse-dtl-body-section">
            <div class="container">
                <div class="row">
                    <div class="col-sm-6 left-content">
                        <div class="inner-content">
                            <h1 class="title">Course Description</h1>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis, mattis a
                                est ut, maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                Phasellus erat turpis, mattis a est ut, maximus commodo mauris. Lorem ipsum dolor sit
                                amet, consectetur adipiscing elit. Phasellus erat turpis, mattis a est ut, maximus
                                commodo mauris. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat
                                turpis, mattis a est ut, maximus commodo mauris.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6 right-content">
                        <div class="inner-content">
                            <h1 class="title">Course Outline</h1>
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis, mattis a
                                est ut, maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                                Phasellus erat turpis, mattis a est ut, maximus commodo mauris. Lorem ipsum dolor sit
                                amet, consectetur adipiscing elit. Phasellus erat turpis, mattis a est ut, maximus
                                commodo mauris. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat
                                turpis, mattis a est ut, maximus commodo mauris. </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="assesment-evalution">
            <div class="container">
                <div class="col-sm-8">
                    <h1 class="title">Assessment & Evaluation</h1>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis, mattis a est ut,
                        maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat
                        turpis, mattis a est ut, maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur
                        adipiscing elit. Phasellus erat turpis, mattis a est ut, maximus commodo mauris. Lorem ipsum
                        dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis, mattis a est ut, maximus
                        commodo mauris. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis,
                        mattis a est ut, maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur adipiscing
                        elit. Phasellus erat turpis, mattis a est ut, maximus commodo mauris. </p>
                </div>
            </div>
        </section>

        <section class="learn">
            <div class="container">
                <div class="section-heading">
                    <h1 class="section-titile">What you'll learn</h1>
                </div>
                <div class="row">
                    <div class="col-sm-4">
                        <p><i class="fa fa-check" aria-hidden="true"></i>Students will learn the common design patterns
                            of habit-forming products. </p>
                    </div>
                    <div class="col-sm-4">
                        <p><i class="fa fa-check" aria-hidden="true"></i>Students will learn the common design patterns
                            of habit-forming products.</p>
                    </div>
                    <div class="col-sm-4">
                        <p><i class="fa fa-check" aria-hidden="true"></i>Students will learn the common design patterns
                            of habit-forming products. </p>
                    </div>
                    <div class="col-sm-4">
                        <p><i class="fa fa-check" aria-hidden="true"></i>In depth look at the psychology behind what
                            drives users behaviour and how to build products to cater to humans needs. </p>
                    </div>
                    <div class="col-sm-4">
                        <p><i class="fa fa-check" aria-hidden="true"></i>In depth look at the psychology behind what
                            drives users behaviour and how to build products to cater to humans needs. </p>
                    </div>
                    <div class="col-sm-4">
                        <p><i class="fa fa-check" aria-hidden="true"></i>In depth look at the psychology behind what
                            drives users behaviour and how to build products to cater to humans needs. </p>
                    </div>
                    <div class="col-sm-12 cart-button"><a href="#">Add to cart</a></div>
                </div>
            </div>
        </section>

        <section class="related-courses">
            <div class="container">
                <div class="section-heading">
                    <h1 class="section-titile">Other Related Courses</h1>
                </div>
                <div class="row">
                    <div class="product-slide">
                        <div class="col-sm-3">
                            <div class="box-inner">
                                <img src="{{ asset('csa') }}/images/box-img-1.jpg" alt="">
                                <h2 class="title">Advanced Functions 101 </h2>
                                <p class="section-category active">Mathematics</p>
                                <p class="box-text">This course explores Canadian history from the late 1700s to the
                                    1900s. This course has weekly quizzes, assignments, and includes a final exam. This
                                    course has weekly quizzes, assignments, and includes a final exam. </p>
                                <div class="review-sec">
                                    <span class="star"><img src="{{ asset('csa') }}/images/star.jpg" alt=""></span>
                                    <span class="review">36 reviews</span>
                                </div>
                                <div class="price-sec">
                                    <span class="left-lern"><a href="#">Learn more</a></span>
                                    <span class="right-proce">$229</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 box-two">
                            <div class="box-inner">
                                <img alt="" src="{{ asset('csa') }}/images/box-img-2.jpg">
                                <h2 class="title">Canadian Geography </h2>
                                <p class="section-category">Geography</p>
                                <p class="box-text">This course explores Canadian history from the late 1700s to the
                                    1900s. This course has weekly quizzes, assignments, and includes a final exam. This
                                    course has weekly quizzes, assignments, and includes a final exam. </p>
                                <div class="review-sec">
                                    <span class="star"><img alt="" src="{{ asset('csa') }}/images/star.jpg"></span>
                                    <span class="review">36 reviews</span>
                                </div>
                                <div class="price-sec">
                                    <span class="left-lern"><a href="#">Learn more</a></span>
                                    <span class="right-proce">$229</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 box-three">
                            <div class="box-inner">
                                <img alt="" src="{{ asset('csa') }}/images/box-img-3.jpg">
                                <h2 class="title">Chemistry 10ABH1 </h2>
                                <p class="section-category">Geography</p>
                                <p class="box-text">This course explores Canadian history from the late 1700s to the
                                    1900s. This course has weekly quizzes, assignments, and includes a final exam. This
                                    course has weekly quizzes, assignments, and includes a final exam. </p>
                                <div class="review-sec">
                                    <span class="star"><img alt="" src="{{ asset('csa') }}/images/star.jpg"></span>
                                    <span class="review">36 reviews</span>
                                </div>
                                <div class="price-sec">
                                    <span class="left-lern"><a href="#">Learn more</a></span>
                                    <span class="right-proce">$229</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-3 box-three">
                            <div class="box-inner">
                                <img alt="" src="{{ asset('csa') }}/images/box-img-4.png">
                                <h2 class="title">Rhetoric and Literature</h2>
                                <p class="section-category">Geography</p>
                                <p class="box-text">This course explores Canadian history from the late 1700s to the
                                    1900s. This course has weekly quizzes, assignments, and includes a final exam. This
                                    course has weekly quizzes, assignments, and includes a final exam. </p>
                                <div class="review-sec">
                                    <span class="star"><img alt="" src="{{ asset('csa') }}/images/star.jpg"></span>
                                    <span class="review">36 reviews</span>
                                </div>
                                <div class="price-sec">
                                    <span class="left-lern"><a href="#">Learn more</a></span>
                                    <span class="right-proce">$229</span>
                                </div>
                            </div>
                        </div>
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
