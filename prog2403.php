<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividades Programação - 24/03</title>
</head>
<body>
    <h1>Atividades Programação - 24/03</h1>
</body>
</html>

<?php
     class Livro {
        public $titulo;
        public $autor;
        public $numeroPaginas;
        public $anoPublic;
     }

     $Livro = new Livro ();
     $Livro->titulo = "A paixão segundo G.H.";
     $Livro->autor = "Clarice Lispector";
     $Livro->numeroPaginas = 185;
     $Livro->anoPublic = 1964;
    

     echo "<h2>Atividade 1 <br>- Livro</h2>";
     echo "Título: $Livro->titulo <br>";
     echo "Autor: $Livro->autor <br>";
     echo "Número de Páginas $Livro->numeroPaginas <br><br>";

     class Funcionario {
        public $nome;
        public $cargo;
        public $salario;
        public $dataAdmissao;
     }

     $Funcionario = new Funcionario ();
     $Funcionario->nome = "Robson";
     $Funcionario->cargo = "inspetor";
     $Funcionario->salario = 1500;
     $Funcionario->dataAdmissao = 2020;
    

     echo "<h2>Atividade 2 <br>- Funcionário</h2>";
     echo "Nome: $Funcionario->nome <br>";
     echo "Cargo: $Funcionario->cargo  <br>";
     echo "Salário Anual" . ($Funcionario->salario*12) . "<br><br>";

     class Carro {
        public $marca;
        public $modelo;
        public $ano;
        public $cor;
        public $velocidadeMax;

        public function acelerar(){
            echo "acelerando";
        }

         public function frear(){
            echo "freando";
        }

     }

     $Carro = new Carro ();
     $Carro->marca = "Volkswaken";
     $Carro->modelo = "kombi";
     $Carro->ano = 2006;
     $Carro->cor = "laranja";
     $Carro->velocidadeMax = 130;
    

     echo "<h2>Atividade 3 <br>- Carro</h2>";
     echo "Marca: $Carro->marca  <br>";
     echo "Modelo: $Carro->modelo <br>";
     echo "Ano: $Carro->ano <br>";
     echo "Cor: $Carro->cor <br>";
     echo "Velocidade Máxima: $Carro->velocidadeMax  <br>";

    echo "Métodos <br>";

    $Carro->acelerar();
    $Carro->frear();

    class Aluno {
        public $nome;
        public $matricula;
        public $media;
        public $situacao;

        public function calcularMedia(){
            $this->media = ($this->nota1 + $this->nota2) / 2;

            if($this->media >= 7){
                $this->situacao = "Aprovado";
            }else {
                $this->situacao = "Reprovado";
            }
        }

     }

     $Aluno = new Aluno ();
     $Aluno->nome = "Bianca";
     $Aluno->matricula = "2026305540";
     $Aluno->nota1 = 7.0;
     $Aluno->nota2 = 8.0;

     $Aluno->calcularMedia();

     echo "<h2>Atividade 4 <br>- Aluno</h2>";
     echo "Nome: $Aluno->nome  <br>";
     echo "Matricula: $Aluno->matricula  <br>";
     echo "Nota 1: $Aluno->nota1  <br>";
     echo "Nota 2: $Aluno->nota2  <br>";
     echo "Média: $Aluno->media <br>";
     echo "Situação: $Aluno->situacao <br>";

     class Retangulo {
        public $comprimento;
        public $largura;

        public function calcularArea(){
            $this->area = ($this->comprimento * $this->largura);
        }

        public function calcularPerimetro(){
            $this->perimetro = ($this->comprimento*2 + $this->largura*2) ;
        }

     }

     $Retangulo = new Retangulo ();
     $Retangulo->comprimento = "30";
     $Retangulo->largura = "10";

     $Retangulo->calcularArea();
     $Retangulo->calcularPerimetro();
     

     echo "<h2>Atividade 5 <br>- Retangulo</h2>";
     echo "Comprimento: $Retangulo->comprimento  <br>";
     echo "Largura: $Retangulo->largura  <br>";
     echo "Área: $Retangulo->area  <br>";
     echo "Perímetro: $Retangulo->perimetro  <br>";

     class Conta {
        public $numeroConta;
        public $titular;
        public $saldo;
        public $taxaJuros;


        public function depositar(){
            echo "depositando";
        }

         public function sacar(){
            echo "sacando";
        }

        public function exibirSaldo(){
            echo "exibindo saldo";
        }

    

     }

     class Triangulo {
         public $base;
         public $altura;
         public $lado1;
         public $lado2;
         public $lado3;
         public $area;
         public $tipo;
     
         public function calcularArea(){
             $this->area = ($this->base * $this->altura) / 2;
         }
     
         public function verificarTipo(){
     
             if($this->lado1 == $this->lado2 and $this->lado2 == $this->lado3){
                 $this->tipo = "Equilatero";
             }
     
             elseif($this->lado1 == $this->lado2 or $this->lado1 == $this->lado3 or $this->lado2 == $this->lado3){
                 $this->tipo = "Isosceles";
             }
     
             else{
                 $this->tipo = "Escaleno";
             }
     
         }
     }
     
     $Triangulo = new Triangulo();
     $Triangulo->base = 3;
     $Triangulo->altura = 20;
     
     $Triangulo->lado1 = 5;
     $Triangulo->lado2 = 7;
     $Triangulo->lado3 = 11;
     
     $Triangulo->calcularArea();
     $Triangulo->verificarTipo();
     
     echo "<h2>Atividade 7 <br>- Triangulo</h2>";
     echo "Base: $Triangulo->base <br>";
     echo "Altura: $Triangulo->altura <br>";
     echo "Área: $Triangulo->area <br>";
     echo "Tipo: $Triangulo->tipo <br>";

     class Pessoa {
         public $nome;
         public $genero;
         public $ano;
         public $mes;
         public $dia;
     
         public function calcularIdade(){
                
             $anoAtual = date("Y");
             $mesAtual = date("m");
             $diaAtual = date("d");
     
             $anos = $anoAtual - $this->ano;
             $meses = $mesAtual - $this->mes;
             $dias = $diaAtual - $this->dia;
     
             if ($dias < 0){
                 $dias += 30;
                 $meses--;
             }
     
             if ($meses < 0){
                 $meses += 12;
                 $anos--;
             }
     
             return "$anos anos, $meses meses e $dias dias";
         }
     }
     
     $Pessoa = new Pessoa();
     $Pessoa->nome = "Wellynton";
     $Pessoa->ano = 2002;
     $Pessoa->mes = 6;
     $Pessoa->dia = 9;
     $Pessoa->genero = "Masculino";
     
     echo "<h2>Atividade 9 <br>- Pessoa</h2>";
     echo "Nome: $Pessoa->nome<br>";
     echo "Gênero: $Pessoa->genero<br>";
     echo "Idade: " . $Pessoa->calcularIdade() . "<br>";
    
     class Produto {
        public $nome;
        public $preço;
        public $estoque;

        function adicionar($q){
            $this->estoque += $q;
        }
    
        function remover($q){
            $this->estoque -= $q;
        }
     }

     $Produto = new Produto ();
     $Produto->nome = "Estilhaça-me";
     $Produto->preço = "R$50,00";
     $Produto->estoque = 200;

     $Produto->adicionar(20);
     $Produto->remover(15);

     echo "<h2>Atividade 10 <br>- Produto</h2>";
     echo "Nome: $Produto->nome <br>";
     echo "Preço: $Produto->preço <br>";
     echo "Estoque $Produto->estoque <br><br>";

?>