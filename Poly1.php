<?php

class Hewan {
    public function suara() {
        echo "Hewan mengeluarkan suara";
    }
}

class Kucing extends Hewan {
    public function suara() {
        echo "Meong";
    }
}

class Anjing extends Hewan {
    public function suara() {
        echo "Guk Guk";
    }
}

// Inisialisasi Objek
$kucing = new Kucing();
$anjing = new Anjing();

// Memanggil Method
$kucing->suara();
echo "<br>";

$anjing->suara();

?>