<?php include 'views/header.php'; ?>
        <div class="registration-form">
            <p class="title">REGISTER</p>
            <form action="models/register_account.php" method="POST">
                <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="drowningfish@gmail.com">
                <label for="firstname">First name</label>
                    <input type="text" id="firstname" name="firstname" placeholder="Drowning">
                <label for="lastname">Last name</label>
                    <input type="text" id="lastname" name="lastname" placeholder="Fish">
                <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="******">
                <label for="cpassword">Confirm Password</label>
                    <input type="password" id="cpassword" name="cpassword" placeholder="******">               
                    <input type="submit" value="Signup">
            </form>
            <p>Already have an account? <a href="login.php">Sign In</a></p>
        </div>
<?php include 'views/footer.php';
