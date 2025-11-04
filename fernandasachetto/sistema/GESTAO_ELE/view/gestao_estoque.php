<?php
require_once "./../Controller/controller_eletrodomesticos.php";

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$eletrodomesticos = new eletrodomesticos();
if (isset($_POST['botao_pesquisar'])) {
    $resultados = $eletrodomesticos->filtrar_eletrodomesticos($_POST['pesquisar']);
} else {
    $resultados = $eletrodomesticos->listar_eletrodomesticos();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Estoque</title>
    <style>
        table {
            border-collapse: collapse;
        }
        tr, td, th {
            padding: 12px;
        }
    </style>
</head>
<body>
    <h1>Gestão de Estoque</h1>
    <form method="POST">
        <input type="search" id="pesquisar" name="pesquisar" placeholder="Pesquisar...">
        <input type="submit" id="botao_pesquisar" name="botao_pesquisar" value="Filtrar">
    </form>

    <br>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Fornecedor</th>
            <th>Categoria</th>
            <th>Potencia</th>
            <th>Consumo</th>
            <th>Garantia</th>
            <th>Prioridade</th>
            <th>Atualizar Estoque</th>
            <th>Ação</th>
            <th>Quantidade a alterar</th>
            <th>Atualizar Estoque</th>
        </tr>
        <?php
        if (count($resultados) > 0) {
            foreach ($resultados as $r) {
                echo "<form method='POST' action='./../Controller/controller_estoque.php'>";
                echo "<tr>";  
                echo "<td><input type='number' name='ID_ELE' id='ID_ELE' value='" . $r["ID_ELE"] . "' readonly></td>";
                echo "<td>" . $r["NOME_ELE"] . "</td>";
                echo "<td>" . $r["FORNECEDOR_ELE"] . "</td>";
                echo "<td>" . $r["CATEGORIA_ELE"] . "</td>";
                echo "<td>" . $r["POTENCIA_ELE"] . "</td>"; 
                echo "<td>" . $r["CONSUMO_ELE"] . "</td>";
                echo "<td>" . $r["GARANTIA_ELE"] . "</td>";
                echo "<td>" . $r["PRIORIDADE_ELE"] . "</td>";
                echo "<td><input type='number' name='estoque_qtd' id='estoque_qtd' value='" . $r["QUANTIDADE_ESTOQUE"] . "' readonly></td>";
                echo "<td>
                        <select id='acao_estoque' name='acao_estoque'>
                            <option value=''>Selecione...</option>
                            <option value='entrada'>Entrada no Estoque</option>
                            <option value='saida'>Saída do Estoque</option>
                        </select>
                    </td>";
                echo "<td><input type='number' id='qtd_aumentar_diminuir' name='qtd_aumentar_diminuir' min='0'></td>";
                echo "<td><input type='submit' id='botao_atualizar' name='botao_atualizar' value='Atualizar Estoque'></td>";
                echo "</tr>";    
                echo "</form>";
            }
        } else {
            echo "<tr>";
            echo "<th colspan='11'>Nenhum eletrodomesticos cadastrado!</th>";
            echo "</tr>";       
        }
        ?>
    </table>
    <br><br>
    <a href="inicial.php"><button>Voltar</button></a>
</body>
</html>