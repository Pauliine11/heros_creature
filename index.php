<?php
    require_once 'partials/head.php';
    require_once 'data.php';
    //   var_dump($heros);
?>

<h1>Les heros le plus fun et mignon !</h1>
    <div class="container-fluid my-5">
        <div class="row justify-content-between">
            <?php
                if($heros){
                    foreach($heros as $value){
                        //var_dump($value['name']);
                        //var_dump($value['picture']);
                        ?>
                            <div style="width: 18rem;">
                                <img class="card-img-top rounded-circle" src="public/img/<?= $value['picture'] ?>" alt="Image de <?php echo $value['name'] ?>">
                                <h2><?= $value['name']?></h2>
                            </div>
                        <?php
                    }
                }else{
                    echo "<p>Aucun personnage disponible, ils sont tous en mission.</p>";
                }   
            ?>
        </div>
    </div> 

    <h1>Nos Héros</h1>

    <button>
        <a href="hero.php?id=1">Héro 1</a>
    </button>
    <button>
        <a href="hero.php?id=1">Héro 2</a>
    </button>
    <button>
        <a href="hero.php?id=1">Héro 3</a>
    </button>

<?php
    require_once 'partials/footer.php';
?>
   



