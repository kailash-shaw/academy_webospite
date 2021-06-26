<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('csa') }}/css/styles.css" />
    <link rel="stylesheet" href="{{ asset('csa') }}/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('csa') }}/css/font-awesome.min.css" />
    <script type="text/javascript" src="{{ asset('csa') }}/js/jquery.min.js"></script>
    <script type="text/javascript" src="{{ asset('csa') }}/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="{{ asset('csa') }}/js/slick.js"></script>
</head>

<body class="login-page">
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
        <section class="login-body">
            <div class="container">
                <div class="col-sm-4 body-form">
                    <div class="head-logo"><img src="{{ asset('csa') }}/images/logo-icon.png" alt="" /></div>
                    <h1 class="title">Welcome back!</h1>
                    <form name="" action="/action_page.php" class="login-form">
                        <div class="form-group">
                            <input type="user-name" required="" class="form-control" placeholder="Email">
                        </div>
                        <div class="form-group">
                            <input type="password" required="" class="form-control" placeholder="Password">
                        </div>
                        <a href="#" class="forgot-password">Forgot Password?</a>
                        <div class="sec-btn"><button class="log-in">Log In</button></div>
                        <div class="sec-signup">
                            <p class="txt">Don�t have an account?<a href="{{ route('createAccount') }}"
                                    class="signup">Sign
                                    Up</a></p>
                        </div>
                    </form>
                </div>
            </div>

        </section>
    </div>

</body>

</html>
