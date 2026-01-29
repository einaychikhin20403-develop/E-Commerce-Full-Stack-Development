<?php 
include('connect.php');

// Insert Data----------------------------------------
if (isset($_POST['btnReg'])) {
    $sql= "SELECT * FROM staff WHERE NRC= '$_POST['staffnrc']'";
    $executeselect= mysqli_query($dbs, $sql);
    $count= mysqli_num_rows($executeselect);
    if ($count == true) {
        echo "<script> window.alert('This person is already registered.')</script>";
        echo "<script>window.location='staffRegform.php'</script>";
    }
    else {
        $insert= "INSERT INTO staff (staffname, staffmail, personalmail, staffpassword, NRC, function, role, salary, staffphone1, staffphone2, staffaddress1, staffaddress2, staffdescription, staffstatus, joineddate) VALUES ('$_POST['staffname']', '$_POST['staffmail']', '$_POST['personalmail']', '$_POST['staffpw']', '$_POST['staffnrc']', '$_POST['cbofunction']', '$_POST['cborole']', '$_POST['salary']', '$_POST['staffphone1']', '$_POST['staffphone2']', '$_POST['staffaddress1']', '$_POST['staffaddress2']', '$_POST['staffdescription']', '$_POST['staffstatus']', '$_POST['joineddate']' )";
        $execute= mysqli_query($dbs, $insert);
        if ($execute) {
            echo "<script> window.alert('Account created successfully')</script>";
            echo "<script> window.location='staffRegform.php'</script>";
        }
        else{
            echo "<p>ERROR: Something went wrong.". mysqli_error($dbs). "</p>";
        }
    }
}
// Insert Data----------------------------------------
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="">
    <title>Account Creation</title>

<!-- Activate Date Picker Function -->
    <script type="text/javascript" src="DatePicker/datepicker.js"></script>
    <link rel="stylesheet" type="text/css" href="DatePicker/datepicker.css" />
<!-- Activate Date Picker Function -->

</head>
<body>

    <div> <!-- class="container center" -->
    <!-- START of reg form -->
        <form action="staffRegform.php" method="post">
            <div> <!-- class="center" -->
                <h1>Account Creation</h1>
            </div>
            <hr>
            
        <!-- Start of required info -->
            <div class="form-element">
                <label>Name</label>
                <input type="text" name="staffname" required="" autofocus="">
                <label>NRC</label>
                <input type="text" name="staffnrc" required="">
                <label>Role</label>
                <select name="cborole" required="">
                    <option>--Choose Role--</option>
                    <option>Manager</option>
                    <option></option>
                </select>
                <label>Function</label>
                <select name="cbofunction" required="">
                    <option>--Choose Function--</option>
                </select>
                <label>Email Address</label>
                <input type="Email" name="staffmail" required="" placeholder="name@happydayeveryday.com">
                
                <label>Email Address</label>
                <input type="Email" name="personalmail" required="" placeholder="name@domain.com">
                
                <label>Password</label>
                <input type="Password" name="staffpw" required=""> <!-- autogenerate -->
                
                <label>Phone Number</label>
                <input type="text" name="staffphone1" required="" >
                
                <label>Alternate Phone Number</label>
                <input type="text" name="staffphone2">
                
                <label>Address</label>
                <textarea name="staffaddress1" required=""></textarea>
                
                <label>Alternate Address</label>
                <textarea name="staffaddress2"></textarea>
                
                <label>Description</label>
                <textarea name="staffdescription"></textarea>
                <label>Status</label>
                <select name="staffstatus" required="">
                    <option>Present</option>
                <option>Left</option>
                <option>Ban for a short period</option>
                <option>Ban for a long run</option></select>
                
                
                <label>Joined Date</label>
                <input type="text" name="joineddate" onclick="showCalendar(calendar,this)" required="">
            </div>
        <!-- End of Required Info -->
        <!-- Button Start -->
            <div>
                <button type="Submit" name="btnReg">Submit</button>
                <button type="reset" name="btnclear">Clear All</button>
                </div>
        <!-- Button End -->
        </form>
    <!-- End of Reg form -->
    </div>

    <!-- Start of Staff Display -->
    <div>
        <fieldset>
            <legend>Total Staff List</legend>
            <?php 
            $query= "SELECT * FROM staff WHERE staffid= $_POST['staffid']";
            $execute= mysqli_query($dbs, $query);
            $countstaff= mysqli_num_rows($execute);
            if ($countstaff==0) {
                echo "<p>No Record Exists.</p>";
                exit();
            }
             ?>
            <table>
                <tr>
                    <th>STAFF ID</th>
                    <th>JOINED DATE</th>
                    <th>NAME</th>
                    <th>NRC</th>
                    <th>ROLE</th>
                    <th>DEPARTMENT</th>
                    <th>ACTION</th>
                </tr>
                <?php 
                for ($i=0; $i < $countstaff ; $i++)
                { 
                  $array= mysqli_fetch_array($execute);
                  $staffid=$array['staffid'];
                  $joineddate=$array['joineddate'];
                  $staffname=$array['staffname'];
                  $NRC=$array['NRC'];
                  $role= $array['role'];
                  $dept= $array['department'];
                  echo "<tr>";
                    echo "<td>$staffid</td>";
                    echo "<td>$joineddate</td>";
                    echo "<td>$staffname</td>";
                    echo "<td>$NRC</td>";
                    echo "<td>$role</td>";
                    echo "<td>$dept</td>";
                    echo "<td>
                      <a href='staffUpdateform.php?staffid='$staffid'>Edit</a>
                      <a href='staffDelete.php?staffid='$staffid'>Delete</a>
                    </td>";
                    echo "</tr>";
                }
               ?>
            </table>
        </fieldset>
    </div>
    <!-- End of Staff Display -->
</body>
</html>