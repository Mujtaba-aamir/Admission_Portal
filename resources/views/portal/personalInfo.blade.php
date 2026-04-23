<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Information</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        * {
            padding: 0;
            margin: 0;
        }

        body {
            padding-top: 100px;
            background: rgb(236, 235, 235);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-container {
            padding: 12px;
        }

        .form {
            width: 97%;
            min-height: 300px;
            padding: 20px;
            border: 0.5px solid rgb(228, 225, 225);
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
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
            font-weight: 600;
            font-size: 26px;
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
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        #profile-menu {
            list-style: none;
            font-size: 14px;
        }

        .profile-items {
            border: 1px solid rgb(137, 137, 137);
            border-radius: 5px;
            padding: 6px;
            margin: 4px 0;
        }

        .profile-items:hover {
            background: rgb(222, 221, 221);
            cursor: pointer;
        }

        a {
            text-decoration: none;
            color: black;
        }

        .info-in-row {
            display: flex;
            justify-content: space-around;
            margin-bottom: 54px;
        }

        .info-in-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .info-in-row div {
            flex: 1;
            margin: 0 10px;
        }

        input,
        select {
            width: 70%;
            padding: 8px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-family: 'Segoe UI';
            font-size: 14px;
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 4px;
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="navbar">
            <nav class="items">
                <ul class="navlist">
                    <li><img id="logo" src="images/logo.png" alt="Logo"></li>
                    <li id="logo-text">Personal Information Section</li>
                    <li id="profile-icon"><i class="fa-solid fa-user"></i></li>
                </ul>
            </nav>
        </div>

        <div id="profile-popup">
            <h3 id="username" style="color: rgb(81, 81, 155); margin-bottom:10px;">
                {{ Auth::user()->name }}
            </h3>
            <ul id="profile-menu">
                <li class="profile-items"><i class="fa-regular fa-user"></i> View Profile</li>
                <li class="profile-items"><i class="fa-solid fa-gear"></i> Settings</li>
                <li class="profile-items">
                    <a href="{{ route('LogoutUser') }}">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Log Out
                    </a>
                </li>
            </ul>
        </div>

        <div class="form">
            <form action="{{route("SaveInfo")}}" method="POST">
                @csrf
                <h1 style="text-align: center; margin-bottom:60px;">Enter your Personal Information</h1>
                <div class="info-in-row">
                    <div>
                        <label for="name">Full Name</label>
                        <input type="text" placeholder="Enter your name" name="name">
                        @error('name')
                           <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="father-name">Father Name</label>
                        <input type="text" placeholder="Enter your father name" name="father_name">
                        @error('father_name')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="dob">Date of Birth</label>
                        <input type="date" placeholder="" name="dob">
                        @error('dob')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="info-in-row">
                    <div>
                        <label for="gender">Gender</label>
                        <select name="gender" id="">
                            <option value="" disabled selected>Select Your Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="PreferNottoSay">Prefer Not to Say</option>
                        </select>
                        @error('gender')
                           <div style="color:red;">{{ $message }}</div>
                       @enderror
                    </div>
                    <div>
                        <label for="nationality">Nationality</label>
                        <input type="text" placeholder="Enter your Nationality" name="nationality">
                        @error('nationality')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="age">Age</label>
                        <input type="number" placeholder="Enter your Age" name="age">
                        @error('age')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="info-in-row">
                    <div>
                        <label for="contact">Contact Number</label>
                        <input type="text" placeholder="Enter your Contact Number" name="contact">
                        @error('contact')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="mobile">Mobile Number</label>
                        <input type="text" placeholder="Enter your mobile number" name="mobile">
                        @error('mobile')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="email">Email</label>
                        <input type="text" placeholder="Enter your Email" name="email">
                        @error('email')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="info-in-row">
                    <div>
                        <label for="current_address">Current Address</label>
                        <input type="text" placeholder="Enter your Current Address" name="current_address">
                        @error('current_address')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="permanent_address">Permanent Address</label>
                        <input type="text" placeholder="Enter your Permanent Address" name="permanent_address">
                        @error('permanent_address')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="cnic">CNIC</label>
                        <input type="text" placeholder="Enter your CNIC number" name="cnic">
                        @error('cnic')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <h1 style="text-align: center; margin-bottom:60px;">Enter your Academic Information</h1>
                <div class="info-in-row">
                    <div>
                        <label for="program">Select Program</label>
                        <select name="program" id="">
                            <option value="" disabled selected>Select Suitable Program</option>
                            <option value="AI">Artificial Intelligence AI</option>
                            <option value="CS">Computer Science</option>
                            <option value="SE">Software Engineering</option>
                            <option value="IT">Information Technology</option>
                        </select>
                        @error('program')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="admission-category">Admission Category</label>
                        <select name="category" id="">
                            <option value="" disabled selected>Select Admission Category</option>
                            <option value="Reg">Regular</option>
                            <option value="SS">Self Finance</option>
                            <option value="Scholarship">Scholarship</option>
                        </select>
                        @error('category')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="timing">Preferred Timing</label>
                        <select name="timing" id="">
                            <option value="" disabled selected>Select Suitable Timing</option>
                            <option value="Morning">Morning</option>
                            <option value="Evening">Evening</option>
                        </select>
                        @error('timing')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="info-in-row">
                    <div>
                        <label for="clg">College Name</label>
                        <input type="text" placeholder="Your Previous College" name="clg">
                        @error('clg')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="board">Board</label>
                        <input type="text" placeholder="Enter your Board" name="board">
                        @error('board')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="roll">Roll Number</label>
                        <input type="number" placeholder="Enter your Roll number" name="roll">
                        @error('roll')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="info-in-row">
                    <div>
                        <label for="passing_year">Year of Passing</label>
                        <input type="date" placeholder="Enter Passing Year" name="passing_year">
                        @error('passing_year')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="total_marks">Total marks</label>
                        <input type="number" placeholder="Enter total marks" name="total_marks">
                        @error('total_marks')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label for="obtained_marks">Obtained Marks</label>
                        <input type="number" placeholder="Enter obtained marks" name="obtained_marks">
                        @error('obtained_marks')
                            <div style="color:red;">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div style="display: flex; justify-content: center;">
                    <input style=" width:15%; background: rgb(98, 227, 227); color: white; font-weight: 600; cursor: pointer;"  type="submit" value="Save Information">
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session("success"))
            Swal.fire({
                icon : "success",
                title : "success",
                text : "{{session("success")}}",
                timer : 3000
            });
        @endif
        const icon = document.getElementById("profile-icon");
        const popup = document.getElementById("profile-popup");

        icon.addEventListener("click", () => {
            popup.style.display = (popup.style.display === 'none' || popup.style.display === '') ? "block" : "none";
        });
    </script>
</body>

</html>
