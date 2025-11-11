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
                    <form action="xml_gest.php" method="post">
                        <div class="form-group w-50 mb-2">
                            <label class="form-label">Nome</label>
                            <input type="text" class="form-control" name="nome" required><br>
                            <label class="form-label">Tipologia</label>
                            <input type="text" class="form-control" name="tipologia" required><br>
                            <label class="form-label">Descrizione</label>
                            <input type="text" class="form-control" name="descrizione" required><br>
                            <label class="form-label">Prezzo</label>
                            <input type="text" class="form-control" name="prezzo" required><br>
                            <label class="form-label">Vegetariano</label>
                            <input type="checkbox" class="form-check-input" name="vegetariano" value="vegetariano"><br>
                            <label class="form-label">Vegano</label>
                            <input type="checkbox" class="form-check-input" name="vegano" value="vegano"><br>
                        </div>
                        <button type="submit" class="btn btn-primary" name="submit">Invia</button>
                        <div class="form-check form-switch mt-3">
                            <label class="form-check-label fw-medium" for="flexSwitchCheckDefault">Convalide con XDS</label>
                            <input class="form-check-input shadow-sm border" type="checkbox" id="flexSwitchCheckDefault">
                        </div>
                    </form>

                    <div class="container">
                        <?php
                        
                        // importa il file
                        $xmlFile = 'xml/menu.xml';

                        // se il file esiste carica il file
                        if (file_exists($xmlFile)) {
                            $menu = simplexml_load_file($xmlFile);

                            // crea la tabella
                            if ($menu && count($menu->piatto) > 0) {
                                echo '<div class="table-responsive">';
                                echo '<table class="table table-bordered">';
                                echo '<thead>';
                                echo '<tr>';
                                echo '<th>Nome</th>';
                                echo '<th>Tipologia</th>';
                                echo '<th>Descrizione</th>';
                                echo '<th>Prezzo (€)</th>';
                                echo '<th>Vegetariano</th>';
                                echo '<th>Vegano</th>';
                                echo '</tr>';
                                echo '</thead>';
                                echo '<tbody>';
                                foreach ($menu->piatto as $piatto) {
                                    echo '<tr>';
                                    echo '<td>' . htmlspecialchars($piatto->nome) . '</td>';
                                    echo '<td>' . htmlspecialchars($piatto->tipologia) . '</td>';
                                    echo '<td>' . htmlspecialchars($piatto->descrizione) . '</td>';
                                    echo '<td>' . htmlspecialchars($piatto->prezzo) . '</td>';
                                    echo '<td>' . htmlspecialchars($piatto->vegteariano) . '</td>';
                                    echo '<td>' . htmlspecialchars($piatto->vegano) . '</td>';
                                    echo '</tr>';
                                }
                                echo '</tbody>';
                                echo '</table>';
                                echo '</div>';
                            } else {
                                echo '<div class="alert alert-warning text-center">Nessun piatto disponibile nel menu.</div>';
                            }
                        } else {
                            echo '<div class="alert alert-danger text-center">File menu.xml non trovato.</div>';
                        }
                        ?>
                    </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 py-2 bg-secondary text-white">
                <p class="text-center mt-3"> <?php require 'inc/footer.php'; ?> </p>
            </div>
        </div>

        <?php
            if(isset($_POST['submit'])){
                $nome = $_POST['nome'];
                $tipologia = $_POST['tipologia'];
                $descrizione = $_POST['descrizione'];
                $prezzo = $_POST['prezzo'];
                $tipologia = $_POST['tipologia'];
                $vegetariano = isset($_POST['vegetariano']) ? 'si' : 'no';
                $vegano = isset($_POST['vegano']) ? 'si' : 'no';
            }
        ?>
    </div>
</body>

</html>