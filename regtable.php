<!DOCTYPE html>
<HTML lang=en>
    <HEAD>
        <style>
            html {
                background-color: rgba(196, 195, 195, 0.733);
            }
            table{
border-collapse: collapse;
            }
            th,td{
border: 2px solid rgba(216, 92, 154, 0.822);
padding: 20px;
            }
</style>
<title>Registeration</title>
<h1> REGISTERATION USER</h1>
</HEAD>
<body>
    <TABLE>
        <tr>
            <th>Reg.ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Date of birth</th>
            <th>EmailID</th>
            <th>Mobile NO</th>
        </tr>
    <?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "registration.database";
    $conn = mysqli_connect($host, $user, $password, $database);

    if (!$conn) {
        die("CONNECTION FAILED: ". mysqli_connect_error());
    }
    else {
        $SELECT = "SELECT reg_id, firstName, lastName, DateofBirth, EmailID, MobileNumber FROM registration";
        $result = $conn->query($SELECT);
    }
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
    ?>
        <tr>
            <td><?php echo $row['reg_id'];?></td>
            <td><?php echo $row['firstName'];?></td>
            <td><?php echo $row['lastName'];?></td>
            <td><?php echo $row['DateofBirth'];?></td>
            <td><?php echo $row['EmailID'];?></td>
            <td><?php echo $row['MobileNumber'];?></td>
        </tr>
    <?php
        }
    }
    ?>
    </TABLE>
</body>

</HTML>
