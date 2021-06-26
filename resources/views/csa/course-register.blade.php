<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('csa') }}/css/styles.css" />
    <link rel="stylesheet" href="{{ asset('csa') }}/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('csa') }}/css/font-awesome.min.css" />
    <script type="text/javascript" src="{{ asset('csa') }}/js/jquery.min.js"></script>
    <script type="text/javascript" src="{{ asset('csa') }}/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="{{ asset('csa') }}/js/slick.js"></script>
</head>

<body class="course-details course-added">
    <div class="wrapper">
        <header class="header">
            <div class="container">
                <div class="left-logo-section"><a href="#"><img src="{{ asset('csa') }}/images/logo.png" alt="" /></a>
                </div>
                <div class="mid-menu">
                    <div class="topnav" id="myTopnav">
                        <a href="javascript:void(0);" class="icon" onclick="myFunction()"><img class="menu"
                                src="{{ asset('csa') }}/images/menu.png" alt="" /></a>
                        <div class="mobile-menu">
                            <ul class="menu">
                                <li class="item active"><a href="#">Course</a></li>
                                <li class="item"><a href="#">Students</a></li>
                                <li class="item"><a href="#">Parents</a></li>
                                <li class="item"><a href="#">Resources</a></li>
                                <li class="item"><a href="#">contact</a></li>
                                <li class="login"><a href="#">Login</a></li>
                                <li class="signin"><a href="#">Signin</a></li>
                            </ul>
                        </div>
                    </div>
                    <script>
                        function myFunction() {
                            var x = document.getElementById( "myTopnav" );
                            if ( x.className === "topnav" ) {
                                x.className += " responsive";
                            } else {
                                x.className = "topnav";
                            }
                        }

                    </script>
                </div>
                <div class="right-cart">
                    <div class="my-cart">
                        <button type="button" class="btn btn-primary" data-toggle="collapse"
                            data-target="#cart-box"><img src="{{ asset('csa') }}/images/cart-icon.jpg"
                                alt="" /></button>
                        <div id="cart-box" class="collapse">
                            <button type="button" class="btn btn-primary" data-toggle="collapse"
                                data-target="#cart-box"><i class="fa  fa-times" aria-hidden="true"></i></button>
                            <div class="modal-body"></div>
                        </div>
                    </div>
                    <div class="log-in">
                        <button class="login-btn">Login</button>
                    </div>
                </div>
            </div>
        </header>
        <section class="registration-form-sec">
            <div class="container">
                <div class="section-heading">
                    <h1 class="section-titile">Registration Form</h1>
                    <p class="sub-txt">Fill out this form before you start your course selection. </p>
                </div>
                <div class="col-sm-12 from-box">
                    <form action="/action_page.php">
                        <div class="box-row enrol-sec">
                            <h4 class="section-label">Enrol as</h4>
                            <div class="checkbox-container">
                                <label for="full-Time" class="checkbox-label">
                                    <input type="checkbox" value="full-Time" name="full-Time" id="full-Time">
                                    <span class="checkbox-custom"></span>
                                </label>
                                <div class="input-title">Full Time Student</div>
                            </div>
                            <div class="checkbox-container">
                                <label for="part-Time" class="checkbox-label">
                                    <input type="checkbox" value="part-Time" name="part-Time" id="part-Time">
                                    <span class="checkbox-custom"></span>
                                </label>
                                <div class="input-title">part-Time Student</div>
                            </div>
                        </div>

                        <div class="box-row personal-details">
                            <h4 class="section-label">Personal Detials</h4>
                            <div class="inner-box">
                                <div class="form-group">
                                    <input type="first-name" required="" class="form-control"
                                        placeholder="Student�s First Name">
                                </div>
                                <div class="form-group">
                                    <input type="last-name" required="" class="form-control"
                                        placeholder="Student�s Last Name">
                                </div>
                                <div class="form-group">
                                    <input type="preferred-name" required="" class="form-control"
                                        placeholder="Students Preferred Name (Optional)">
                                </div>
                                <div class="form-group">
                                    <input type="middle-name" required="" class="form-control"
                                        placeholder="Students Middle Name (Optional)">
                                </div>
                                <div class="form-group">
                                    <select name="gender" id="gender">
                                        <option disabled selected>Gender</option>
                                        <option value="female">Male</option>
                                        <option value="male">Female</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <input type="date" class="form-control" required="" max="2030-12-31"
                                        min="1997-01-01" value="" placeholder="Month/Day/Year" name="begin">
                                </div>
                            </div>
                        </div>

                        <div class="box-row contact-details">
                            <h4 class="section-label">Contact Detials</h4>
                            <div class="inner-box">
                                <div class="form-group">
                                    <input type="email" required="" placeholder="Email" class="form-control" name="">
                                </div>
                                <div class="form-group">
                                    <input type="text" required="" placeholder="Phone" class="form-control" name="">
                                </div>
                                <div class="form-group">
                                    <input type="email" required="" placeholder="Confirm Email" class="form-control"
                                        name="">
                                </div>
                            </div>
                        </div>

                        <div class="box-row address-details">
                            <h4 class="section-label">Address Detials</h4>
                            <div class="inner-box">
                                <div class="form-group">
                                    <input type="text" required="" placeholder="Address Line 1" class="form-control"
                                        name="">
                                </div>
                                <div class="form-group">
                                    <input type="text" required="" placeholder="City" class="form-control" name="">
                                </div>
                                <div class="form-group">
                                    <input type="text" required="" placeholder="State/Province/Reegion"
                                        class="form-control" name="">
                                </div>
                                <div class="form-group">
                                    <select id="country" name="country">
                                        <option>select country</option>
                                        <option value="AF">Afghanistan</option>
                                        <option value="AX">Aland Islands</option>
                                        <option value="AL">Albania</option>
                                        <option value="DZ">Algeria</option>
                                        <option value="AS">American Samoa</option>
                                        <option value="AD">Andorra</option>
                                        <option value="AO">Angola</option>
                                        <option value="AI">Anguilla</option>
                                        <option value="AQ">Antarctica</option>
                                        <option value="AG">Antigua and Barbuda</option>
                                        <option value="AR">Argentina</option>
                                        <option value="AM">Armenia</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <input type="text" required="" placeholder="Postal Code" class="form-control"
                                        name="">
                                </div>

                            </div>
                        </div>

                        <div class="box-row guardian-details">
                            <h4 class="section-label">Guardian Information</h4>
                            <div class="inner-box">
                                <div class="form-group">
                                    <input type="text" required="" placeholder="Parent/Guardian�s First Name"
                                        class="form-control" name="">
                                </div>
                                <div class="form-group">
                                    <input type="text" required="" placeholder="Parent/Guardian�s Last Name"
                                        class="form-control" name="">
                                </div>
                                <div class="form-group">
                                    <input type="text" required="" placeholder="Parent/Guardian�s Email"
                                        class="form-control" name="">
                                </div>
                                <div class="form-group">
                                    <input type="text" required="" placeholder="Parent/Guardian�s Phone Number"
                                        class="form-control" name="">
                                </div>

                            </div>
                        </div>


                        <div class="box-row referred-details">
                            <div class="here-about">
                                <h4 class="section-label">How did you hear about us?</h4>
                                <div class="checkbox-sec">
                                    <div class="checkbox-container">
                                        <label for="social-media" class="checkbox-label">
                                            <input type="checkbox" value="social-media" name="social-media"
                                                id="social-media">
                                            <span class="checkbox-custom"></span>
                                        </label>
                                        <div class="input-title">Social Media</div>
                                    </div>
                                    <div class="checkbox-container">
                                        <label for="internet-search" class="checkbox-label">
                                            <input type="checkbox" value="internet-search" name="internet-search"
                                                id="internet-search">
                                            <span class="checkbox-custom"></span>
                                        </label>
                                        <div class="input-title">Internet Search</div>
                                    </div>
                                    <div class="checkbox-container">
                                        <label for="friends-family" class="checkbox-label">
                                            <input type="checkbox" value="friends-family" name="friends-family"
                                                id="friends-family">
                                            <span class="checkbox-custom"></span>
                                        </label>
                                        <div class="input-title">Friends/Family</div>
                                    </div>
                                    <div class="checkbox-container">
                                        <label for="guidance-counsellor" class="checkbox-label">
                                            <input type="checkbox" value="guidance-counsellor"
                                                name="guidance-counsellor" id="guidance-counsellor">
                                            <span class="checkbox-custom"></span>
                                        </label>
                                        <div class="input-title">Guidance Counsellor</div>
                                    </div>

                                    <div class="checkbox-container">
                                        <label for="radio-advertisement" class="checkbox-label">
                                            <input type="checkbox" value="radio-advertisement"
                                                name="radio-advertisement" id="radio-advertisement">
                                            <span class="checkbox-custom"></span>
                                        </label>
                                        <div class="input-title">Radio Advertisement </div>
                                    </div>
                                    <div class="checkbox-container">
                                        <label for="ovs-student" class="checkbox-label">
                                            <input type="checkbox" value="ovs-student" name="ovs-student"
                                                id="ovs-student">
                                            <span class="checkbox-custom"></span>
                                        </label>
                                        <div class="input-title">Already an OVS Student</div>
                                    </div>
                                    <div class="checkbox-container">
                                        <label for="tv-advertisement" class="checkbox-label">
                                            <input type="checkbox" value="tv-advertisement" name="tv-advertisement"
                                                id="tv-advertisement">
                                            <span class="checkbox-custom"></span>
                                        </label>
                                        <div class="input-title">TV Advertisement</div>
                                    </div>
                                    <div class="checkbox-container">
                                        <label for="referral" class="checkbox-label">
                                            <input type="checkbox" value="referral" name="referral" id="referral">
                                            <span class="checkbox-custom"></span>
                                        </label>
                                        <div class="input-title">Referral</div>
                                    </div>
                                </div>
                            </div>

                            <h4 class="section-label">Referred by (Enter any of the following: </h4>
                            <div class="inner-box">
                                <div class="form-group">
                                    <input type="text" required="" placeholder="Full Name" class="form-control" name="">
                                </div>
                                <div class="form-group">
                                    <input type="text" required="" placeholder="Email" class="form-control" name="">
                                </div>
                                <div class="form-group">
                                    <input type="text" required="" placeholder="Phone" class="form-control" name="">
                                </div>
                            </div>
                        </div>
                        <div class="box-row sec-aggree col-sm-8">
                            <div class="checkbox-container">
                                <label for="aggree" class="checkbox-label">
                                    <input type="checkbox" value="aggree" name="aggree" id="aggree">
                                    <span class="checkbox-custom"></span>
                                </label>
                                <div class="input-title">I agree to the Terms of Use and Code of Conduct. I affirm that
                                    th einformation provided is true and supportable and that I meet the academix
                                    requirements for any course(s) I will request. </div>
                            </div>
                            <div class="sec-payment-btn"><button class="continue-payment">Continue Payment</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</body>

</html>
