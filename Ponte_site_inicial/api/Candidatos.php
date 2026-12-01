<?php

// inserir o arquivo 'config.php'
require_once 'config.php';

class Candidatos
{
    public static function insert($dados)
    {
        $tabela = "candidatos";

        $connPdo = new PDO(
            dbDrive . ':host=' . dbHost . '; dbname=' . dbName,
            dbUser,
            dbPass
        );

        $sql = "INSERT INTO $tabela (nome,email,telefone)
                VALUES (:nome,:email,:telefone)";

        $stmt = $connPdo->prepare($sql);

        $stmt->bindValue(':nome', $dados['nome']);
        $stmt->bindValue(':email', $dados['email']);
        $stmt->bindValue(':telefone', $dados['telefone']);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return [
                'erro' => false,
                'mensagem' => "Candidato cadastrado com sucesso!",
                'dados' => []
            ];
        } else {
            throw new Exception("Erro ao incluir!");
        }
    }

    public static function select($id)
    {
        $tabela = "candidatos";

        $connPdo = new PDO(
            dbDrive . ':host=' . dbHost . '; dbname=' . dbName,
            dbUser,
            dbPass
        );

        $sql = "SELECT * FROM $tabela WHERE codigo=:id";

        $stmt = $connPdo->prepare($sql);
        $stmt->bindValue(':id', $id);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $dados = $stmt->fetch(PDO::FETCH_ASSOC);

            return [
                'erro' => false,
                'mensagem' => "",
                'dados' => $dados
            ];
        } else {
            return [
                'erro' => false,
                'mensagem' => "Código não encontrado!",
                'dados' => []
            ];
        }
    }

    public static function selectAll()
    {
        $tabela = "candidatos";

        $connPdo = new PDO(
            dbDrive . ':host=' . dbHost . '; dbname=' . dbName,
            dbUser,
            dbPass
        );

        $sql = "SELECT * FROM $tabela";

        $stmt = $connPdo->prepare($sql);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return [
                'erro' => false,
                'mensagem' => "",
                'dados' => $dados
            ];
        } else {
            return [
                'erro' => false,
                'mensagem' => "Tabela vazia!",
                'dados' => []
            ];
        }
    }

    public static function update($id, $dados)
    {
        $tabela = "candidatos";

        $connPdo = new PDO(
            dbDrive . ':host=' . dbHost . '; dbname=' . dbName,
            dbUser,
            dbPass
        );

        $sql = "UPDATE $tabela
                SET nome=:nome,
                    email=:email,
                    telefone=:telefone
                WHERE codigo=:id";

        $stmt = $connPdo->prepare($sql);

        $stmt->bindValue(':id', $id);
        $stmt->bindValue(':nome', $dados['nome']);
        $stmt->bindValue(':email', $dados['email']);
        $stmt->bindValue(':telefone', $dados['telefone']);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return [
                'erro' => false,
                'mensagem' => "Dados do candidato alterados com sucesso!",
                'dados' => []
            ];
        } else {
            throw new Exception("Erro ao alterar");
        }
    }

    public static function delete($id)
    {
        $tabela = "candidatos";

        $connPdo = new PDO(
            dbDrive . ':host=' . dbHost . '; dbname=' . dbName,
            dbUser,
            dbPass
        );

        $sql = "DELETE FROM $tabela WHERE codigo=:id";

        $stmt = $connPdo->prepare($sql);
        $stmt->bindValue(':id', $id);

        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return [
                'erro' => false,
                'mensagem' => "Candidato excluído com sucesso!",
                'dados' => []
            ];
        } else {
            throw new Exception("Erro ao excluir");
        }
    }
}

?>