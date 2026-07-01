<?php

class Livro {
    private $titulo;
    private $autor;
    private $genero;
    private $qtdPaginas;
    private $valorPago;
    

    /**
     * Set the value of titulo
     */
    public function setTitulo($titulo): self
    {
        $this->titulo = $titulo;

        return $this;
    }

    /**
     * Get the value of autor
     */
    public function getAutor()
    {
        return $this->autor;
    }

    /**
     * Set the value of autor
     */
    public function setAutor($autor): self
    {
        $this->autor = $autor;

        return $this;
    }

    /**
     * Get the value of genero
     */
    public function getGenero()
    {
        return $this->genero;
    }

    /**
     * Set the value of genero
     */
    public function setGenero($genero): self
    {
        $this->genero = $genero;

        return $this;
    }

    /**
     * Get the value of qtdPaginas
     */
    public function getQtdPaginas()
    {
        return $this->qtdPaginas;
    }

    /**
     * Set the value of qtdPaginas
     */
    public function setQtdPaginas($qtdPaginas): self
    {
        $this->qtdPaginas = $qtdPaginas;

        return $this;
    }

    /**
     * Get the value of valorPago
     */
    public function getValorPago()
    {
        return $this->valorPago;
    }

    /**
     * Set the value of valorPago
     */
    public function setValorPago($valorPago): self
    {
        $this->valorPago = $valorPago;

        return $this;
    }
}

$livros = array();

do {
    print "
        **************************
        *          Pessoa        *
        **************************
        * 1- Cadastrar livro     *
        * 2- Listar livros       *
        * 3- Buscar livro        *
        * 4- Total gasto         *
        **************************
        * 0- Sair                *
        **************************\n";

    $opcao = readline();
    print "\n\n";

    switch ($opcao) {
        case 1:
            $livro = new Livro();
            $livro->setAutor(readline("Diga o autor do livro: "));
            $livro->setGenero(readline("Diga o gênero do livro: "));
            $livro->setQtdPaginas(readline("Diga a quantidade de páginas do livro: "));
            $livro->setTitulo(readline("Diga o título do livro: "));
            $livro->setValorPago(readline("Diga o valor pago pelo livro: "));
            array_push($livros, $livro);
            break;

        case 2:
            foreach ($livros as $l) {
                print $l;
            }
            print "\n";
            break;
        case 3:
            $valorTotal += $this->valorPago;
            print "Total gasto : $valorTotal";
            break;
        case 4:
        $indiceDigitado = (readline("Que livro você procura?"));
            if (isset($livros[$indiceDigitado])) {
                $livroEncontrado = $livros[$indiceDigitado];
                print "Livro encontrado: " . $livroEncontrado->getTitulo() . " - Autor: " . $livroEncontrado->getAutor();
            } else {
                print "Livro não encontrado. O índice especificado não existe no array.";
                return $this->titulo;
            }
            break;
        case 0:
            print "Saindo.. \n";
            break;

        default:
            print "Opção inválida \n";
            break;
    }
} while ($opcao != 0);
