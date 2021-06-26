<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Our courses</title>
    @include('csa.layout.cssJS')
</head>

<body class="courses-list">
    <div class="wrapper">
        <!--:- header -:--->
        @include('csa.layout.header')

        <section class="banner our-course-banner">
            <div class="container">
                <div class="col-sm-6 banner-left">
                    <h1>Our Courses</h1>
                </div>
                <div class="col-sm-6 banner-right"><img src="{{ asset('csa') }}/images/course-bnr-img.jpg" alt="" />
                </div>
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
        <section class="ontario">
            <div class="container">
                <div class="row">
                    <div class="col-sm-6 left-text">
                        <h1 class="section-title">Ontario Secondary <br />School</h1>
                        <h4 class="sub-title">Any piece of important text can go here. </h4>
                        <p class="content-txt">
                            1. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis, mattis a
                            est ut, maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </p>
                        <p class="content-txt">
                            2. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis, mattis a
                            est ut, maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </p>
                        <p class="content-txt">
                            3. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis, mattis a
                            est ut, maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </p>
                        <p class="content-txt">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis, mattis a est
                            ut, maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur adipiscing elit. 3.
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus erat turpis, mattis a est
                            ut, maximus commodo mauris. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </p>
                    </div>
                    <div class="col-sm-6 right-img"><img src="{{ asset('csa') }}/images/books.jpg" alt="" /></div>
                </div>
            </div>
        </section>

        <section class="explore-courses">
            <div class="container">
                <div class="section-heading col-sm-6">
                    <h1>Explore our courses </h1>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. hasellus erat turpis, mattis a est ut,
                        maximus commodo mauris.</p>
                </div>
                <div class="col-sm-4 select-box">
                    <form action="/action_page.php">
                        <select name="courses" id="courses">
                            <option value="Course or keyword">Course or keyword</option>
                            <option value="Course or keyword">Course or keyword</option>
                            <option value="Course or keyword">Course or keyword</option>
                            <option value="Course or keyword">Course or keyword</option>
                        </select>
                    </form>
                </div>
            </div>
        </section>

        <section class="course-area">
            <div class="container">
                <div class="row">
                    <div class="col-sm-3 left-side-bar">
                        <div class="content-box">
                            <h4>Grad</h4>
                            <form action="/action_page.php">
                                <div class="checkbox-container">
                                    <label class="checkbox-label" for="9">
                                        <input type="checkbox" id="9" name="9" value="grad9">
                                        <span class="checkbox-custom 9"></span></label>
                                    <div class="input-title">9</div>
                                </div>
                                <div class="checkbox-container">
                                    <label class="checkbox-label" for="10">
                                        <input type="checkbox" id="10" name="12" value="grad10">
                                        <span class="checkbox-custom 10"></span></label>
                                    <div class="input-title">10</div>
                                </div>
                                <div class="checkbox-container">
                                    <label class="checkbox-label" for="11">
                                        <input type="checkbox" id="11" name="12" value="grad11">
                                        <span class="checkbox-custom 11"></span></label>
                                    <div class="input-title">11</div>
                                </div>
                                <div class="checkbox-container">
                                    <label class="checkbox-label" for="12">
                                        <input type="checkbox" id="12" name="12" value="grad12">
                                        <span class="checkbox-custom 12"></span></label>
                                    <div class="input-title">12</div>
                                </div>
                            </form>
                        </div>
                        <div class="content-box">
                            <h4>Subject</h4>
                            <form action="/action_page.php">
                                <div class="checkbox-container">
                                    <label class="checkbox-label" for="arts">
                                        <input type="checkbox" id="arts" name="arts" value="subject-arts">
                                        <span class="checkbox-custom arts"></span></label>
                                    <div class="input-title">Arts</div>
                                </div>
                                <div class="checkbox-container">
                                    <label class="checkbox-label" for="bisuness">
                                        <input type="checkbox" id="bisuness" name="bisuness" value="subject-bisuness">
                                        <span class="checkbox-custom bisuness"></span></label>
                                    <div class="input-title">Bisuness</div>
                                </div>
                                <div class="checkbox-container">
                                    <label class="checkbox-label" for="english">
                                        <input type="checkbox" id="english" name="bisuness" value="subject-english">
                                        <span class="checkbox-custom english"></span></label>
                                    <div class="input-title">English</div>
                                </div>

                                <div class="checkbox-container">
                                    <label class="checkbox-label" for="mathemetics">
                                        <input type="checkbox" id="mathemetics" name="mathemetics"
                                            value="subject-mathemetics">
                                        <span class="checkbox-custom mathemetics"></span></label>
                                    <div class="input-title">Mathemetics</div>
                                </div>
                                <div class="checkbox-container">
                                    <label class="checkbox-label" for="science">
                                        <input type="checkbox" id="science" name="science" value="subject-science">
                                        <span class="checkbox-custom science"></span></label>
                                    <div class="input-title">Science</div>
                                </div>
                                <div class="checkbox-container">
                                    <label class="checkbox-label" for="history">
                                        <input type="checkbox" id="science" name="history" value="subject-history">
                                        <span class="checkbox-custom history"></span></label>
                                    <div class="input-title">History</div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-sm-9 right-sider-bar">
                        <div class="row">
                            <div class="col-sm-4 box-one">
                                <div class="box-inner">
                                    <img alt="" src="{{ asset('csa') }}/images/box-img-1.jpg">
                                    <h2 class="title">Advanced Functions 101 </h2>
                                    <p class="section-category">Mathematics</p>
                                    <p class="box-text">This course explores Canadian history from the late 1700s to the
                                        1900s. This course has weekly quizzes, assignments, and includes a final exam.
                                        This course has weekly quizzes, assignments, and includes a final exam. </p>
                                    <div class="review-sec">
                                        <span class="star"><img alt="" src="{{ asset('csa') }}/images/star.jpg"></span>
                                        <span class="review">36 reviews</span>
                                    </div>
                                    <div class="price-sec">
                                        <span class="left-lern">Learn</span>
                                        <span class="right-proce">$229</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 box-two">
                                <div class="box-inner">
                                    <img alt="" src="{{ asset('csa') }}/images/box-img-2.jpg">
                                    <h2 class="title">Canadian Geography </h2>
                                    <p class="section-category">Geography</p>
                                    <p class="box-text">This course explores Canadian history from the late 1700s to the
                                        1900s. This course has weekly quizzes, assignments, and includes a final exam.
                                        This course has weekly quizzes, assignments, and includes a final exam. </p>
                                    <div class="review-sec">
                                        <span class="star"><img alt="" src="{{ asset('csa') }}/images/star.jpg"></span>
                                        <span class="review">36 reviews</span>
                                    </div>
                                    <div class="price-sec">
                                        <span class="left-lern">Learn</span>
                                        <span class="right-proce">$229</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 box-three">
                                <div class="box-inner">
                                    <img alt="" src="{{ asset('csa') }}/images/box-img-3.jpg">
                                    <h2 class="title">Chemistry 10ABH1 </h2>
                                    <p class="section-category">Geography</p>
                                    <p class="box-text">This course explores Canadian history from the late 1700s to the
                                        1900s. This course has weekly quizzes, assignments, and includes a final exam.
                                        This course has weekly quizzes, assignments, and includes a final exam. </p>
                                    <div class="review-sec">
                                        <span class="star"><img alt="" src="{{ asset('csa') }}/images/star.jpg"></span>
                                        <span class="review">36 reviews</span>
                                    </div>
                                    <div class="price-sec">
                                        <span class="left-lern">Learn</span>
                                        <span class="right-proce">$229</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 box-one">
                                <div class="box-inner">
                                    <img alt="" src="{{ asset('csa') }}/images/box-img-1.jpg">
                                    <h2 class="title">Advanced Functions 101 </h2>
                                    <p class="section-category">Mathematics</p>
                                    <p class="box-text">This course explores Canadian history from the late 1700s to the
                                        1900s. This course has weekly quizzes, assignments, and includes a final exam.
                                        This course has weekly quizzes, assignments, and includes a final exam. </p>
                                    <div class="review-sec">
                                        <span class="star"><img alt="" src="{{ asset('csa') }}/images/star.jpg"></span>
                                        <span class="review">36 reviews</span>
                                    </div>
                                    <div class="price-sec">
                                        <span class="left-lern">Learn</span>
                                        <span class="right-proce">$229</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 box-two">
                                <div class="box-inner">
                                    <img alt="" src="{{ asset('csa') }}/images/box-img-2.jpg">
                                    <h2 class="title">Canadian Geography </h2>
                                    <p class="section-category">Geography</p>
                                    <p class="box-text">This course explores Canadian history from the late 1700s to the
                                        1900s. This course has weekly quizzes, assignments, and includes a final exam.
                                        This course has weekly quizzes, assignments, and includes a final exam. </p>
                                    <div class="review-sec">
                                        <span class="star"><img alt="" src="{{ asset('csa') }}/images/star.jpg"></span>
                                        <span class="review">36 reviews</span>
                                    </div>
                                    <div class="price-sec">
                                        <span class="left-lern">Learn</span>
                                        <span class="right-proce">$229</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 box-three">
                                <div class="box-inner">
                                    <img alt="" src="{{ asset('csa') }}/images/box-img-3.jpg">
                                    <h2 class="title">Chemistry 10ABH1 </h2>
                                    <p class="section-category">Geography</p>
                                    <p class="box-text">This course explores Canadian history from the late 1700s to the
                                        1900s. This course has weekly quizzes, assignments, and includes a final exam.
                                        This course has weekly quizzes, assignments, and includes a final exam. </p>
                                    <div class="review-sec">
                                        <span class="star"><img alt="" src="{{ asset('csa') }}/images/star.jpg"></span>
                                        <span class="review">36 reviews</span>
                                    </div>
                                    <div class="price-sec">
                                        <span class="left-lern">Learn</span>
                                        <span class="right-proce">$229</span>
                                    </div>
                                </div>
                            </div>
                            <div class="button-sec"><button class="more-courses">Load More Courses</button></div>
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

    </div>
</body>

</html>
