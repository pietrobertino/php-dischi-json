<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dischi Json</title>
    <!-- Link Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h1 class=" my-5 text-center">Album</h1>

    <?php 
        $file = file_get_contents('./dischi.json');
        $dischi = json_decode($file, true);
         
        foreach($dischi as $disco){
            echo "";
        };
    ?>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                <?php 
                    foreach($dischi as $disco){
                        echo "<div class='col'>
                                <div class=' card'>
                                    <img class=' card-img p-2' src='" . $disco['cover_url'] . "'/>
                                    <div class='card-body p-2'>
                                        <h4 class=' card-title'>" . $disco['title'] . "</h4>
                                        <span class=' card-text'>" . $disco['year'] . "</span>
                                        <span class=' card-text'>" . $disco['artist'] . "</span>
                                    </div>
                                </div>
                            </div>";
                    }
                ?>
        </div>

    </div>
</body>
</html>