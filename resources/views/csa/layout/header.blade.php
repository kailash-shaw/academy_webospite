<header class="header">
    <div class="container">
        <div class="left-logo-section"><a href="{{ route('home') }}"><img src="{{ asset('csa') }}/images/logo.png"
                    alt="" /></a>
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
                <button type="button" class="btn btn-primary" data-toggle="collapse" data-target="#cart-box"><img
                        src="{{ asset('csa') }}/images/cart-icon.jpg" alt="" /></button>
                <div id="cart-box" class="collapse">
                    <button type="button" class="btn btn-primary" data-toggle="collapse" data-target="#cart-box"><i
                            class="fa  fa-times" aria-hidden="true"></i></button>
                    <div class="modal-body"></div>
                </div>
            </div>
            <div class="log-in">
                <button class="login-btn" onclick="location.href = '{{ route('login') }}';">Login</button>
            </div>
        </div>
    </div>
</header>
