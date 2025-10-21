<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
              
            </ul>
            
          </div>
        </div>
      </nav>

    <!-- Navbar code here -->

    
    <br><br>

    <div class="Welcome">
        <div class="container-fluid" >
                <div class="row">
                  <div class="content-wrap col-12 col-md-12">
                    <h1 class="mbr-section-title mbr-fonts-style mbr-white mb-4 display-1">
                      <strong>Student Hub</strong>
                    </h1>
                    
                    <p class="mbr-fonts-style mbr-text mbr-white mb-4 display-7">My Profile</p>
                    <div class="mbr-section-btn">
                      <a class="btn btn-white-outline display-7" href="profile.php">student profile</a>
                    </div>
                  </div>
                </div>
              </div>
           </div>

<div class="container">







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
    if (isset($_POST['login'])) {
        if (isset($_POST['course_id']) && isset($_POST['subject_1']) && isset($_POST['subject_2']) && isset($_POST['subject_3']) && isset($_POST['subject_4']) && isset($_POST['subject_5']) && isset($_POST['subject_6']) && isset($_POST['ssn'])) {
            $sql = "INSERT INTO course ( course_id, subject_1, subject_2, subject_3, subject_4, subject_5, subject_6,ssn) VALUES ( :course_id, :subject_1, :subject_2, :subject_3, :subject_4, :subject_5, :subject_6,:ssn)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':course_id', $_POST['course_id'], PDO::PARAM_STR);
            $stmt->bindParam(':subject_1', $_POST['subject_1'], PDO::PARAM_STR);
            $stmt->bindParam(':subject_2', $_POST['subject_2'], PDO::PARAM_STR);
            $stmt->bindParam(':subject_3', $_POST['subject_3'], PDO::PARAM_STR);
            $stmt->bindParam(':subject_4', $_POST['subject_4'], PDO::PARAM_STR);
            $stmt->bindParam(':subject_5', $_POST['subject_5'], PDO::PARAM_STR);
            $stmt->bindParam(':subject_6', $_POST['subject_6'], PDO::PARAM_STR);
            $stmt->bindParam(':ssn', $_POST['ssn'], PDO::PARAM_STR);
            $stmt->execute();
        }
    }
    ?>
    <!-- Navbar code here -->

    <div class="container">
        <h2 class="mt-4 mb-4">Student Registration Form</h2>
        <form method="POST">
            <div class="form-group">
                <label for="course_id"> Course ID:</label>
                <input type="text" name="course_id" class="form-control" id="course_id" placeholder="Enter Subject id" readonly value="DONT TOUCH">
            </div>
            <div class="form-group">
                <label for="subject_1">Subject 1:</label>
                <input type="text" name="subject_1" class="form-control" id="subject_1" placeholder="Enter Subject Name ">
            </div>
            <div class="form-group">
                <label for="subject_2">Subject 2:</label>
                <input type="text" name="subject_2" class="form-control" id="subject_2" placeholder="Enter Subject Name">
            </div>
            <div class="form-group">
                <label for="subject_3">Subject3:</label>
                <input type="text" name="subject_3" class="form-control" id="subject_3" placeholder="Enter Subject Name">
            </div>
            <div class="form-group">
                <label for="subject_4">Subject4:</label>
                <input type="text" name="subject_4" class="form-control" id="subject_4" placeholder="Enter Subject Name">
            </div>
            <div class="form-group">
                <label for="subject_5">Subject5:</label>
                <input type="text" name="subject_5" class="form-control" id="subject_5" placeholder="Enter Subject Name">
            </div>
            <div class="form-group">
                <label for="subject_6">Subject6:</label>
                <input type="text" name="subject_6" class="form-control" id="subject_6" placeholder="Enter Subject Name">
            </div>
            <div class="form-group">
                <label for="ssn">Inter The National ID :</label>
                <input type="text" name="ssn" class="form-control" id="ssn" placeholder="Enter ssn Number">
            </div>
            <button type="submit" class="btn btn-primary" name="login">Register</button>
        </form>
    </div>
    <br><br>
    <table id="course">
        <tr>
            <th>Course ID</th>
            <th>Subject one</th>
            <th>Subject two</th>
            <th>Subject three</th>
            <th>Subject four</th>
            <th>Subject five</th>
            <th>Subject six</th>
            <th>SSN</th>
        </tr>
        <?php
        $query = "SELECT * FROM course";
        $result = $pdo->query($query);
        while ($row = $result->fetch()) {
            echo "<tr>";
            echo "<td>" . $row['course_id'] . "</td>";
            echo "<td>" . $row['subject_1'] . "</td>";
            echo "<td>" . $row['subject_2'] . "</td>";
            echo "<td>" . $row['subject_3'] . "</td>";
            echo "<td>" . $row['subject_4'] . "</td>";
            echo "<td>" . $row['subject_5'] . "</td>";
            echo "<td>" . $row['subject_6'] . "</td>";
            echo "<td>" . $row['ssn'] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <!-- Bootstrap JS and other scripts here -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>

</html>