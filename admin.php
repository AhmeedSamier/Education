<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <title>collage</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        th {
            background-color: #ff2020;
            color: white;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <img src="images/banha.jpg" alt="Logo" height="30">
              </a>
          <a class="navbar-brand" href="index.php">Banha university</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarText">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="index.php">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="course.php">Course registration</a>
              </li>
              
              <li class="nav-item">
                <a class="nav-link" href="contact.php">contact</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="login.php">Registration</a>
              </li>
             
              <li class="nav-item">
                <a class="nav-link" href="profile.php">Profile</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="admin.php">Dashboard</a>
              </li>
              
            </ul>
            
          </div>
        </div>
      </nav>

    <!-- Navbar code here -->





























    <?php
    $dsn = "mysql:host=localhost;dbname=project1;charset=utf8";
    $username = 'root';
    $pass = '';
    $charset = 'utf8';
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    try {
        $pdo = new PDO($dsn, $username, $pass, $options);
    } catch (PDOException $e) {
        echo 'Connection failed: ' . $e->getMessage();
    }
    if (isset($_POST['update'])) {
        if (isset($_POST['ssn']) && isset($_POST['user_name']) && isset($_POST['email']) && isset($_POST['phone_number']) && isset($_POST['gender']) && isset($_POST['department'])&& isset($_POST['level'])) {
            $sql = "UPDATE student SET  user_name=:user_name ,email=:email , phone_number= :phone_number ,gender= :gender ,department =:department, level=:level WHERE ssn=:ssn";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':ssn', $_POST['ssn'], PDO::PARAM_STR);
            $stmt->bindParam(':user_name', $_POST['user_name'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $_POST['email'], PDO::PARAM_STR);
            $stmt->bindParam(':phone_number', $_POST['phone_number'], PDO::PARAM_STR);
            $stmt->bindParam(':gender', $_POST['gender'], PDO::PARAM_STR);
            $stmt->bindParam(':department', $_POST['department'], PDO::PARAM_STR);
            $stmt->bindParam(':level', $_POST['level'], PDO::PARAM_STR);
            $stmt->execute();
            header("location:admin.php");
        }
    } elseif (isset($_POST['add'])) {
        if (isset($_POST['ssn'], $_POST['user_name'], $_POST['email'], $_POST['phone_number'], $_POST['gender'], $_POST['department'], $_POST['level'])) {
            $sql = "INSERT INTO student (ssn, user_name, email, phone_number, gender, department, level) VALUES (:ssn, :user_name, :email, :phone_number, :gender, :department, :level)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':ssn', $_POST['ssn'], PDO::PARAM_STR);
            $stmt->bindParam(':user_name', $_POST['user_name'], PDO::PARAM_STR);
            $stmt->bindParam(':email', $_POST['email'], PDO::PARAM_STR);
            $stmt->bindParam(':phone_number', $_POST['phone_number'], PDO::PARAM_STR);
            $stmt->bindParam(':gender', $_POST['gender'], PDO::PARAM_STR);
            $stmt->bindParam(':department', $_POST['department'], PDO::PARAM_STR);
            $stmt->bindParam(':level', $_POST['level'], PDO::PARAM_STR);
            $stmt->execute();
            header("location:admin.php");
        }
    } elseif (isset($_POST['delete'])) {
        if (isset($_POST['ssn'], $_POST['user_name'], $_POST['email'], $_POST['phone_number'], $_POST['gender'], $_POST['department'], $_POST['level'])) {
            $sql = "DELETE FROM student WHERE ssn=:ssn";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':ssn', $_POST['ssn'], PDO::PARAM_STR);
            $stmt->execute();
            header("location:admin.php");
        }
    }

    ?>
    <!-- Navbar code here -->

    <div class="container">
        <h2 class="mt-4 mb-4">ADMIN PAGE</h2>
        <form method="POST">
            <div class="form-group">
                <label for="ssn">SSN:</label>
                <input type="text" name="ssn" class="form-control" id="ssn" placeholder="Enter your National ID">
            </div>
            <div class="form-group">
                <label for="user_name">UserName:</label>
                <input type="text" name="user_name" class="form-control" id="user_name" placeholder="Enter username">
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="Enter Your Email">
            </div>
            <div class="form-group">
                <label for="phone_number">Phone Number:</label>
                <input type="text" name="phone_number" class="form-control" id="phone_number" placeholder="Enter Your Phone Number">
            </div>
            <div class="form-group">
                <label for="gender"> Gender:</label>
                <input type="text" name="gender" class="form-control" id="gender" placeholder="Enter Your Gender">
            </div>
            <div class="form-group">
                <label for="department">Department</label>
                <input type="text" name="department" class="form-control" id="department" placeholder="Enter your Department">
            </div>
            <div class="form-group">
                <label for="level">Level</label>
                <input type="text" name="level" class="form-control" id="level" placeholder="Enter your level">
            </div>
            <div class="form-group">
                <label for="search">search:</label>
                <input type="text" name="search" class="form-control" id="search">
            </div>
            <button type="submit" class="btn btn-primary" name="update">Update</button>
            <button type="submit" class="btn btn-primary" name="add">Add</button>
            <button type="submit" class="btn btn-primary" name="delete">Delete</button>
        </form>
        <br><br>
    </div>
    <table id="registration">
        <tr>
            <th>SSN</th>
            <th>User Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Gender</th>
            <th>Department</th>
            <th>Level</th>
        </tr>
        <?php
        $query = "SELECT * FROM student";
        $result = $pdo->query($query);
        while ($row = $result->fetch()) {
            echo "<tr>";
            echo "<td>" . $row['ssn'] . "</td>";
            echo "<td>" . $row['user_name'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['phone_number'] . "</td>";
            echo "<td>" . $row['gender'] . "</td>";
            echo "<td>" . $row['department'] . "</td>";
            echo "<td>" . $row['level'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    <script>
        $(document).ready(function() {
            $("#search").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#registration tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
                $("#registration tr:first").show();
            });
        });
        var tbl = document.getElementById("registration");
        for (var x = 1; x < tbl.rows.length; x++) {
            tbl.rows[x].onclick = function() {
                document.getElementById("ssn").value = this.cells[0].innerHTML;
                document.getElementById("user_name").value = this.cells[1].innerHTML;
                document.getElementById("email").value = this.cells[2].innerHTML;
                document.getElementById("phone_number").value = this.cells[3].innerHTML;
                document.getElementById("gender").value = this.cells[4].innerHTML;
                document.getElementById("department").value = this.cells[5].innerHTML;
                document.getElementById("level").value = this.cells[6].innerHTML;
            }
        }
    </script>


    <!-- Bootstrap JS and other scripts here -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>

</body>

</html>
