<?php
//Funcion para cambiar el logotipo en la página de logins

add_action('login_enqueue_scripts', 'login_logo');
function login_logo()
{ ?>
    <style type="text/css">
        body.login {
            background-color: #000;
            position: relative;
        }

        body.login .wpml-login-ls, body.login .language-switcher {
            display: none;
        }

        body.login div#login h1 a {
            background-size: 179px 101px;
            background-position: center top;
            background-repeat: no-repeat;
            color: #999;
            width: 179px;
            height: 101px;
            font-size: 20px;
            font-weight: 400;
            line-height: 1.3em;
            margin: 0px auto 25px;
            padding: 0px;
            text-decoration: none;
            text-indent: -9999px;
            outline: 0px none;
            overflow: hidden;
            display: none;
        }

        body.login #login {
            background-color: rgba(255, 255, 255, 1);
            width: 50%;
            float: right;
            height: 100%;
            padding: 0;
            position: relative;
        }

        body.login #loginform {
            background: none;
            padding: 250px 0 25px 25px;
            position: relative;
            max-width: 470px;
            box-shadow: none !important;
            border: none;
            -webkit-box-shadow: none;
        }

        body.login #loginform p {

            color: black;
            font-size: 18px;
            line-height: 22px;
            margin-bottom: 15px;
        }

        body.login #loginform p label {
            color: black !important;
        }

        body.login h1 {
            position: absolute;
            left: -500px;
            top: 50px;
        }

        body.login #login:before {
            content: "";
            background-color: #123140;
            background-image: url('/wp-content/uploads/img-login-ceufp.jpg');
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: -100%;
            display: block;
            background-color: #000;
            background-size: cover;
            background-position: center;
        }

        body.login label {
            color: black !important;
        }

        body.login .button.wp-hide-pw .dashicons {
            color: #123140;
        }

        body.login #loginform input[type=checkbox]:checked:before {
            margin: -0.5rem 0 0 -0.5rem;
        }

        #loginform input[type=radio]:checked:before,
        #loginform input[type=checkbox]:checked:before {
            width: 30px;
            height: 30px;
            font: 400 32px/1 dashicons;
            color: black;
        }

        body.login #loginform p label {
            font-size: 36px;
            line-height: 36px;
            color: black;
            font-family: Lato, Arial, Tahoma, sans-serif;
        }

        body.login #loginform form .input,
        body.login #loginform input[type=text],
        body.login #loginform input[type=password] {
            border: 0;
            border-bottom: 3px solid black;
            background: none;
            box-shadow: none;
            -webkit-box-shadow: none;
            color: black;
            font-size: 18px;
            line-height: 32px;
        }

        body.login #loginform p.forgetmenot label {
            font-size: 18px;
            line-height: 22px;
            font-family: "Titillium Web", Arial, Tahoma, sans-serif;
        }

        body.login #loginform p.forgetmenot label #rememberme {
            width: 27px;
            height: 27px;
            background: #000;
        }

        body.login #loginform #wp-submit {
            border: 1px solid #123140;
            border-radius: 30px;
            color: white;
            padding: 0px 25px 0px 25px;
            height: auto;
            /* background: url('/tecnologias/wp-content/uploads/2017/09/ico-flecha-blanca-submit.png') 90% center no-repeat; */
            box-shadow: none;
            -webkit-box-shadow: none;
            text-shadow: none;
        }

        body.login #nav a,
        body.login #backtoblog a {
            color: black;
            font-size: 18px;
            font-family: "Titillium Web", Arial, Tahoma, sans-serif;
            font-weight: 300;
            text-decoration: underline;
        }

        body.login #backtoblog a:hover,
        body.login #nav a:hover {
            color: black;
        }

        .fbl-button {
            display: none;
        }

        @media all and (max-width:480px) {
            body.login #loginform {
                padding: 50px 25px 25px 25px;
            }

            body.login #login {
                width: 95%;
            }
        }
    </style>

<?php } ?>