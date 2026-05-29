<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resolução Lista de Revisão - POO</title>
</head>
<body>

<h1>Resolução Lista de Revisão<br>Yasmin M Balefo - 24/05</h1>

<?php

class Livro {
    private $titulo;
    private $autor;
    private $paginas;

    public function __construct($titulo, $autor, $paginas) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->paginas = $paginas;
    }

    public function getTitulo() { return $this->titulo; }
    public function setTitulo($titulo) { $this->titulo = $titulo; }

    public function getAutor() { return $this->autor; }
    public function setAutor($autor) { $this->autor = $autor; }

    public function getPaginas() { return $this->paginas; }
    public function setPaginas($paginas) { $this->paginas = $paginas; }

    public function exibir() {
        echo "Título: " . $this->getTitulo() . "<br>";
        echo "Autor: " . $this->getAutor() . "<br>";
        echo "Páginas: " . $this->getPaginas() . "<br>";
    }
}

echo "<h2>Atividade 8 <br>- Livro</h2>";
$livro1 = new Livro("Rádio Silêncio", "Alice Oseman", 405);
$livro2 = new Livro("A cabeça do santo", "Socorro Acioli", 129);

echo "Livro 1:<br>";
$livro1->exibir();
echo "<br>Livro 2:<br>";
$livro2->exibir();

echo "<br>";

class ContaBancaria {
    private $titular;
    private $saldo;

    public function __construct($titular) {
        $this->titular = $titular;
        $this->saldo = 0;
    }

    public function getTitular() { return $this->titular; }
    public function getSaldo() { return $this->saldo; }

    public function depositar($valor) {
        if ($valor > 0) {
            $this->saldo += $valor;
            echo "Depositando R$ " . number_format($valor, 2, ",", ".") . "<br>";
        } else {
            echo "Valor de depósito inválido<br>";
        }
    }

    public function sacar($valor) {
        if ($valor > $this->saldo) {
            echo "Saldo insuficiente para o saque de R$ " . number_format($valor, 2, ",", ".") . "<br>";
            return;
        }
        if ($valor > 0) {
            $this->saldo -= $valor;
            echo "Sacando R$ " . number_format($valor, 2, ",", ".") . "<br>";
        }
    }
}

echo "<h2>Atividade 9 <br>- Conta Bancária</h2>";
$conta = new ContaBancaria("Mauricio Silveira");
echo "Titular: " . $conta->getTitular() . "<br><br>";

echo "Métodos <br>";
$conta->depositar(500);
$conta->sacar(200);

echo "<br>Saldo atual: R$ " . number_format($conta->getSaldo(), 2, ",", ".") . "<br>";

echo "<br>";

class Aluno {
    private $nome;
    private $nota1;
    private $nota2;

    public function __construct($nome, $nota1, $nota2) {
        $this->nome = $nome;
        $this->setNota1($nota1);
        $this->setNota2($nota2);
    }

    public function getNome() { return $this->nome; }
    public function setNome($nome) { $this->nome = $nome; }

    public function getNota1() { return $this->nota1; }
    public function setNota1($nota1) {
        if ($nota1 >= 0 && $nota1 <= 10) {
            $this->nota1 = $nota1;
        } else {
            echo "Nota 1 inválida!<br>";
        }
    }

    public function getNota2() { return $this->nota2; }
    public function setNota2($nota2) {
        if ($nota2 >= 0 && $nota2 <= 10) {
            $this->nota2 = $nota2;
        } else {
            echo "Nota 2 inválida!<br>";
        }
    }

    public function calcularMedia() {
        return ($this->nota1 + $this->nota2) / 2;
    }

    public function situacao() {
        $media = $this->calcularMedia();
        if ($media >= 5) {
            echo "Situação: Aprovado<br>";
        } else {
            echo "Situação: Reprovado<br>";
        }
    }
}

echo "<h2>Atividade 10 <br>- Aluno com Média</h2>";
$aluno = new Aluno("Catharina", 7.5, 4.5);
echo "Nome: " . $aluno->getNome() . "<br>";
echo "Nota 1: " . $aluno->getNota1() . "<br>";
echo "Nota 2: " . $aluno->getNota2() . "<br><br>";

echo "Métodos <br>";
echo "Média: " . $aluno->calcularMedia() . "<br>";
$aluno->situacao();

echo "<br>";

class Retangulo {
    private $largura;
    private $altura;

    public function __construct($largura, $altura) {
        $this->setLargura($largura);
        $this->setAltura($altura);
    }

    public function getLargura() { return $this->largura; }
    public function setLargura($largura) {
        if ($largura > 0) $this->largura = $largura;
    }

    public function getAltura() { return $this->altura; }
    public function setAltura($altura) {
        if ($altura > 0) $this->altura = $altura;
    }

    public function calcularArea() {
        return $this->largura * $this->altura;
    }

    public function calcularPerimetro() {
        return 2 * ($this->largura + $this->altura);
    }
}

echo "<h2>Atividade 11 <br>- Retângulo</h2>";
$r1 = new Retangulo(10, 5);
$r2 = new Retangulo(7, 8);

echo "Retângulo 1 -> Área: " . $r1->calcularArea() . " | Perímetro: " . $r1->calcularPerimetro() . "<br>";
echo "Retângulo 2 -> Área: " . $r2->calcularArea() . " | Perímetro: " . $r2->calcularPerimetro() . "<br><br>";

echo "Métodos (Comparação) <br>";
if ($r1->calcularArea() > $r2->calcularArea()) {
    echo "O primeiro retângulo tem a maior área.<br>";
} elseif ($r2->calcularArea() > $r1->calcularArea()) {
    echo "O segundo retângulo tem a maior área.<br>";
} else {
    echo "Ambos têm a mesma área.<br>";
}

echo "<br>";

class Funcionario {
    private $nome;
    private $cargo;
    private $salario;

    public function __construct($nome, $cargo, $salario) {
        $this->nome = $nome;
        $this->cargo = $cargo;
        $this->salario = $salario;
    }

    public function getNome() { return $this->nome; }
    public function getCargo() { return $this->cargo; }
    public function getSalario() { return $this->salario; }

    public function aumentarSalario($percentual) {
        if ($percentual > 0) {
            $this->salario = $this->salario * (1 + $percentual / 100);
        }
    }
}

echo "<h2>Atividade 12 <br>- Funcionário com Salário</h2>";
$func = new Funcionario("Amélia", "Nutricionista", 3000.00);

echo "Nome: " . $func->getNome() . "<br>";
echo "Cargo: " . $func->getCargo() . "<br><br>";

echo "Antes do aumento <br>";
echo "Salário: R$ " . number_format($func->getSalario(), 2, ",", ".") . "<br><br>";

echo "Métodos <br>";
echo "Aplicando aumento de 15%<br><br>";
$func->aumentarSalario(15);

echo "Depois do aumento <br>";
echo "Salário: R$ " . number_format($func->getSalario(), 2, ",", ".") . "<br>";

echo "<br>";

class Temperatura {
    private $celsius;

    public function __construct($celsius) {
        $this->celsius = $celsius;
    }

    public function getCelsius() { return $this->celsius; }
    public function setCelsius($celsius) { $this->celsius = $celsius; }

    public function paraFahrenheit() {
        return ($this->celsius * 9 / 5) + 32;
    }

    public function paraKelvin() {
        return $this->celsius + 273.15;
    }

    public function exibirTodasConversoes() {
        echo "Celsius: " . $this->getCelsius() . "°C | Fahrenheit: " . $this->paraFahrenheit() . "°F | Kelvin: " . $this->paraKelvin() . "K<br>";
    }
}

echo "<h2>Atividade 13 <br>- Temperatura</h2>";
echo "Métodos (Conversões) <br>";
$t1 = new Temperatura(0);
$t2 = new Temperatura(100);
$t3 = new Temperatura(37);

$t1->exibirTodasConversoes();
$t2->exibirTodasConversoes();
$t3->exibirTodasConversoes();

echo "<br>";

class Estoque {
    private $produtos = [];

    public function adicionarProduto($nome, $quantidade) {
        $this->produtos[] = [
            'nome' => $nome,
            'qtd' => $quantidade
        ];
    }

    public function listarProdutos() {
        foreach ($this->produtos as $p) {
            echo "Produto: " . $p['nome'] . " | Qtd: " . $p['qtd'] . "<br>";
        }
    }

    public function totalItens() {
        $total = 0;
        foreach ($this->produtos as $p) {
            $total += $p['qtd'];
        }
        return $total;
    }
}

echo "<h2>Atividade 14 <br>- Estoque</h2>";
$estoque = new Estoque();
$estoque->adicionarProduto("Notebook", 5);
$estoque->adicionarProduto("Mouse Sem Fio", 20);
$estoque->adicionarProduto("Monitor 24'", 8);

echo "Itens no Estoque:<br>";
$estoque->listarProdutos();

echo "<br>Métodos <br>";
echo "Total de itens no estoque: " . $estoque->totalItens() . "<br>";

echo "<br>";

class Contato {
    private $nome;
    private $telefone;

    public function __construct($nome, $telefone) {
        $this->nome = $nome;
        $this->telefone = $telefone;
    }

    public function getNome() { return $this->nome; }
    public function getTelefone() { return $this->telefone; }
}

class Agenda {
    private $contatos = [];

    public function adicionarContato($nome, $telefone) {
        $this->contatos[] = new Contato($nome, $telefone);
    }

    public function listar() {
        foreach ($this->contatos as $c) {
            echo "Nome: " . $c->getNome() . " | Tel: " . $c->getTelefone() . "<br>";
        }
    }
}

echo "<h2>Atividade 15 <br>- Agenda (Desafio)</h2>";
$minhaAgenda = new Agenda();
$minhaAgenda->adicionarContato("José Dias", "(11) 98888-1111");
$minhaAgenda->adicionarContato("Odacir Lima", "(21) 97777-2222");
$minhaAgenda->adicionarContato("Bethina Dias", "(51) 96666-3333");

echo "Métodos (Listar Contatos) <br>";
$minhaAgenda->listar();

echo "<br>";
?>

</body>
</html>