<?php
session_start();
include("config.php");

$error = "";

if(isset($_POST['login']))
{
    $username = mysqli_real_escape_string($mysqli, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($mysqli, $sql);

    if(mysqli_num_rows($result) == 1)
    {
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password']))
        {
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: index.php");
            
            exit();
        }
        else
        {
            $error = "Password salah!";
        }
    }
    else
    {
        $error = "Username tidak wujud!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        table{
            border: 1px solid black;
            padding: 15px;
            margin: 100px auto;
        }

        h2{
            border:2px;
            padding:10px;
            background-color:lightblue;
        }
        td{
            padding: 8px;
        }

        input{
            padding: 5px;
        }

        .btn{
            background-color: lightgreen;
            border: 1px solid black;
            padding: 5px 15px;
        }
        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(99,102,241,0.4);
        }

        .error{
            color: red;
            text-align: center;
        }
    </style>
</head>

<body>

<form method="POST">
    <table>
        <tr>
            <th colspan="2">
                <h2>LOGIN</h2>
            </th>
        </tr>

        <?php
        if($error != "")
        {
            echo "<tr><td colspan='2' class='error'>$error</td></tr>";
        }
        ?>

        <tr>
            <td>Username</td>
            <td>
                <input type="text" name="username" required>
            </td>
        </tr>

        <tr>
            <td>Password</td>
            <td>
                <input type="password" name="password" required>
            </td>
        </tr>

        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="login" value="LOGIN" class="btn">
            </td>
        </tr>
    </table>
</form>

</body>
</html>