<?php

function listaIcones(): array
{
    return [
        'chocolate'    => '<rect x="5" y="3" width="14" height="18" rx="2"/><line x1="5" y1="9" x2="19" y2="9"/><line x1="5" y1="15" x2="19" y2="15"/><line x1="12" y1="3" x2="12" y2="21"/>',
        'garrafa'      => '<path d="M8 2h8l-1 4h2v14a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V6h2L8 2z"/><line x1="7" y1="10" x2="17" y2="10"/>',
        'relogio'      => '<circle cx="12" cy="12" r="6"/><polyline points="12 9 12 12 14 13"/><path d="M9 2h6l1 4H8l1-4zm0 20h6l1-4H8l1 4z"/>',
        'guarda_chuva' => '<path d="M22 12a10.06 10.06 0 0 0-20 0Z"/><path d="M12 12v8a2 2 0 0 0 4 0"/><path d="M12 2v1"/>',
        'bola'         => '<circle cx="12" cy="12" r="10"/><polygon points="12 7 16 10 14.5 15 9.5 15 8 10"/>',
        'patins'       => '<path d="M4 15V7h6l2 4h6a2 2 0 0 1 2 2v2H4z"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
        'controle'     => '<rect x="2" y="6" width="20" height="12" rx="4"/><line x1="6" y1="12" x2="10" y2="12"/><line x1="8" y1="10" x2="8" y2="14"/><circle cx="15" cy="11" r="1"/><circle cx="17" cy="13" r="1"/>',
        'pelucia'      => '<circle cx="7" cy="6" r="2.5"/><circle cx="17" cy="6" r="2.5"/><circle cx="12" cy="13" r="7"/><circle cx="10" cy="12" r="1"/><circle cx="14" cy="12" r="1"/><ellipse cx="12" cy="15" rx="2" ry="1.5"/>',
        'oculos'       => '<circle cx="6" cy="14" r="4"/><circle cx="18" cy="14" r="4"/><line x1="10" y1="14" x2="14" y2="14"/><path d="M2 14l2-6M22 14l-2-6"/>',
        'casaco'       => '<path d="M6 3l-4 4 3 3 2-2v13h10V8l2 2 3-3-4-4-3 2h-6L6 3z"/><line x1="12" y1="5" x2="12" y2="21"/>',
        'bone'         => '<path d="M4 14a8 8 0 0 1 16 0v2H4v-2z"/><path d="M14 16h8a2 2 0 0 1-2 2H4"/>',
        'bolsa'        => '<rect x="4" y="8" width="16" height="13" rx="2"/><path d="M8 8V6a4 4 0 0 1 8 0v2"/>',
        'maquiagem'    => '<rect x="8" y="11" width="8" height="10" rx="1"/><path d="M9 11V5l6-2v8"/>',
        'anel'         => '<circle cx="12" cy="14" r="6"/><polygon points="12 3 9 6 12 8 15 6"/>',
        'fone'         => '<path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="13" width="4" height="7" rx="1.5"/><rect x="17" y="13" width="4" height="7" rx="1.5"/>',
        'celular'      => '<rect x="6" y="2" width="12" height="20" rx="2"/><line x1="11" y1="18" x2="13" y2="18"/>',
        'notebook'     => '<rect x="3" y="4" width="18" height="12" rx="2"/><path d="M1 18h22l-2 2H3l-2-2z"/>',
        'camera'       => '<rect x="2" y="6" width="20" height="14" rx="2"/><path d="M8 6l2-3h4l2 3"/><circle cx="12" cy="13" r="4"/>',
        'livro'        => '<path d="M4 4h6a2 2 0 0 1 2 2v14a2 2 0 0 0-2-2H4V4z"/><path d="M20 4h-6a2 2 0 0 0-2 2v14a2 2 0 0 1 2-2h6V4z"/>',
        'caderno'      => '<rect x="5" y="2" width="15" height="20" rx="2"/><line x1="9" y1="2" x2="9" y2="22"/><line x1="3" y1="6" x2="6" y2="6"/><line x1="3" y1="12" x2="6" y2="12"/><line x1="3" y1="18" x2="6" y2="18"/>',
        'cartao'       => '<rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/><line x1="6" y1="15" x2="10" y2="15"/>',
        'caneta'       => '<path d="M17 3a2.8 2.8 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>',
        'chave'        => '<circle cx="8" cy="15" r="4"/><path d="M11 12l9-9m-3 3l3 3m-5-1l2 2"/>',
        'ferramenta'   => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
    ];
}

function renderIcone(?string $valor, int $tamanho = 36): string
{
    $icones = listaIcones();
    $chave  = trim((string) $valor);

    // Se vier um texto desconhecido ou "?" de registro antigo, usa ícone padrão de caixa
    $miolo = $icones[$chave]
        ?? '<path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>';

    return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $tamanho . '" height="' . $tamanho . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $miolo . '</svg>';
}