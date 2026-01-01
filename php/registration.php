<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="css/style.css" />
</head>

<body>
    <header>
        <a href="#" class="logo"><span>real</span>Estate</a>

        <nav class="navbar">
            <a href="index.html">Home</a>
            <a href="services.html">Services</a>
            <a href="featured.html">Featured</a>
            <a href="agents.html">Agents</a>
            <a href="contact.html">Contact</a>
            <a href="registration.html">Registration</a>
        </nav>

        <div class="icons">
            <div id="menu-bars" class="fas fa-bars"></div>
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-user"></a>
        </div>
    </header>

    <!------Registration part starting -->
    <div class="registration">
        <section class="form-container">
            <form action="" method="POST">
                <h3>Registration Form</h3>

                <div class="flex">
                    <input type="text" name="fname" placeholder="FirstName" class="box" required />
                    <input type="text" name="lname" placeholder="LastName" class="box" required />
                </div>
                <div class="flex">
                    <input type="email" name="email" placeholder="E-mail" class="box" required />
                    <input type="username" name="username" placeholder="Username" class="box" required />
                </div>
                <div class="flex">
                    <input type="password" name="password" placeholder="Password" class="box" required />
                    <input type="password" name="confirmpassword" placeholder="Re-type Password" class="box" required />
                </div>
                <div class="flex">
                    <div id="gender" class="box gender">
                        Gender :
                        <div><input type="radio" name="gender" required /> Male</div>
                        <div><input type="radio" name="gender" required /> Female</div>
                    </div>

                    <select name="" id="" class="box">
            <option value="" disabled hidden selected>Select Satate</option>
            <option value="Surat">Surat</option>
            <option value="Ahmedabad">Ahmedabad</option>
            <option value="Vadodra">Vadodra</option>
            <option value="Bhavnagar">Bhavnagar</option>
            <option value="Rajkot">Rajkot</option>
            <option value="Amreli">Amreli</option>
            <option value="Gandhinagar">Gandhinagar</option>
          </select>
                </div>
                <div class="flex_start">
                    <input type="checkbox" class="checkbox" name="checkbox" /><span class="terms">
            I agree with Terms & Conditions
          </span>
                </div>
                <div class="flex">
                    <input type="submit" name="submit" value="submit" class="btn" />
                    <input type="button" name="cancel" value="cancel" class="btn" />
                </div>
            </form>

        </section>
    </div>

    <?php
    include ('php/con.php');
    if(isset($_POST['submit']))
    {
        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $email = $_POST['email'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $confirmpassword= $_POST['confirmpassword'];
    }
    echo "REGISTRATION SuccessFully";
    ?>
</body>

</html>