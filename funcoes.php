<?php
// Pequenas funções usadas em várias páginas

// Mostra uma data no formato português (dd/mm/aaaa), ou um traço se estiver vazia
function data_pt($data) {
    return $data ? date('d/m/Y', strtotime($data)) : '—';
}

// Mostra o estado de uma peça como uma "pílula" colorida
// Ex.: 'Por encomendar' -> <span class="estado estado-por-encomendar">Por encomendar</span>
function estado_peca($estado) {
    $classe = 'estado-' . str_replace(' ', '-', strtolower($estado));
    return '<span class="estado ' . $classe . '">' . htmlspecialchars($estado) . '</span>';
}

// Atalho para htmlspecialchars, que aceita valores vazios (NULL)
function h($texto) {
    return htmlspecialchars($texto ?? '');
}
