<?php
$connDb = new mysqli("127.0.0.1:3306","root","","bdKluxo");

$create = "insert into produtos values";
$read = "select * from produtos";

if (isset($_POST['testCon'])) {
    listProds();
}

if (isset($_POST['salvarProd'])) {
    createProd();
}


function connDatabase() {
    global $connDb;
    if ($connDb -> connect_error) {
        die("Erro de conexão ". $connDb -> connect_error);
    }
    echo "Conexão com banco de dados feita". "<br>";
}

function listProds() {
    global $connDb, $read;
    connDatabase();

    $result = $connDb->query($read);

    if ($result) {
        while($row = $result->fetch_assoc()) {
            echo "codigo: " . $row["codigo"]. " - nome: " . $row["nome"]. " - preco: " . $row["preco"]. " - estoque: " . $row["estoque"]. "<br>";
        }
        echo "Leitura dos dados concluída";
    } else {
        echo "Erro ao ler dados da tabela ". $connDb->error;
    }

    $connDb->close();

}

function createProd() {
    global $connDb, $create;
    $codigo = $_POST['codigo'];
    $categoria = $_POST['categoria'];
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $estoque = $_POST['estoque'];
    $acabamento = $_POST['acabamento'];
    $descricao = $_POST['descricao'];
    connDatabase();

    $insert = $connDb->query($create. "($codigo,'$categoria','$nome',$preco,$estoque,'$acabamento','$descricao');");

    if ($insert) {
        echo "<script>window.location.href = 'listaprodutos.php?sucesso';</script>";
    } else {
        echo "Erro ao inserir dados na tabela ". $connDb->error;
    }
}

?>