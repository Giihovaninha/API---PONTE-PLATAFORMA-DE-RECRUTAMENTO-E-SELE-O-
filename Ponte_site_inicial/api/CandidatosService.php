<?php

include 'Candidatos.php';

class CandidatosService
{
    // POST - Incluir candidato
    public function post()
    {
        // Pegar os dados em formato JSON para incluir no BD.
        $dados = json_decode(file_get_contents('php://input'), true, 512);

        if ($dados == null) {
            throw new Exception("Falta os dados para incluir!");
        }

        return Candidatos::insert($dados);
    }

    // GET - Buscar candidato
    public function get($id = null)
    {
        if ($id) {
            // Buscar candidato pelo ID / Código
            return Candidatos::select($id);
        } else {
            // Buscar todos os candidatos da tabela
            return Candidatos::selectAll();
        }
    }

    // PUT - Alterar candidato
    public function put($id = null)
    {
        if ($id == null) {
            throw new Exception("Falta o código!");
        }

        // Pegar os dados em formato JSON para alterar no BD.
        $dados = json_decode(file_get_contents('php://input'), true, 512);

        if ($dados == null) {
            throw new Exception("Falta as informações!");
        }

        // Alterar os dados do candidato
        return Candidatos::update($id, $dados);
    }

    // DELETE - Deletar candidato
    public function delete($id = null)
    {
        if ($id == null) {
            throw new Exception("Falta o código!");
        }

        // Excluir os dados do candidato
        return Candidatos::delete($id);
    }
}

?>