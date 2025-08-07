<?php

require_once 'coenxao.php';



$sql = "SELECT autorRegistro, dataHoraRegistro, numeroDocumentoProcesso, 
tituloDescricaoDocumentoProcesso, dataInicioTramitacao, dataFimTramitacao, quantidadeDocumentos, volume, volumeFinal, localArmazenamento FROM documentos_processos";

$dataBase = new dataBase();

