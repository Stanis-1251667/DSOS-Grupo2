<?php

declare(strict_types=1);

namespace App\BLL;

use App\DAL\Interfaces\IUtilizadorDAL;
use App\DAL\UtilizadorDAL;
use App\Exception\CamposInvalidosException;
use App\Exception\DataAccessException;
use App\Exception\ValidacaoException;
use App\Model\Enums\Perfil;
use App\Model\Lar;
use App\Model\Utilizador;

/**
 * Regras das contas (UC1.04 a UC1.08 e UC1.13). O administrador do lar só vê as do seu lar e só cria técnicos;
 * o administrador geral gere as de todos os lares e é o único que cria administradores do lar.
 */
final class ContaBLL
{
    private const MYSQL_VALOR_REPETIDO = 1062;
    private const TAMANHO_PASSWORD = 10;
    // Sem 0, O, 1, l nem I, que se confundem quando a palavra-passe é copiada à mão.
    private const LETRAS_PASSWORD = 'abcdefghijkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    private IUtilizadorDAL $dal;
    private int $idUtilizador;
    private ?int $idLar; // null no administrador geral

    /** @param array $utilizador o utilizador da sessão */
    public function __construct(array $utilizador)
    {
        $this->dal = new UtilizadorDAL();
        $this->idUtilizador = $utilizador['id_utilizador'];
        $this->idLar = $utilizador['perfil'] === Perfil::ADMIN_GERAL->value ? null : (int) $utilizador['id_lar'];
    }

    public function adminGeral(): bool
    {
        return $this->idLar === null;
    }

    /**
     * Contas que passam nos filtros do ecrã: pesquisa, lar, perfil e estado. Um filtro vazio não conta.
     *
     * @return Utilizador[]
     */
    public function pesquisar(array $filtros): array
    {
        $ativo = match ($this->texto($filtros, 'estado')) {
            'ativas' => true,
            'desativadas' => false,
            default => null,
        };
        // O filtro do lar só serve ao administrador geral; os outros veem sempre só o seu.
        $lar = $this->texto($filtros, 'lar');
        $idLar = $this->idLar ?? ($lar === '' ? null : (int) $lar);

        return $this->dal->pesquisar(
            $this->texto($filtros, 'pesquisa'),
            $idLar,
            Perfil::tryFrom($this->texto($filtros, 'perfil')),
            $ativo
        );
    }

    /** Devolve null se a conta não existir ou se for de outro lar. */
    public function obter(int $idUtilizador): ?Utilizador
    {
        $conta = $this->dal->obterPorId($idUtilizador);
        if ($conta === null || (!$this->adminGeral() && $conta->idLar !== $this->idLar)) {
            return null;
        }
        return $conta;
    }

    public function ePropria(Utilizador $conta): bool
    {
        return $conta->idUtilizador === $this->idUtilizador;
    }

    /** @return Lar[] lares para filtrar as contas; só o administrador geral escolhe o lar */
    public function lares(): array
    {
        return $this->adminGeral() ? (new LarBLL())->pesquisar([]) : [];
    }

    /** @return Lar[] lares onde se pode criar uma conta */
    public function laresParaEscolher(): array
    {
        return array_filter($this->lares(), fn(Lar $lar) => $lar->ativo);
    }

    /**
     * Cria uma conta com os dados do formulário e devolve a palavra-passe temporária.
     * É a única vez que se pode ver: na base de dados só fica o hash.
     */
    public function criar(Utilizador $conta, array $dados): string
    {
        $erros = [];
        if ($this->adminGeral()) {
            $erros = $this->escolherLarEPerfil($conta, $dados);
        } else {
            $conta->idLar = $this->idLar;
            $conta->perfil = Perfil::TECNICO;
        }
        $conta->nomeUtilizador = $this->texto($dados, 'nome_utilizador');
        $erros['nome_utilizador'] = $this->validarNomeUtilizador($conta->nomeUtilizador);
        $this->preencherEValidar($conta, $dados, $erros);

        $password = $this->gerarPassword();
        $conta->passwordHash = password_hash($password, PASSWORD_BCRYPT);
        try {
            $conta->idUtilizador = $this->dal->inserir($conta);
        } catch (DataAccessException $e) {
            // Duas contas com o mesmo nome criadas ao mesmo tempo: a base de dados recusa a segunda.
            if ($e->getCode() === self::MYSQL_VALOR_REPETIDO) {
                throw new CamposInvalidosException(['nome_utilizador' => 'Este nome de utilizador já está a ser usado.']);
            }
            throw $e;
        }
        return $password;
    }

    /** Só muda o nome e o email. O nome de utilizador, o perfil e o lar ficam sempre os mesmos. */
    public function editar(Utilizador $conta, array $dados): void
    {
        $this->preencherEValidar($conta, $dados, []);
        $this->dal->atualizar($conta);
    }

    public function mudarEstado(Utilizador $conta, bool $ativo): void
    {
        $this->verificarMudarEstado($conta, $ativo);
        $this->dal->mudarEstado($conta->idUtilizador, $ativo);
    }

    /** Lança ValidacaoException se a conta não puder ser desativada ou reativada. */
    public function verificarMudarEstado(Utilizador $conta, bool $ativo): void
    {
        if (!$ativo && $this->ePropria($conta)) {
            throw new ValidacaoException('Não pode desativar a sua própria conta.');
        }
        if ($ativo && $conta->perfil === Perfil::ADMIN_LAR) {
            $atual = $this->dal->obterAdministradorAtivo($conta->idLar);
            if ($atual !== null && $atual->idUtilizador !== $conta->idUtilizador) {
                throw new ValidacaoException(
                    "O $conta->nomeLar já tem um administrador ativo: $atual->nome. Desative primeiro essa conta."
                );
            }
        }
    }

    /** Troca a palavra-passe por uma temporária e devolve-a. Tal como ao criar a conta, só se pode ver esta vez. */
    public function reporPassword(Utilizador $conta): string
    {
        $this->verificarReporPassword($conta);

        $password = $this->gerarPassword();
        $this->dal->reporPassword($conta->idUtilizador, password_hash($password, PASSWORD_BCRYPT));
        return $password;
    }

    /** Lança ValidacaoException se a palavra-passe da conta não puder ser reposta. */
    public function verificarReporPassword(Utilizador $conta): void
    {
        if ($this->ePropria($conta)) {
            throw new ValidacaoException('Para mudar a sua, use a página "Mudar palavra-passe" do menu.');
        }
        if (!$conta->ativo) {
            throw new ValidacaoException('Esta conta está desativada. Reative-a primeiro.');
        }
    }

    /** Passa o lar e o perfil do formulário para a conta e devolve os erros. */
    private function escolherLarEPerfil(Utilizador $conta, array $dados): array
    {
        $erros = [];
        $conta->idLar = (int) $this->texto($dados, 'id_lar');
        $larValido = in_array($conta->idLar, array_column($this->laresParaEscolher(), 'idLar'), true);
        if (!$larValido) {
            $erros['id_lar'] = 'Escolha o lar.';
        }

        $perfil = Perfil::tryFrom($this->texto($dados, 'perfil'));
        if ($perfil === null || $perfil === Perfil::ADMIN_GERAL) {
            $erros['perfil'] = 'Escolha o perfil.';
            return $erros;
        }
        $conta->perfil = $perfil;

        $atual = $larValido && $perfil === Perfil::ADMIN_LAR ? $this->dal->obterAdministradorAtivo($conta->idLar) : null;
        if ($atual !== null) {
            $erros['perfil'] = "Este lar já tem um administrador ativo: $atual->nome.";
        }
        return $erros;
    }

    /** Valida o nome e o email. Se houver erros, lança CamposInvalidosException com esses e com os que já vinham. */
    private function preencherEValidar(Utilizador $conta, array $dados, array $erros): void
    {
        // Troca o apóstrofo curvo dos telemóveis pelo normal.
        $conta->nome = str_replace('’', "'", $this->texto($dados, 'nome'));
        $email = $this->texto($dados, 'email');
        $conta->email = $email === '' ? null : $email;

        $erros['nome'] = $this->validarNome($conta->nome);
        if ($conta->email !== null && (!filter_var($conta->email, FILTER_VALIDATE_EMAIL) || strlen($conta->email) > 100)) {
            $erros['email'] = 'O email não é válido.';
        }

        // Os campos certos ficaram com '' e o array_filter tira-os.
        $erros = array_filter($erros);
        if ($erros !== []) {
            throw new CamposInvalidosException($erros);
        }
    }

    // Os métodos validar... devolvem a mensagem de erro, ou '' se o valor estiver certo.

    private function validarNome(string $nome): string
    {
        if ($nome === '') {
            return 'Indique o nome.';
        }
        if (mb_strlen($nome) < 3 || mb_strlen($nome) > 100) {
            return 'O nome tem de 3 a 100 caracteres.';
        }
        // \p{L} é qualquer letra, com ou sem acento.
        if (!preg_match("/^\p{L}[\p{L}' -]*$/u", $nome)) {
            return 'O nome só pode ter letras, espaços, hífen e apóstrofo.';
        }
        return '';
    }

    private function validarNomeUtilizador(string $nomeUtilizador): string
    {
        if (!preg_match('/^[A-Za-z0-9._]{3,50}$/', $nomeUtilizador)) {
            return 'Use de 3 a 50 letras sem acentos, números, pontos ou _.';
        }
        if ($this->dal->obterPorNomeUtilizador($nomeUtilizador) !== null) {
            return 'Este nome de utilizador já está a ser usado.';
        }
        return '';
    }

    private function gerarPassword(): string
    {
        $password = '';
        for ($i = 0; $i < self::TAMANHO_PASSWORD; $i++) {
            $password .= self::LETRAS_PASSWORD[random_int(0, strlen(self::LETRAS_PASSWORD) - 1)];
        }
        return $password;
    }

    /** Valor de um campo do formulário, sem espaços a mais; '' se não vier ou não for texto. */
    private function texto(array $dados, string $campo): string
    {
        $valor = $dados[$campo] ?? '';
        if (!is_string($valor) || !mb_check_encoding($valor, 'UTF-8')) {
            return '';
        }
        return trim(preg_replace('/\s+/u', ' ', $valor));
    }
}
