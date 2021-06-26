<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('csa') }}/css/styles.css" />
    <link rel="stylesheet" href="{{ asset('csa') }}/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('csa') }}/css/font-awesome.min.css" />
    <script type="text/javascript" src="{{ asset('csa') }}/js/jquery.min.js"></script>
    <script type="text/javascript" src="{{ asset('csa') }}/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="{{ asset('csa') }}/js/calender.js"></script>
</head>

<body class="dashboard">
    <div class="wrapper">
        <header class="header">
            <div class="container">
                <div class="row">
                    <div class="left-logo-section col-sm-2"><a href="#"><img src="{{ asset('csa') }}/images/logo.png"
                                alt="" /></a></div>
                    <div class="mid-menu col-sm-8">
                        <div class="header-menu topnav " id="myTopnav">
                            <ul class="menu">
                                <li class="item active"><a href="#">Course</a></li>
                                <li class="item"><a href="#">Students</a></li>
                                <li class="item"><a href="#">Parents</a></li>
                                <li class="item"><a href="#">Resources</a></li>
                                <li class="item"><a href="#">contact</a></li>
                                <a href="javascript:void(0);" class="icon" onclick="myFunction()"><i class="fa fa-times"
                                        aria-hidden="true"></i></a>
                            </ul>
                            <a href="javascript:void(0);" class="icon" onclick="myFunction()"><i
                                    class="fa fa-bars"></i></a>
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
                    <div class="right-cart login-logout">
                        <div class="log-out">
                            <h4 class="login-out">Log Out</h4>
                        </div>
                        <div class="my-account">
                            <div class="account-icon" data-toggle="collapse" data-target="#account-box">
                                <img src="{{ asset('csa') }}/images/account-icon.png" alt="" />
                                <span>
                                    <p class="identity">Student</p>
                                    <h4 class="name">Tina</h4>
                                </span></div>
                            <div id="account-box" class="collapse">
                                <button type="button" class="btn btn-primary" data-toggle="collapse"
                                    data-target="#account-box"><i class="fa  fa-times" aria-hidden="true"></i></button>
                                <div class="modal-body">
                                    <ul>
                                        <li><a href="#">Profile</a></li>
                                        <li><a href="#">Settings</a></li>
                                        <li><a href="#">Help</a></li>
                                        <li><a href="#">Fevourites</a></li>
                                        <li><a href="#">Progress</a></li>
                                        <li><a href="#">Log Out</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <section class="bashboard-body">
            <div class="container">
                <div class="col-sm-12 top-links">
                    <ul>
                        <li class="item"><a href="#">Profile</a></li>
                        <li class="item"><a href="#">Progress</a></li>
                        <li class="item"><a href="#">Settings</a></li>
                        <li class="item"><a href="#">Help</a></li>
                    </ul>
                </div>
                <div class="dashboard-content col-sm-12">
                    <h1 class="title">Dashboard</h1>
                    <div class="row">
                        <div class="col-sm-8 left-content">
                            <div class="content-box">
                                <h3 class="title">My Courses</h3>
                                <ul class="course-list">
                                    <li class="item in-progress">
                                        <span class="course-code">Canadian History - Course Code: HIST628267</span>
                                        <span class="grade">Grade:11</span>
                                        <span class="progress active">In Progress</span>
                                    </li>
                                    <li class="item in-progress">
                                        <span class="course-code">Canadian History - Course Code: HIST628267</span>
                                        <span class="grade">Grade:11</span>
                                        <span class="progress">In Progress</span>
                                    </li>
                                    <li class="item">
                                        <span class="course-code">Canadian History - Course Code: HIST628267</span>
                                        <span class="grade">Grade:11</span>
                                        <span class="progress">In Progress</span>
                                    </li>
                                    <li class="item">
                                        <span class="course-code">Canadian History - Course Code: HIST628267</span>
                                        <span class="grade">Grade:11</span>
                                        <span class="progress">Completed</span>
                                    </li>
                                    <li class="item">
                                        <span class="course-code">Canadian History - Course Code: HIST628267</span>
                                        <span class="grade">Grade:11</span>
                                        <span class="progress">Completed</span>
                                    </li>
                                    <li class="item">
                                        <span class="course-code">Canadian History - Course Code: HIST628267</span>
                                        <span class="grade">Grade:11</span>
                                        <span class="progress">Completed</span>
                                    </li>
                                    <li class="item">
                                        <span class="course-code">Canadian History - Course Code: HIST628267</span>
                                        <span class="grade">Grade:11</span>
                                        <span class="progress">Completed</span>
                                    </li>
                                </ul>
                                <div class="section-link"><a href="#">view all my courses</a> <a href="#">Add a
                                        course</a></div>
                            </div>
                        </div>
                        <div class="col-sm-4 right-content">
                            <div class="content-box">
                                <div class="announcement">
                                    <div class="content-title collapsed" data-toggle="collapse"
                                        data-target="#announcement-box">Announcements</div>
                                    <div id="announcement-box" class="collapse popup-box">
                                        <div class="modal-body">
                                        </div>
                                    </div>
                                </div>
                                <div class="events">
                                    <div class="content-title collapsed active" data-toggle="collapse"
                                        data-target="#events-box">Upcoming Events</div>
                                    <div id="events-box" class="popup-box collapse show">
                                        <div class="modal-body">
                                            <ul class="event-details">
                                                <li class="item"><span class="date"><span class="month">Apr</span><span
                                                            class="year">19</span></span>
                                                    <p><span class="subject">Hist-5756</span><span
                                                            class="time">11:30PM</span><span class="exam">Take-Home
                                                            Final Exam - Due</span></p>
                                                </li>
                                                <li class="item"><span class="date"><span class="month">Apr</span><span
                                                            class="year">19</span></span>
                                                    <p><span class="subject">Hist-5756</span><span
                                                            class="time">11:30PM</span><span class="exam">Take-Home
                                                            Final Exam - Due</span></p>
                                                </li>
                                                <li class="item"><span class="date"><span class="month">Apr</span><span
                                                            class="year">19</span></span>
                                                    <p><span class="subject">Hist-5756</span><span
                                                            class="time">11:30PM</span><span class="exam">Take-Home
                                                            Final Exam - Due</span></p>
                                                </li>
                                            </ul>
                                            <div class="all-events"><a href="#" class="all-events">See all Events</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="calender">
                                    <div class="app">
                                        <div class="app__main">
                                            <div class="calendar">
                                                <div id="calendar"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="view-calendar"><a href="#" class="full-calendar">view full calendar</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

</body>

</html>
