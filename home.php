<?php
session_start();
include "db.php";

$result = $conn->query('select * from books');

?>
<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS v5.3.8 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
</head>

<body>
    <header>
        <nav class="nav justify-content-center  ">
            <a class="nav-link active" href="" aria-current="page">Hello
                <?= $_SESSION['username'] ?>
            </a>
            <a name="" id="" class="btn btn-primary" href="logout.php" role="button">Logout</a>
            <br>
            <a name="" id="" class="btn btn-primary" href="insert.php" role="button">Add Book</a>

            <a name="" id="" class="btn btn-primary" href="pdf_download.php" role="button">Generate PDF</a>


        </nav>
    </header>
    <main>
        <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
            <ol class="carousel-indicators">
                <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active" aria-current="true"
                    aria-label="First slide"></li>
                <li data-bs-target="#carouselId" data-bs-slide-to="1" aria-label="Second slide"></li>
                <li data-bs-target="#carouselId" data-bs-slide-to="2" aria-label="Third slide"></li>
            </ol>
            <div class="carousel-inner" role="listbox">
                <div class="carousel-item active">
                    <img src="https://www.shutterstock.com/image-vector/islamic-arabic-black-gold-book-600nw-2707495211.jpg"
                        class="w-100 d-block" alt="First slide" />
                </div>
                <div class="carousel-item">
                    <img src="https://www.shutterstock.com/image-vector/islamic-arabic-black-gold-book-600nw-2707495211.jpg"
                        class="w-100 d-block" alt="Second slide" />
                </div>
                <div class="carousel-item">
                    <img src="https://www.shutterstock.com/image-vector/set-ornate-decorative-cards-floral-260nw-2460893287.jpg"
                        class="w-100 d-block" alt="Third slide" />
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <br><br>
        <h1 class="text-center"> Book Dashboard</h1>

        <br><br>

        <div class="container">
            <div class="table-responsive">
                <table class="table table-primary" style="background-color:cyan">
                    <thead>
                        <tr>
                            <th scope="col">Book ID</th>
                            <th scope="col">Book Title</th>
                            <th scope="col">Author Name</th>
                            <th scope="col">Genre</th>
                            <th scope="col">Available Copies</th>
                            <th scope="col">Actions</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr class="">
                                <td><?= $row['bid'] ?></td>
                                <td><?= $row['btitle'] ?></td>
                                <td><?= $row['aname'] ?></td>
                                <td><?= $row['genre'] ?></td>
                                <td><?= $row['availablec'] ?></td>
                                <td><a name="" id="" class="btn btn-primary" href="edit.php?id=<?= $row['bid'] ?>"
                                        role="button">Edit</a>
                                </td>
                                <td><a name="" id="" class="btn btn-primary" href="delete.php?id=<?= $row['bid'] ?>"
                                        role="button">Delete</a>
                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>
                </table>
            </div>
        </div>


    </main>
    <footer>
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>