<?php
// Completa la classe Fiat con le strutture mancanti e, utilizzando il livello di severita' che ritieni piu' opportuno, estendi i metodi per stampare a terminale la seguente frase: “La mia macchina e' Opel, con targa ND 123 OJ e nmero di Telaio 1234“.

class Car {
  private $num_telaio;
  protected function setNumTelaio($num) {
    return $this->num_telaio = $num;
  }
  protected function getNumTelaio() {
    return $this->num_telaio;
  }
}

class Fiat extends Car {
  protected $license;
  protected $name;

  public function __construct($nome, $targa) {
    $this->name = $nome;
    $this->license = $targa;
  }

  public function setOpelTelaio($num) {
    $this->setNumTelaio($num);
    
  }

  public function getOpelTelaio() {
    return $this->getNumTelaio();
  }
  public function stampaDettagli() {
    echo "La mia macchina e' $this->name, con targa $this->license e numero di telaio " . $this->getOpelTelaio() . "\n";
  }
}

$car = new Fiat("Opel", "ND 123 OJ");
$car->setOpelTelaio("1234");
$car->stampaDettagli();
