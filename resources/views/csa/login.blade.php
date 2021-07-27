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
                    <h1 class="title">Welcome back!</h1>


                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>

                    @elseif(Session::has('msg'))
                    <div class="alert alert-{{ Session::has('type')?Session::get('type'):'' }}">
                        {{ Session::get('msg') }}
                    </div>
                    @endif



                    <form name="" action="{{ route('login') }}" class="login-form" method="post">
                        @csrf
                        <div class="form-group">
                            <input type="text" required="" class="form-control" placeholder="Email" name="email"
                                value="{{ old('email') }}">
                            @error('email')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <input type="password" required="" class="form-control" placeholder="Password"
                                name="password">
                            @error('password')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <a href="{{ route('forgotPassword') }}" class="forgot-password">Forgot Password?</a>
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
