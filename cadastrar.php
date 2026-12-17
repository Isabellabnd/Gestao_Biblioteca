<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão da Biblioteca</title>

    <?php
    include "conexao.php";
    ?>

</head>
<body>
   <main class= "bg-light">

   <div class = "item bg-gradient">
    <a href="cadastrar.php">Cadastrar novo registro</a>
   </div>

</body>
</html>

    <form action="" method="post">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">

                    <br>
                    <h2>Tarefas :: Listar</h2>
                    <br>

                    <div class="form-group">
                        <table>

                            <tr>
                                <th></th>
                                <th>Id</th>
                                <th>Autor</th>
                                <th>Livro</th>
                                <th>Emprestimo</th>
                            </tr>

                            <?php //Terminar de substituir os dados
                            
                            $sql = $conexao->prepare("SELECT * FROM tarefa ORDER BY data_entrega DESC");

                            $sql->execute();

                            $resultado = $sql->get_result();

                            while($registro = $resultado->fetch_assoc())
                                {
                                   $id = $registro["id"];
                                   $autor = $registro["autor"];
                                   $livro = $registro["livro"];
                                   $emprestico = $registro["emprestimo"];
                            ?>

                            <tr>
                                <td><?php echo $id ?></td>
                                <td><?php echo $autor ?></td>
                                <td><?php echo $livro ?></td>
                                <td><?php echo $emprestimo ?></td>
                            </tr>
                            
                            <?php }
                            ?>
                        
                        </table>
                    </div>

                    <br>

                    <div class="form-group">
                        <a href="index.php">
                            <button type="button" class="btn btn-danger" name="btVoltar">
                                Voltar
                            </button>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </form>
</body>

</html>