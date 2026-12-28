<?php
$conta = ['conta/password' => 'Mudar palavra-passe'];

$utentesMedicamentos = [
    'utentes' => 'Utentes',
    'medicamentos' => 'Medicamentos',
    'medicamentos/importar' => 'Importar medicamentos (CSV)',
];

return [
    'ADMIN_GERAL' => [
        'Administração geral' => [
            'inicio' => 'Início',
            'lares' => 'Lares',
            'contas' => 'Contas',
            'estatisticas' => 'Estatísticas',
        ],
        'Utentes e medicamentos' => $utentesMedicamentos,
        'Conta' => $conta,
    ],
    'ADMIN_LAR' => [
        'Lar' => [
            'inicio' => 'Início',
            'contas' => 'Contas (técnicos)',
        ],
        'Utentes e medicamentos' => $utentesMedicamentos,
        'Conta' => $conta,
    ],
    'TECNICO' => [
        'Terapêuticas' => [
            'plano' => 'Plano do dia',
            'terapeuticas/nova' => 'Nova terapêutica',
            'tomas/sos' => 'Registar SOS',
            'terapeuticas' => 'Utentes e terapêuticas',
        ],
        'Consulta' => [
            'utentes' => 'Utentes',
            'medicamentos' => 'Medicamentos',
        ],
        'Stocks' => [
            'stock/utente' => 'Stock do utente',
            'stock/lar' => 'Stock do lar',
            'stock/encomendar' => 'A encomendar',
        ],
        'Conta' => $conta,
    ],
];
