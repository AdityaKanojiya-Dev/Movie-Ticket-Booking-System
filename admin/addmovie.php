<?php
include "config.php";

// Check user login
if (!isset($_SESSION['uname'])) {
    header('Location: index.php');
    exit;
}

// Logout
if (isset($_POST['but_logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="icon" type="image/png" href="../img/logo.png">
    <link rel="stylesheet" href="../style/styles.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
</head>
<body>
    <?php
    $bookingsNo = mysqli_num_rows(mysqli_query($con, "SELECT * FROM bookingTable"));
    $messagesNo = mysqli_num_rows(mysqli_query($con, "SELECT * FROM feedbackTable"));
    $moviesNo   = mysqli_num_rows(mysqli_query($con, "SELECT * FROM movieTable"));
    ?>
    <?php include('header.php'); ?>

    <div class="admin-container">
        <?php include('sidebar.php'); ?>
        <div class="admin-section admin-section2">
            <div class="admin-section-column">
                <div class="admin-section-panel admin-section-panel2">
                    <div class="admin-panel-section-header">
                        <h2>Movies</h2>
                        <i class="fas fa-film" style="background-color: #4547cf"></i>
                    </div>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <input placeholder="Title" type="text" name="movieTitle" required>
                        <input placeholder="Genre" type="text" name="movieGenre" required>
                        <input placeholder="Duration" type="number" name="movieDuration" required>
                        <input placeholder="Release Date" type="date" name="movieRelDate" required>
                        <input placeholder="Director" type="text" name="movieDirector" required>
                        <input placeholder="Actors" type="text" name="movieActors" required>
                        <label>Price</label>
                        <input placeholder="Main Hall" type="text" name="mainhall" required><br>
                        <input placeholder="Vip-Hall" type="text" name="viphall" required><br>
                        <input placeholder="Private Hall" type="text" name="privatehall" required><br>
                        <br>
                        <label>Add Poster</label>
                        <input type="file" name="movieImg" accept="image/*">
                        <button type="submit" value="submit" name="submit" class="form-btn">Add Movie</button>
                        <?php
                        if (isset($_POST['submit'])) {
                            $imgName = basename($_FILES['movieImg']['name']);
                            $stmt = $con->prepare("INSERT INTO movieTable (movieImg, movieTitle, movieGenre, movieDuration, movieRelDate, movieDirector, movieActors, mainhall, viphall, privatehall) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                            $imgPath = "img/" . $imgName;
                            $stmt->bind_param("sssissssss",
                                $imgPath,
                                $_POST['movieTitle'],
                                $_POST['movieGenre'],
                                $_POST['movieDuration'],
                                $_POST['movieRelDate'],
                                $_POST['movieDirector'],
                                $_POST['movieActors'],
                                $_POST['mainhall'],
                                $_POST['viphall'],
                                $_POST['privatehall']
                            );
                            if ($stmt->execute()) {
                                echo "<script>alert('Successfully Submitted'); window.location.href='addmovie.php';</script>";
                            }
                            $stmt->close();
                        }
                        ?>
                    </form>
                </div>

                <div class="admin-section-panel admin-section-panel2">
                    <div class="admin-panel-section-header">
                        <h2>Recent Movies</h2>
                        <i class="fas fa-film" style="background-color: #4547cf"></i>
                    </div>
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <tr>
                            <th>MovieID</th>
                            <th>MovieTitle</th>
                            <th>Genre</th>
                            <th>Release Date</th>
                            <th>Director</th>
                            <th>Action</th>
                        </tr>
                        <tbody>
                            <?php
                            $select = "SELECT * FROM movietable";
                            $run = mysqli_query($con, $select);
                            while ($row = mysqli_fetch_array($run)) { ?>
                                <tr align="center">
                                    <td><?php echo htmlspecialchars($row['movieID']); ?></td>
                                    <td><?php echo htmlspecialchars($row['movieTitle']); ?></td>
                                    <td><?php echo htmlspecialchars($row['movieGenre']); ?></td>
                                    <td><?php echo htmlspecialchars($row['movieRelDate']); ?></td>
                                    <td><?php echo htmlspecialchars($row['movieDirector']); ?></td>
                                    <td>
                                        <a href="deletemovie.php?id=<?php echo $row['movieID']; ?>" class="btn btn-danger btn-sm">Delete</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="../scripts/jquery-3.3.1.min.js"></script>
    <script src="../scripts/owl.carousel.min.js"></script>
    <script src="../scripts/script.js"></script>
</body>
</html>
