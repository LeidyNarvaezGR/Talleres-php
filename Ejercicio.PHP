<!DOCTYPE html>
<html lang="en">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=codevice-width, initial-scale=1.0">
    <link rel="stylesheet" href="Ejercicio.css">
    
    <title>DADO POKER </title>
</head>
<body>
    <header>
        <h1>Dado Poker</h1>
    </header>
    <main>
        <p class= "descripcion">
            cinco dados con las caras As, K, Q, J, 7 y 8. tira el cubilete y observa los resultados.

        </p>
    <?php
    class DadoPoker{
        public static $tiradasTotales = 0;
        public $figura ;
        public function tira (){
            $figuras = ["As", "K","Q","J","7","8"];
            $posicion= rand (0,5);
            $this-> figura =$figuras[$posicion];

            self::$tiradasTotales++;
        }
        public function nombreFigura(){
            return $this->figura;
        }
        public static function getTiradasTotales(){
            return self :: $tiradasTotales;
        }
    } 
    $dado1=new DadoPoker();
    $dado2=new DadoPoker();
    $dado3=new DadoPoker();
    $dado4=new DadoPoker();
    $dado5=new DadoPoker();

    $dado1->tira();
    $dado2->tira();
    $dado3->tira();
    $dado4->tira();
    $dado5->tira();

    $dados=[$dado1, $dado2,$dado3,$dado4, $dado5];
    ?>
     <div class="estadisticas">
        <div>
            Tiradas totales
            <span class="numero"><?php echo DadoPoker::getTiradasTotales(); ?></span>
        </div>

        <div>
            Cubiletes lanzados
            <span class="numero">1</span>
        </div>
    </div>

    <div class="dados">
        <?php
        for ($i = 0; $i < 5; $i++) {
            echo "<div class='dado'>";
            echo "<h3>DADO " . ($i + 1) . "</h3>";
            echo "<div class='figura'>" . $dados[$i]->nombreFigura() . "</div>";
            echo "<p>" . $dados[$i]->nombreFigura() . "</p>";
            echo "</div>";
        }
        ?>
    </div>

    <form method="post">
        <button class="boton" type="submit">↻ Tirar cubilete</button>
    </form>
     </main>
</body>
</html>