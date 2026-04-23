<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Edu-Portal</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .mainbody{
            display: flex;
            min-height: 100vh;
        }

        .picture{
            width: 50%;
            height: 100vh;
        }

        .picture img{
            width: 100%;
            height: 100%;
        }

        .loginForm{
            width: 50%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        form{
            border: 5px solid rgb(192, 189, 189);
            border-radius: 15px;
            padding: 40px;
        }
        
        .login{
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            text-align: center;
            font-size: large;
            color: grey
        }
        .Email, .Password{
            display: flex;
            flex-direction: column;
            padding: 15px;
        }
        input{
            width: 100%;
            height: 30px;
            border:1.5px solid grey;
            border-radius: 6px;
        }
        input::placeholder{
            color: gray;
            font-size: 14px;
            padding: 12px;
}
        button{
            width: 110px;
            text-align: center;
            display: block;
            margin: 20px auto 0;
            height: 30px;
            border: 1.5px solid grey;
            color: rgb(75, 74, 74);
            font-size: 16px;
            font-weight: 500;
            border-radius: 5px;
        }
        button:hover{
            background: rgb(137, 133, 133);
            cursor: pointer;
            color: white;
        }
        .registerForm{
            padding-top: 20px;
            text-align: center;
            color: gray;
        }
        a{
            text-decoration: none;
            color: gray;
        }
        a:hover
        {
            text-decoration: underline;
            color: rgb(72, 72, 72)
        }
    </style>
</head>
<body>
    <div class="mainbody">
        <div class="picture">
            <img src="images/home.jpg" alt="home">
        </div>
        <div class="loginForm">
                <form action="{{route("LoginUser")}}" method="POST">
                    @csrf
                    <div class="login"><h2>Login to your Edu-Portal</h2></div>
                    <div class="Email">
                        <label for="email">Email</label>
                        <input type="Text" placeholder="Enter your Email" name="email">
                        @error('email')
                          <div style="color:red">{{ $message }}</div>
                        @enderror

                    </div>
                    <div class="Password">
                        <label for="password">Password</label>
                        <input type="password" placeholder="Enter your Password" name="password">
                        @error('password')
                           <div style="color:red">{{ $message }}</div>
                       @enderror
                    </div>
                    <button type="submit">Login</button>
                    <div class="registerForm">New here? <a href="{{route("RegisterPage")}}">Register Now</a></div>
                </form>

        </div>
    </div>
</body>
</html>
