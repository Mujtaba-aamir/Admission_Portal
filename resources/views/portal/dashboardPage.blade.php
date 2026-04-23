<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Dashboard | Edu-Portal</title>
    <style>
        * {
            padding: 0;
            margin: 0;
        }

        body {
            padding-top: 100px;
            background: rgb(236, 235, 235);
        }

        .items {
            width: 100%;
            height: 100px;
            border: 2px solid black;
            background: #000;
            display: flex;
            position: fixed;
            top: 0;
            left: 0;
        }

        nav {
            display: flex;
        }

        #logo {
            height: 90px;
        }

        .navlist {
            display: flex;
            align-items: center;
            justify-content: space-between;
            list-style: none;
            width: 100%;
        }

        #logo-text {
            color: white;
            font-family: sans-serif;
            font-weight: 600;
            font-size: 28px;
        }

        #profile-icon {
            color: white;
            padding-right: 14px;
            cursor: pointer;
        }

        #profile-popup {
            display: none;
            position: absolute;
            top: 65px;
            right: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 10px;
            background: #fff;
            color: black;
        }

        #profile-menu {
            list-style: none;
            font-size: 14px;
        }

        .profile-items {
            border: 1px solid rgb(137, 137, 137);
            border-radius: 5px;
            padding: 4px;
            margin: 3px;
        }

        .profile-items:hover {
            background: rgb(222, 221, 221);
            cursor: pointer;
        }

        a {
            text-decoration: none;
            color: black;
        }

        .progress-container {
            display: flex;
            justify-content: space-around
        }

        .progress-item {
            width: 20%;
            text-align: center;
            margin-top: 40px;
            justify-content: center;
            align-content: center;
        }

        .box {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            font-family: 'Segoe UI';
            font-weight: 600;
            color: #333;
            padding-top: 20px;
            height: 160px;

        }

        .box:hover {
            transform: scale(1.05);
            transition: 0.3s ease;
            cursor: pointer;
        }


        #application-progress {
            background: #87CEEB;
            justify-content: center;
            align-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 24px;
            font-weight: 800;
            color: white;
        }

        #personal-progress {
            background: #90EE90;
            justify-content: center;
            align-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 24px;
            font-weight: 800;
            color: white;

        }

        #document-progress {
            background: #fce14a;
            justify-content: center;
            align-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 24px;
            font-weight: 800;
            color: white;

        }

        #payment-progress {
            background: #F08080;
            justify-content: center;
            align-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 24px;
            font-weight: 800;
            color: white;

        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="navbar">
            <nav class="items">
                <ul class="navlist">
                    <li><img id="logo" src="images/logo.png" alt="Logo"></li>
                    <li id="logo-text">Your Admission Portal Dashboard</li>
                    <li id="profile-icon"><i class="fa-solid fa-user"></i></li>
                </ul>
            </nav>
        </div>
        <div id="profile-popup">
            <h3 id="username" style="color: rgb(81, 81, 155); margin-bottom:10px;">{{ Auth::user()->name }}</h1>
                <ul id="profile-menu">
                    <li class="profile-items"><i class="fa-regular fa-user"></i> View Profile</li>
                    <li class="profile-items"><i class="fa-solid fa-gear"></i> Settings</li>
                    <li class="profile-items"><a href="{{ route('LogoutUser') }}"><i
                                class="fa-solid fa-arrow-right-from-bracket"></i> Log Out</a></li>
                </ul>
        </div>
        <h2 id="user-welcome" style="margin-top: 24px; font-family:'Segoe UI';">Hey {{ Auth::user()->name }}!</h2>
        <h3 style="font-family: 'Segoe UI';">Welcome to your Admission Portal — manage applications, track progress, and
            stay updated.</h3>

        <h2 style="margin-top: 40px; font-family: 'Segoe UI';">Your Application Progress</h2>
        <div class="progress-container">
            <div class="progress-item">
                <div class="box" id="application-progress">Not Initiated</div>
                <p style="margin-top: 8px;">Application Status</p>
            </div>
            <div class="progress-item">
                <a href="{{route("PersonalInfo")}}"><div class="box" id="personal-progress">50% completed</div>
                <p style="margin-top: 8px;">Personal Info</p></a>
            </div>
            <div class="progress-item">
                <div class="box" id="document-progress">2/7 Document</div>
                <p style="margin-top: 8px;">Documents</p>
            </div>
            <div class="progress-item">
                <div class="box" id="payment-progress">Pending</div>
                <p style="margin-top: 8px;">Payments</p>
            </div>
        </div>

    </div>
</body>




<script>
    const icon = document.getElementById("profile-icon");
    const popup = document.getElementById("profile-popup");

    icon.addEventListener("click", () => {
        popup.style.display = (popup.style.display === 'none') ? "block" : "none";
    });
</script>


</html>
