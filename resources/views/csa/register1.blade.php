<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register1</title>
    @include('csa.layout.cssJS')
</head>

<body class="ragister-1-page">
    <div class="wrapper">
        @include('csa.layout.header')
        <section class="register1">
            <div class="container">
                <div class="col-sm-4 body-register">
                    <h1 class="title">Create your free acount as a </h1>
                    <div class="image-box">
                        <a href="{{ route('stuudentSignup') }}" class="box-inner"><img
                                src="{{ asset('csa') }}/images/register-male.png" alt="" />
                            <p class="text">Students</p>
                        </a>
                        <a href="{{ route('parentSignup') }}" class="box-inner right"><img
                                src="{{ asset('csa') }}/images/register-female.png" alt="" />
                            <p class="text">Parent</p>
                        </a>
                    </div>
                </div>
            </div>

        </section>
    </div>

</body>

</html>
