<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Strings (pt_br).
 *
 * @package    local_coursecovers
 * @copyright  2026 IFRS Campus Osório
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Capas das disciplinas';
$string['privacy:metadata'] = 'O plugin Capas das disciplinas não armazena dados pessoais.';
$string['covers'] = 'Capas';
$string['covers_desc'] = 'Pastas <code>Nome do curso/qualquer subpasta/Nome da disciplina.jpg</code>. A pasta do curso deve ter o nome da categoria do curso no Moodle ou de qualquer categoria acima dela (ex.: <code>Matemática - Licenciatura</code> para <code>Matemática - Licenciatura / 2026/2 / 2º Semestre</code>); o nome do arquivo deve ser o nome da disciplina. Acentos, maiúsculas, pontuação e texto entre parênteses são ignorados. Você pode enviar um ZIP e descompactá-lo aqui; depois apague o ZIP.';
$string['applied'] = 'Capas aplicadas: {$a}.';
$string['applyall'] = 'Aplicar as {$a} capas encontradas (só em cursos sem imagem)';
$string['nocover'] = 'Nenhuma capa encontrada';
$string['nothing'] = 'Todos os cursos têm imagem.';
$string['program'] = 'Categoria';
$string['report'] = 'Cursos sem capa';
$string['report_desc'] = 'Cursos sem imagem. Para os que estão sem capa, compare o curso e a disciplina com os nomes das pastas e arquivos das capas.';
$string['subject'] = 'Disciplina (arquivo)';
