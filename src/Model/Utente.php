<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Pessoa que vive num lar. As datas estão no formato AAAA-MM-DD.
 */
final class Utente
{
    public ?int $idUtente = null; // null enquanto não está gravado
    public int $idLar;
    public string $nome;
    public string $dataNascimento;
    public string $numeroUtente;
    public ?string $quarto = null;
    public ?string $contactoNome = null;
    public ?string $contactoTelefone = null;
    public ?string $observacoes = null;
    public string $dataEntrada;
    public bool $ativo = true;
    public string $nomeLar = '';

    public function idade(): int
    {
        $nascimento = new \DateTime($this->dataNascimento);
        $hoje = new \DateTime('today');

        return $nascimento->diff($hoje)->y;
    }
}
