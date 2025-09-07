<?php

class UserLogin
{
    public function showLoginForm()
    {
        include('head.php');
        ?>
<style>
html {
    height: 100%;
  }
  body {
    background-image: url("../uploads/school.jpg");
    background-size: cover;
    background-repeat: no-repeat;
    margin:0;
    padding:0;
    font-family: sans-serif;
    backdrop-filter: blur(5px);

  }
  button[type="submit"] {
    border: none;
    background: none;
}
  
  .login-box {
    position: absolute;
    top: 35%;
    left: 50%;
    width: 400px;
    padding: 40px;
    transform: translate(-50%, -50%);
    box-sizing: border-box;
    box-shadow: 0 15px 25px rgba(0,0,0,.6);
    border-radius: 10px;
    background: linear-gradient(rgb(90,116,88), #32557d);
  }
  
  .login-box h2 {
    margin: 0 0 30px;
    padding: 0;
    color: #fff;
    text-align: center;
  }
  
  .login-box .user-box {
    position: relative;
  }
  
  .login-box .user-box input {
    width: 100%;
    padding: 10px 0;
    font-size: 16px;
    color: #fff;
    margin-bottom: 30px;
    border: none;
    border-bottom: 1px solid #fff;
    outline: none;
    background: transparent;
  }
  .login-box .user-box label {
    position: absolute;
    top:0;
    left: 0;
    padding: 10px 0;
    font-size: 16px;
    color: #fff;
    pointer-events: none;
    transition: .5s;
  }
  
  .login-box .user-box input:focus ~ label,
  .login-box .user-box input:valid ~ label {
    top: -20px;
    left: 0;
    color:#2d7175;
    font-size: 12px;
  }

.box-footer button {
    position: relative;
    color: white;
    font-size: 16px;
    text-decoration: none;
    text-transform: uppercase;
    overflow: hidden;
    transition: .5s;
    letter-spacing: 4px;
    background: #709597;
    border: none;
    cursor: pointer;
    padding: 10px 30px;
    border-radius: 5px;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
}

.box-footer {
    margin-top: 30px;
    background: none;
    border: none;
}




.box-footer button:hover {
  background: #4eb5ba;
  border-radius: 5px;
  box-shadow: none;
}

.box-footer button span {
  position: absolute;
  display: block;
}

.box-footer button span:nth-child(1) {
  top: 0;
  left: -100%;
  width: 100%;
  height: 2px;
  background: linear-gradient(90deg, transparent, #03e9f4);
  animation: btn-anim1 1s linear infinite;
}

@keyframes btn-anim1 {
  0% {
    left: -100%;
  }
  50%,
  100% {
    left: 100%;
  }
}

.box-footer button span:nth-child(2) {
  top: -100%;
  right: 0;
  width: 2px;
  height: 100%;
  background: linear-gradient(180deg, transparent, #03e9f4);
  animation: btn-anim2 1s linear infinite;
  animation-delay: .25s;
}

@keyframes btn-anim2 {
  0% {
    top: -100%;
  }
  50%,
  100% {
    top: 100%;
  }
}

.box-footer button span:nth-child(3) {
  bottom: 0;
  right: -100%;
  width: 100%;
  height: 2px;
  background: linear-gradient(270deg, transparent, #03e9f4);
  animation: btn-anim3 1s linear infinite;
  animation-delay: .5s;
}

@keyframes btn-anim3 {
  0% {
    right: -100%;
  }
  50%,
  100% {
    right: 100%;
  }
}

.box-footer button span:nth-child(4) {
  bottom: -100%;
  left: 0;
  width: 2px;
  height: 100%;
  background: linear-gradient(360deg, transparent, #03e9f4);
  animation: btn-anim4 1s linear infinite;
  animation-delay: .75s;
}

@keyframes btn-anim4 {
  0% {
    bottom: -100%;
  }
  50%,
  100% {
    bottom:100%;
  }
}

  </style>

        <?php include_once('head.php'); ?>

        <body onLoad="login()">

            <!--Success! - Insert-->
            <div class="modal fade" id="loginForm" tabindex="-1" role="dialog" aria-labelledby="loginForm"
                 aria-hidden="true">
                    <div class="login-box ">
                            <h2>LOG IN<h2>
                            <form role="form" action="../index.php" method="post">
                                <div class="user-box" id="divEmail">
                                        <label >Email</label>
                                        <br>
                                        <input type="text" class="form-control" id="email"
                                               placeholder="Enter email address" name="email" autocomplete="off">
                                </div>
                                    <div class="user-box" id="divPassword">
                                        <label >Password</label>
                                        <br>
                                        <input type="password" id="password" placeholder="Enter password" name="password" autocomplete="off">
                                    </div>
                                    <div class="box-footer">
                             <input type="hidden" name="do" value="user_login" />
                             <button type="submit" class="btn btn-info">
                                   <span></span>
                                   <span></span>
                                    <span></span>
                                     <span></span>
                                    Submit
                                    </button>
                                </div>
                            </form>
                        </div>
                         </div>

            <script>
                function login() {
                    $('#loginForm').modal({
                        backdrop: 'static',
                        keyboard: false
                    });
                    $('#loginForm').modal('show');
                }

                $("form").submit(function (e) {
                    // Form submission handling...

                    var uname = $('#email').val();
                    var password = $('#password').val();

                    if (uname === '') {
                        // Username validation...
                        $("#btnSubmit").attr("disabled", true);
                        $('#divEmail').addClass('has-error has-feedback');
                        $('#divEmail').append('<span id="spanEmail" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The user name is required" ></span>');

                        $("#email").keydown(function () {
                            // Username input change handling...
                            $("#btnSubmit").attr("disabled", false);
                            $('#divEmail').removeClass('has-error has-feedback');
                            $('#spanEmail').remove();
                        });
                    }

                    if (password === '') {
                        // Password validation...
                        $("#btnSubmit").attr("disabled", true);
                        $('#divPassword').addClass('has-error has-feedback');
                        $('#divPassword').append('<span id="spanPassword" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The password is required" ></span>');

                        $("#password").keydown(function () {
                            // Password input change handling...
                            $("#btnSubmit").attr("disabled", false);
                            $('#divPassword').removeClass('has-error has-feedback');
                            $('#spanPassword').remove();
                        });
                    }

                    if (uname === '' || password === '') {
                        // Form validation failed...
                        $("#btnSubmit").attr("disabled", true);
                        e.preventDefault();
                        return false;
                    } else {
                        $("#btnSubmit").attr("disabled", false);
                    }
                });
            </script>

            <!--Warnning! - Email or Password is Incorrect-->
            <div class="modal fade" id="login_error" tabindex="-1" role="dialog" aria-labelledby="insert_alert1"
                 aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-red-active">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span
                                        class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
                            <h4>Information...!</h4>
                        </div>
                        <div class="modal-body bgColorWhite">
                            <strong style="color:red; font-size:14px">Warning!</strong> Email or Password is Incorrect.
                        </div>
                    </div>
                </div>
            </div><!--/.Modal-->

            <?php
            if (isset($_GET["do"]) && ($_GET["do"] == "login_error")) {
                // Handle login error message...
                $msg = $_GET['msg'];

                if ($msg == 1) {
                    echo "
                        <script>
                            var myModal = $('#login_error');
                            myModal.modal('show');
                            
                            myModal.data('hideInterval', setTimeout(function(){
                                myModal.modal('hide');
                            }, 3000));
                        </script>
                    ";
                }
            }
            ?>

            <!--redirect your own url when clicking browser back button -->
            <script>
                (function (window, location) {
                    history.replaceState(null, document.title, location.pathname + "#!/history");
                    history.pushState(null, document.title, location.pathname);

                    window.addEventListener("popstate", function () {
                        if (location.hash === "#!/history") {
                            history.replaceState(null, document.title, location.pathname);
                            setTimeout(function () {
                                location.replace("../index.php?do=logout");
                            }, 0);
                        }
                    }, false);
                }(window, location));
            </script>

        </body>
        </html>
        <?php
    }
}

// Usage:
$userLogin = new UserLogin();
$userLogin->showLoginForm();
?>
