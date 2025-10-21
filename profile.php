<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
   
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
                      <a class="btn btn-white-outline display-7" href="#">student profile</a>
                    </div>
                  </div>
                </div>
              </div>
           </div>

<div class="container">





        <h2 class="mt-4 mb-4">Student Registration Form</h2>
        <form method="POST">
            <div class="form-group">
                <label for="ssn"> Enter the National ID to show the profile:</label>
                <input type="text" name="ssn" class="form-control" id="ssn">
                <button type="submit" class="btn btn-primary" name="login">Enter</button>
            </div>
        </form>
    </div>

<section class="profile">
      <h1>Academic Information</h1>
      <div class="card">
        <div class="card-body">
          <h5 class="mb-3">Academic Name</h5>
          <div class="row">
            <div class="col-md-6">
              <h6 class="mb-0">Regulation Name:</h6>
            </div>
            <div class="col-md-6">
              <p>General Credit Hours 2010-2024</p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <h6 class="mb-0">Regulation Mode :</h6>
            </div>
            <div class="col-md-6">
              <p>Credit Hours</p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <h6 class="mb-0">Department Name:</h6>
            </div>
            <div class="col-md-6">
              <p>N.A</p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <h6 class="mb-0" >Program Name:</h6>
            </div>
            <div class="col-md-6" >
              <p id="program" >Information security and Digital forensic</p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <h6 class="mb-0">Academic Year :</h6>
            </div>
            <div class="col-md-6">
              <p>2024-2025</p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <h6 class="mb-0">College Name:</h6>
            </div>
            <div class="col-md-6">
              <p>Faculty of Computer and Information Sciences</p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <h6 class="mb-0" id="level" >Credit Level :</h6>
            </div>
            <div class="col-md-6"  id="level">
              <p>Level 3</p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <h6 class="mb-0">Regulation Term :</h6>
            </div>
            <div class="col-md-6">
              <p>Spring</p>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <h6 class="mb-0"></h6>
            </div>
            <div class="col-md-6">
              <input type="checkbox" id="PerformedMilitary" disabled>
            </div>
          </div>
        </div>
      </div>
    </section>



    <?php
    // PHP code to retrieve and display course information
    if (isset($_POST['login'])) {
        if (isset($_POST['ssn'])) {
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
                $sql = "SELECT * FROM course WHERE ssn=:ssn";
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':ssn', $_POST['ssn'], PDO::PARAM_STR);
                $stmt->execute();
                if ($stmt->rowCount() > 0) {
                    while ($row = $stmt->fetch()) {
                        // Output the course info inside styled div elements
                        echo '<div class="course-info">';
                        echo '<h3>Course Information</h3>';
                        echo '<p><strong>Course ID:</strong> ' . $row['course_id'] . '</p>';
                        echo '<p><strong>Subject One:</strong> ' . $row['subject_1'] . '</p>';
                        echo '<p><strong>Subject Two:</strong> ' . $row['subject_2'] . '</p>';
                        echo '<p><strong>Subject Three:</strong> ' . $row['subject_3'] . '</p>';
                        echo '<p><strong>Subject Four:</strong> ' . $row['subject_4'] . '</p>';
                        echo '<p><strong>Subject Five:</strong> ' . $row['subject_5'] . '</p>';
                        echo '<p><strong>Subject Six:</strong> ' . $row['subject_6'] . '</p>';
                        echo '<p><strong>SSN:</strong> ' . $row['ssn'] . '</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No records found.</p>';
                }
            } catch (PDOException $e) {
                echo 'Connection failed: ' . $e->getMessage();
            }
        }
    }
    ?>


    <!-- Bootstrap JS and other scripts here -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>

</html>
