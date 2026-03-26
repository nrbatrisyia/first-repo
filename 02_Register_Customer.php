<?php
include "00_dbconnect.php";
$message = "";
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Espresso Junction</title>
    </head>
    <body>
        <?php include "00_navbar.php"; ?>

        <div class="wrap">
            <div class="panel">
                <h1 class="page-title">Customer Registration</h1>
                <p class="page-subtitle">Register a new customer membership profile.</p>

                <?php
                if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit'])) {

                    if ($_POST['name'] == "" || $_POST['phone'] == "" || $_POST['email'] == "" || !isset($_POST['gender'])) {
                        $message = "<div class='notice danger'>Please complete all fields before registering.</div>";

                    } else {

                        $sql = "SELECT * FROM customer WHERE customer_phone = '" . $_POST['phone'] . "'";
                        $result = mysqli_query($conn, $sql);
                        $num_row = mysqli_num_rows($result);

                        if ($num_row > 0) {
                            $message = "<div class='notice danger'>This phone number (" . $_POST['phone'] . ") is already registered.</div>";

                        } else {

                            $sql = "INSERT INTO customer VALUES (null, '" . $_POST['name'] . "', '" . $_POST['phone'] . "', '" . $_POST['email'] . "', '" . $_POST['gender'] . "')";
                            $execute = mysqli_query($conn, $sql);

                            $id = mysqli_insert_id($conn);

                            $message = "<div class='notice success'>Registration successful. Customer ID: CUS" . str_pad($id, 5, '0', STR_PAD_LEFT) . "</div>";
                        }
                    }
                }

                if($message != ""){
                    echo $message;
                }
                ?>

                <form method="POST">
                    <table class="form-table">
                        <tr>
                            <th>Full Name</th>
                            <td>
                                <input type="text" name="name"
                                       value="<?php if (isset($_POST['name'])) { echo $_POST['name']; } ?>">
                            </td>
                        </tr>

                        <tr>
                            <th>Gender</th>
                            <td>
                                <div class="radio-row">
                                    <label>
                                        <input type="radio" name="gender" value="Male"
                                               <?php if (isset($_POST['gender']) && $_POST['gender'] == "Male") { echo "checked"; } ?>>
                                        Male
                                    </label>

                                    <label>
                                        <input type="radio" name="gender" value="Female"
                                               <?php if (isset($_POST['gender']) && $_POST['gender'] == "Female") { echo "checked"; } ?>>
                                        Female
                                    </label>
                                </div>
                            </td>
                        </tr>

                        <tr>
                            <th>Phone Number</th>
                            <td>
                                <input type="number" name="phone"
                                       value="<?php if (isset($_POST['phone'])) { echo $_POST['phone']; } ?>">
                            </td>
                        </tr>

                        <tr>
                            <th>Email</th>
                            <td>
                                <input type="email" name="email"
                                       value="<?php if (isset($_POST['email'])) { echo $_POST['email']; } ?>">
                            </td>
                        </tr>
                    </table>

                    <div class="actions">
                        <input type="submit" name="submit" value="Register Customer" class="btn btn-primary">
                        <input type="submit" formaction="02_Register_Customer.php" value="Clear Form" class="btn btn-ghost">
                    </div>
                </form>

                <div class="footer-note">
                    Premium UI rule: fewer top links + dropdowns = instantly cleaner.
                </div>
            </div>
        </div>
    </body>
</html>
