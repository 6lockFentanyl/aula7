<?php

class Posto
{
    private $estoque;
    private $abastecimento;

    public function Abastecer($qtd)
    {
        if ($qtd < $this->estoque) {
            $this->estoque -= $qtd;
            array_push($this->abastecimento, $qtd);
            return true;
        } else {
            return false;
        }
    }
    public function Repor($qtd) {
        $this->estoque += $qtd;
    }
    public function Listar() {
        $n = 1;
        foreach ($this->abastecimento as $A) {
            print "Abastecimento $n: $A litros\n";
            $n++;
            }

    }

    /**
     * Get the value of estoque
     */
    public function getEstoque()
    {
        return $this->estoque;
    }

    /**
     * Set the value of estoque
     */
    public function setEstoque($estoque): self
    {
        $this->estoque = $estoque;

        return $this;
    }

    /**
     * Get the value of abastecimento
     */
    public function getAbastecimento()
    {
        return $this->abastecimento;
    }

    /**
     * Set the value of abastecimento
     */
    public function setAbastecimento($abastecimento): self
    {
        $this->abastecimento = $abastecimento;

        return $this;
    }
}

$posto = new Posto();
$posto->setEstoque(0);
$posto->setAbastecimento(array());
do {
print "
        ****************************
        *           Posto          *
        ****************************
        * 1- Abastecer             *
        * 2- Repor estoque         *
        * 3- Listar abastecimentos *         
        ****************************
        * 0- Sair                  *
        ****************************\n";

$opcao = readline();
print "\n\n";

switch ($opcao) {
    case 1:
        $posto->Abastecer(readline("Quantos litros deseja? "));

        break;

    case 2:
        $posto->Repor(readline("Quantos litros deseja repor? "));

        break;

    case 3:
        $posto->Listar();
        break;
    case 0:
        print "Saindo.. \n";
        break;

    default:
        print "Opção inválida \n";
        break;
} 
} while ($opcao != 0);
