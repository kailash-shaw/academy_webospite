<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Summary</title>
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
        <section class="added-summary">
            <div class="container">
                <div class="row">
                    <div class="col-sm-7 bag">
                        <div class="section-heading">
                            <h1 class="section-titile">Bag</h1>
                        </div>
                        <div class="bag-inner">
                            <div class="bag-content">
                                <div class="item">
                                    <div class="image"><img src="{{ asset('csa') }}/images/box-img-12.png" alt="" />
                                    </div>
                                    <div class="name-details">
                                        <h3 class="name"><a href="#">Course name</a></h3>
                                        <h6 class="sku">Grade X</h6>
                                        <p class="description">Some other information that you might want to show users
                                            before they pay </p>
                                        <a href="#" class="remove">Remove</a>
                                    </div>
                                    <div class="price-box"><span class="price">$109.00</span></div>
                                </div>
                                <div class="item">
                                    <div class="image"><img src="{{ asset('csa') }}/images/box-img-12.png" alt="" />
                                    </div>
                                    <div class="name-details">
                                        <h3 class="name"><a href="#">Course name</a></h3>
                                        <h6 class="sku">Grade X</h6>
                                        <p class="description">Some other information that you might want to show users
                                            before they pay </p>
                                        <a href="#" class="remove">Remove</a>
                                    </div>
                                    <div class="price-box"><span class="price">$109.00</span></div>
                                </div>
                                <div class="item">
                                    <div class="image"><img src="{{ asset('csa') }}/images/box-img-12.png" alt="" />
                                    </div>
                                    <div class="name-details">
                                        <h3 class="name"><a href="#">Course name</a></h3>
                                        <h6 class="sku">Grade X</h6>
                                        <p class="description">Some other information that you might want to show users
                                            before they pay </p>
                                        <a href="#" class="remove">Remove</a>
                                    </div>
                                    <div class="price-box"><span class="price">$109.00</span></div>
                                </div>
                                <div class="item">
                                    <div class="image"><img src="{{ asset('csa') }}/images/box-img-12.png" alt="" />
                                    </div>
                                    <div class="name-details">
                                        <h3 class="name"><a href="#">Course name</a></h3>
                                        <h6 class="sku">Grade X</h6>
                                        <p class="description">Some other information that you might want to show users
                                            before they pay </p>
                                        <a href="#" class="remove">Remove</a>
                                    </div>
                                    <div class="price-box"><span class="price">$109.00</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-5 summary">
                        <div class="section-heading">
                            <h1 class="section-titile">Summary</h1>
                        </div>
                        <div class="summary-inner">
                            <table class="summary-total">
                                <tr class="sub-total">
                                    <th>Sub Total</th>
                                    <td>$317.00</td>
                                </tr>
                                <tr class="sels-tax">
                                    <th>Sels Tax (13%)</th>
                                    <td>$20.54</td>
                                </tr>
                                <tr>
                                    <th></th>
                                    <td></td>
                                </tr>
                                <tr>
                                    <th></th>
                                    <td></td>
                                </tr>
                                <tr class="grand-total">
                                    <th>Total</th>
                                    <td>358.28</td>
                                </tr>
                            </table>
                            <div class="payment-btn"><a class="payment-continue" href="#">Continue To Payment</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>

</html>
