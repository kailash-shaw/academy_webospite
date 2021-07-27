<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login</title>
    @include('csa.layout.cssJS')
</head>

<body class="login-page">
    <div class="wrapper">
        @include('csa.layout.header')




        <section class="login-body">
            <div class="container">
                <div class="col-sm-4 body-form">
                    <div class="head-logo"><img src="{{ asset('csa') }}/images/logo-icon.png" alt="" /></div>
                    <h1 class="title">Forgot Password</h1>
                    <form name="" action="{{ route('login') }}" class="login-form" method="post">
                        @csrf
                        <div class="form-group">
                            <input type="user-name" required="" class="form-control" placeholder="Email">
                        </div>
                        <div class="sec-btn"><button class="log-in">Submit</button></div>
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
