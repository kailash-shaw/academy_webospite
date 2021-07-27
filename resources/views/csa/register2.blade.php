<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register2</title>
    @include('csa.layout.cssJS')
</head>

<body class="ragister-2-page">
    <div class="wrapper">
        @include('csa.layout.header')

        <section class="signup-body">
            <div class="container">
                <div class="col-sm-4 body-form">
                    <h1 class="title">Get Started with CSA</h1>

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

                    <form action="{{ $url }}" class="signup-form" method="post">
                        @csrf
                        {!! Form::hidden('user_type', $user_type, []) !!}

                        <div class="form-group">
                            <input type="text" name="first_name" value="{{ old('first_name') }}" required=""
                                class="form-control" placeholder="First Name">
                            @error('first_name')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <input type="text" name="last_name" value="{{ old('last_name') }}" required=""
                                class="form-control" placeholder="Last name">
                            @error('last_name')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" value="{{ old('email') }}" required="" class="form-control"
                                placeholder="Email">
                            @error('email')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <input type="password" name="password" value="{{ old('password') }}" required=""
                                class="form-control" placeholder="Password">
                            <label>Please choose a password that is at least 8 characters </label>

                            @error('password')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <select name="country_id" id="country" {{ old('country_id') }}>
                                <option value='0'>I live In</option>
                                @foreach ($country as $item)
                                <option value="{{ $item->id }}">{{ ucfirst($item->name) }}</option>
                                @endforeach
                            </select>

                        </div>
                        <div class="checkbox-container">
                            <label class="checkbox-label" for="helpful">
                                {{-- <input type="checkbox" id="helpful" name="helpful" value="1"> --}}
                                {!! Form::checkbox('helpful', 1, false, ['id'=>'helpful']) !!}
                                <span class="checkbox-custom"></span></label>
                            <div class="input-title">Send me helpful news and account information </div>
                        </div>
                        <div class="sec-btn"><button class="signup">Signup</button></div>
                        <div class="sec-login">
                            <p class="txt">Already have an account</p><a href="{{ route('login') }}"
                                class="log-in">Login</a>
                        </div>
                    </form>
                    <p class="btm-txt">By signing up, you agree to the Canadian Secondary <a href="#">Academy�s
                            Terms</a> of Use and <a href="#">Privacy Policy </a></p>
                </div>
            </div>

        </section>

    </div>

</body>

</html>
