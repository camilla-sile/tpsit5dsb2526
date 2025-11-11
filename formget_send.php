<!DOCTYPE html>
<html>

<head>
    <title>Silenzi</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 bg-secondary text-white p-4">
                <h1> <?php require 'inc/header.php'; ?> </h1>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-3 p-2">
                <?php require 'inc/menu.php'; ?>
            </div>
            <div class="col-sm-9 p-3">
                <form action="formget_receive.php" method="get">
                    <div class="form-group w-50">
                        <label>Nome</label>
                        <input type="text" class="form-control" name="nome" required><br>
                        <label>Cognome</label>
                        <input type="text" class="form-control" name="cognome" required><br>
                    </div>
                    <button type="submit" class="btn btn-primary">Invia</button>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 py-2 bg-secondary text-white">
                <p class="text-center mt-3"> <?php require 'inc/footer.php'; ?> </p>
            </div>
        </div>
    </div>
</body>

</html>