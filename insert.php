<?php
session_start();
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bid = $_POST['bid'];
    $btitle = $_POST['btitle'];
    $aname = $_POST['aname'];
    $genre = $_POST['genre'];
    $availablec = $_POST['availablec'];


    $sql = $conn->prepare('insert into books(bid,btitle,aname,genre,availablec) values (?,?,?,?,?)');
    $sql->bind_param('issss',$bid,$btitle,$aname,$genre,$availablec);
    if ($sql->execute()) {
        header('Location:home.php');
    }
}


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
        <nav class="navbar navbar-expand-sm navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="#">Hello <?php echo $_SESSION['username']; ?></a>


                <a name="" id="" class="btn btn-primary" href="login.php" role="button">Logout</a>

                </form>
            </div>
            </div>
        </nav>

    </header>
    <main>

        <h1 class="text-center">Add Books</h1>
        <div class="container col-5 border shadow p-4">
            <form action="" method="POST">

                <div class="mb-3">
                    <label for="" class="form-label">Id</label>
                    <input type="text" class="form-control" name="bid" id="" aria-describedby="helpId" placeholder="" />
                </div>


                <div class="mb-3">
                    <label for="" class="form-label">Book Name</label>
                    <input type="text" class="form-control" name="btitle" id="" aria-describedby="helpId"
                        placeholder="" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Price</label>
                    <input type="text" class="form-control" name="aname" id="" aria-describedby="helpId"
                        placeholder="" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Category</label>
                    <input type="text" class="form-control" name="genre" id="" aria-describedby="helpId"
                        placeholder="" />
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Quantity</label>
                    <input type="text" class="form-control" name="availablec" id="" aria-describedby="helpId"
                        placeholder="" />
                </div>
                <button type="submit" class="btn btn-primary">
                    Add Book
                </button>



            </form>
        </div>


        <br>


      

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