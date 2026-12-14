<?php
declare(strict_types=1);

/**
 * Tipos de problema que a pessoa pode avisar (valor guardado em ocorrencias.tipo_problema).
 * A chave tem no máximo 50 caracteres, só minúsculas e "_". O banco não valida: quem valida é o PHP.
 * Para criar um tipo novo, basta acrescentar uma linha.
 */
return [
    'quebrado'        => ['rotulo' => 'Quebrado ou sem funcionar'],
    'obstruido'       => ['rotulo' => 'Obstruído ou bloqueado'],
    'sem_sinalizacao' => ['rotulo' => 'Sem sinalização'],
    'sujo_ou_danificado' => ['rotulo' => 'Sujo ou danificado'],
    'outro'           => ['rotulo' => 'Outro problema'],
];