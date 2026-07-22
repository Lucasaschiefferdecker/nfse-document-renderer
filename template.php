<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="utf-8">

    <title>DANFSe</title>

    <style type="text/css">
        /* ==========================================================
        RESET
        ========================================================== */

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        html,
        body{
            font-family:Arial, Helvetica, sans-serif;
            font-size:8pt;
            color:#111;
            background:#f2f2f2;
        }

        body.danfse{
            width:190mm;
            height:277mm;
            margin:10mm auto;
            background:#fff;
            border:1px solid #777;
            padding: 3mm;
        }

        /* ==========================================================
        IMPRESSÃO
        ========================================================== */

        @page{
            size:A4;
        }

        @media print{

            html,
            body{
                background:#fff;
            }

            body.danfse{
                width:100%;
                margin:0;
                border:none;
            }

        }

        /* ==========================================================
        TABELAS
        ========================================================== */

        .tbl{
            width:100%;
            border-collapse:collapse;
            border-spacing:0;
            margin:0 0 2px 0; /* único espaçamento entre tabelas */
        }

        .tbl td,
        .tbl th{
            border:1px solid #555;
            padding:2px 3px;
            vertical-align:top;
        }

        .tbl th{
            background:#efefef;
            text-align:left;
            font-weight:bold;
        }

        /* ==========================================================
        CABEÇALHO
        ========================================================== */

        .header td{
            vertical-align:middle;
        }

        .logo{
            text-align:center;
        }

        .logo img{
            max-width:100%;
            max-height:60px;
        }

        .titulo{
            text-align:center;
            font-size:7pt;
            margin-bottom:6px;
        }

        .homologacao{
            color:#b00000;
            font-size:12px;
            font-weight:bold;
            border:2px solid #b00000;
            display:inline-block;
            padding:3px 8px;
        }

        .autenticacao{
            text-align:center;
        }

        /* ==========================================================
        DADOS DA NOTA
        ========================================================== */

        .info-nota th{
            text-align:center;
        }

        .info-nota td{
            text-align:center;
            font-weight:bold;
        }

        /* ==========================================================
        BLOCOS
        ========================================================== */

        .bloco th{
            background:#d9d9d9;
            font-size:6pt;
            text-transform:uppercase;
            font-weight:bold;
        }

        .bloco strong{
            font-size:9px;
            color:#000000;
            margin-bottom:2px;
            font-style: italic;
        }

        /* ==========================================================
        DESCRIÇÃO
        ========================================================== */

        .descricao{
            word-break:break-word;
        }

        /* ==========================================================
        VALORES
        ========================================================== */

        .bloco td{
            word-break:break-word;
        }

        .bloco td:nth-child(n){
            vertical-align:top;
        }

        .bloco tr:nth-child(even) td{
            background:#fcfcfc;
        }

        /* ==========================================================
        AUTENTICAÇÃO FINAL
        ========================================================== */

        .autenticacao-final td{
            vertical-align:middle;
        }

        .autenticacao-final img{
            max-width:100%;
        }

        .interna{
            width:100%;
            border-collapse:collapse;
        }

        .interna td{
            border:1px solid #777;
            padding:6px;
        }

        /* ==========================================================
        CÓDIGO DE BARRAS
        ========================================================== */

        .interna img{
            width:100%;
            max-height:70px;
            object-fit:contain;
        }

        /* ==========================================================
        TEXTO
        ========================================================== */

        td{
            word-wrap:break-word;
        }

        strong{
            font-weight:bold;
        }

        /* ==========================================================
        ESPAÇAMENTOS ESPECÍFICOS
        ========================================================== */

        .header,
        .info-nota,
        .bloco,
        .autenticacao-final{
            margin:0;
        }

        /* ==========================================================
        LINKS
        ========================================================== */

        a{
            color:#000;
            text-decoration:none;
        }

        /* ==========================================================
        QR CODE
        ========================================================== */

        .qrcode{
            border:1px solid #999;
            background:#fff;
            object-fit:contain;
        }
        td.qrcode-cell{
            width:90px;
            height:90px;
            padding:0;
        }

        td.qrcode-cell img{
            display:block;
            width:100%;
            height:100%;
            object-fit:contain;
        }

        /* ==========================================================
        RODAPÉ VISUAL
        ========================================================== */

        .autenticacao-final{
            font-size:9pt;
        }

        /* ==========================================================
        NUMÉRICOS
        ========================================================== */

        .info-nota td,
        .bloco td:last-child{
            white-space:nowrap;
        }

        /* ==========================================================
        EVITAR QUEBRAS
        ========================================================== */

        .header,
        .info-nota,
        .bloco,
        .autenticacao-final{
            page-break-inside:avoid;
        }

        tr{
            page-break-inside:avoid;
        }

        /* Remove espaçamento da última tabela */
        .tbl:last-of-type{
            margin-bottom:0;
        }
    </style>

</head>

<body class="danfse">

    <!-- ========================================================= -->
    <!-- CABEÇALHO -->
    <!-- ========================================================= -->

    <table class="tbl header">
        <tr>

            <td class="logo" width="25%">
                <?php if (!empty($logoData)): ?>
                    <img src="data:image/png;base64,<?= $logoData ?>">
                    <?php endif; ?>
            </td>

            <td class="titulo" width="50%">

                <h1>DOCUMENTO AUXILIAR DA NFS-e</h1>

                <?php if (($data["tpAmb"] ?? 1) == 2): ?>
                    <div class="homologacao">
                        NFS-e SEM VALIDADE JURÍDICA
                    </div>
                    <?php endif; ?>

            </td>

            <td class="logo" width="25%">

                <?php if (!empty($layout['logoPrefeitura'])): ?>
                    <img src="data:image/png;base64,<?= $logoPrefeitura ?>">
                    <?php endif; ?>

            </td>

        </tr>
    </table>


    <table class="tbl info-nota">

        <tr>
            <th>Número</th>
            <th>Série</th>
            <th>Emissão</th>
            <th>Hora</th>
            <th>Ambiente</th>
        </tr>

        <tr>
            <td>
                <?= $data["numero"] ?>
            </td>
            <td>
                <?= $data["serie"] ?>
            </td>
            <td>
                <?= $data["dataEmissao"] ?>
            </td>
            <td>
                <?= $data["horaEmissao"] ?>
            </td>
            <td>
                <?= $data["ambiente"] ?>
            </td>
        </tr>

    </table>


    <!-- ========================================================= -->
    <!-- PRESTADOR -->
    <!-- ========================================================= -->

    <table class="tbl bloco">

        <tr>
            <th colspan="4">
                IDENTIFICAÇÃO DO PRESTADOR
            </th>
        </tr>

        <tr>

            <td colspan="2">
                <strong>Razão Social</strong>
                <br>
                <?= $prestador["razaoSocial"] ?>
            </td>

            <td>
                <strong>CNPJ</strong>
                <br>
                <?= $prestador["cnpj"] ?>
            </td>

            <td>
                <strong>Inscrição Municipal</strong>
                <br>
                <?= $prestador["im"] ?>
            </td>

        </tr>

        <?php if (!empty($prestador["nomeFantasia"])): ?>

            <tr>

                <td colspan="4">
                    <strong>Nome Fantasia</strong>
                    <br>
                    <?= $prestador["nomeFantasia"] ?>
                </td>

            </tr>

            <?php endif; ?>

                <tr>

                    <td colspan="2">
                        <strong>Endereço</strong>
                        <br>
                        <?= $prestador["logradouro"] ?>
                    </td>

                    <td>
                        <strong>Número</strong>
                        <br>
                        <?= $prestador["numero"] ?>
                    </td>

                    <td>
                        <strong>Complemento</strong>
                        <br>
                        <?= $prestador["complemento"] ?>
                    </td>

                </tr>

                <tr>

                    <td>
                        <strong>Bairro</strong>
                        <br>
                        <?= $prestador["bairro"] ?>
                    </td>

                    <td>
                        <strong>Município</strong>
                        <br>
                        <?= $prestador["municipio"] ?>
                    </td>

                    <td>
                        <strong>UF</strong>
                        <br>
                        <?= $prestador["uf"] ?>
                    </td>

                    <td>
                        <strong>CEP</strong>
                        <br>
                        <?= $prestador["cep"] ?>
                    </td>

                </tr>

                <tr>

                    <td>
                        <strong>País</strong>
                        <br>
                        <?= $prestador["pais"] ?>
                    </td>

                    <td>
                        <strong>Telefone</strong>
                        <br>
                        <?= $prestador["telefone"] ?>
                    </td>

                    <td colspan="2">
                        <strong>E-mail</strong>
                        <br>
                        <?= $prestador["email"] ?>
                    </td>

                </tr>

    </table>


    <!-- ========================================================= -->
    <!-- TOMADOR -->
    <!-- ========================================================= -->

    <table class="tbl bloco">

        <tr>
            <th colspan="4">
                IDENTIFICAÇÃO DO TOMADOR
            </th>
        </tr>

        <tr>

            <td colspan="2">
                <strong>Nome / Razão Social</strong>
                <br>
                <?= $tomador["nome"] ?>
            </td>

            <td>
                <strong>CPF/CNPJ</strong>
                <br>
                <?= $tomador["cpfCnpj"] ?>
            </td>

            <td>
                <strong>Documento Estrangeiro</strong>
                <br>
                <?= $tomador["docEstrangeiro"] ?>
            </td>

        </tr>

        <tr>

            <td colspan="2">
                <strong>Endereço</strong>
                <br>
                <?= $tomador["logradouro"] ?>
            </td>

            <td>
                <strong>Número</strong>
                <br>
                <?= $tomador["numero"] ?>
            </td>

            <td>
                <strong>Complemento</strong>
                <br>
                <?= $tomador["complemento"] ?>
            </td>

        </tr>

        <tr>

            <td>
                <strong>Bairro</strong>
                <br>
                <?= $tomador["bairro"] ?>
            </td>

            <td>
                <strong>Município</strong>
                <br>
                <?= $tomador["municipio"] ?>
            </td>

            <td>
                <strong>UF</strong>
                <br>
                <?= $tomador["uf"] ?>
            </td>

            <td>
                <strong>CEP</strong>
                <br>
                <?= $tomador["cep"] ?>
            </td>

        </tr>

        <tr>

            <td>
                <strong>País</strong>
                <br>
                <?= $tomador["pais"] ?>
            </td>

            <td>
                <strong>Telefone</strong>
                <br>
                <?= $tomador["telefone"] ?>
            </td>

            <td colspan="2">
                <strong>E-mail</strong>
                <br>
                <?= $tomador["email"] ?>
            </td>

        </tr>

    </table>


    <!-- ========================================================= -->
    <!-- INTERMEDIÁRIO -->
    <!-- ========================================================= -->

    <?php if (!empty($intermediario)): ?>

        <table class="tbl bloco">

            <tr>
                <th colspan="3">
                    INTERMEDIÁRIO
                </th>
            </tr>

            <tr>

                <td>
                    <strong>Nome</strong>
                    <br>
                    <?= $intermediario["nome"] ?>
                </td>

                <td>
                    <strong>CPF/CNPJ</strong>
                    <br>
                    <?= $intermediario["cpfCnpj"] ?>
                </td>

                <td>
                    <strong>Inscrição Municipal</strong>
                    <br>
                    <?= $intermediario["im"] ?>
                </td>

            </tr>

        </table>

        <?php endif; ?>


            <!-- ========================================================= -->
            <!-- SERVIÇO -->
            <!-- ========================================================= -->

            <table class="tbl bloco">

                <tr>
                    <th colspan="2">
                        SERVIÇO PRESTADO
                    </th>
                </tr>

                <tr>

                    <td colspan="2"  id="descricao-cell">

                        <strong>Descrição</strong>

                        <div class="descricao">

                            <?= nl2br($servico["descricao"]) ?>

                        </div>

                    </td>

                </tr>

                <tr>

                    <td>
                        <strong>Código Tributação Nacional</strong>
                        <br>
                        <?= $servico["cTribNac"] ?>
                    </td>

                    <td>
                        <strong>Código Tributação Municipal</strong>
                        <br>
                        <?= $servico["cTribMun"] ?>
                    </td>

                </tr>

                <tr>

                    <td>
                        <strong>CNAE</strong>
                        <br>
                        <?= $servico["cnae"] ?>
                    </td>

                    <td>
                        <strong>Município da Incidência</strong>
                        <br>
                        <?= $servico["municipioIncidencia"] ?>
                    </td>

                </tr>

                <tr>

                    <td colspan="2">
                        <strong>Local da Prestação</strong>
                        <br>
                        <?= $servico["localPrestacao"] ?>
                    </td>

                </tr>

            </table>


            <!-- ========================================================= -->
            <!-- VALORES -->
            <!-- ========================================================= -->

            <table class="tbl bloco">

                <tr>
                    <th colspan="5">
                        VALORES DA NOTA
                    </th>
                </tr>

                <tr>

                    <th>Serviços</th>
                    <th>Deduções</th>
                    <th>Base</th>
                    <th>Alíquota</th>
                    <th>ISSQN</th>

                </tr>

                <tr>

                    <td>
                        <?= $valores["servicos"] ?>
                    </td>
                    <td>
                        <?= $valores["deducoes"] ?>
                    </td>
                    <td>
                        <?= $valores["baseCalculo"] ?>
                    </td>
                    <td>
                        <?= $valores["aliquota"] ?>
                    </td>
                    <td>
                        <?= $valores["iss"] ?>
                    </td>

                </tr>

                <tr>

                    <th>Desc. Incond.</th>
                    <th>Desc. Cond.</th>
                    <th>Valor Líquido</th>
                    <th colspan="2">Valor Total</th>

                </tr>

                <tr>

                    <td>
                        <?= $valores["descIncond"] ?>
                    </td>
                    <td>
                        <?= $valores["descCond"] ?>
                    </td>
                    <td>
                        <?= $valores["valorLiquido"] ?>
                    </td>
                    <td colspan="2">
                        <?= $valores["valorTotal"] ?>
                    </td>

                </tr>

            </table>


            <!-- ========================================================= -->
            <!-- TRIBUTOS -->
            <!-- ========================================================= -->

            <?php if (!empty($tributos)): ?>

                <table class="tbl bloco">

                    <tr>
                        <th colspan="8">
                            TRIBUTOS
                        </th>
                    </tr>

                    <tr>

                        <th>ISS Retido</th>
                        <th>PIS</th>
                        <th>COFINS</th>
                        <th>INSS</th>
                        <th>IRRF</th>
                        <th>CSLL</th>
                        <th>CPP</th>
                        <th>Outros</th>

                    </tr>

                    <tr>

                        <td>
                            <?= $tributos["issRetido"] ?>
                        </td>
                        <td>
                            <?= $tributos["pis"] ?>
                        </td>
                        <td>
                            <?= $tributos["cofins"] ?>
                        </td>
                        <td>
                            <?= $tributos["inss"] ?>
                        </td>
                        <td>
                            <?= $tributos["irrf"] ?>
                        </td>
                        <td>
                            <?= $tributos["csll"] ?>
                        </td>
                        <td>
                            <?= $tributos["cpp"] ?>
                        </td>
                        <td>
                            <?= $tributos["outros"] ?>
                        </td>

                    </tr>

                </table>

                <?php endif; ?>


                    <!-- ========================================================= -->
                    <!-- INFORMAÇÕES COMPLEMENTARES -->
                    <!-- ========================================================= -->

                    <?php if (!empty($informacoesComplementares)): ?>

                        <table class="tbl bloco">

                            <tr>
                                <th>
                                    INFORMAÇÕES COMPLEMENTARES
                                </th>
                            </tr>

                            <tr>

                                <td>

                                    <?= nl2br($informacoesComplementares) ?>

                                </td>

                            </tr>

                        </table>

                        <?php endif; ?>


                            <!-- ========================================================= -->
                            <!-- AUTENTICAÇÃO -->
                            <!-- ========================================================= -->

                            <table class="tbl autenticacao-final"> 

                                <tr>

                                    <td width="20%">

                                        <?php if (!empty($layout['qrCode'])): ?>

                                            <img class="qrcode"
                                                src="data:image/png;base64,<?= $layout['qrCode']; ?>">

                                        <?php endif; ?>

                                    </td>

                                    <td width="80%">

                                        <table class="tbl interna">

                                            <tr>

                                                <td>

                                                    <strong>Chave/Número</strong>
                                                    <br>

                                                    <?= $data["chave"] ?>

                                                </td>

                                            </tr>

                                            <tr>

                                                <td>

                                                    <strong>Consulta da autenticidade</strong>
                                                    <br>

                                                    <?= $data["urlConsulta"] ?>

                                                </td>

                                            </tr>

                                        </table>

                                    </td>

                                </tr>

                            </table>

    <script>
        function preencherDescricao() {

            const folha = document.querySelector(".danfse");
            const descricao = document.getElementById("descricao-cell");

            if (!folha || !descricao) return;

            // Remove ajuste anterior
            descricao.style.height = "";

            let alturaOriginal = descricao.offsetHeight;
            let altura = alturaOriginal;

            // Vai aumentando até a folha ficar cheia
            while (folha.scrollHeight <= folha.clientHeight) {

                altura++;
                descricao.style.height = altura + "px";

                // Passou do limite? Volta 1px e para.
                if (folha.scrollHeight > folha.clientHeight) {
                    altura--;
                    break;
                }
            }

            // Retrocesso de 3 mm
            const retrocesso = 3 * 3.779527559;

            altura = Math.max(alturaOriginal, altura - retrocesso);

            // Aplica a altura final
            descricao.style.height = altura + "px";

        }

        window.addEventListener("load", preencherDescricao);
        window.addEventListener("resize", preencherDescricao);
    </script>

</body>

</html>